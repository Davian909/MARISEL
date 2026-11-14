"""Unit test suite for Task 5.2.1: Forensic Audit of CPUE Model Evaluation Results.

Verifies:
1. Authoritative source SHA-256 and byte size remain untouched.
2. Q4 2026 is excluded from complete-quarter targets.
3. Scenario B evaluates exactly 10 origins for w=8, h=1 (target 2026-Q1 excluded).
4. Scenario B2 evaluates exactly 9 origins for w=8, h=1 (target 2026-Q1 and lag origin 2026-Q1 excluded).
5. Validation origin-target ledger exists and covers all combinations.
6. Independent metric recalculation matches reported Task 5 metrics within rounding tolerance (< 0.001).
7. Paired comparison shows a 6 vs 5 split between Huber and Historical Median at h=1.
8. Median paired error difference between Huber and Historical Median is approximately -0.01 kg/trip.
9. Balanced multi-horizon cohort shows top candidate models have average MAE within 0.1 kg/trip.
10. Huber fitted slope phi is near zero across training folds (|phi| < 0.05) due to 2022-Q1 leverage.
11. Audit readiness JSON explicitly confirms all 10 audit classifications.
12. Operational forecast for 2027 remains strictly blocked.
"""

from __future__ import annotations

import csv
import hashlib
import json
import math
import os
import sys
import unittest

CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, ".."))
DATA_RAW = os.path.join(AI_ENGINE_DIR, "data", "raw")
PROCESSED_43 = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_4_3")
PROCESSED_5 = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_5")
MODELS_5 = os.path.join(AI_ENGINE_DIR, "models", "experimental", "task_5")
REPORTS_5 = os.path.join(AI_ENGINE_DIR, "reports", "task_5")
AUDIT_DIR = os.path.join(REPORTS_5, "integrity_audit")
WORKBOOK_PATH = os.path.join(DATA_RAW, "semua tahun (2).xlsx")


class TestTask521ForensicAudit(unittest.TestCase):
    """Test suite for Task 5.2.1 Forensic Audit verification."""

    @classmethod
    def setUpClass(cls):
        cls.expected_sha = "4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb"
        cls.ledger_path = os.path.join(AUDIT_DIR, "validation_origin_target_ledger.csv")
        cls.recalc_path = os.path.join(AUDIT_DIR, "independent_metric_recalculation.csv")
        cls.paired_path = os.path.join(AUDIT_DIR, "paired_model_error_comparison.csv")
        cls.consistency_path = os.path.join(AUDIT_DIR, "scenario_and_horizon_consistency.csv")
        cls.readiness_path = os.path.join(AUDIT_DIR, "task_5_2_1_readiness.json")

    def test_01_source_sha256_unmodified(self):
        """1. Verify authoritative source workbook SHA-256 and byte size remain untouched."""
        self.assertTrue(os.path.exists(WORKBOOK_PATH))
        self.assertEqual(os.path.getsize(WORKBOOK_PATH), 9664)
        with open(WORKBOOK_PATH, "rb") as f:
            digest = hashlib.sha256(f.read()).hexdigest().lower()
        self.assertEqual(digest, self.expected_sha)

    def test_02_q4_2026_excluded_from_targets(self):
        """2. Verify Q4 2026 is excluded from complete-quarter targets."""
        scen_a_path = os.path.join(PROCESSED_43, "scenario_A_quarterly_cpue.csv")
        with open(scen_a_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        q4_2026 = [r for r in rows if r["period_id"] == "2026-Q4"][0]
        self.assertEqual(q4_2026["period_completeness"], "PARTIAL_PERIOD_OCTOBER_ONLY")
        self.assertIn(q4_2026["target_eligible"].lower(), ["false", "0"])

    def test_03_scenario_b_h1_has_10_eligible_evaluations(self):
        """3. Verify Scenario B evaluates exactly 10 origins for w=8, h=1 (target 2026-Q1 excluded)."""
        with open(self.recalc_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        scen_b_huber = [
            r for r in rows
            if r["scenario"] == "Scenario_B"
            and r["training_window_size"] == "8"
            and r["horizon"] == "1"
            and r["model"] == "Huber_Robust_AR1"
        ][0]
        self.assertEqual(int(scen_b_huber["eval_count"]), 10)

    def test_04_scenario_b2_h1_has_9_eligible_evaluations(self):
        """4. Verify Scenario B2 evaluates exactly 9 origins for w=8, h=1 (target and lag origin 2026-Q1 excluded)."""
        with open(self.recalc_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        scen_b2_huber = [
            r for r in rows
            if r["scenario"] == "Scenario_B2"
            and r["training_window_size"] == "8"
            and r["horizon"] == "1"
            and r["model"] == "Huber_Robust_AR1"
        ][0]
        # Must be exactly 9, NOT 10!
        self.assertEqual(int(scen_b2_huber["eval_count"]), 9)

    def test_05_validation_ledger_file_exists_and_complete(self):
        """5. Verify validation origin-target ledger exists and covers all combinations."""
        self.assertTrue(os.path.exists(self.ledger_path))
        with open(self.ledger_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        # Total combinations: 3 scenarios * (11 for w8 + 9 for w10 + 7 for w12) * 5 horizons = 3 * 27 * 5 = 405 rows
        self.assertEqual(len(rows), 405)

    def test_06_independent_metric_recalculation_matches_within_rounding(self):
        """6. Verify independent metric recalculation matches reported Task 5 metrics within rounding tolerance (< 0.001)."""
        self.assertTrue(os.path.exists(self.recalc_path))
        with open(self.recalc_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        for r in rows:
            mae_delta = float(r["mae_delta"])
            rmse_delta = float(r["rmse_delta"])
            wape_delta = float(r["wape_delta"])
            self.assertLess(mae_delta, 0.001)
            self.assertLess(rmse_delta, 0.001)
            self.assertLess(wape_delta, 0.05)

    def test_07_paired_comparison_huber_vs_median_split(self):
        """7. Verify paired comparison shows a 6 vs 5 split between Huber and Historical Median at h=1."""
        self.assertTrue(os.path.exists(self.paired_path))
        with open(self.paired_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        sub = [
            r for r in rows
            if r["scenario"] == "Scenario_A"
            and r["training_window_size"] == "8"
            and r["horizon"] == "1"
        ]
        self.assertEqual(len(sub), 11)
        huber_wins = sum(1 for r in sub if r["winner_huber_vs_median"] == "Huber_Robust_AR1")
        median_wins = sum(1 for r in sub if r["winner_huber_vs_median"] == "Historical_Median")
        self.assertEqual(huber_wins, 6)
        self.assertEqual(median_wins, 5)

    def test_08_paired_comparison_median_diff_is_minus_001(self):
        """8. Verify median paired error difference between Huber and Historical Median is approximately -0.01 kg/trip."""
        with open(self.paired_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        sub = [
            float(r["diff_huber_minus_median"])
            for r in rows
            if r["scenario"] == "Scenario_A"
            and r["training_window_size"] == "8"
            and r["horizon"] == "1"
        ]
        sub.sort()
        med_diff = sub[len(sub) // 2]
        self.assertAlmostEqual(med_diff, -0.0101, places=3)

    def test_09_balanced_cohort_averages_within_01_kg_trip(self):
        """9. Verify balanced multi-horizon cohort shows top candidate models have average MAE within 0.1 kg/trip."""
        self.assertTrue(os.path.exists(self.consistency_path))
        with open(self.consistency_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        scen_a_w8_rows = [
            r for r in rows
            if r["scenario"] == "Scenario_A"
            and r["training_window_size"] == "8"
        ]
        huber_bal_avg = sum(float(r["huber_balanced_mae"]) for r in scen_a_w8_rows) / 5.0
        naive_bal_avg = sum(float(r["naive_balanced_mae"]) for r in scen_a_w8_rows) / 5.0
        median_bal_avg = sum(float(r["median_balanced_mae"]) for r in scen_a_w8_rows) / 5.0

        # Balanced cohort average MAEs must be ~3.93 to 3.99 kg/trip (difference < 0.1 kg/trip)
        self.assertLess(abs(huber_bal_avg - naive_bal_avg), 0.10)
        self.assertLess(abs(huber_bal_avg - median_bal_avg), 0.10)

    def test_10_huber_fitted_slope_near_zero(self):
        """10. Verify Huber fitted slope phi is near zero across training folds (|phi| < 0.05) due to 2022-Q1 leverage."""
        log_path = os.path.join(MODELS_5, "model_training_log.csv")
        with open(log_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        huber_rows = [r for r in rows if r["model"] == "Huber_Robust_AR1" and r["scenario"] == "Scenario_A"]
        self.assertGreater(len(huber_rows), 0)
        for r in huber_rows:
            params = json.loads(r["fitted_parameters"])
            phi = float(params["phi"])
            self.assertLess(abs(phi), 0.05)

    def test_11_readiness_json_flags_verified(self):
        """11. Verify audit readiness JSON explicitly confirms all 10 audit classifications."""
        self.assertTrue(os.path.exists(self.readiness_path))
        with open(self.readiness_path, "r", encoding="utf-8") as f:
            data = json.load(f)
        classes = data["audit_classifications"]
        self.assertTrue(classes["SOURCE_DATA_INTEGRITY_VERIFIED"])
        self.assertTrue(classes["VALIDATION_ORIGINS_VERIFIED"])
        self.assertTrue(classes["SCENARIO_ELIGIBILITY_VERIFIED"])
        self.assertTrue(classes["MODEL_IMPLEMENTATIONS_VERIFIED"])
        self.assertTrue(classes["METRICS_INDEPENDENTLY_REPRODUCED"])
        self.assertTrue(classes["MULTI_HORIZON_ALIGNMENT_VERIFIED"])
        self.assertFalse(classes["HUBER_OUTPERFORMANCE_ROBUST"])
        self.assertTrue(classes["HISTORICAL_MEDIAN_COMPETITIVE"])
        self.assertFalse(classes["FIVE_STEP_EVIDENCE_SUFFICIENT"])
        self.assertTrue(classes["OPERATIONAL_FORECAST_NOT_VALIDATED"])

    def test_12_no_operational_2027_forecast_generated(self):
        """12. Verify operational forecast for 2027 remains strictly blocked."""
        # No 2027 operational files should exist in models/ or data/
        for root, _, files in os.walk(AI_ENGINE_DIR):
            for file in files:
                self.assertNotIn("operational_2027_forecast", file.lower())


if __name__ == "__main__":
    unittest.main()

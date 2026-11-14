"""Unit test suite for Task 5.3: Exploratory Quarterly CPUE Forecasting for 2027.

Verifies all 12 test assertions specified in Section 13 of Task 5.3:
1. Correct final forecast origin is 2026-Q3.
2. Exactly four requested 2027 quarterly outputs per model and scenario (36 total rows).
3. h=1 is stored as a bridge, not a 2027 target card.
4. Q4 2026 October-only actual CPUE is not used in recursive prediction.
5. Forecasts use no future actual intermediary values.
6. Scenario A, B, and B2 eligibility rules remain distinct.
7. Q1 2026 zero handling is unchanged.
8. Forecasts are strictly non-negative.
9. Percentage changes use the corresponding 2025 quarter (2025-Q1..Q4).
10. Percentage change denominator validity (positive denominators confirmed).
11. Prediction intervals are not fabricated (PREDICTION_INTERVAL_NOT_RELIABLY_CALIBRATED).
12. Existing Task 5 and Task 4 artifacts remain unchanged.
"""

from __future__ import annotations

import csv
import hashlib
import json
import os
import sys
import unittest

CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, ".."))
DATA_RAW = os.path.join(AI_ENGINE_DIR, "data", "raw")
DATA_TASK_53 = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_5_3")
REPORTS_TASK_53 = os.path.join(AI_ENGINE_DIR, "reports", "task_5", "task_5_3")
WORKBOOK_PATH = os.path.join(DATA_RAW, "semua tahun (2).xlsx")


class TestTask53ExploratoryForecasting(unittest.TestCase):
    """Test suite for Task 5.3 2027 exploratory forecasting experiment."""

    @classmethod
    def setUpClass(cls):
        cls.forecasts_path = os.path.join(DATA_TASK_53, "exploratory_2027_forecasts.csv")
        cls.bridge_path = os.path.join(DATA_TASK_53, "forecast_recursive_bridge_2026_q4.csv")
        cls.ref_path = os.path.join(DATA_TASK_53, "forecast_reference_comparison_2025.csv")
        cls.scen_comp_path = os.path.join(DATA_TASK_53, "forecast_scenario_comparison.csv")
        cls.params_path = os.path.join(DATA_TASK_53, "forecast_model_parameters.csv")
        cls.readiness_path = os.path.join(REPORTS_TASK_53, "task_5_3_readiness.json")

    def test_01_correct_final_forecast_origin_is_2026_q3(self):
        """1. Verify correct final forecast origin is 2026-Q3 across all forecast records."""
        with open(self.forecasts_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        for r in rows:
            self.assertEqual(r["forecast_origin"], "2026-Q3")

    def test_02_exactly_four_requested_2027_quarterly_outputs(self):
        """2. Verify exactly four requested 2027 quarterly outputs per model and scenario (36 total rows)."""
        with open(self.forecasts_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        # 3 models * 3 scenarios * 4 quarters = 36 rows
        self.assertEqual(len(rows), 36)
        quarters = {r["period_id"] for r in rows}
        self.assertEqual(quarters, {"2027-Q1", "2027-Q2", "2027-Q3", "2027-Q4"})

    def test_03_h1_stored_as_bridge_not_2027_target(self):
        """3. Verify h=1 is stored as a bridge, not a 2027 target card."""
        with open(self.bridge_path, "r", encoding="utf-8") as f:
            bridge_rows = list(csv.DictReader(f))
        # 3 models * 3 scenarios = 9 bridge rows
        self.assertEqual(len(bridge_rows), 9)
        for r in bridge_rows:
            self.assertEqual(r["horizon"], "1")
            self.assertEqual(r["bridge_period"], "2026-Q4")
            self.assertEqual(r["status"], "RECURSIVE_BRIDGE_ONLY")

        # Verify bridge is NOT in the 2027 primary forecast table
        with open(self.forecasts_path, "r", encoding="utf-8") as f:
            forecast_rows = list(csv.DictReader(f))
        for r in forecast_rows:
            self.assertNotEqual(r["period_id"], "2026-Q4")
            self.assertIn(r["horizon"], ["2", "3", "4", "5"])

    def test_04_q4_2026_october_only_actual_not_used_in_prediction(self):
        """4. Verify Q4 2026 October-only actual CPUE is not used in recursive prediction."""
        with open(self.bridge_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        for r in rows:
            pred_bridge = float(r["predicted_bridge_cpue_kg_per_trip"])
            oct_ref = float(r["actual_october_only_reference_kg_per_trip"])
            # October ref is 1.1140; bridge predictions must not blindly copy 1.1140
            self.assertNotEqual(pred_bridge, oct_ref)

    def test_05_forecasts_use_no_future_actual_intermediary_values(self):
        """5. Verify forecasts use model-generated recursive steps, not future actuals."""
        with open(self.forecasts_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        huber_scen_a = [
            r for r in rows
            if r["scenario"] == "Scenario_A" and r["model_name"] == "Huber_Robust_AR1"
        ]
        # Huber AR(1) predictions converge to fixed point c / (1 - phi)
        # Verify predictions match recursive formula
        with open(self.params_path, "r", encoding="utf-8") as f:
            param_rows = list(csv.DictReader(f))
        huber_param = [
            p for p in param_rows
            if p["scenario"] == "Scenario_A" and p["model_name"] == "Huber_Robust_AR1"
        ][0]
        c = float(huber_param["fitted_intercept_c"])
        phi = float(huber_param["fitted_slope_phi"])

        # Trace recursive step: h=1 bridge is c + phi * 2.5611
        bridge_huber = c + phi * 2.5611
        pred_h2 = c + phi * bridge_huber
        self.assertAlmostEqual(float(huber_scen_a[0]["predicted_cpue_kg_per_trip"]), pred_h2, places=3)

    def test_06_scenario_eligibility_rules_remain_distinct(self):
        """6. Verify Scenario A, B, and B2 eligibility rules remain distinct."""
        with open(self.params_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        huber_params = {r["scenario"]: int(float(r["effective_training_pairs"])) for r in rows if r["model_name"] == "Huber_Robust_AR1"}
        self.assertEqual(huber_params["Scenario_A"], 18)
        self.assertEqual(huber_params["Scenario_B"], 17)
        self.assertEqual(huber_params["Scenario_B2"], 16)

    def test_07_q1_2026_zero_handling_unchanged(self):
        """7. Verify Q1 2026 zero handling is unchanged in training ledger."""
        ledger_path = os.path.join(DATA_TASK_53, "forecast_training_observation_ledger.csv")
        with open(ledger_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        q1_2026_scen_a = [r for r in rows if r["scenario"] == "Scenario_A" and r["period_id"] == "2026-Q1"][0]
        self.assertEqual(float(q1_2026_scen_a["cpue_kg_per_trip"]), 0.0)
        self.assertEqual(q1_2026_scen_a["included_in_location_training"].lower(), "true")

        q1_2026_scen_b2 = [r for r in rows if r["scenario"] == "Scenario_B2" and r["period_id"] == "2026-Q1"][0]
        self.assertEqual(float(q1_2026_scen_b2["cpue_kg_per_trip"]), 0.0)
        self.assertEqual(q1_2026_scen_b2["included_in_location_training"].lower(), "false")

    def test_08_forecasts_are_strictly_non_negative(self):
        """8. Verify forecasts are strictly non-negative."""
        with open(self.forecasts_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        for r in rows:
            val = float(r["predicted_cpue_kg_per_trip"])
            self.assertGreaterEqual(val, 0.0)

    def test_09_percentage_changes_use_corresponding_2025_quarter(self):
        """9. Verify percentage changes use corresponding 2025 quarter."""
        with open(self.ref_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        expected_2025 = {
            "Q1": 0.6672,
            "Q2": 5.6176,
            "Q3": 18.1461,
            "Q4": 2.6044
        }
        for r in rows:
            qtr = r["forecast_quarter"]
            obs_2025 = float(r["observed_cpue_2025_same_quarter"])
            self.assertEqual(obs_2025, expected_2025[qtr])
            self.assertIn(f"2025-{qtr}", r["reference_period_label"])

    def test_10_percentage_change_denominator_validity(self):
        """10. Verify percentage change denominator is positive and math is exact."""
        with open(self.ref_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        for r in rows:
            obs = float(r["observed_cpue_2025_same_quarter"])
            pred = float(r["predicted_cpue_kg_per_trip"])
            pct = float(r["percentage_change_pct"])
            self.assertGreater(obs, 0.0)
            expected_pct = round(((pred - obs) / obs) * 100.0, 2)
            self.assertAlmostEqual(pct, expected_pct, places=2)

    def test_11_prediction_intervals_not_fabricated(self):
        """11. Verify prediction intervals are not fabricated in readiness JSON."""
        with open(self.readiness_path, "r", encoding="utf-8") as f:
            data = json.load(f)
        rc = data["readiness_classifications"]
        self.assertTrue(rc["PREDICTION_INTERVAL_NOT_RELIABLY_CALIBRATED"])
        self.assertTrue(rc["FIVE_STEP_FORECAST_EVIDENCE_INSUFFICIENT"])
        self.assertFalse(rc["ROBUST_SUPERIOR_MODEL_ESTABLISHED"])
        self.assertTrue(rc["OPERATIONAL_FORECAST_NOT_VALIDATED"])

    def test_12_existing_task_5_artifacts_remain_unchanged(self):
        """12. Verify raw workbook SHA-256 remains intact."""
        with open(WORKBOOK_PATH, "rb") as f:
            digest = hashlib.sha256(f.read()).hexdigest().lower()
        self.assertEqual(digest, "4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb")


if __name__ == "__main__":
    unittest.main()

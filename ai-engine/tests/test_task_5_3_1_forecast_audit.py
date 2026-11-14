"""Unit tests for Task 5.3.1 - Forecast Output Integrity & Presentation Readiness Audit."""

import os
import csv
import json
import hashlib
import unittest

ROOT_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), ".."))
DATA_RAW = os.path.join(ROOT_DIR, "data", "raw")
DATA_TASK_53 = os.path.join(ROOT_DIR, "data", "processed", "task_5_3")
REPORTS_TASK_531 = os.path.join(ROOT_DIR, "reports", "task_5", "task_5_3_1")

WORKBOOK_PATH = os.path.join(DATA_RAW, "semua tahun (2).xlsx")
EXPECTED_SHA256 = "4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb"


class TestTask531ForecastAudit(unittest.TestCase):
    """Test suite for Task 5.3.1 audit validations."""

    def test_01_raw_workbook_integrity(self):
        """1. Verify authoritative raw workbook SHA-256 remains intact."""
        with open(WORKBOOK_PATH, "rb") as f:
            digest = hashlib.sha256(f.read()).hexdigest().lower()
        self.assertEqual(digest, EXPECTED_SHA256)

    def test_02_all_audit_artifacts_exist(self):
        """2. Verify all 9 required Task 5.3.1 artifacts exist on disk."""
        required_files = [
            "task_5_3_1_executive_audit.md",
            "recursive_forecast_trace_audit.csv",
            "forecast_completeness_audit.csv",
            "scenario_sensitivity_recalculation.csv",
            "percentage_change_verification.csv",
            "october_2026_cpue_reconciliation.md",
            "forecast_trajectory_interpretation.md",
            "smart_catch_frontend_data_contract.md",
            "task_5_3_1_readiness.json"
        ]
        for fname in required_files:
            fpath = os.path.join(REPORTS_TASK_531, fname)
            self.assertTrue(os.path.exists(fpath), f"Missing required file: {fname}")
            self.assertGreater(os.path.getsize(fpath), 0, f"File is empty: {fname}")

    def test_03_forecast_completeness_audit(self):
        """3. Verify forecast completeness audit ledger (36 forecasts + 9 bridge)."""
        csv_path = os.path.join(REPORTS_TASK_531, "forecast_completeness_audit.csv")
        with open(csv_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        self.assertEqual(len(rows), 45)
        for r in rows:
            self.assertEqual(r["audit_status"], "VERIFIED_VALID")
            self.assertEqual(r["is_non_negative"].lower(), "true")
            self.assertEqual(r["is_finite"].lower(), "true")
            self.assertEqual(r["is_valid_structure"].lower(), "true")

    def test_04_recursive_forecast_trace_matches_task_5_3(self):
        """4. Verify recursive forecast trace reproduces all 45 outputs exactly."""
        csv_path = os.path.join(REPORTS_TASK_531, "recursive_forecast_trace_audit.csv")
        with open(csv_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        self.assertEqual(len(rows), 45)
        for r in rows:
            self.assertEqual(r["matches_task_5_3_output"].lower(), "true")

    def test_05_october_2026_cpue_numerical_reconciliation(self):
        """5. Verify October 2026 CPUE ratio (938/842 = 1.1140 kg/trip) and training exclusion."""
        recon_path = os.path.join(REPORTS_TASK_531, "october_2026_cpue_reconciliation.md")
        with open(recon_path, "r", encoding="utf-8") as f:
            content = f.read()
        self.assertIn("1.1140", content)
        self.assertIn("938", content)
        self.assertIn("842", content)
        self.assertIn("NEVER Entered", content)

    def test_06_flat_trajectory_and_seasonality_classification(self):
        """6. Verify flat trajectory mechanics and QUARTERLY_SEASONALITY_CAPTURED is False."""
        interp_path = os.path.join(REPORTS_TASK_531, "forecast_trajectory_interpretation.md")
        with open(interp_path, "r", encoding="utf-8") as f:
            content = f.read()
        self.assertIn("QUARTERLY_SEASONALITY_CAPTURED = False", content)
        self.assertIn("DO NOT capture quarterly seasonality", content)

    def test_07_scenario_sensitivity_recalculation(self):
        """7. Verify scenario sensitivity spreads and peak quarters."""
        csv_path = os.path.join(REPORTS_TASK_531, "scenario_sensitivity_recalculation.csv")
        with open(csv_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        self.assertEqual(len(rows), 12)

        # Naive Persistence
        naive_rows = [r for r in rows if r["model_name"] == "Naive_Persistence"]
        for r in naive_rows:
            self.assertAlmostEqual(float(r["absolute_spread"]), 0.0, places=4)

        # Huber Robust AR(1)
        huber_rows = [r for r in rows if r["model_name"] == "Huber_Robust_AR1"]
        huber_q1 = [r for r in huber_rows if r["forecast_period"] == "2027-Q1"][0]
        self.assertAlmostEqual(float(huber_q1["absolute_spread"]), 0.1924, places=4)
        self.assertEqual(huber_q1["is_maximum_horizon_spread"].lower(), "true")

        # Historical Median
        med_rows = [r for r in rows if r["model_name"] == "Historical_Median"]
        for r in med_rows:
            self.assertAlmostEqual(float(r["absolute_spread"]), 0.6788, places=4)

    def test_08_percentage_change_verification(self):
        """8. Verify all percentage changes are verified exact with safe denominators."""
        csv_path = os.path.join(REPORTS_TASK_531, "percentage_change_verification.csv")
        with open(csv_path, "r", encoding="utf-8") as f:
            rows = list(csv.DictReader(f))
        self.assertEqual(len(rows), 36)
        for r in rows:
            self.assertEqual(r["verification_status"], "VERIFIED_EXACT")
            self.assertEqual(r["denominator_is_positive"].lower(), "true")
            self.assertAlmostEqual(float(r["delta_pct_discrepancy"]), 0.0, places=2)

    def test_09_frontend_data_contract_specification(self):
        """9. Verify frontend presentation data contract contains all 5 required sections."""
        contract_path = os.path.join(REPORTS_TASK_531, "smart_catch_frontend_data_contract.md")
        with open(contract_path, "r", encoding="utf-8") as f:
            content = f.read()
        self.assertIn("automatic_summary", content)
        self.assertIn("quarterly_forecast_cards", content)
        self.assertIn("chart_model_comparison", content)
        self.assertIn("scenario_sensitivity_table", content)
        self.assertIn("analisis_hasil_prediksi", content)
        self.assertIn("interpretasi_hasil_prediksi", content)
        self.assertIn("FRONTEND_DATA_CONTRACT_READY = True", content)

    def test_10_readiness_json_classifications(self):
        """10. Verify all 11 readiness flags match exact expected boolean values."""
        json_path = os.path.join(REPORTS_TASK_531, "task_5_3_1_readiness.json")
        with open(json_path, "r", encoding="utf-8") as f:
            data = json.load(f)
        rc = data["readiness_classifications"]
        self.assertTrue(rc["FORECAST_OUTPUT_COMPLETENESS_VERIFIED"])
        self.assertTrue(rc["RECURSIVE_BRIDGE_VERIFIED"])
        self.assertTrue(rc["OCTOBER_2026_CPUE_RECONCILED"])
        self.assertTrue(rc["SCENARIO_SENSITIVITY_VERIFIED"])
        self.assertTrue(rc["PERCENTAGE_CHANGES_VERIFIED"])
        self.assertTrue(rc["FORECAST_TRAJECTORY_INTERPRETATION_VALID"])
        self.assertTrue(rc["FRONTEND_DATA_CONTRACT_READY"])
        self.assertFalse(rc["QUARTERLY_SEASONALITY_CAPTURED"])
        self.assertFalse(rc["ROBUST_SUPERIOR_MODEL_ESTABLISHED"])
        self.assertFalse(rc["FIVE_STEP_FORECAST_EVIDENCE_SUFFICIENT"])
        self.assertTrue(rc["OPERATIONAL_FORECAST_NOT_VALIDATED"])


if __name__ == "__main__":
    unittest.main()

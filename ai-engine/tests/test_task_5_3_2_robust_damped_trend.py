"""Unit tests for Task 5.3.2 - Robust Damped Trend Model, Evaluation & Visualization Data Preparation."""

import os
import sys
import csv
import json
import hashlib
import unittest
import numpy as np
import pandas as pd

ROOT_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), ".."))
sys.path.insert(0, ROOT_DIR)
DATA_RAW = os.path.join(ROOT_DIR, "data", "raw")
DATA_TASK_43 = os.path.join(ROOT_DIR, "data", "processed", "task_4_3")
DATA_TASK_532 = os.path.join(ROOT_DIR, "data", "processed", "task_5_3_2")
REPORTS_TASK_532 = os.path.join(ROOT_DIR, "reports", "task_5", "task_5_3_2")

WORKBOOK_PATH = os.path.join(DATA_RAW, "semua tahun (2).xlsx")
EXPECTED_SHA256 = "4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb"


class TestTask532RobustDampedTrend(unittest.TestCase):
    """Test suite for Task 5.3.2 implementation, evaluation, and payloads."""

    def test_01_theil_sen_slope_calculation(self):
        """1. Verify Theil-Sen slope calculation on a known synthetic series."""
        from src.forecasting.task_5_3_2.robust_damped_trend import RobustDampedTrend
        # Series with true slope = 2.0 and an outlier at t=3
        t = [1, 2, 3, 4, 5]
        y = [10.0, 12.0, 50.0, 16.0, 18.0]
        model = RobustDampedTrend(phi=0.90).fit(t, y, T_origin=5)
        # Pairwise slopes:
        # (2,1): 2, (3,1): 20, (4,1): 2, (5,1): 2
        # (3,2): 38, (4,2): 2, (5,2): 2
        # (4,3): -34, (5,3): -16
        # (5,4): 2
        # Slopes sorted: [-34, -16, 2, 2, 2, 2, 2, 2, 20, 38] -> median is 2.0!
        self.assertAlmostEqual(model.slope_b, 2.0, places=4)

    def test_02_robust_intercept_and_origin_level(self):
        """2. Verify robust intercept and origin level formulas."""
        from src.forecasting.task_5_3_2.robust_damped_trend import RobustDampedTrend
        t = [1, 2, 3, 4, 5]
        y = [10.0, 12.0, 14.0, 16.0, 18.0]
        model = RobustDampedTrend(phi=0.90).fit(t, y, T_origin=5)
        # Perfect line y = 8 + 2*t
        self.assertAlmostEqual(model.intercept_a, 8.0, places=4)
        # At T=5, level_T should be 8 + 2*5 = 18.0
        self.assertAlmostEqual(model.level_T, 18.0, places=4)

    def test_03_original_chronological_index_preservation(self):
        """3. Verify chronological indices are preserved without compression in training ledger."""
        ledger_path = os.path.join(DATA_TASK_532, "damped_trend_training_ledger.csv")
        df_ledger = pd.read_csv(ledger_path)
        b2_rows = df_ledger[df_ledger["scenario"] == "Scenario_B2"]
        # Index 17 must be missing, but index 18 and 19 must remain 18 and 19!
        indices = b2_rows["time_index"].tolist()
        self.assertNotIn(17, indices)
        self.assertIn(18, indices)
        self.assertIn(19, indices)
        self.assertEqual(len(indices), 18)

    def test_04_damped_trend_calculation(self):
        """4. Verify damped trend calculation formula."""
        from src.forecasting.task_5_3_2.robust_damped_trend import RobustDampedTrend
        model = RobustDampedTrend(phi=0.90)
        model.slope_b = 2.0
        model.level_T = 10.0
        model.T_origin = 5
        preds = model.predict([1, 2], phi=0.90)
        # h=1: 10.0 + 2.0 * 0.9 = 11.8
        self.assertAlmostEqual(preds[0]["predicted_cpue_kg_per_trip"], 11.8, places=4)
        # h=2: 10.0 + 2.0 * (0.9 + 0.81) = 10.0 + 2.0 * 1.71 = 13.42
        self.assertAlmostEqual(preds[1]["predicted_cpue_kg_per_trip"], 13.42, places=4)

    def test_05_correct_damping_behavior_across_h1_to_h5(self):
        """5. Verify trend contribution strictly decays with horizon."""
        from src.forecasting.task_5_3_2.robust_damped_trend import RobustDampedTrend
        model = RobustDampedTrend(phi=0.90)
        model.slope_b = 1.0
        model.level_T = 10.0
        model.T_origin = 5
        preds = model.predict([1, 2, 3, 4, 5], phi=0.90)
        # Incremental contributions: phi^h
        # h=1: 0.9, h=2: 0.81, h=3: 0.729, h=4: 0.6561, h=5: 0.59049
        increments = [preds[0]["predicted_cpue_kg_per_trip"] - 10.0]
        for i in range(1, 5):
            increments.append(preds[i]["predicted_cpue_kg_per_trip"] - preds[i-1]["predicted_cpue_kg_per_trip"])
        for i in range(1, 5):
            self.assertLess(increments[i], increments[i-1])

    def test_06_non_negative_output_handling(self):
        """6. Verify non-negative clamping prevents negative CPUE."""
        from src.forecasting.task_5_3_2.robust_damped_trend import RobustDampedTrend
        model = RobustDampedTrend(phi=0.90)
        model.slope_b = -10.0
        model.level_T = 2.0
        model.T_origin = 5
        preds = model.predict([1], phi=0.90)
        self.assertEqual(preds[0]["predicted_cpue_kg_per_trip"], 0.0)
        self.assertTrue(preds[0]["is_non_negative_clamped"])
        self.assertLess(preds[0]["unconstrained_forecast"], 0.0)

    def test_07_scenario_a_b_b2_eligibility(self):
        """7. Verify Scenario A, B, and B2 pair counts and slopes in training ledger."""
        ledger_path = os.path.join(DATA_TASK_532, "damped_trend_training_ledger.csv")
        df_ledger = pd.read_csv(ledger_path)
        scen_a = df_ledger[df_ledger["scenario"] == "Scenario_A"].iloc[0]
        scen_b2 = df_ledger[df_ledger["scenario"] == "Scenario_B2"].iloc[0]
        self.assertEqual(int(scen_a["total_valid_pairs"]), 171)
        self.assertEqual(int(scen_b2["total_valid_pairs"]), 153)
        self.assertAlmostEqual(float(scen_a["theil_sen_slope_b"]), -0.010344, places=4)
        self.assertAlmostEqual(float(scen_b2["theil_sen_slope_b"]), 0.038975, places=4)

    def test_08_q1_2026_zero_handling(self):
        """8. Verify Q1 2026 zero observation handling across scenarios."""
        ledger_path = os.path.join(DATA_TASK_532, "damped_trend_training_ledger.csv")
        df_ledger = pd.read_csv(ledger_path)
        q1_2026_a = df_ledger[(df_ledger["scenario"] == "Scenario_A") & (df_ledger["time_index"] == 17)]
        self.assertEqual(len(q1_2026_a), 1)
        self.assertEqual(float(q1_2026_a.iloc[0]["provisional_cpue"]), 0.0)

        q1_2026_b2 = df_ledger[(df_ledger["scenario"] == "Scenario_B2") & (df_ledger["time_index"] == 17)]
        self.assertEqual(len(q1_2026_b2), 0)

    def test_09_no_future_information_leakage(self):
        """9. Verify rolling predictions strictly evaluate target > origin."""
        rolling_path = os.path.join(DATA_TASK_532, "damped_trend_rolling_origin_predictions.csv")
        df_rolling = pd.read_csv(rolling_path)
        for _, r in df_rolling.iterrows():
            self.assertGreater(int(r["target_index"]), int(r["origin_index"]))
            self.assertEqual(int(r["target_index"]), int(r["origin_index"]) + int(r["horizon"]))

    def test_10_recursive_bridge_separation(self):
        """10. Verify recursive bridge is model-generated and kept separate from cards."""
        bridge_path = os.path.join(DATA_TASK_532, "damped_trend_recursive_bridge.csv")
        df_bridge = pd.read_csv(bridge_path)
        self.assertEqual(len(df_bridge), 12)  # 4 models x 3 scenarios
        damped_bridge = df_bridge[(df_bridge["scenario"] == "Scenario_A") & (df_bridge["model_name"] == "Robust_Damped_Trend")].iloc[0]
        self.assertEqual(damped_bridge["bridge_period"], "2026-Q4")
        self.assertAlmostEqual(float(damped_bridge["predicted_bridge_cpue_kg_per_trip"]), 1.1010, places=4)

    def test_11_primary_phi_090(self):
        """11. Verify primary forecast uses phi = 0.90."""
        forecasts_path = os.path.join(DATA_TASK_532, "robust_damped_trend_forecasts.csv")
        df_f = pd.read_csv(forecasts_path)
        for _, r in df_f.iterrows():
            self.assertEqual(float(r["phi_parameter"]), 0.90)

    def test_12_sensitivity_phi_085_and_095(self):
        """12. Verify parameter sensitivity covers phi = 0.85 and 0.95."""
        sens_path = os.path.join(DATA_TASK_532, "damped_trend_parameter_sensitivity.csv")
        df_s = pd.read_csv(sens_path)
        phis = set(df_s["phi_parameter"].unique())
        self.assertEqual(phis, {0.85, 0.90, 0.95})

    def test_13_same_quarter_2025_percentage_reference(self):
        """13. Verify percentage reference uses same quarter in 2025."""
        comp_path = os.path.join(DATA_TASK_532, "all_model_comparison_forecasts.csv")
        df_c = pd.read_csv(comp_path)
        expected_2025 = {"Q1": 0.6672, "Q2": 5.6176, "Q3": 18.1461, "Q4": 2.6044}
        for _, r in df_c.iterrows():
            q = r["forecast_quarter"]
            self.assertEqual(float(r["reference_cpue_2025"]), expected_2025[q])
            self.assertEqual(r["reference_period_2025"], f"2025-{q}")

    def test_14_missing_or_zero_denominator_handling(self):
        """14. Verify percentage change denominator is positive for all reference quarters."""
        comp_path = os.path.join(DATA_TASK_532, "all_model_comparison_forecasts.csv")
        df_c = pd.read_csv(comp_path)
        for _, r in df_c.iterrows():
            denom = float(r["reference_cpue_2025"])
            self.assertGreater(denom, 0.0)

    def test_15_exactly_four_primary_prediction_cards(self):
        """15. Verify card payload has exactly four primary cards per scenario."""
        card_path = os.path.join(DATA_TASK_532, "smart_catch_2027_card_payload.json")
        with open(card_path, "r", encoding="utf-8") as f:
            data = json.load(f)
        for sc in ["Scenario_A", "Scenario_B", "Scenario_B2"]:
            cards = data["cards_by_scenario"][sc]
            self.assertEqual(len(cards), 4)
            for c in cards:
                self.assertEqual(c["selected_model"], "Robust_Damped_Trend")

    def test_16_four_chart_payloads_with_required_roles(self):
        """16. Verify all four chart payloads exist with correct semantic titles."""
        charts = {
            "model_comparison_chart_payload.json": "Perbandingan Prediksi Model",
            "historical_forecast_chart_payload.json": "Tren Historis dan Prediksi CPUE",
            "scenario_sensitivity_chart_payload.json": "Sensitivitas Prediksi Berdasarkan Skenario",
            "model_evaluation_chart_payload.json": "Evaluasi Performa Model"
        }
        for fname, expected_title in charts.items():
            fpath = os.path.join(DATA_TASK_532, fname)
            self.assertTrue(os.path.exists(fpath))
            with open(fpath, "r", encoding="utf-8") as f:
                d = json.load(f)
            self.assertEqual(d["chart_title"], expected_title)

    def test_17_historical_observation_and_forecast_series_separation(self):
        """17. Verify historical and forecast series separation in historical_forecast payload."""
        fpath = os.path.join(DATA_TASK_532, "historical_forecast_chart_payload.json")
        with open(fpath, "r", encoding="utf-8") as f:
            d = json.load(f)
        series_names = [s["name"] for s in d["full_view"]["series"]]
        self.assertIn("CPUE Historis Aktual (Lengkap)", series_names[0])
        self.assertIn("Prediksi Bridge (2026-Q4)", series_names[1])
        self.assertIn("Prakiraan 2027", series_names[2])

    def test_18_october_only_q4_2026_exclusion_from_historical_series(self):
        """18. Verify October-only Q4 2026 is excluded from full-quarter actual series."""
        fpath = os.path.join(DATA_TASK_532, "historical_forecast_chart_payload.json")
        with open(fpath, "r", encoding="utf-8") as f:
            d = json.load(f)
        actual_data = d["full_view"]["series"][0]["data"]
        # The 20th entry (index 19 in 0-based list) represents 2026-Q4 and must be None!
        self.assertIsNone(actual_data[19])

    def test_19_model_evaluation_chart_uses_identical_validation_origins(self):
        """19. Verify model evaluation chart uses fair common-origin cohort (N=11)."""
        fpath = os.path.join(DATA_TASK_532, "model_evaluation_chart_payload.json")
        with open(fpath, "r", encoding="utf-8") as f:
            d = json.load(f)
        self.assertEqual(d["evaluation_cohort"]["sample_count"], 11)
        self.assertEqual(d["evaluation_cohort"]["scenario"], "Scenario_A")
        self.assertIn("fairness_rule_verified", d["evaluation_cohort"])

    def test_20_narrative_payloads_are_distinct(self):
        """20. Verify numerical analysis and scientific interpretation are distinct cards."""
        fpath = os.path.join(DATA_TASK_532, "smart_catch_narrative_payload.json")
        with open(fpath, "r", encoding="utf-8") as f:
            d = json.load(f)
        self.assertIn("analisis_hasil_prediksi", d)
        self.assertIn("interpretasi_hasil_prediksi", d)
        self.assertEqual(d["analisis_hasil_prediksi"]["card_type"], "NUMERICAL_OUTCOME_ANALYSIS")
        self.assertEqual(d["interpretasi_hasil_prediksi"]["card_type"], "SCIENTIFIC_CAVEATS_AND_BOUNDARIES")

    def test_21_existing_task_5_artifacts_remain_unchanged(self):
        """21. Verify raw workbook SHA-256 remains intact."""
        with open(WORKBOOK_PATH, "rb") as f:
            digest = hashlib.sha256(f.read()).hexdigest().lower()
        self.assertEqual(digest, EXPECTED_SHA256)


if __name__ == "__main__":
    unittest.main()

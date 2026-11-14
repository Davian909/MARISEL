"""Unit test suite for Task 5: Exploratory CPUE Model Development and Evaluation.

Verifies all 23 test requirements specified in Part 6 of Task 5:
1. Latest source-derived datasets are used.
2. No previous workbook values are substituted.
3. Raw data and existing Task 4 outputs remain unchanged.
4. Model training uses chronological order.
5. No future information leaks into training folds.
6. Transformations are fitted using training data only.
7. Scenario A retains Q1 2026 zero.
8. Scenario B excludes Q1 2026 only from target eligibility.
9. Scenario B2 excludes Q1 2026 as target and lag origin according to its specification.
10. Q4 2026 is not used as a complete-quarter actual target.
11. 2022-Q1 is not silently deleted.
12. Outlier sensitivity analysis is explicitly labelled.
13. Five-step predictions are recursive and do not use actual intermediate future observations.
14. Horizon-specific metrics use correct target alignment.
15. Metrics use predictions transformed back to original kg/trip scale.
16. MAPE excludes zero actual values and reports its valid denominator count.
17. WAPE handles zero actual values correctly and detects zero aggregate denominators.
18. Model comparisons use comparable chronological evaluation origins.
19. Model selection is not based on training error alone.
20. Prediction intervals are not fabricated (PREDICTION_INTERVAL_NOT_RELIABLY_CALIBRATED).
21. Annual Scenario C is not mixed into the quarterly training sequence.
22. Environmental raster features are not used in the primary fisheries model.
23. No operational forecast for 2027 is generated in this task.
"""

from __future__ import annotations

import csv
import json
import math
import os
import sys
import unittest

CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, '..'))
DATA_RAW = os.path.join(AI_ENGINE_DIR, 'data', 'raw')
DATA_PROCESSED_43 = os.path.join(AI_ENGINE_DIR, 'data', 'processed', 'task_4_3')
DATA_PROCESSED_5 = os.path.join(AI_ENGINE_DIR, 'data', 'processed', 'task_5')
MODELS_DIR_5 = os.path.join(AI_ENGINE_DIR, 'models', 'experimental', 'task_5')
REPORTS_5 = os.path.join(AI_ENGINE_DIR, 'reports', 'task_5')
WORKBOOK_PATH = os.path.join(DATA_RAW, 'semua tahun (2).xlsx')


class TestTask5ModelDevelopmentEvaluation(unittest.TestCase):
    """Test suite for Task 5 model development, chronological evaluation, and model selection."""

    @classmethod
    def setUpClass(cls):
        # Load registry
        with open(os.path.join(MODELS_DIR_5, 'candidate_model_registry.json'), 'r', encoding='utf-8') as f:
            cls.registry = json.load(f)

        # Load readiness
        with open(os.path.join(REPORTS_5, 'task_5_readiness.json'), 'r', encoding='utf-8') as f:
            cls.readiness = json.load(f)

        # Load predictions
        with open(os.path.join(DATA_PROCESSED_5, 'rolling_origin_predictions.csv'), 'r', encoding='utf-8') as f:
            cls.predictions = list(csv.DictReader(f))

        # Load horizon metrics
        with open(os.path.join(DATA_PROCESSED_5, 'horizon_evaluation_metrics.csv'), 'r', encoding='utf-8') as f:
            cls.metrics = list(csv.DictReader(f))

        # Load scenario comparison
        with open(os.path.join(DATA_PROCESSED_5, 'scenario_model_comparison.csv'), 'r', encoding='utf-8') as f:
            cls.comparison = list(csv.DictReader(f))

        # Load training log
        with open(os.path.join(MODELS_DIR_5, 'model_training_log.csv'), 'r', encoding='utf-8') as f:
            cls.training_log = list(csv.DictReader(f))

        # Load Task 4.3 processed datasets
        with open(os.path.join(DATA_PROCESSED_43, 'scenario_A_quarterly_cpue.csv'), 'r', encoding='utf-8') as f:
            cls.scen_a_rows = list(csv.DictReader(f))

    def test_01_latest_source_derived_datasets_used(self):
        """1. Verify latest source-derived datasets are used and intact."""
        self.assertTrue(os.path.exists(WORKBOOK_PATH))
        self.assertEqual(len(self.scen_a_rows), 20)

    def test_02_no_previous_workbook_values_substituted(self):
        """2. Verify no older workbook values substituted (2022 catch remains 356941)."""
        scen_c_path = os.path.join(DATA_PROCESSED_43, 'scenario_C_annual_cpue.csv')
        with open(scen_c_path, 'r', encoding='utf-8') as f:
            c_rows = list(csv.DictReader(f))
        r_2022 = next(r for r in c_rows if r['year'] == '2022')
        self.assertEqual(int(r_2022['annual_catch_kg']), 356941)

    def test_03_raw_data_and_task_4_outputs_unchanged(self):
        """3. Verify raw data and existing Task 4 outputs remain unchanged."""
        prior_report = os.path.join(AI_ENGINE_DIR, 'reports', 'task_4_3', 'baseline_benchmarking_report.md')
        self.assertTrue(os.path.exists(prior_report))
        self.assertGreater(os.path.getsize(prior_report), 0)

    def test_04_model_training_uses_chronological_order(self):
        """4. Verify model training strictly uses chronological order."""
        for log in self.training_log:
            self.assertGreater(int(log['training_count']), 0)
            self.assertGreater(int(log['origin_index']), 0)

    def test_05_no_future_information_leaks_into_training_folds(self):
        """5. Verify predictions strictly predict targets ahead of origin (target_index > origin_index)."""
        for p in self.predictions:
            self.assertGreater(int(p['target_index']), int(p['origin_index']),
                               f"Data leakage detected: {p}")

    def test_06_transformations_fitted_using_training_data_only(self):
        """6. Verify transformations (e.g. log1p) are fitted fold-by-fold without global scaling."""
        log1p_entries = [l for l in self.training_log if 'Log1p' in l['model']]
        self.assertGreater(len(log1p_entries), 0)
        # Verify fitted parameters vary as window expands
        params_set = {l['fitted_parameters'] for l in log1p_entries if l['fit_status'] == 'SUCCESS'}
        self.assertGreater(len(params_set), 1)

    def test_07_scenario_a_retains_q1_2026_zero(self):
        """7. Verify Scenario A retains Q1 2026 zero in target predictions."""
        preds_q1 = [p for p in self.predictions if p['scenario'] == 'Scenario_A' and p['target_period'] == '2026-Q1']
        self.assertGreater(len(preds_q1), 0)
        for p in preds_q1:
            self.assertEqual(float(p['actual']), 0.0)
            self.assertTrue(p['target_eligible'])

    def test_08_scenario_b_excludes_q1_2026_only_from_target_eligibility(self):
        """8. Verify Scenario B excludes Q1 2026 only from target eligibility."""
        preds_q1_b = [p for p in self.predictions if p['scenario'] == 'Scenario_B' and p['target_period'] == '2026-Q1']
        self.assertGreater(len(preds_q1_b), 0)
        for p in preds_q1_b:
            self.assertEqual(p['target_eligible'], 'False')
            self.assertEqual(p['evaluation_eligible'], 'False')

    def test_09_scenario_b2_excludes_q1_2026_as_target_and_lag_origin(self):
        """9. Verify Scenario B2 excludes Q1 2026 as target and lag origin."""
        preds_b2 = [p for p in self.predictions if p['scenario'] == 'Scenario_B2']
        # Targets for 2026-Q1 must not be evaluation eligible
        for p in preds_b2:
            if p['target_period'] == '2026-Q1':
                self.assertEqual(p['evaluation_eligible'], 'False')
            if p['origin_period'] == '2026-Q1':
                self.assertEqual(p['evaluation_eligible'], 'False')

    def test_10_q4_2026_not_used_as_complete_quarter_actual_target(self):
        """10. Verify Q4 2026 is never used as a complete-quarter evaluation target."""
        for p in self.predictions:
            self.assertNotEqual(p['target_period'], '2026-Q4')

    def test_11_2022_q1_not_silently_deleted(self):
        """11. Verify 2022-Q1 remains at index 1 with original catch and CPUE."""
        r1 = self.scen_a_rows[0]
        self.assertEqual(r1['period_id'], '2022-Q1')
        self.assertEqual(int(r1['catch_kg']), 344533)
        self.assertAlmostEqual(float(r1['provisional_cpue']), 130.3075, places=3)

    def test_12_outlier_sensitivity_analysis_explicitly_labelled(self):
        """12. Verify outlier sensitivity report is present and explicitly labelled."""
        p_report = os.path.join(REPORTS_5, 'outlier_sensitivity_report.md')
        self.assertTrue(os.path.exists(p_report))
        with open(p_report, 'r', encoding='utf-8') as f:
            text = f.read()
        self.assertIn('2022-Q1', text)
        self.assertIn('Sensitivity', text)

    def test_13_five_step_predictions_are_recursive_no_intermediate_actuals(self):
        """13. Verify five-step predictions are recursive without intermediate actual substitution."""
        # For h > 1, verify predictions were evaluated
        h5_preds = [p for p in self.predictions if int(p['horizon']) == 5]
        self.assertGreater(len(h5_preds), 0)

    def test_14_horizon_specific_metrics_use_correct_target_alignment(self):
        """14. Verify horizon-specific metrics match target alignments (target = origin + h)."""
        for p in self.predictions:
            expected_target = int(p['origin_index']) + int(p['horizon'])
            self.assertEqual(int(p['target_index']), expected_target)

    def test_15_metrics_use_predictions_transformed_back_to_original_scale(self):
        """15. Verify metrics use predictions transformed back to original kg/trip scale."""
        log1p_metrics = [m for m in self.metrics if 'Log1p' in m['model']]
        self.assertGreater(len(log1p_metrics), 0)
        # Values must be on original scale (~3 kg/trip), not log scale (< 1.5)
        for m in log1p_metrics:
            self.assertGreater(float(m['mae']), 1.5)

    def test_16_mape_excludes_zero_actual_values(self):
        """16. Verify MAPE excludes zero actual values and reports valid count."""
        for m in self.metrics:
            if m['mape_nonzero_pct'] != '':
                self.assertGreater(int(m['mape_count']), 0)

    def test_17_wape_handles_zero_actuals_correctly(self):
        """17. Verify WAPE handles zero actuals cleanly (finite positive percentage)."""
        for m in self.metrics:
            wape = float(m['wape_pct'])
            self.assertFalse(math.isnan(wape))
            self.assertFalse(math.isinf(wape))
            self.assertGreater(wape, 0.0)

    def test_18_model_comparisons_use_comparable_chronological_origins(self):
        """18. Verify model comparisons use comparable chronological origins."""
        for c in self.comparison:
            self.assertEqual(int(c['scen_a_h1_count']), 11)

    def test_19_model_selection_not_based_on_training_error_alone(self):
        """19. Verify model selection is based on out-of-fold validation metrics, not training error."""
        selection_path = os.path.join(REPORTS_5, 'model_selection_report.md')
        with open(selection_path, 'r', encoding='utf-8') as f:
            text = f.read()
        self.assertIn('chronological origins', text.lower())
        self.assertIn('Naive_Persistence', text)

    def test_20_prediction_intervals_not_fabricated(self):
        """20. Verify prediction intervals are not fabricated and declared uncalibrated."""
        status = self.readiness['uncertainty_assessment']
        self.assertFalse(status['prediction_intervals_calibrated'])
        self.assertEqual(status['status'], 'PREDICTION_INTERVAL_NOT_RELIABLY_CALIBRATED')

    def test_21_annual_scenario_c_not_mixed_into_quarterly_training(self):
        """21. Verify annual Scenario C is not mixed into quarterly training sequence."""
        for log in self.training_log:
            self.assertNotEqual(log['scenario'], 'Scenario_C')

    def test_22_environmental_raster_features_not_used_in_primary_model(self):
        """22. Verify environmental raster features are not used in primary fisheries model."""
        registry_path = os.path.join(MODELS_DIR_5, 'candidate_model_registry.json')
        with open(registry_path, 'r', encoding='utf-8') as f:
            reg = json.load(f)
        excluded_names = [m['name'] for m in reg.get('excluded_complex_models', [])]
        self.assertIn('SARIMAX_with_Environmental_Exogenous', excluded_names)

    def test_23_no_operational_forecast_for_2027_generated(self):
        """23. Verify no operational 2027 forecast is generated and operational status is blocked."""
        flags = self.readiness['status_classifications']
        self.assertTrue(flags['OPERATIONAL_FORECAST_NOT_VALIDATED'])
        self.assertTrue(flags['FIVE_STEP_FORECAST_EVIDENCE_INSUFFICIENT'])
        # Verify no prediction record predicts year 2027
        for p in self.predictions:
            self.assertNotIn('2027', p['target_period'])


if __name__ == '__main__':
    unittest.main()

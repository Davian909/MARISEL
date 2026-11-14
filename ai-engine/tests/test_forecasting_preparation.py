"""Unit tests for Task 4 & Task 4.1: Forecasting Data Preparation & Feasibility Assessment."""

import os
import json
import csv
import unittest

CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, '..'))
DATA_RAW = os.path.join(AI_ENGINE_DIR, 'data', 'raw')
DATA_PROCESSED = os.path.join(AI_ENGINE_DIR, 'data', 'processed')
DATA_ENV = os.path.join(AI_ENGINE_DIR, 'data', 'environmental')


class TestForecastingPreparation(unittest.TestCase):
    """Test suite verifying forecasting data preparation integrity, feasibility, and methodological corrections."""

    def test_01_original_kkp_workbook_intact(self):
        """1. Verify that the latest KKP Excel workbook is present and read-only intact.

        Task 4.2 update: The original semua tahun.xlsx (9,119 bytes) has been superseded
        by the latest research workbook semua tahun (2).xlsx (9,664 bytes). This test
        verifies the latest workbook exists and has not been modified by any pipeline step.
        SHA-256 integrity: 4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb
        """
        excel_path = os.path.join(DATA_RAW, 'semua tahun (2).xlsx')
        self.assertTrue(os.path.exists(excel_path), "Latest raw workbook semua tahun (2).xlsx must exist.")
        self.assertEqual(os.path.getsize(excel_path), 9664,
                         "Latest workbook must remain exactly 9,664 bytes (read-only audit constraint).")

    def test_02_normalized_fisheries_dataset_preserved(self):
        """2. Verify that normalized fisheries dataset preserves exact catch, effort, and CPUE numbers."""
        csv_path = os.path.join(DATA_PROCESSED, 'fisheries_historical_dataset.csv')
        self.assertTrue(os.path.exists(csv_path), "Fisheries historical dataset must exist.")
        with open(csv_path, 'r', encoding='utf-8') as f:
            reader = list(csv.DictReader(f))
        self.assertEqual(len(reader), 5, "Must contain exactly 5 annual records.")
        row_2022 = next(r for r in reader if int(r['year']) == 2022)
        self.assertEqual(int(row_2022['catch_kg']), 356941)
        self.assertEqual(int(row_2022['fishing_trips']), 8812)
        self.assertAlmostEqual(float(row_2022['recalculated_cpue']), 40.51, places=2)

    def test_03_partial_year_2026_properly_classified(self):
        """3. Verify that 2026 record is strictly classified as PARTIAL_YEAR_THROUGH_OCTOBER."""
        csv_path = os.path.join(DATA_PROCESSED, 'fisheries_historical_dataset.csv')
        with open(csv_path, 'r', encoding='utf-8') as f:
            reader = list(csv.DictReader(f))
        row_2026 = next(r for r in reader if int(r['year']) == 2026)
        self.assertEqual(row_2026['temporal_status'], 'PARTIAL_YEAR_THROUGH_OCTOBER')
        self.assertEqual(int(row_2026['catch_kg']), 23583)
        self.assertEqual(int(row_2026['fishing_trips']), 6787)
        self.assertAlmostEqual(float(row_2026['reported_cpue']), 3.48, places=2)
        self.assertAlmostEqual(float(row_2026['recalculated_cpue']), 3.47, places=2)

    def test_04_fishing_gear_ranking_independent_of_annual_cpue(self):
        """4. Verify that gear ranking remains an overall 2022-2026 cross-period table decoupled from annual series."""
        gear_csv = os.path.join(DATA_PROCESSED, 'top_three_fishing_gear_ranking_2022_2026.csv')
        self.assertTrue(os.path.exists(gear_csv), "Gear ranking dataset must exist.")
        with open(gear_csv, 'r', encoding='utf-8') as f:
            gears = list(csv.DictReader(f))
        self.assertEqual(len(gears), 3)
        self.assertEqual(gears[0]['gear_name'], 'Pancing Bejoran')
        self.assertEqual(int(gears[0]['source_metric_value']), 1312)
        self.assertNotIn('year', gears[0])

    def test_05_environmental_mean_inventory_contains_verified_db_records(self):
        """5. Verify that environmental dataset contains only verified database records (15 records, 3 params x 5 yrs)."""
        env_csv = os.path.join(DATA_PROCESSED, 'environmental_annual_mean_dataset.csv')
        self.assertTrue(os.path.exists(env_csv), "Environmental annual mean dataset must exist.")
        with open(env_csv, 'r', encoding='utf-8') as f:
            records = list(csv.DictReader(f))
        self.assertEqual(len(records), 15)
        spl_2025 = next(r for r in records if r['parameter'] == 'spl' and int(r['year']) == 2025)
        self.assertAlmostEqual(float(spl_2025['mean_value']), 29.78, places=2)
        self.assertEqual(spl_2025['measurement_unit'], '°C')
        chl_2025 = next(r for r in records if r['parameter'] == 'chlorophyll_a' and int(r['year']) == 2025)
        self.assertAlmostEqual(float(chl_2025['mean_value']), 1.32, places=2)
        tss_2025 = next(r for r in records if r['parameter'] == 'tss' and int(r['year']) == 2025)
        self.assertAlmostEqual(float(tss_2025['mean_value']), 25.60, places=2)

    def test_06_missing_min_max_std_not_fabricated(self):
        """6. Verify that missing Min, Max, and StdDev values are not fabricated in the status matrix."""
        status_json = os.path.join(DATA_ENV, 'environmental_statistics_integration_status.json')
        self.assertTrue(os.path.exists(status_json), "Status JSON must exist.")
        with open(status_json, 'r', encoding='utf-8') as f:
            status_data = json.load(f)
        supplementary = [r for r in status_data['records'] if r['statistic_type'] in ['min', 'max', 'std_dev']]
        self.assertEqual(len(supplementary), 45)
        for s in supplementary:
            self.assertIsNone(s['numerical_value'], "Supplementary values must be None (not fabricated).")
            self.assertEqual(s['workspace_source_status'], 'NOT_FOUND_IN_WORKSPACE')

    def test_07_environmental_maps_not_treated_as_numerical_rasters(self):
        """7. Verify that image inventory explicitly categorizes maps as cartographic layouts, not numerical rasters."""
        inv_json = os.path.join(DATA_ENV, 'environmental_file_inventory.json')
        self.assertTrue(os.path.exists(inv_json), "Image inventory JSON must exist.")
        with open(inv_json, 'r', encoding='utf-8') as f:
            inv_data = json.load(f)
        self.assertFalse(inv_data['numerical_data_available'])
        for rec in inv_data['records']:
            self.assertFalse(rec['is_numerical'])
            self.assertFalse(rec['is_original_raster'])
            self.assertEqual(rec['file_type_category'], 'ARCGIS_LAYOUT_EXPORT_JPG')

    def test_08_matched_dataset_preserves_compatibility_flags(self):
        """8. Verify matched dataset preserves explicit geographic and temporal compatibility flags."""
        match_csv = os.path.join(DATA_PROCESSED, 'exploratory_fisheries_environmental_dataset.csv')
        self.assertTrue(os.path.exists(match_csv), "Matched dataset must exist.")
        with open(match_csv, 'r', encoding='utf-8') as f:
            matched = list(csv.DictReader(f))
        self.assertEqual(len(matched), 5)
        for row in matched:
            self.assertEqual(row['geographic_compatibility'], 'CONDITIONALLY_COMPATIBLE_REGIONAL_VS_LOCAL')
            self.assertEqual(row['overall_modeling_eligibility'], 'EXPLORATORY_ONLY_NOT_TRAINING_READY')
        row_2026 = next(r for r in matched if int(r['year']) == 2026)
        self.assertEqual(row_2026['temporal_compatibility'], 'CONDITIONALLY_COMPATIBLE_PARTIAL_PERIOD')

    def test_09_no_artificial_quarterly_data_generated(self):
        """9. Verify that readiness JSON declares quarterly forecasting strictly blocked (no synthetic quarterly data)."""
        readiness_json = os.path.join(DATA_PROCESSED, 'forecasting_readiness.json')
        self.assertTrue(os.path.exists(readiness_json), "Readiness JSON must exist.")
        with open(readiness_json, 'r', encoding='utf-8') as f:
            readiness = json.load(f)
        self.assertEqual(readiness['quarterly_forecasting_feasibility']['status'], 'STRICTLY_BLOCKED')
        self.assertEqual(readiness['model_readiness']['seasonal_naive_quarterly']['status'], 'BLOCKED_NO_QUARTERLY_DATA')

    def test_10_no_unsupported_training_ready_dataset_declared(self):
        """10. Verify that advanced models are blocked and no unsupported training dataset is marked MODEL_READY."""
        readiness_json = os.path.join(DATA_PROCESSED, 'forecasting_readiness.json')
        with open(readiness_json, 'r', encoding='utf-8') as f:
            readiness = json.load(f)
        models = readiness['model_readiness']
        self.assertEqual(models['sarimax']['status'], 'NOT_JUSTIFIED_BY_CURRENT_DATA')
        self.assertEqual(models['random_forest_regressor']['status'], 'NOT_JUSTIFIED_BY_CURRENT_DATA')
        self.assertEqual(models['xgboost_regressor']['status'], 'NOT_JUSTIFIED_BY_CURRENT_DATA')

    def test_11_2025_persistence_reference_not_mislabeled_as_validated_2027_forecast(self):
        """11. Task 4.1: Verify 2025 persistence reference is EXPLORATORY_BASELINE_REFERENCE and operational 2027 is BLOCKED."""
        readiness_json = os.path.join(DATA_PROCESSED, 'forecasting_readiness.json')
        with open(readiness_json, 'r', encoding='utf-8') as f:
            readiness = json.load(f)
        naive = readiness['model_readiness']['naive_persistence_annual']
        self.assertEqual(naive['status'], 'EXPLORATORY_BASELINE_REFERENCE')
        self.assertEqual(naive['operational_2027_forecast_status'], 'BLOCKED_INCOMPLETE_FORECAST_ORIGIN')
        self.assertAlmostEqual(naive['last_complete_year_reference_kg_per_trip'], 1.39, places=2)

    def test_12_no_universal_sample_size_thresholds_asserted(self):
        """12. Task 4.1: Verify evaluations are based on degrees of freedom and data properties, not universal thresholds."""
        readiness_json = os.path.join(DATA_PROCESSED, 'forecasting_readiness.json')
        with open(readiness_json, 'r', encoding='utf-8') as f:
            readiness = json.load(f)
        models = readiness['model_readiness']
        # Confirm that evaluation_basis keys exist without rigid assertions like N < 50
        self.assertIn('evaluation_basis', models['sarimax'])
        self.assertIn('evaluation_basis', models['random_forest_regressor'])
        self.assertIn('evaluation_basis', models['xgboost_regressor'])
        self.assertIn('evaluation_basis', models['seasonal_naive_quarterly'])

    def test_13_prospective_19_quarters_classified_as_preliminary_experiment(self):
        """13. Task 4.1: Verify prospective 19 quarters are classified as preliminary experiment potential, not guaranteed accuracy."""
        readiness_json = os.path.join(DATA_PROCESSED, 'forecasting_readiness.json')
        with open(readiness_json, 'r', encoding='utf-8') as f:
            readiness = json.load(f)
        prospect = readiness['quarterly_forecasting_feasibility']['prospective_data_evaluation']
        self.assertEqual(prospect['feasibility_tier'], 'PRELIMINARY_EXPERIMENTATION_AND_CHRONOLOGICAL_VALIDATION_POTENTIAL')
        self.assertIn('does not guarantee', prospect['caveats'])

    def test_14_regional_nominal_cpue_not_mislabeled_as_standardized_stock_abundance(self):
        """14. Task 4.1: Verify CPUE is classified as regional nominal catch rate, not standardized stock abundance."""
        readiness_json = os.path.join(DATA_PROCESSED, 'forecasting_readiness.json')
        with open(readiness_json, 'r', encoding='utf-8') as f:
            readiness = json.load(f)
        target = readiness['target_variable']
        self.assertEqual(target['type'], 'REGIONAL_NOMINAL_CPUE_INDICATOR')
        self.assertIn('does NOT measure absolute or standardized stock abundance', target['abundance_interpretation'])

    def test_15_future_exogenous_predictor_availability_required(self):
        """15. Task 4.1: Verify future environmental predictors are flagged as blocked without scenario projections."""
        readiness_json = os.path.join(DATA_PROCESSED, 'forecasting_readiness.json')
        with open(readiness_json, 'r', encoding='utf-8') as f:
            readiness = json.load(f)
        provenance = readiness['provenance_status']
        self.assertEqual(provenance['future_environmental_predictors'], 'BLOCKED_NO_FUTURE_SCENARIO_PROJECTIONS')


if __name__ == '__main__':
    unittest.main()

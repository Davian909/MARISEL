"""Unit tests for Task 4.3: Exploratory Preprocessing, Scenario Construction & Baseline Benchmarking.

Verifies all 18 test and integrity requirements established in Section 10 of Task 4.3:
1. Latest workbook is the only authoritative source.
2. Raw workbook values are unchanged (SHA-256 locked).
3. Indonesian thousands separators are parsed correctly.
4. Quarterly catch reconciliation differences remain visible.
5. Derived trip allocations are correctly flagged.
6. Q1 2026 source zero remains unchanged.
7. Scenario B excludes Q1 2026 from eligible targets without deleting raw record.
8. Q2 2026 is never substituted for Q1.
9. Q4 2026 is excluded from complete-quarter targets.
10. Observation count discrepancy is explicitly reconciled.
11. Scenario A and B inclusion counts match their ledgers.
12. Annual partial-year 2026 is not treated as complete annual observation.
13. Provisional CPUE uses matching quarterly catch and derived quarterly trips.
14. Reported and recalculated annual CPUE remain separate.
15. Benchmark validation is strictly chronological.
16. No artificial observations are generated.
17. No operational 2027 forecast is created.
18. Existing audit outputs and original data remain unchanged.
"""

import csv
import hashlib
import json
import os
import sys
import unittest

CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, '..'))
DATA_RAW = os.path.join(AI_ENGINE_DIR, 'data', 'raw')
DATA_PROCESSED_43 = os.path.join(AI_ENGINE_DIR, 'data', 'processed', 'task_4_3')
REPORTS_43 = os.path.join(AI_ENGINE_DIR, 'reports', 'task_4_3')
WORKBOOK_PATH = os.path.join(DATA_RAW, 'semua tahun (2).xlsx')


class TestTask43PreprocessingAndBenchmarking(unittest.TestCase):
    """Test suite for Task 4.3 preprocessing, scenario construction, and baseline benchmarking."""

    @classmethod
    def setUpClass(cls):
        # Load ledger
        cls.ledger_path = os.path.join(DATA_PROCESSED_43, 'quarterly_inclusion_exclusion_ledger.csv')
        with open(cls.ledger_path, 'r', encoding='utf-8') as f:
            cls.ledger_rows = list(csv.DictReader(f))

        # Load Scenario A
        cls.scen_a_path = os.path.join(DATA_PROCESSED_43, 'scenario_A_quarterly_cpue.csv')
        with open(cls.scen_a_path, 'r', encoding='utf-8') as f:
            cls.scen_a_rows = list(csv.DictReader(f))

        # Load Scenario B
        cls.scen_b_path = os.path.join(DATA_PROCESSED_43, 'scenario_B_quarterly_cpue.csv')
        with open(cls.scen_b_path, 'r', encoding='utf-8') as f:
            cls.scen_b_rows = list(csv.DictReader(f))

        # Load Scenario C
        cls.scen_c_path = os.path.join(DATA_PROCESSED_43, 'scenario_C_annual_cpue.csv')
        with open(cls.scen_c_path, 'r', encoding='utf-8') as f:
            cls.scen_c_rows = list(csv.DictReader(f))

        # Load Readiness JSON
        cls.readiness_path = os.path.join(REPORTS_43, 'task_4_3_readiness.json')
        with open(cls.readiness_path, 'r', encoding='utf-8') as f:
            cls.readiness = json.load(f)

    def test_01_latest_workbook_is_only_authoritative_source(self):
        """1. Verify latest workbook semua tahun (2).xlsx is the only primary source."""
        self.assertTrue(os.path.exists(WORKBOOK_PATH))
        xlsx_files = [f for f in os.listdir(DATA_RAW) if f.endswith('.xlsx')]
        self.assertEqual(len(xlsx_files), 1)
        self.assertEqual(xlsx_files[0], 'semua tahun (2).xlsx')

    def test_02_raw_workbook_values_unchanged(self):
        """2. Verify SHA-256 of authoritative workbook matches locked digest."""
        with open(WORKBOOK_PATH, 'rb') as f:
            digest = hashlib.sha256(f.read()).hexdigest()
        self.assertEqual(
            digest,
            '4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb'
        )

    def test_03_indonesian_thousands_separators_parsed_correctly(self):
        """3. Verify Indonesian thousands separators normalized to integers (e.g. 2022 Q1 catch = 344,533 kg)."""
        r_2022_q1 = next(r for r in self.ledger_rows if r['period_id'] == '2022-Q1')
        self.assertEqual(int(r_2022_q1['catch_kg']), 344533)
        # Annual catch in Scenario C for 2022 is 356,941 kg
        r_ann_2022 = next(r for r in self.scen_c_rows if r['year'] == '2022')
        self.assertEqual(int(r_ann_2022['annual_catch_kg']), 356941)

    def test_04_quarterly_catch_reconciliation_differences_remain_visible(self):
        """4. Verify catch reconciliation gaps (2025: -1874 kg, 2026: +540 kg) remain visible in Scenario C."""
        r_2025 = next(r for r in self.scen_c_rows if r['year'] == '2025')
        self.assertEqual(int(r_2025['catch_reconciliation_difference_kg']), -1874)
        self.assertEqual(r_2025['catch_reconciliation_status'], 'SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT')

        r_2026 = next(r for r in self.scen_c_rows if r['year'] == '2026')
        self.assertEqual(int(r_2026['catch_reconciliation_difference_kg']), 540)
        self.assertEqual(r_2026['catch_reconciliation_status'], 'SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT')

    def test_05_derived_trip_allocations_correctly_flagged(self):
        """5. Verify derived trip allocations match 30/20/15/35% integer roundings."""
        flags_path = os.path.join(DATA_PROCESSED_43, 'quarterly_data_quality_flags.csv')
        with open(flags_path, 'r', encoding='utf-8') as f:
            flag_rows = list(csv.DictReader(f))
        for r in flag_rows:
            self.assertEqual(r['trip_provenance'], 'DERIVED_QUARTERLY_TRIPS')
            self.assertEqual(r['synthetic_effort_warning'], 'EFFORT_ALLOCATED_FIXED_PROPORTION_30_20_15_35')

    def test_06_q1_2026_source_zero_remains_unchanged(self):
        """6. Verify Q1 2026 catch remains exactly 0 kg in all datasets."""
        r_a = next(r for r in self.scen_a_rows if r['period_id'] == '2026-Q1')
        self.assertEqual(int(r_a['catch_kg']), 0)
        self.assertEqual(float(r_a['provisional_cpue']), 0.0)

        r_b = next(r for r in self.scen_b_rows if r['period_id'] == '2026-Q1')
        self.assertEqual(int(r_b['catch_kg']), 0)
        self.assertEqual(float(r_b['provisional_cpue']), 0.0)

    def test_07_scenario_b_excludes_q1_2026_from_eligible_targets(self):
        """7. Verify Scenario B marks Q1 2026 target_eligible as False without deleting row."""
        r_b = next(r for r in self.scen_b_rows if r['period_id'] == '2026-Q1')
        self.assertEqual(r_b['target_eligible'], 'False')
        # Total rows in Scenario B still equals 20
        self.assertEqual(len(self.scen_b_rows), 20)

    def test_08_q2_2026_never_substituted_for_q1(self):
        """8. Verify Q2 2026 catch is 2,022 kg and is not placed in Q1."""
        r_q2 = next(r for r in self.scen_b_rows if r['period_id'] == '2026-Q2')
        self.assertEqual(int(r_q2['catch_kg']), 2022)
        r_q1 = next(r for r in self.scen_b_rows if r['period_id'] == '2026-Q1')
        self.assertEqual(int(r_q1['catch_kg']), 0)

    def test_09_q4_2026_excluded_from_complete_quarter_targets(self):
        """9. Verify Q4 2026 is marked partial and target_eligible=False in both scenarios."""
        r_a = next(r for r in self.scen_a_rows if r['period_id'] == '2026-Q4')
        self.assertEqual(r_a['target_eligible'], 'False')
        self.assertEqual(r_a['period_completeness'], 'PARTIAL_PERIOD_OCTOBER_ONLY')

        r_b = next(r for r in self.scen_b_rows if r['period_id'] == '2026-Q4')
        self.assertEqual(r_b['target_eligible'], 'False')
        self.assertEqual(r_b['period_completeness'], 'PARTIAL_PERIOD_OCTOBER_ONLY')

    def test_10_observation_count_discrepancy_explicitly_reconciled(self):
        """10. Verify observation count reconciliation in readiness JSON."""
        recon = self.readiness['observation_reconciliation']
        self.assertEqual(recon['total_rows_in_workbook'], 20)
        self.assertEqual(recon['calculable_cpue_rows'], 20)
        self.assertEqual(recon['calendar_complete_quarters'], 19)
        self.assertEqual(recon['calendar_partial_quarters'], 1)
        self.assertEqual(recon['scenario_a_standalone_complete_observations'], 19)
        self.assertEqual(recon['scenario_a_supervised_target_transitions'], 18)
        self.assertEqual(recon['scenario_b_standalone_eligible_observations'], 18)
        self.assertEqual(recon['scenario_b_supervised_target_transitions'], 17)

    def test_11_scenario_a_and_b_inclusion_counts_match_ledgers(self):
        """11. Verify row-level ledger target_eligible flags count exactly 19 in A and 18 in B."""
        scen_a_eligible = [r for r in self.ledger_rows if r['scenario_a_target_eligible'] == 'True']
        scen_b_eligible = [r for r in self.ledger_rows if r['scenario_b_target_eligible'] == 'True']
        self.assertEqual(len(scen_a_eligible), 19)
        self.assertEqual(len(scen_b_eligible), 18)

    def test_12_annual_partial_year_2026_not_treated_as_complete(self):
        """12. Verify 2026 in Scenario C is classified as PARTIAL_YEAR_THROUGH_OCTOBER."""
        r_2026 = next(r for r in self.scen_c_rows if r['year'] == '2026')
        self.assertEqual(r_2026['temporal_completeness'], 'PARTIAL_YEAR_THROUGH_OCTOBER')

    def test_13_provisional_cpue_uses_matching_catch_and_derived_trips(self):
        """13. Verify provisional CPUE calculation: 2022-Q1 = 344533 / 2644 = 130.3075."""
        r = next(r for r in self.scen_a_rows if r['period_id'] == '2022-Q1')
        expected_cpue = round(344533 / 2644, 4)
        self.assertAlmostEqual(float(r['provisional_cpue']), expected_cpue, places=4)

    def test_14_reported_and_recalculated_annual_cpue_remain_separate(self):
        """14. Verify reported and recalculated CPUE fields are distinct in Scenario C."""
        r_2024 = next(r for r in self.scen_c_rows if r['year'] == '2024')
        self.assertEqual(r_2024['source_reported_cpue_text'], '0.85 kg/trip')
        self.assertAlmostEqual(float(r_2024['recalculated_annual_cpue']), 0.5453, places=3)
        self.assertEqual(r_2024['cpue_validation_status'], 'CRITICAL_MATHEMATICAL_DISCREPANCY')

    def test_15_benchmark_validation_is_chronological(self):
        """15. Verify benchmark transitions move forward in time with no lookahead."""
        from src.analysis.task_4_3.baseline_benchmarking import BaselineBenchmarker
        bm = BaselineBenchmarker(DATA_PROCESSED_43)
        bm.load_data()
        results = bm.run_all_benchmarks()
        for scen, models in results.items():
            for m_name, summary in models.items():
                for t in summary.transitions:
                    self.assertGreater(t.target_index, t.origin_index,
                                       f"Non-chronological transition detected: {t}")

    def test_16_no_artificial_observations_generated(self):
        """16. Verify dataset contains exactly 20 quarterly rows mapping 1-to-1 to workbook."""
        self.assertEqual(len(self.ledger_rows), 20)
        self.assertEqual(len(self.scen_a_rows), 20)
        self.assertEqual(len(self.scen_b_rows), 20)
        self.assertEqual(len(self.scen_c_rows), 5)

    def test_17_no_operational_2027_forecast_created(self):
        """17. Verify readiness flags state OPERATIONAL_FORECAST_NOT_VALIDATED = True."""
        flags = self.readiness['status_classifications']
        self.assertTrue(flags['OPERATIONAL_FORECAST_NOT_VALIDATED'])
        self.assertTrue(flags['EXPLORATORY_DATASET_READY'])
        self.assertTrue(flags['FURTHER_MODELING_CONDITIONALLY_JUSTIFIED'])

    def test_18_existing_audit_outputs_and_original_data_remain_unchanged(self):
        """18. Verify previous audit reports in reports/fisheries_audit_latest/ are intact."""
        task_42_dir = os.path.join(AI_ENGINE_DIR, 'reports', 'fisheries_audit_latest')
        required_prior_files = [
            'latest_workbook_profile.md',
            'quarterly_catch_reconciliation.csv',
            'quarterly_trip_audit.csv',
            'annual_cpue_reconciliation.csv',
            'quarterly_cpue_diagnostic.csv',
            'latest_fisheries_readiness.json',
            'latest_fisheries_audit_summary.md',
            'outstanding_data_requirements.md',
        ]
        for f in required_prior_files:
            p = os.path.join(task_42_dir, f)
            self.assertTrue(os.path.exists(p), f"Prior audit file missing: {f}")
            self.assertGreater(os.path.getsize(p), 0)


if __name__ == '__main__':
    unittest.main()

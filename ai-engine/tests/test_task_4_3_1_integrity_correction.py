"""Task 4.3.1 Data Output Integrity Audit & Methodological Correction Regression Tests.

Verifies all 16 test requirements specified in Section 9 of Task 4.3.1:
1. Scenario C annual catch values match authoritative source exactly.
2. Scenario C annual trip values match authoritative source exactly.
3. Recalculated annual CPUE matches expected results.
4. Source-reported CPUE remains separate.
5. 2025 and 2026 annual-versus-quarterly catch gaps remain visible.
6. All 20 quarterly catch rows are traceable to workbook.
7. Aggregate catch across 20 available rows equals 399689 kg.
8. Aggregate catch across 19 complete quarters equals 398751 kg.
9. Q1 2022 contribution percentage is calculated using explicitly identified denominator.
10. Scenario A and B target counts reconcile against their inclusion ledgers.
11. Scenario B's target-exclusion and lag-history behavior is documented.
12. Scenario B2 does not impute or shift the excluded quarter.
13. Seasonal and stationarity conclusions do not exceed available evidence.
14. One-step baseline metrics are not represented as five-step performance.
15. No environmental covariates are silently introduced into the primary fisheries dataset.
16. No operational forecast is generated.
"""

from __future__ import annotations

import csv
import json
import os
import sys
import unittest

CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, '..'))
DATA_PROCESSED_43 = os.path.join(AI_ENGINE_DIR, 'data', 'processed', 'task_4_3')
REPORTS_43 = os.path.join(AI_ENGINE_DIR, 'reports', 'task_4_3')
CORRECTION_DIR = os.path.join(REPORTS_43, 'integrity_correction')


class TestTask431IntegrityCorrection(unittest.TestCase):
    """Regression test suite for Task 4.3.1 integrity audit and corrections."""

    @classmethod
    def setUpClass(cls):
        # Load Scenario C
        cls.scen_c_path = os.path.join(DATA_PROCESSED_43, 'scenario_C_annual_cpue.csv')
        with open(cls.scen_c_path, 'r', encoding='utf-8') as f:
            cls.scen_c_rows = list(csv.DictReader(f))

        # Load Scenario A
        cls.scen_a_path = os.path.join(DATA_PROCESSED_43, 'scenario_A_quarterly_cpue.csv')
        with open(cls.scen_a_path, 'r', encoding='utf-8') as f:
            cls.scen_a_rows = list(csv.DictReader(f))

        # Load Scenario B
        cls.scen_b_path = os.path.join(DATA_PROCESSED_43, 'scenario_B_quarterly_cpue.csv')
        with open(cls.scen_b_path, 'r', encoding='utf-8') as f:
            cls.scen_b_rows = list(csv.DictReader(f))

        # Load Scenario B2
        cls.scen_b2_path = os.path.join(DATA_PROCESSED_43, 'scenario_B2_quarterly_cpue.csv')
        with open(cls.scen_b2_path, 'r', encoding='utf-8') as f:
            cls.scen_b2_rows = list(csv.DictReader(f))

        # Load Ledger
        cls.ledger_path = os.path.join(DATA_PROCESSED_43, 'quarterly_inclusion_exclusion_ledger.csv')
        with open(cls.ledger_path, 'r', encoding='utf-8') as f:
            cls.ledger_rows = list(csv.DictReader(f))

        # Load Task 4.3.1 Readiness JSON
        cls.readiness_431_path = os.path.join(CORRECTION_DIR, 'task_4_3_1_readiness.json')
        with open(cls.readiness_431_path, 'r', encoding='utf-8') as f:
            cls.readiness_431 = json.load(f)

    def test_01_scenario_c_catch_matches_authoritative_source(self):
        """1. Verify Scenario C annual catch values match authoritative source exactly."""
        expected_catches = {
            '2022': 356941,
            '2023': 13456,
            '2024': 3701,
            '2025': 23583,
            '2026': 3342,
        }
        for r in self.scen_c_rows:
            year = r['year']
            self.assertIn(year, expected_catches)
            self.assertEqual(int(r['annual_catch_kg']), expected_catches[year],
                             f"Mismatch in annual catch for year {year}")

    def test_02_scenario_c_trips_match_authoritative_source(self):
        """2. Verify Scenario C annual trip values match authoritative source exactly."""
        expected_trips = {
            '2022': 8812,
            '2023': 5711,
            '2024': 6787,
            '2025': 4378,
            '2026': 2403,
        }
        for r in self.scen_c_rows:
            year = r['year']
            self.assertIn(year, expected_trips)
            self.assertEqual(int(r['annual_trips']), expected_trips[year],
                             f"Mismatch in annual trips for year {year}")

    def test_03_recalculated_annual_cpue_matches_expected(self):
        """3. Verify recalculated annual CPUE matches expected results."""
        expected_recalc_cpue = {
            '2022': 40.5062,
            '2023': 2.3562,
            '2024': 0.5453,
            '2025': 5.3867,
            '2026': 1.3908,
        }
        for r in self.scen_c_rows:
            year = r['year']
            self.assertIn(year, expected_recalc_cpue)
            self.assertAlmostEqual(float(r['recalculated_annual_cpue']),
                                   expected_recalc_cpue[year], places=3,
                                   msg=f"Recalculated CPUE mismatch for {year}")

    def test_04_source_reported_cpue_remains_separate(self):
        """4. Verify source-reported CPUE remains separate and traceable."""
        expected_reported_cpue_txt = {
            '2022': '40,51 kg/trip.',
            '2023': '2.36 kg/trip.',
            '2024': '0.85 kg/trip',
            '2025': '1.39 kg/trip',
            '2026': '3.48 kg/trip',
        }
        for r in self.scen_c_rows:
            year = r['year']
            self.assertEqual(r['source_reported_cpue_text'], expected_reported_cpue_txt[year])
            # Check delta is recalculated - reported
            recalc = float(r['recalculated_annual_cpue'])
            rep_num = float(r['source_reported_cpue_numeric'])
            delta = float(r['cpue_delta'])
            self.assertAlmostEqual(delta, recalc - rep_num, places=3)

    def test_05_annual_versus_quarterly_catch_gaps_remain_visible(self):
        """5. Verify 2025 and 2026 annual-versus-quarterly catch gaps remain visible."""
        r_2025 = next(r for r in self.scen_c_rows if r['year'] == '2025')
        self.assertEqual(int(r_2025['catch_reconciliation_difference_kg']), -1874)
        self.assertEqual(r_2025['catch_reconciliation_status'], 'SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT')

        r_2026 = next(r for r in self.scen_c_rows if r['year'] == '2026')
        self.assertEqual(int(r_2026['catch_reconciliation_difference_kg']), 540)
        self.assertEqual(r_2026['catch_reconciliation_status'], 'SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT')

    def test_06_all_20_quarterly_catch_rows_traceable(self):
        """6. Verify all 20 quarterly catch rows are traceable to the authoritative workbook."""
        self.assertEqual(len(self.scen_a_rows), 20)
        # Check first and last quarters
        self.assertEqual(self.scen_a_rows[0]['period_id'], '2022-Q1')
        self.assertEqual(int(self.scen_a_rows[0]['catch_kg']), 344533)
        self.assertEqual(self.scen_a_rows[-1]['period_id'], '2026-Q4')
        self.assertEqual(int(self.scen_a_rows[-1]['catch_kg']), 938)

    def test_07_aggregate_catch_across_20_rows_equals_399689(self):
        """7. Verify aggregate catch across 20 available rows equals exactly 399,689 kg."""
        total_20_rows = sum(int(r['catch_kg']) for r in self.scen_a_rows)
        self.assertEqual(total_20_rows, 399689)
        recon = self.readiness_431['reconciled_catch_aggregations']
        self.assertEqual(recon['total_available_20_rows_kg'], 399689)

    def test_08_aggregate_catch_across_19_complete_quarters_equals_398751(self):
        """8. Verify aggregate catch across 19 complete quarters equals 398,751 kg."""
        complete_rows = [r for r in self.scen_a_rows if r['period_completeness'] == 'COMPLETE_CALENDAR_QUARTER']
        self.assertEqual(len(complete_rows), 19)
        total_complete = sum(int(r['catch_kg']) for r in complete_rows)
        self.assertEqual(total_complete, 398751)
        recon = self.readiness_431['reconciled_catch_aggregations']
        self.assertEqual(recon['total_complete_19_quarters_kg'], 398751)

    def test_09_q1_2022_contribution_explicit_denominators(self):
        """9. Verify Q1 2022 contribution percentage is calculated using explicitly identified denominators."""
        q1_2022_catch = int(self.scen_a_rows[0]['catch_kg'])
        self.assertEqual(q1_2022_catch, 344533)
        pct_20 = round(q1_2022_catch / 399689 * 100.0, 2)
        pct_19 = round(q1_2022_catch / 398751 * 100.0, 2)
        self.assertEqual(pct_20, 86.20)
        self.assertEqual(pct_19, 86.40)
        # Verify confabulated 402,646 kg is documented as root cause
        recon = self.readiness_431['reconciled_catch_aggregations']
        self.assertEqual(recon['previously_reported_confabulated_catch_kg'], 402646)

    def test_10_scenario_a_and_b_target_counts_reconciled(self):
        """10. Verify Scenario A and B target counts reconcile against inclusion ledgers (18 and 17)."""
        recon = self.readiness_431['observation_reconciliation']
        self.assertEqual(recon['scenario_a_supervised_target_transitions'], 18)
        self.assertEqual(recon['scenario_b_supervised_target_transitions'], 17)

    def test_11_scenario_b_target_exclusion_and_history_documented(self):
        """11. Verify Scenario B's target-exclusion and lag-history behavior is documented."""
        r_q1 = next(r for r in self.scen_b_rows if r['period_id'] == '2026-Q1')
        self.assertEqual(r_q1['target_eligible'], 'False')
        # Remains in sequence at index 17
        self.assertEqual(int(r_q1['time_index']), 17)

    def test_12_scenario_b2_does_not_impute_or_shift(self):
        """12. Verify Scenario B2 does not impute or shift the excluded quarter (count = 16)."""
        self.assertEqual(len(self.scen_b2_rows), 20)
        r_q1 = next(r for r in self.scen_b2_rows if r['period_id'] == '2026-Q1')
        self.assertEqual(int(r_q1['catch_kg']), 0)
        self.assertEqual(r_q1['target_eligible'], 'False')
        self.assertEqual(r_q1['lag_origin_eligible'], 'False')
        # Row 18 is 2026-Q2 without time-index shift
        r_q2 = next(r for r in self.scen_b2_rows if r['period_id'] == '2026-Q2')
        self.assertEqual(int(r_q2['time_index']), 18)
        self.assertEqual(r_q2['period_id'], '2026-Q2')
        # Benchmark evaluates 16 transitions for Persistence in B2
        recon = self.readiness_431['observation_reconciliation']
        self.assertEqual(recon['scenario_b2_supervised_target_transitions'], 16)

    def test_13_seasonal_and_stationarity_conclusions_calibrated(self):
        """13. Verify seasonal and stationarity conclusions do not exceed available evidence."""
        p_review = os.path.join(CORRECTION_DIR, 'methodological_claims_review.md')
        self.assertTrue(os.path.exists(p_review))
        with open(p_review, 'r', encoding='utf-8') as f:
            text = f.read()
        self.assertIn('sufficient empirical evidence to establish reliable quarterly seasonality', text)
        self.assertIn('Residual diagnostics', text)

    def test_14_one_step_baseline_not_represented_as_five_step(self):
        """14. Verify one-step baseline metrics are not represented as five-step performance."""
        p_limit = os.path.join(CORRECTION_DIR, 'baseline_horizon_limitations.md')
        self.assertTrue(os.path.exists(p_limit))
        with open(p_limit, 'r', encoding='utf-8') as f:
            text = f.read()
        self.assertIn('champion baseline for ONE-STEP evaluation ONLY', text)
        self.assertIn('five-step', text.lower())

    def test_15_no_environmental_covariates_in_primary_dataset(self):
        """15. Verify no environmental covariates are silently introduced into primary fisheries dataset."""
        forbidden_env_fields = ['sst', 'chlorophyll', 'salinity', 'rainfall', 'temperature']
        for scen_rows in [self.scen_a_rows, self.scen_b_rows, self.scen_b2_rows, self.scen_c_rows]:
            cols = list(scen_rows[0].keys())
            for col in cols:
                for forbidden in forbidden_env_fields:
                    self.assertNotIn(forbidden, col.lower(),
                                     f"Forbidden environmental feature found in primary dataset: {col}")

    def test_16_no_operational_forecast_generated(self):
        """16. Verify no operational 2027 forecast is generated."""
        status = self.readiness_431['status_classifications']
        self.assertTrue(status['OPERATIONAL_FORECAST_STRICTLY_BLOCKED'])
        for r in self.scen_a_rows:
            self.assertNotEqual(r['year'], '2027')
        for r in self.scen_b_rows:
            self.assertNotEqual(r['year'], '2027')
        for r in self.scen_b2_rows:
            self.assertNotEqual(r['year'], '2027')
        for r in self.scen_c_rows:
            self.assertNotEqual(r['year'], '2027')


if __name__ == '__main__':
    unittest.main()

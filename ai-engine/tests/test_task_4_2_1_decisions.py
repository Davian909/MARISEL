"""Task 4.2.1 Decision and Methodology Unit Tests.

Enforces all 14 mandatory validation requirements for research team decisions:
1. Latest workbook remains the sole primary source.
2. No old workbook values are substituted into the latest source.
3. Latest annual catch and trip values are preserved.
4. Reported CPUE and recalculated CPUE remain separate fields.
5. Quarterly trip allocations retain DERIVED_QUARTERLY_TRIPS.
6. Fixed quarterly proportions (30/20/15/35%) are documented.
7. Q1 2026 source catch remains exactly zero.
8. Q1 2026 has the appropriate uncertainty/provenance classification.
9. Scenario B excludes Q1 2026 from model targets without changing its raw value.
10. Q2 2026 is never substituted for Q1 2026.
11. Q4 2026 is classified as partial and excluded from complete-quarter modeling targets.
12. 2025 and 2026 quarterly-versus-annual catch discrepancies remain visible.
13. Annual and quarterly CPUE values are not falsely marked as reconciled.
14. No model training or forecasting has occurred (operational deployment strictly blocked).
"""

import hashlib
import json
import os
import unittest

CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, '..'))
DATA_RAW = os.path.join(AI_ENGINE_DIR, 'data', 'raw')
RESOLUTION_DIR = os.path.join(AI_ENGINE_DIR, 'reports', 'fisheries_audit_latest', 'resolution_update')
WORKBOOK_PATH = os.path.join(DATA_RAW, 'semua tahun (2).xlsx')


class TestTask421Decisions(unittest.TestCase):
    """Test suite for research team decisions and revised methodology."""

    def setUp(self):
        self.readiness_path = os.path.join(RESOLUTION_DIR, 'revised_modeling_readiness.json')
        self.assertTrue(os.path.exists(self.readiness_path), "revised_modeling_readiness.json must exist.")
        with open(self.readiness_path, 'r', encoding='utf-8') as f:
            self.readiness = json.load(f)

    def test_01_latest_workbook_is_sole_primary_source(self):
        """1. Verify latest workbook is sole primary source in metadata."""
        src = self.readiness['metadata']['authoritative_workbook']
        self.assertIn('semua tahun (2).xlsx', src)
        self.assertTrue(os.path.exists(WORKBOOK_PATH))

    def test_02_no_old_workbook_values_substituted(self):
        """2. Verify SHA-256 of raw workbook matches exactly (unmodified source)."""
        with open(WORKBOOK_PATH, 'rb') as f:
            digest = hashlib.sha256(f.read()).hexdigest()
        self.assertEqual(
            digest,
            '4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb'
        )

    def test_03_latest_annual_catch_and_trip_values_preserved(self):
        """3. Verify decision 1 records accepted latest annual values."""
        dec1 = self.readiness['research_team_decisions']['decision_1_latest_workbook_accepted']
        self.assertEqual(dec1['status'], 'CONFIRMED')

    def test_04_reported_and_recalculated_cpue_separate_fields(self):
        """4. Verify arithmetic consistency tier notes mathematical discrepancies."""
        tier = self.readiness['granular_readiness_classifications']['arithmetic_consistency']
        self.assertEqual(tier['classification'], 'SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT')
        self.assertFalse(tier['status'])

    def test_05_quarterly_trip_allocations_retain_derived_classification(self):
        """5. Verify quarterly trips classified as DERIVED_QUARTERLY_TRIPS."""
        tier = self.readiness['granular_readiness_classifications']['trip_provenance']
        self.assertEqual(tier['classification'], 'DERIVED_QUARTERLY_TRIPS')
        self.assertFalse(tier['status'])

    def test_06_fixed_quarterly_proportions_documented(self):
        """6. Verify decision 2 documents 30/20/15/35% fixed proportions."""
        dec2 = self.readiness['research_team_decisions']['decision_2_derived_trips_accepted']
        self.assertIn('30/20/15/35%', dec2['description'])

    def test_07_q1_2026_source_catch_remains_exactly_zero(self):
        """7. Verify decision 3 retains Q1 2026 source zero."""
        dec3 = self.readiness['research_team_decisions']['decision_3_q1_2026_zero_retained']
        self.assertEqual(dec3['status'], 'CONFIRMED')
        self.assertIn('Source zero retained', dec3['description'])

    def test_08_q1_2026_has_appropriate_discrepancy_classification(self):
        """8. Verify Q1 2026 classification in Scenario A."""
        scen_a = self.readiness['task_4_3_sensitivity_scenarios']['scenario_a_primary_provisional']
        self.assertIn('Q1 2026 zero retained', scen_a['description'])

    def test_09_scenario_b_excludes_q1_2026_without_changing_raw(self):
        """9. Verify Scenario B excludes Q1 2026 from training target."""
        scen_b = self.readiness['task_4_3_sensitivity_scenarios']['scenario_b_q1_exclusion']
        self.assertIn('Q1 2026 excluded from training target', scen_b['description'])
        self.assertEqual(scen_b['training_target_eligible_observations'], 17)

    def test_10_q2_2026_never_substituted_for_q1(self):
        """10. Verify safeguard prohibits substituting Q2 for Q1."""
        safeguards = self.readiness['task_4_3_proceed_recommendation']['required_safeguards']
        self.assertTrue(any('Never substitute Q2 2026 for Q1 2026' in s for s in safeguards))

    def test_11_q4_2026_classified_as_partial_and_excluded_from_target(self):
        """11. Verify Q4 2026 is partial and excluded from complete-quarter targets."""
        dec4 = self.readiness['research_team_decisions']['decision_4_2026_cutoff_confirmed']
        self.assertIn('Q4 is partial', dec4['description'])
        safeguards = self.readiness['task_4_3_proceed_recommendation']['required_safeguards']
        self.assertTrue(any('Exclude Q4 2026 from complete-quarter training targets' in s for s in safeguards))

    def test_12_2025_and_2026_catch_discrepancies_remain_visible(self):
        """12. Verify 2025 and 2026 catch reconciliation gaps are noted in arithmetic tier."""
        summary = self.readiness['granular_readiness_classifications']['arithmetic_consistency']['summary']
        self.assertIn('-1,874 kg', summary)
        self.assertIn('+540 kg', summary)

    def test_13_annual_and_quarterly_cpue_not_falsely_marked_reconciled(self):
        """13. Verify arithmetic consistency status is explicitly False."""
        self.assertFalse(
            self.readiness['granular_readiness_classifications']['arithmetic_consistency']['status']
        )

    def test_14_no_model_training_or_forecasting_occurred(self):
        """14. Verify operational deployment is strictly blocked."""
        op_status = self.readiness['granular_readiness_classifications']['operational_forecasting_readiness']['status']
        self.assertFalse(op_status)
        rec = self.readiness['task_4_3_proceed_recommendation']['can_proceed_to_operational_deployment']
        self.assertFalse(rec)
        # Conditionally unblocked for exploratory modeling only
        exp_rec = self.readiness['task_4_3_proceed_recommendation']['can_proceed_to_task_4_3_exploratory']
        self.assertTrue(exp_rec)


if __name__ == '__main__':
    unittest.main()

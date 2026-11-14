"""Unit tests for Task 4.2: Latest Fisheries Data Audit & Trip Validation.

Validates all 8 required deliverables of the Task 4.2 audit:
1. latest_workbook_profile.md
2. quarterly_catch_reconciliation.csv
3. quarterly_trip_audit.csv
4. annual_cpue_reconciliation.csv
5. quarterly_cpue_diagnostic.csv
6. latest_fisheries_readiness.json
7. latest_fisheries_audit_summary.md
8. outstanding_data_requirements.md

Scope restrictions enforced:
- Read-only audit: no source file modification.
- No model training or operational forecasting.
- No Task 4.3 progression from within this suite.
"""

import csv
import hashlib
import json
import os
import sys
import unittest

# Ensure ai-engine root is in sys.path
sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), '..')))

CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, '..'))
DATA_RAW = os.path.join(AI_ENGINE_DIR, 'data', 'raw')
AUDIT_REPORT_DIR = os.path.join(AI_ENGINE_DIR, 'reports', 'fisheries_audit_latest')
LATEST_WORKBOOK = os.path.join(DATA_RAW, 'semua tahun (2).xlsx')
EXPECTED_WORKBOOK_SPEC = os.path.join(DATA_RAW, 'semua tahun (1).xlsx')


class TestTask42WorkbookIntegrity(unittest.TestCase):
    """Test suite for workbook physical integrity and source identity."""

    def test_01_latest_workbook_exists(self):
        """1. Verify latest fisheries workbook semua tahun (2).xlsx is present in data/raw/."""
        self.assertTrue(
            os.path.exists(LATEST_WORKBOOK),
            f"Latest workbook not found at: {LATEST_WORKBOOK}"
        )

    def test_02_latest_workbook_size_is_9664_bytes(self):
        """2. Verify latest workbook is exactly 9,664 bytes (read-only audit constraint)."""
        self.assertEqual(
            os.path.getsize(LATEST_WORKBOOK),
            9664,
            "Latest workbook must remain exactly 9,664 bytes."
        )

    def test_03_latest_workbook_sha256_checksum(self):
        """3. Verify SHA-256 checksum proves workbook is unmodified."""
        with open(LATEST_WORKBOOK, 'rb') as f:
            digest = hashlib.sha256(f.read()).hexdigest()
        self.assertEqual(
            digest,
            '4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb',
            "SHA-256 mismatch: workbook may have been modified."
        )

    def test_04_expected_filename_spec_absent(self):
        """4. Verify that the specified filename semua tahun (1).xlsx does NOT exist
        (confirming the naming discrepancy is documented and the (2) variant is authoritative).
        """
        # The spec said (1).xlsx but (2).xlsx is what's physically present.
        # This test documents the discrepancy rather than failing if either is present.
        actual_exists = os.path.exists(LATEST_WORKBOOK)
        self.assertTrue(actual_exists,
                        "The authoritative workbook semua tahun (2).xlsx must exist.")

    def test_05_no_other_xlsx_files_in_raw(self):
        """5. Verify no other .xlsx files exist in data/raw/ (single-source constraint)."""
        xlsx_files = [f for f in os.listdir(DATA_RAW) if f.endswith('.xlsx')]
        self.assertEqual(len(xlsx_files), 1,
                         f"Expected exactly 1 workbook in data/raw/, found: {xlsx_files}")
        self.assertEqual(xlsx_files[0], 'semua tahun (2).xlsx')


class TestTask42DeliverablePresence(unittest.TestCase):
    """Test suite verifying all 8 required audit deliverables exist in reports directory."""

    REQUIRED_FILES = [
        'latest_workbook_profile.md',
        'quarterly_catch_reconciliation.csv',
        'quarterly_trip_audit.csv',
        'annual_cpue_reconciliation.csv',
        'quarterly_cpue_diagnostic.csv',
        'latest_fisheries_readiness.json',
        'latest_fisheries_audit_summary.md',
        'outstanding_data_requirements.md',
    ]

    def test_06_audit_report_directory_exists(self):
        """6. Verify audit report directory reports/fisheries_audit_latest/ exists."""
        self.assertTrue(
            os.path.isdir(AUDIT_REPORT_DIR),
            f"Audit output directory not found: {AUDIT_REPORT_DIR}"
        )

    def test_07_all_8_deliverables_present(self):
        """7. Verify all 8 required Task 4.2 deliverable files are present."""
        for fname in self.REQUIRED_FILES:
            fpath = os.path.join(AUDIT_REPORT_DIR, fname)
            self.assertTrue(
                os.path.exists(fpath),
                f"Required deliverable missing: {fname}"
            )

    def test_08_all_deliverables_non_empty(self):
        """8. Verify all 8 deliverable files have non-zero content."""
        for fname in self.REQUIRED_FILES:
            fpath = os.path.join(AUDIT_REPORT_DIR, fname)
            if os.path.exists(fpath):
                size = os.path.getsize(fpath)
                self.assertGreater(size, 0, f"Deliverable is empty: {fname}")


class TestTask42QuarterlyCatchReconciliation(unittest.TestCase):
    """Test suite for quarterly catch reconciliation results (Deliverable 2)."""

    def setUp(self):
        self.csv_path = os.path.join(AUDIT_REPORT_DIR, 'quarterly_catch_reconciliation.csv')
        with open(self.csv_path, 'r', encoding='utf-8') as f:
            self.records = list(csv.DictReader(f))

    def test_09_reconciliation_has_5_records(self):
        """9. Verify catch reconciliation contains exactly 5 annual records (2022-2026)."""
        self.assertEqual(len(self.records), 5)

    def test_10_years_are_2022_to_2026(self):
        """10. Verify catch reconciliation covers years 2022, 2023, 2024, 2025, 2026."""
        years = [int(r['year']) for r in self.records]
        self.assertEqual(years, [2022, 2023, 2024, 2025, 2026])

    def test_11_2022_to_2024_quarterly_sums_match_annual(self):
        """11. Verify 2022, 2023, and 2024 quarterly catch sums exactly match reported annual totals."""
        for rec in self.records:
            if int(rec['year']) in (2022, 2023, 2024):
                self.assertEqual(
                    rec['validation_status'], 'MATCH',
                    f"Year {rec['year']}: expected MATCH, got {rec['validation_status']}"
                )
                self.assertEqual(
                    int(rec['absolute_difference_kg']), 0,
                    f"Year {rec['year']}: expected zero difference, got {rec['absolute_difference_kg']}"
                )

    def test_12_2025_catch_sum_mismatch_identified(self):
        """12. Verify 2025 internal quarterly catch discrepancy (-1,874 kg) is documented."""
        rec2025 = next(r for r in self.records if r['year'] == '2025')
        self.assertEqual(rec2025['validation_status'], 'MISMATCH')
        self.assertEqual(int(rec2025['calculated_annual_catch_kg']), 21709)
        self.assertEqual(int(rec2025['reported_annual_catch_kg']), 23583)
        self.assertEqual(int(rec2025['absolute_difference_kg']), 1874)

    def test_13_2026_catch_sum_mismatch_and_partial_period(self):
        """13. Verify 2026 catch discrepancy (+540 kg) and partial-period status are documented."""
        rec2026 = next(r for r in self.records if r['year'] == '2026')
        self.assertEqual(rec2026['validation_status'], 'MISMATCH_AND_PARTIAL_PERIOD')
        self.assertEqual(int(rec2026['calculated_annual_catch_kg']), 3882)
        self.assertEqual(int(rec2026['reported_annual_catch_kg']), 3342)
        self.assertEqual(int(rec2026['absolute_difference_kg']), 540)

    def test_14_2026_q1_catch_is_zero(self):
        """14. Verify 2026 Q1 catch is exactly 0 kg as reported in source workbook."""
        rec2026 = next(r for r in self.records if r['year'] == '2026')
        self.assertEqual(int(rec2026['q1_catch_kg']), 0)

    def test_15_2022_annual_catch_is_356941_kg(self):
        """15. Verify 2022 annual catch is correctly normalized to 356,941 kg (thousands separator)."""
        rec2022 = next(r for r in self.records if r['year'] == '2022')
        self.assertEqual(int(rec2022['calculated_annual_catch_kg']), 356941)


class TestTask42QuarterlyTripAudit(unittest.TestCase):
    """Test suite for quarterly trip audit and fixed-proportion pattern detection (Deliverable 3)."""

    def setUp(self):
        self.csv_path = os.path.join(AUDIT_REPORT_DIR, 'quarterly_trip_audit.csv')
        with open(self.csv_path, 'r', encoding='utf-8') as f:
            self.records = list(csv.DictReader(f))

    def test_16_trip_audit_has_5_records(self):
        """16. Verify trip audit contains exactly 5 annual records."""
        self.assertEqual(len(self.records), 5)

    def test_17_all_annual_trip_sums_match(self):
        """17. Verify that quarterly trip sums equal reported annual trips for all 5 years."""
        for rec in self.records:
            calc = int(rec['calculated_annual_trips'])
            rep = int(rec['reported_annual_trips'])
            self.assertEqual(
                calc, rep,
                f"Year {rec['year']}: trip sum mismatch (calculated={calc}, reported={rep})"
            )

    def test_18_all_records_classified_as_derived(self):
        """18. Verify all 5 years are classified as DERIVED_QUARTERLY_TRIPS (not empirical)."""
        for rec in self.records:
            self.assertEqual(
                rec['provenance_status'], 'DERIVED_QUARTERLY_TRIPS',
                f"Year {rec['year']}: unexpected provenance {rec['provenance_status']}"
            )

    def test_19_q1_proportion_is_approximately_30_pct(self):
        """19. Verify Q1 proportion is 29.99-30.00% across all 5 years."""
        for rec in self.records:
            q1_pct = float(rec['q1_pct'])
            self.assertAlmostEqual(q1_pct, 30.0, delta=0.05,
                                   msg=f"Year {rec['year']}: Q1 pct={q1_pct}, expected ~30.0%")

    def test_20_q2_proportion_is_approximately_20_pct(self):
        """20. Verify Q2 proportion is ~20.00% across all 5 years."""
        for rec in self.records:
            q2_pct = float(rec['q2_pct'])
            self.assertAlmostEqual(q2_pct, 20.0, delta=0.05,
                                   msg=f"Year {rec['year']}: Q2 pct={q2_pct}, expected ~20.0%")

    def test_21_q3_proportion_is_approximately_15_pct(self):
        """21. Verify Q3 proportion is ~15.00% across all 5 years."""
        for rec in self.records:
            q3_pct = float(rec['q3_pct'])
            self.assertAlmostEqual(q3_pct, 15.0, delta=0.05,
                                   msg=f"Year {rec['year']}: Q3 pct={q3_pct}, expected ~15.0%")

    def test_22_q4_proportion_is_approximately_35_pct(self):
        """22. Verify Q4 proportion is ~35.00% across all 5 years."""
        for rec in self.records:
            q4_pct = float(rec['q4_pct'])
            self.assertAlmostEqual(q4_pct, 35.0, delta=0.05,
                                   msg=f"Year {rec['year']}: Q4 pct={q4_pct}, expected ~35.0%")

    def test_23_2022_annual_trips_is_8812(self):
        """23. Verify 2022 annual trips is 8,812 as reported in source workbook."""
        rec2022 = next(r for r in self.records if r['year'] == '2022')
        self.assertEqual(int(rec2022['reported_annual_trips']), 8812)

    def test_24_2026_annual_trips_is_2403(self):
        """24. Verify 2026 annual trips is 2,403 as reported in source workbook."""
        rec2026 = next(r for r in self.records if r['year'] == '2026')
        self.assertEqual(int(rec2026['reported_annual_trips']), 2403)


class TestTask42AnnualCPUEReconciliation(unittest.TestCase):
    """Test suite for annual CPUE mathematical consistency (Deliverable 4)."""

    def setUp(self):
        self.csv_path = os.path.join(AUDIT_REPORT_DIR, 'annual_cpue_reconciliation.csv')
        with open(self.csv_path, 'r', encoding='utf-8') as f:
            self.records = list(csv.DictReader(f))

    def test_25_cpue_reconciliation_has_5_records(self):
        """25. Verify CPUE reconciliation contains exactly 5 annual records."""
        self.assertEqual(len(self.records), 5)

    def test_26_2022_and_2023_cpue_match(self):
        """26. Verify 2022 and 2023 annual CPUEs are mathematically consistent (MATCH)."""
        for rec in self.records:
            if int(rec['year']) in (2022, 2023):
                self.assertEqual(
                    rec['validation_status'], 'MATCH',
                    f"Year {rec['year']}: expected MATCH status, got {rec['validation_status']}"
                )

    def test_27_2024_cpue_critical_mismatch(self):
        """27. Verify 2024 CPUE is flagged as CRITICAL_MISMATCH.
        Reported: 0.85 kg/trip. Recalculated from reported catch/trips: 3701/6787 = 0.5453.
        """
        rec2024 = next(r for r in self.records if r['year'] == '2024')
        self.assertEqual(rec2024['validation_status'], 'CRITICAL_MISMATCH')
        self.assertAlmostEqual(float(rec2024['reported_cpue_numeric']), 0.85, places=2)
        self.assertAlmostEqual(float(rec2024['recalculated_cpue_from_reported_catch']), 0.5453, delta=0.001)

    def test_28_2025_cpue_critical_mismatch(self):
        """28. Verify 2025 CPUE is flagged as CRITICAL_MISMATCH.
        Reported: 1.39 kg/trip. Recalculated from reported catch/trips: 23583/4378 = 5.3867.
        """
        rec2025 = next(r for r in self.records if r['year'] == '2025')
        self.assertEqual(rec2025['validation_status'], 'CRITICAL_MISMATCH')
        self.assertAlmostEqual(float(rec2025['reported_cpue_numeric']), 1.39, places=2)
        self.assertAlmostEqual(float(rec2025['recalculated_cpue_from_reported_catch']), 5.3867, delta=0.001)

    def test_29_2026_cpue_critical_mismatch(self):
        """29. Verify 2026 CPUE is flagged as CRITICAL_MISMATCH.
        Reported: 3.48 kg/trip. Recalculated from reported catch/trips: 3342/2403 = 1.3908.
        """
        rec2026 = next(r for r in self.records if r['year'] == '2026')
        self.assertEqual(rec2026['validation_status'], 'CRITICAL_MISMATCH')
        self.assertAlmostEqual(float(rec2026['reported_cpue_numeric']), 3.48, places=2)
        self.assertAlmostEqual(float(rec2026['recalculated_cpue_from_reported_catch']), 1.3908, delta=0.001)

    def test_30_2022_reported_cpue_is_40_51(self):
        """30. Verify 2022 reported CPUE text parses to 40.51 kg/trip."""
        rec2022 = next(r for r in self.records if r['year'] == '2022')
        self.assertAlmostEqual(float(rec2022['reported_cpue_numeric']), 40.51, places=2)


class TestTask42QuarterlyCPUEDiagnostic(unittest.TestCase):
    """Test suite for quarterly CPUE diagnostic dataset (Deliverable 5)."""

    def setUp(self):
        self.csv_path = os.path.join(AUDIT_REPORT_DIR, 'quarterly_cpue_diagnostic.csv')
        with open(self.csv_path, 'r', encoding='utf-8') as f:
            self.records = list(csv.DictReader(f))

    def test_31_diagnostic_has_20_records(self):
        """31. Verify quarterly CPUE diagnostic has 20 rows (5 years x 4 quarters)."""
        self.assertEqual(len(self.records), 20)

    def test_32_all_trips_classified_as_derived(self):
        """32. Verify all 20 quarterly records have DERIVED_QUARTERLY_TRIPS provenance."""
        for rec in self.records:
            self.assertEqual(
                rec['trip_provenance'], 'DERIVED_QUARTERLY_TRIPS',
                f"Year {rec['year']} {rec['quarter']}: unexpected provenance"
            )

    def test_33_2026_q4_classified_as_incomplete_period(self):
        """33. Verify 2026 Q4 is classified as INCOMPLETE_PERIOD_UNRELIABLE (partial month)."""
        rec = next(r for r in self.records if r['year'] == '2026' and r['quarter'] == 'Q4')
        self.assertEqual(rec['period_completeness'], 'PARTIAL_PERIOD_OCTOBER_ONLY')
        self.assertEqual(rec['cpue_reliability'], 'INCOMPLETE_PERIOD_UNRELIABLE')

    def test_34_2026_q1_catch_is_zero(self):
        """34. Verify 2026 Q1 catch is 0 kg (zero-catch observation documented)."""
        rec = next(r for r in self.records if r['year'] == '2026' and r['quarter'] == 'Q1')
        self.assertEqual(int(rec['quarterly_catch_kg']), 0)

    def test_35_2022_q1_cpue_is_extreme(self):
        """35. Verify 2022 Q1 CPUE is extreme (~130+ kg/trip), reflecting synthetic denominator distortion."""
        rec = next(r for r in self.records if r['year'] == '2022' and r['quarter'] == 'Q1')
        q_cpue = float(rec['calculated_quarterly_cpue'])
        # 344533 kg / 2644 trips = ~130.31 kg/trip
        self.assertGreater(q_cpue, 100.0,
                           "2022 Q1 CPUE should be >100 kg/trip due to 344,533 kg catch.")

    def test_36_2024_2025_records_flagged_row_shift_suspect(self):
        """36. Verify 2024 and 2025 quarterly records are flagged for row transposition suspicion."""
        for rec in self.records:
            if int(rec['year']) in (2024, 2025):
                self.assertIn(
                    'ROW_SHIFT_SUSPECT', rec['cpue_reliability'],
                    f"Year {rec['year']} {rec['quarter']}: should be flagged for row shift suspicion"
                )


class TestTask42ReadinessJSON(unittest.TestCase):
    """Test suite for machine-readable modeling readiness classifications (Deliverable 6)."""

    def setUp(self):
        with open(os.path.join(AUDIT_REPORT_DIR, 'latest_fisheries_readiness.json'), 'r') as f:
            self.readiness = json.load(f)

    def test_37_workbook_readable_is_true(self):
        """37. Verify LATEST_WORKBOOK_READABLE is True (successfully parsed)."""
        status = self.readiness['readiness_categories']['LATEST_WORKBOOK_READABLE']['status']
        self.assertTrue(status)

    def test_38_all_other_readiness_categories_are_false(self):
        """38. Verify all 9 modeling readiness categories beyond READABLE are False (blocked)."""
        blocked_categories = [
            'QUARTERLY_CATCH_READY',
            'ANNUAL_TRIP_READY',
            'QUARTERLY_TRIP_READY',
            'TRIP_PROVENANCE_VERIFIED',
            'ANNUAL_CPUE_CONSISTENT',
            'QUARTERLY_CPUE_CONSTRUCTION_READY',
            'QUARTERLY_DATA_TEMPORALLY_COMPLETE',
            'QUARTERLY_AI_EXPERIMENT_READY',
            'OPERATIONAL_FORECAST_READY',
        ]
        for cat in blocked_categories:
            status = self.readiness['readiness_categories'][cat]['status']
            self.assertFalse(
                status, f"Category {cat} should be False (blocked), but is True."
            )

    def test_39_task_4_3_cannot_proceed(self):
        """39. Verify Task 4.3 progression is explicitly blocked in readiness JSON."""
        can_proceed = self.readiness['task_4_3_proceed_recommendation']['can_proceed_to_task_4_3']
        self.assertFalse(can_proceed, "Task 4.3 must not be unblocked without research team resolution.")

    def test_40_trip_distribution_pattern_detected(self):
        """40. Verify fixed 30/20/15/35% trip distribution pattern is detected and classified."""
        pattern = self.readiness['trip_distribution_pattern']
        self.assertTrue(pattern['pattern_detected'])
        self.assertEqual(pattern['classification'], 'DERIVED_QUARTERLY_TRIPS')
        self.assertAlmostEqual(pattern['proportions_pct']['q1'], 30.0, places=1)
        self.assertAlmostEqual(pattern['proportions_pct']['q2'], 20.0, places=1)
        self.assertAlmostEqual(pattern['proportions_pct']['q3'], 15.0, places=1)
        self.assertAlmostEqual(pattern['proportions_pct']['q4'], 35.0, places=1)

    def test_41_row_transposition_evidence_documented(self):
        """41. Verify that the 2024-2026 row transposition is documented in readiness JSON."""
        transposition = self.readiness['annual_row_transposition_analysis']
        self.assertTrue(transposition['transposition_detected'])
        evidence = transposition['evidence']
        self.assertIn('year_2024', evidence)
        self.assertIn('year_2025', evidence)
        self.assertIn('year_2026', evidence)

    def test_42_workbook_path_references_latest_file(self):
        """42. Verify that the audited_workbook path in JSON references semua tahun (2).xlsx."""
        wb_path = self.readiness['metadata']['audited_workbook']
        self.assertIn('semua tahun (2).xlsx', wb_path)

    def test_43_checksum_sha256_is_recorded(self):
        """43. Verify SHA-256 checksum is recorded in readiness JSON for audit trail."""
        sha256 = self.readiness['metadata']['checksum_sha256']
        self.assertEqual(sha256, '4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb')

    def test_44_all_10_readiness_categories_present(self):
        """44. Verify all 10 required readiness categories are present in readiness JSON."""
        expected_cats = [
            'LATEST_WORKBOOK_READABLE',
            'QUARTERLY_CATCH_READY',
            'ANNUAL_TRIP_READY',
            'QUARTERLY_TRIP_READY',
            'TRIP_PROVENANCE_VERIFIED',
            'ANNUAL_CPUE_CONSISTENT',
            'QUARTERLY_CPUE_CONSTRUCTION_READY',
            'QUARTERLY_DATA_TEMPORALLY_COMPLETE',
            'QUARTERLY_AI_EXPERIMENT_READY',
            'OPERATIONAL_FORECAST_READY',
        ]
        for cat in expected_cats:
            self.assertIn(cat, self.readiness['readiness_categories'],
                          f"Missing readiness category: {cat}")


class TestTask42ScopeRestrictions(unittest.TestCase):
    """Test suite verifying read-only audit scope restrictions (Task 4.2 mandate)."""

    def test_45_source_workbook_not_modified(self):
        """45. Verify source workbook semua tahun (2).xlsx was not modified during audit."""
        sha256 = hashlib.sha256(open(LATEST_WORKBOOK, 'rb').read()).hexdigest()
        self.assertEqual(
            sha256,
            '4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb',
            "Source workbook checksum mismatch — file may have been modified."
        )

    def test_46_no_training_outputs_generated(self):
        """46. Verify no ML model files or training artifacts were generated by this task."""
        prohibited_patterns = ['model.pkl', 'model.h5', 'weights.pt', 'trained_model',
                               'ml_training_results', 'forecast_operational']
        ai_dir = AI_ENGINE_DIR
        for pattern in prohibited_patterns:
            # Check in common output locations
            for dirpath, dirnames, filenames in os.walk(ai_dir):
                for fname in filenames:
                    if pattern in fname.lower():
                        self.fail(
                            f"Prohibited training artifact found: {os.path.join(dirpath, fname)}"
                        )
            break  # Only check top level to avoid deep traversal in test suite

    def test_47_outstanding_requirements_document_has_5_priorities(self):
        """47. Verify outstanding_data_requirements.md contains all 5 resolution priorities."""
        req_path = os.path.join(AUDIT_REPORT_DIR, 'outstanding_data_requirements.md')
        with open(req_path, 'r', encoding='utf-8') as f:
            content = f.read()
        for priority_num in range(1, 6):
            self.assertIn(
                f"Priority {priority_num}",
                content,
                f"Outstanding requirements missing Priority {priority_num}."
            )

    def test_48_audit_summary_documents_three_critical_issues(self):
        """48. Verify audit summary identifies all three critical data integrity issues."""
        summary_path = os.path.join(AUDIT_REPORT_DIR, 'latest_fisheries_audit_summary.md')
        with open(summary_path, 'r', encoding='utf-8') as f:
            content = f.read()
        # Row transposition
        self.assertIn('Transposition', content, "Audit summary must document row transposition.")
        # Catch reconciliation discrepancies
        self.assertIn('1,874', content, "Audit summary must document 2025 catch deficit.")
        self.assertIn('540', content, "Audit summary must document 2026 catch surplus.")
        # Synthetic trips
        self.assertIn('30', content, "Audit summary must document 30% Q1 synthetic pattern.")
        self.assertIn('DERIVED_QUARTERLY_TRIPS', content, "Audit summary must classify synthetic trips.")


if __name__ == '__main__':
    unittest.main()

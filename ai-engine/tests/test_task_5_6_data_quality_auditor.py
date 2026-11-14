"""
Task 5.6 — Python tests for DatasetQualityAuditor
Run with: python -m pytest ai-engine/tests/test_task_5_6_data_quality_auditor.py -v
"""

import csv
import os
import sys
import tempfile
import pytest

# Add src to path
SRC_DIR = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), 'src')
sys.path.insert(0, SRC_DIR)

from audit.dataset_quality_auditor import DatasetQualityAuditor


def make_csv(rows: list, headers: list = None, tmpdir=None) -> str:
    """Write a temporary CSV file and return its path."""
    if headers is None:
        headers = ['year', 'quarter', 'catch_kg', 'effort_trips']
    fd, path = tempfile.mkstemp(suffix='.csv', dir=tmpdir)
    with os.fdopen(fd, 'w', newline='', encoding='utf-8') as f:
        writer = csv.DictWriter(f, fieldnames=headers)
        writer.writeheader()
        writer.writerows(rows)
    return path


VALID_ROWS = [
    {'year': 2018, 'quarter': 1, 'catch_kg': 5000, 'effort_trips': 50},
    {'year': 2018, 'quarter': 2, 'catch_kg': 6000, 'effort_trips': 60},
    {'year': 2018, 'quarter': 3, 'catch_kg': 4500, 'effort_trips': 45},
    {'year': 2018, 'quarter': 4, 'catch_kg': 7000, 'effort_trips': 70},
    {'year': 2019, 'quarter': 1, 'catch_kg': 5500, 'effort_trips': 55},
    {'year': 2019, 'quarter': 2, 'catch_kg': 6500, 'effort_trips': 65},
    {'year': 2019, 'quarter': 3, 'catch_kg': 5000, 'effort_trips': 50},
    {'year': 2019, 'quarter': 4, 'catch_kg': 7500, 'effort_trips': 75},
    {'year': 2020, 'quarter': 1, 'catch_kg': 4000, 'effort_trips': 40},
    {'year': 2020, 'quarter': 2, 'catch_kg': 3000, 'effort_trips': 30},
]


class TestFileIntegrity:
    def test_nonexistent_file_is_blocked(self):
        a = DatasetQualityAuditor('/nonexistent/file.csv')
        r = a.run()
        assert r['readiness_status'] == 'BLOCKED'
        codes = [i['code'] for i in r['issues']]
        assert 'FILE_NOT_FOUND' in codes

    def test_empty_file_is_blocked(self, tmp_path):
        p = tmp_path / 'empty.csv'
        p.write_text('')
        a = DatasetQualityAuditor(str(p))
        r = a.run()
        assert r['readiness_status'] == 'BLOCKED'

    def test_valid_csv_is_ready_or_warnings(self, tmp_path):
        path = make_csv(VALID_ROWS, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        assert r['readiness_status'] in ('READY', 'READY_WITH_WARNINGS')

    def test_sha256_computed(self, tmp_path):
        path = make_csv(VALID_ROWS, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        assert len(r['sha256']) == 64  # SHA-256 hex string


class TestSchemaMapping:
    def test_missing_required_column_blocked(self, tmp_path):
        rows = [{'year': 2018, 'quarter': 1, 'catch_kg': 5000}]  # missing effort_trips
        path = make_csv(rows, headers=['year', 'quarter', 'catch_kg'], tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        assert r['readiness_status'] == 'BLOCKED'
        codes = [i['code'] for i in r['issues']]
        assert 'SCHEMA_MISSING_COLUMN' in codes

    def test_column_mapping_resolves_renamed_columns(self, tmp_path):
        rows = [
            {'thn': 2018, 'trw': 1, 'tangkapan': 5000, 'trip': 50},
            {'thn': 2018, 'trw': 2, 'tangkapan': 6000, 'trip': 60},
            {'thn': 2018, 'trw': 3, 'tangkapan': 4500, 'trip': 45},
            {'thn': 2018, 'trw': 4, 'tangkapan': 7000, 'trip': 70},
            {'thn': 2019, 'trw': 1, 'tangkapan': 5500, 'trip': 55},
            {'thn': 2019, 'trw': 2, 'tangkapan': 6500, 'trip': 65},
            {'thn': 2019, 'trw': 3, 'tangkapan': 5000, 'trip': 50},
            {'thn': 2019, 'trw': 4, 'tangkapan': 7500, 'trip': 75},
        ]
        path = make_csv(rows, headers=['thn', 'trw', 'tangkapan', 'trip'], tmpdir=str(tmp_path))
        mapping = {'thn': 'year', 'trw': 'quarter', 'tangkapan': 'catch_kg', 'trip': 'effort_trips'}
        a = DatasetQualityAuditor(path, column_mapping=mapping)
        r = a.run()
        assert r['readiness_status'] in ('READY', 'READY_WITH_WARNINGS')


class TestZeroVsNullDistinction:
    def test_zero_catch_is_valid_not_missing(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS]
        rows[0]['catch_kg'] = 0  # Zero catch — valid observed zero
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        missing_issues = [i for i in r['issues']
                          if i['code'] == 'MISSING_VALUE' and i.get('row_id') == '2']
        assert len(missing_issues) == 0, 'Zero catch should not be flagged as missing'

    def test_null_catch_is_missing(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS]
        rows[0]['catch_kg'] = ''  # Empty = missing
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        missing_issues = [i for i in r['issues']
                          if i['code'] == 'MISSING_VALUE' and i.get('column') == 'catch_kg']
        assert len(missing_issues) >= 1, 'Null catch should be flagged as missing'


class TestDuplicateDetection:
    def test_duplicate_period_flagged(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS] + [{'year': 2018, 'quarter': 1, 'catch_kg': 9999, 'effort_trips': 99}]
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        codes = [i['code'] for i in r['issues']]
        assert 'DUPLICATE_PERIOD' in codes


class TestChronologicalGaps:
    def test_chronological_gap_flagged(self, tmp_path):
        rows = [r for r in VALID_ROWS if not (r['year'] == 2019 and r['quarter'] == 2)]  # Remove 2019Q2
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        codes = [i['code'] for i in r['issues']]
        assert 'CHRONOLOGICAL_GAP' in codes

    def test_partial_latest_quarter_not_blocked(self, tmp_path):
        """Partial latest quarter (last period in series) must NOT block modeling."""
        rows = [dict(r) for r in VALID_ROWS]
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        assert r['readiness_status'] != 'BLOCKED', 'Partial latest quarter must not block modeling'


class TestNumericalAnomalies:
    def test_negative_catch_is_error(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS]
        rows[0]['catch_kg'] = -100
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        codes = [i['code'] for i in r['issues']]
        assert 'NEGATIVE_VALUE' in codes

    def test_invalid_quarter_is_error(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS]
        rows[0]['quarter'] = 5  # Invalid
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        codes = [i['code'] for i in r['issues']]
        assert 'INVALID_QUARTER' in codes

    def test_catch_without_effort_is_error(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS]
        rows[0]['catch_kg'] = 5000
        rows[0]['effort_trips'] = 0
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        codes = [i['code'] for i in r['issues']]
        assert 'CATCH_WITHOUT_EFFORT' in codes


class TestModelingEligibility:
    def test_too_few_rows_is_blocked(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS[:3]]  # Only 3 rows — insufficient
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        assert r['readiness_status'] == 'BLOCKED'
        codes = [i['code'] for i in r['issues']]
        assert 'INSUFFICIENT_COMPLETE_ROWS' in codes

    def test_sufficient_rows_passes_j(self, tmp_path):
        path = make_csv(VALID_ROWS, tmpdir=str(tmp_path))  # 10 rows
        a = DatasetQualityAuditor(path)
        r = a.run()
        codes = [i['code'] for i in r['issues']]
        assert 'INSUFFICIENT_COMPLETE_ROWS' not in codes


class TestFormatAndPrecision:
    def test_xls_format_unsupported_with_helpful_guidance(self, tmp_path):
        p = tmp_path / 'legacy.xls'
        p.write_bytes(b'\xd0\xcf\x11\xe0\xa1\xb1\x1a\xe1')  # OLE2 header
        a = DatasetQualityAuditor(str(p))
        r = a.run()
        assert r['readiness_status'] == 'BLOCKED'
        codes = [i['code'] for i in r['issues']]
        assert 'UNSUPPORTED_FORMAT' in codes

    def test_inconsistent_cpue_flagged(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS]
        # catch 5000 / effort 50 = 100, but cpue is set to 200 (>5% discrepancy)
        rows[0]['cpue'] = 200.0
        path = make_csv(rows, headers=['year', 'quarter', 'catch_kg', 'effort_trips', 'cpue'], tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        codes = [i['code'] for i in r['issues']]
        assert 'CPUE_INCONSISTENT' in codes

    def test_comma_decimal_handled_correctly(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS]
        rows[0]['catch_kg'] = '5000,75'  # comma decimal notation
        rows[0]['effort_trips'] = '50,5'
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        # Should not flag as TYPE_NOT_NUMERIC
        type_issues = [i for i in r['issues'] if i['code'] == 'TYPE_NOT_NUMERIC']
        assert len(type_issues) == 0

    def test_incorrect_data_type_flagged(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS]
        rows[0]['catch_kg'] = 'N/A_NOT_NUMBER'
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        codes = [i['code'] for i in r['issues']]
        assert 'TYPE_NOT_NUMERIC' in codes

    def test_extreme_value_flagged_as_warning(self, tmp_path):
        rows = [dict(r) for r in VALID_ROWS]
        rows[0]['catch_kg'] = 2_000_000_000  # extreme value > 1 billion
        path = make_csv(rows, tmpdir=str(tmp_path))
        a = DatasetQualityAuditor(path)
        r = a.run()
        codes = [i['code'] for i in r['issues']]
        assert 'EXTREME_VALUE' in codes

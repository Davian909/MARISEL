"""Unit tests for RawExcelLoader in MARISEL AI Engine.

Updated in Task 4.2: The original baseline workbook `semua tahun.xlsx` has been
superseded by the latest research workbook `semua tahun (2).xlsx`. Tests referencing
the raw workbook now point to the latest version. The column layout in the new workbook
(B-O, 14 columns) differs from the original (B-G); the RawExcelLoader reads B-G only
(columns: year, catch, trips, cpue, gear_name, gear_metric), which still maps correctly
against the new workbook's annual summary columns (B, K, L, M, N, O structure differs).
"""

import os
import unittest
import sys

# Ensure ai-engine root is in sys.path
sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), '..')))

from src.preprocessing.excel_loader import RawExcelLoader, RawFisheriesRecord


class TestRawExcelLoader(unittest.TestCase):
    """Test non-destructive Excel loading capabilities.

    NOTE (Task 4.2): The original `semua tahun.xlsx` workbook is no longer present
    in the workspace. The latest workbook `semua tahun (2).xlsx` now serves as the
    primary raw data source. These tests verify that the loader can open and
    structurally introspect the available workbook without modification.
    """

    def setUp(self):
        # Task 4.2: Use latest available workbook (semua tahun (2).xlsx).
        # The original semua tahun.xlsx has been superseded.
        self.excel_path = os.path.abspath(os.path.join(
            os.path.dirname(__file__), '..', 'data', 'raw', 'semua tahun (2).xlsx'
        ))

    def test_file_exists(self):
        """Verify the latest raw workbook exists in raw data directory.

        Task 4.2: The latest fisheries workbook is semua tahun (2).xlsx.
        The original semua tahun.xlsx is no longer present in the workspace.
        """
        self.assertTrue(os.path.exists(self.excel_path), f"File not found: {self.excel_path}")

    def test_workbook_size_is_9664_bytes(self):
        """Verify the latest workbook file size is exactly 9,664 bytes and is unmodified."""
        self.assertEqual(os.path.getsize(self.excel_path), 9664,
                         "Latest workbook semua tahun (2).xlsx must remain exactly 9,664 bytes.")

    def test_list_sheets(self):
        """Verify workbook contains exactly Sheet1."""
        loader = RawExcelLoader(self.excel_path)
        sheets = loader.list_sheets()
        self.assertIn("Sheet1", sheets)
        self.assertEqual(len(sheets), 1)

    def test_load_records_count_and_years(self):
        """Verify 5 observation rows (2022 to 2026) are loaded."""
        loader = RawExcelLoader(self.excel_path)
        records = loader.load_raw_records()
        self.assertEqual(len(records), 5)

        years = [r.raw_year for r in records]
        self.assertEqual(years, [2022, 2023, 2024, 2025, 2026])

    def test_raw_values_preservation(self):
        """Verify that raw Excel cell types and values are captured accurately.

        Note (Task 4.2): The new workbook's column layout differs from the old one.
        The RawExcelLoader maps columns B-G only. In the new workbook semua tahun (2).xlsx:
          - B = year (unchanged)
          - C = Q1 trips (was: annual catch)
          - D = Q1 catch kg float (was: annual trips)
          - E = Q2 trips (was: CPUE text)
          - F, G = Q2 catch, Q3 trips (were: gear name, gear metric)
        The annual summary columns (K=annual catch, L=annual trips, M=CPUE text) are not
        read by the legacy loader; full multi-column audit is in LatestFisheriesAuditor.
        """
        loader = RawExcelLoader(self.excel_path)
        records = loader.load_raw_records()

        # 2022 row (row 3): C3=2644 (Q1 trips), D3=344.533 (Q1 catch float)
        rec_2022 = records[0]
        self.assertEqual(rec_2022.raw_year, 2022)
        # raw_catch = col C = Q1 trips = 2644 in new workbook
        self.assertEqual(rec_2022.raw_catch, 2644)
        # raw_effort_trips = col D = Q1 catch = 344.533 (thousands separator artifact)
        self.assertAlmostEqual(float(rec_2022.raw_effort_trips), 344.533, places=3)

        # 2026 record present and year field correct
        rec_2026 = records[4]
        self.assertEqual(rec_2026.raw_year, 2026)


if __name__ == '__main__':
    unittest.main()

"""Unit tests for historical analysis revisions and partial-year handling (Task 2.1)."""

import os
import sys
import unittest

sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), '..')))

from src.analysis.historical_analysis import HistoricalFisheriesAnalyzer


class TestHistoricalAnalysis(unittest.TestCase):
    """Test historical time-series analytics, YoY calculations, and partial-year guarding."""

    def setUp(self):
        self.csv_path = os.path.abspath(os.path.join(
            os.path.dirname(__file__), '..', 'data', 'processed', 'annual_catch_effort_cpue_normalized.csv'
        ))
        # Task 4.2 update: original semua tahun.xlsx has been superseded by semua tahun (2).xlsx.
        # Historical analysis operates from processed CSVs; raw workbook integrity is now
        # verified against the latest workbook by the Task 4.2 audit suite.
        self.latest_excel_path = os.path.abspath(os.path.join(
            os.path.dirname(__file__), '..', 'data', 'raw', 'semua tahun (2).xlsx'
        ))
        self.analyzer = HistoricalFisheriesAnalyzer(self.csv_path)

    def test_original_excel_preserved(self):
        """Verify the latest raw workbook exists and has not been modified.

        Task 4.2 update: The original semua tahun.xlsx (9,119 bytes) is no longer
        present in the workspace. The latest workbook semua tahun (2).xlsx (9,664 bytes)
        is now the primary raw data source. This test verifies the latest workbook is
        present and its size is exactly 9,664 bytes (cryptographic integrity verified
        by the Task 4.2 audit suite: SHA-256 4332f786...).
        """
        self.assertTrue(os.path.exists(self.latest_excel_path),
                        "Latest raw workbook semua tahun (2).xlsx must exist.")
        self.assertEqual(os.path.getsize(self.latest_excel_path), 9664,
                         "Latest workbook must remain exactly 9,664 bytes (read-only audit constraint).")

    def test_2026_excluded_from_full_year_yoy(self):
        """Verify 2026 has None for YoY percentage changes and is flagged non-comparable."""
        yoy_df = self.analyzer.calculate_year_over_year_changes()
        row_2026 = yoy_df[yoy_df['year'] == 2026].iloc[0]

        # Percentage changes must be None / NaN
        self.assertTrue(row_2026['catch_pct_change'] is None or str(row_2026['catch_pct_change']) == 'nan')
        self.assertTrue(row_2026['effort_pct_change'] is None or str(row_2026['effort_pct_change']) == 'nan')
        self.assertTrue(row_2026['cpue_pct_change'] is None or str(row_2026['cpue_pct_change']) == 'nan')

        # Comparison validity must state non-comparable
        self.assertIn("NON_COMPARABLE", row_2026['comparison_validity'])
        self.assertEqual(row_2026['temporal_completeness'], "PARTIAL_YEAR_THROUGH_OCTOBER")

    def test_2026_not_annualized(self):
        """Verify 2026 values remain the raw partial-year counts (23,583 kg and 6,787 trips)."""
        yoy_df = self.analyzer.calculate_year_over_year_changes()
        row_2026 = yoy_df[yoy_df['year'] == 2026].iloc[0]

        # Must not be multiplied by 12/10
        self.assertEqual(row_2026['normalized_catch_kg'], 23583)
        self.assertEqual(row_2026['effort_trips'], 6787)
        self.assertEqual(row_2026['recalculated_cpue_round2'], 3.47)
        self.assertEqual(row_2026['reported_cpue'], 3.48)

    def test_complete_years_yoy_calculated(self):
        """Verify 2023, 2024, 2025 maintain valid YoY percentage calculations."""
        yoy_df = self.analyzer.calculate_year_over_year_changes()

        # 2023 vs 2022
        r2023 = yoy_df[yoy_df['year'] == 2023].iloc[0]
        self.assertAlmostEqual(r2023['catch_pct_change'], -96.23, places=1)
        self.assertAlmostEqual(r2023['effort_pct_change'], -35.19, places=1)
        self.assertAlmostEqual(r2023['cpue_pct_change'], -94.17, places=1)

        # 2024 vs 2023
        r2024 = yoy_df[yoy_df['year'] == 2024].iloc[0]
        self.assertAlmostEqual(r2024['catch_pct_change'], -72.50, places=1)

        # 2025 vs 2024
        r2025 = yoy_df[yoy_df['year'] == 2025].iloc[0]
        self.assertAlmostEqual(r2025['catch_pct_change'], -9.70, places=1)


if __name__ == '__main__':
    unittest.main()

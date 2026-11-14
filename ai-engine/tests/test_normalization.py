"""Unit tests for catch normalization and thousand-separator handling."""

import os
import sys
import unittest

sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), '..')))

from src.preprocessing.catch_normalization import CatchNormalizer, CatchNormalizationResult


class TestCatchNormalization(unittest.TestCase):
    """Test safe normalization rules for Indonesian numeric formatting anomalies."""

    def test_2022_thousand_separator_float(self):
        """Verify 2022 raw float 356.9409... is safely converted to 356,941 kg."""
        res = CatchNormalizer.normalize_record(
            year=2022,
            raw_catch=356.94099999999997,
            effort_trips=8812,
            reported_cpue_val=40.51
        )
        self.assertEqual(res.normalized_catch_kg, 356941)
        self.assertTrue(res.is_modified)
        self.assertEqual(res.status, "NORMALIZED_THOUSAND_SEPARATOR_DOT_BUG")
        self.assertIn("RULE_DOT_THOUSAND_RESCALE", res.conversion_rule)

    def test_2023_thousand_separator_float(self):
        """Verify 2023 raw float 13.456 is safely converted to 13,456 kg."""
        res = CatchNormalizer.normalize_record(
            year=2023,
            raw_catch=13.456,
            effort_trips=5711,
            reported_cpue_val=2.36
        )
        self.assertEqual(res.normalized_catch_kg, 13456)
        self.assertTrue(res.is_modified)
        self.assertEqual(res.status, "NORMALIZED_THOUSAND_SEPARATOR_DOT_BUG")

    def test_2024_exact_integer_preservation(self):
        """Verify 2024 integer 3701 is preserved as native integer without scaling."""
        res = CatchNormalizer.normalize_record(
            year=2024,
            raw_catch=3701.0,
            effort_trips=4378,
            reported_cpue_val=0.85
        )
        self.assertEqual(res.normalized_catch_kg, 3701)
        self.assertFalse(res.is_modified)
        self.assertEqual(res.status, "PRESERVED_RAW_INTEGER")
        self.assertIn("RULE_EXACT_INTEGER", res.conversion_rule)

    def test_2025_exact_integer_preservation(self):
        """Verify 2025 integer 3342 is preserved as native integer without scaling."""
        res = CatchNormalizer.normalize_record(
            year=2025,
            raw_catch=3342.0,
            effort_trips=2403,
            reported_cpue_val=1.39
        )
        self.assertEqual(res.normalized_catch_kg, 3342)
        self.assertFalse(res.is_modified)
        self.assertEqual(res.status, "PRESERVED_RAW_INTEGER")

    def test_2026_thousand_separator_float_with_discrepancy(self):
        """Verify 2026 float 23.5829... is converted to 23,583 kg with discrepancy flagged."""
        res = CatchNormalizer.normalize_record(
            year=2026,
            raw_catch=23.582999999999998,
            effort_trips=6787,
            reported_cpue_val=3.48
        )
        self.assertEqual(res.normalized_catch_kg, 23583)
        self.assertTrue(res.is_modified)
        self.assertEqual(res.status, "NORMALIZED_THOUSAND_SEPARATOR_DOT_BUG_DISCREPANCY_NOTED")
        self.assertIn("3.47 kg/trip vs reported string 3.48", res.audit_notes)

    def test_invalid_year_raises_value_error(self):
        """Verify that unreferenced years raise ValueError rather than guessing."""
        with self.assertRaises(ValueError):
            CatchNormalizer.normalize_record(year=2099, raw_catch=100.0, effort_trips=10)

    def test_mismatched_raw_catch_raises_value_error(self):
        """Verify that arbitrary unverified numbers raise ValueError."""
        with self.assertRaises(ValueError):
            CatchNormalizer.normalize_record(year=2022, raw_catch=99999.0, effort_trips=8812)


if __name__ == '__main__':
    unittest.main()

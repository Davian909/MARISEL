"""Unit tests for GuardedNaiveForecaster in MARISEL AI Engine (Task 2.3)."""

import os
import sys
import unittest

sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), '..')))

from src.forecasting.naive_forecast import GuardedNaiveForecaster, GuardedForecastResult


class TestGuardedNaiveForecaster(unittest.TestCase):
    """Test persistence baseline forecasting, backtesting categorization, and standard MAPE formulation."""

    def setUp(self):
        self.forecaster = GuardedNaiveForecaster(target_metric="CPUE", target_units="kg/trip")
        self.years = [2022, 2023, 2024, 2025, 2026]
        self.cpue_values = [40.51, 2.36, 0.85, 1.39, 3.47]
        # 2022-2025 are complete calendar years, 2026 is partial year through October
        self.completeness_flags = [True, True, True, True, False]

    def test_forecast_blocked_on_partial_year_period(self):
        """Verify that 2027 operational forecast is strictly BLOCKED due to 10-month 2026 data."""
        res = self.forecaster.predict_next_period(
            years=self.years,
            values=self.cpue_values,
            completeness_flags=self.completeness_flags,
            allow_unverified_latest_period=False
        )
        self.assertTrue(res.is_blocked)
        self.assertEqual(res.status, "BLOCKED_PARTIAL_YEAR_PERIOD")
        self.assertIsNone(res.forecast_value)
        self.assertEqual(res.forecast_horizon_year, 2027)
        self.assertIn("STRICTLY BLOCKED", res.blocking_reason)

    def test_forecast_computation_when_unblocked(self):
        """Verify baseline formula y_hat_(t+1) = y_t when flags indicate completeness."""
        complete_flags = [True, True, True, True, True]
        res = self.forecaster.predict_next_period(
            years=self.years,
            values=self.cpue_values,
            completeness_flags=complete_flags,
            allow_unverified_latest_period=False
        )
        self.assertFalse(res.is_blocked)
        self.assertEqual(res.status, "SUCCESS_BASELINE_COMPUTED")
        self.assertEqual(res.forecast_value, 3.47)
        self.assertEqual(res.forecast_horizon_year, 2027)
        self.assertEqual(res.base_value, 3.47)

    def test_standard_mape_and_metric_definitions(self):
        """Verify Task 2.3 requirements: standard MAPE uses actuals as denominators (611.01%),

        MAE=13.40, RMSE=22.05, and forecast-relative deviation is preserved as 73.90%.
        """
        res = self.forecaster.evaluate_categorized_backtest(
            years=self.years,
            values=self.cpue_values,
            completeness_flags=self.completeness_flags
        )

        # 1. Complete year transitions count = 3
        self.assertEqual(len(res.complete_year_evaluations), 3)
        self.assertEqual(res.complete_year_metrics.n_evaluations, 3)

        # Transition 1: 2023 from 2022
        t1 = res.complete_year_evaluations[0]
        self.assertEqual(t1.evaluation_year, 2023)
        self.assertEqual(t1.actual_value, 2.36)
        self.assertEqual(t1.naive_predicted_value, 40.51)
        self.assertAlmostEqual(t1.error, 2.36 - 40.51, places=2)  # -38.15
        self.assertAlmostEqual(t1.absolute_error, 38.15, places=2)
        # Standard APE: |2.36 - 40.51| / 2.36 = 1616.53%
        self.assertAlmostEqual(t1.absolute_percentage_error, 1616.53, places=1)
        # Forecast-relative deviation: |2.36 - 40.51| / 40.51 = 94.17%
        self.assertAlmostEqual(t1.forecast_relative_deviation_pct, 94.17, places=1)

        # Transition 2: 2024 from 2023
        t2 = res.complete_year_evaluations[1]
        self.assertEqual(t2.evaluation_year, 2024)
        self.assertEqual(t2.actual_value, 0.85)
        self.assertEqual(t2.naive_predicted_value, 2.36)
        self.assertAlmostEqual(t2.absolute_error, 1.51, places=2)
        # Standard APE: |0.85 - 2.36| / 0.85 = 177.65%
        self.assertAlmostEqual(t2.absolute_percentage_error, 177.65, places=1)
        # Forecast-relative deviation: |0.85 - 2.36| / 2.36 = 63.98%
        self.assertAlmostEqual(t2.forecast_relative_deviation_pct, 63.98, places=1)

        # Transition 3: 2025 from 2024
        t3 = res.complete_year_evaluations[2]
        self.assertEqual(t3.evaluation_year, 2025)
        self.assertEqual(t3.actual_value, 1.39)
        self.assertEqual(t3.naive_predicted_value, 0.85)
        self.assertAlmostEqual(t3.absolute_error, 0.54, places=2)
        # Standard APE: |1.39 - 0.85| / 1.39 = 38.85%
        self.assertAlmostEqual(t3.absolute_percentage_error, 38.85, places=1)
        # Forecast-relative deviation: |1.39 - 0.85| / 0.85 = 63.53%
        self.assertAlmostEqual(t3.forecast_relative_deviation_pct, 63.53, places=1)

        # Aggregate metrics over N=3:
        # MAE: (38.15 + 1.51 + 0.54) / 3 = 13.40 kg/trip (UNCHANGED)
        self.assertAlmostEqual(res.complete_year_metrics.mae, 13.40, places=2)
        # RMSE: sqrt((38.15^2 + 1.51^2 + 0.54^2) / 3) = 22.05 kg/trip (UNCHANGED)
        self.assertAlmostEqual(res.complete_year_metrics.rmse, 22.05, places=2)

        # Standard MAPE (Actual Denominators): (1616.53 + 177.65 + 38.85) / 3 = 611.01%
        self.assertAlmostEqual(res.complete_year_metrics.standard_mape, 611.01, places=1)

        # Non-standard Forecast Relative Deviation: (94.17 + 63.98 + 63.53) / 3 = 73.90%
        self.assertAlmostEqual(res.complete_year_metrics.mean_absolute_forecast_relative_deviation, 73.90, places=1)

        # Verify that 73.90% is NOT mislabeled as standard_mape
        self.assertNotEqual(res.complete_year_metrics.standard_mape, 73.90)

    def test_partial_year_2026_excluded_from_aggregate_metrics(self):
        """Verify that 2026 partial-year error is strictly excluded from aggregate metrics."""
        res = self.forecaster.evaluate_categorized_backtest(
            years=self.years,
            values=self.cpue_values,
            completeness_flags=self.completeness_flags
        )
        self.assertIsNotNone(res.partial_year_evaluation)
        p2026 = res.partial_year_evaluation
        self.assertEqual(p2026.evaluation_year, 2026)
        self.assertEqual(p2026.actual_value, 3.47)
        self.assertEqual(p2026.naive_predicted_value, 1.39)
        self.assertAlmostEqual(p2026.error, 2.08, places=2)
        self.assertEqual(p2026.transition_category, "PARTIAL_PERIOD_NOT_COMPARABLE_TO_FULL_YEAR")

        # Standard APE for 2026: |3.47 - 1.39| / 3.47 = 59.94%
        self.assertAlmostEqual(p2026.absolute_percentage_error, 59.94, places=1)

        # Verify that aggregate standard MAPE does NOT include 2026
        # If included: (1616.53 + 177.65 + 38.85 + 59.94) / 4 = 473.24%
        self.assertNotEqual(res.complete_year_metrics.standard_mape, (1616.53 + 177.65 + 38.85 + 59.94) / 4.0)

    def test_validation_errors(self):
        """Verify series validation checks."""
        with self.assertRaises(ValueError):
            self.forecaster.validate_series([2023, 2022], [2.36, 40.51])
        with self.assertRaises(ValueError):
            self.forecaster.validate_series([2022, 2023], [40.51, -1.0])
        with self.assertRaises(ValueError):
            self.forecaster.validate_series([2022, 2023], [40.51])


if __name__ == '__main__':
    unittest.main()

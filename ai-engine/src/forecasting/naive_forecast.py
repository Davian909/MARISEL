"""Guarded Naive / Persistence Forecast baseline engine for MARISEL AI Engine.

Implements the standard statistical persistence benchmark:
    y_hat_(t+1) = y_t

Enforces strict domain guards:
- Blocks operational forecasting when input periods are preliminary or unverified (e.g. 2026 Jan-Oct).
- Separates historical backtesting into:
    A) Comparable Complete-Year Backtesting (2023 from 2022, 2024 from 2023, 2025 from 2024 - N=3).
    B) Partial-Year Experimental Comparison (2026 from 2025 - marked non-comparable and excluded from aggregate metrics).
- Correctly computes standard MAPE using actual values as denominators:
    MAPE = mean(abs(actual - forecast) / abs(actual)) * 100
- Preserves the non-standard forecast-denominated metric as MEAN_ABSOLUTE_FORECAST_RELATIVE_DEVIATION.
"""

from __future__ import annotations

import math
from dataclasses import asdict, dataclass
from typing import Any, Dict, List, Optional
import pandas as pd


@dataclass
class GuardedForecastResult:
    """Standardized output container for baseline forecast results."""
    status: str
    target_metric: str
    target_units: str
    base_year: int
    forecast_horizon_year: int
    base_value: Optional[float]
    forecast_value: Optional[float]
    is_blocked: bool
    blocking_reason: Optional[str]
    methodology: str
    disclaimer: str

    def to_dict(self) -> Dict[str, Any]:
        return asdict(self)


@dataclass
class HistoricalEvaluationPoint:
    """Historical one-step-ahead backtest record with standard and relative percentage metrics."""
    evaluation_year: int
    prior_year: int
    actual_value: float
    naive_predicted_value: float
    error: float
    absolute_error: float
    percentage_error: float  # Standard: (actual - forecast) / actual * 100
    absolute_percentage_error: float  # Standard: abs(actual - forecast) / actual * 100
    forecast_relative_deviation_pct: float  # Non-standard: abs(actual - forecast) / forecast * 100
    transition_category: str
    is_comparable_full_year: bool
    notes: str

    def to_dict(self) -> Dict[str, Any]:
        return asdict(self)


@dataclass
class BacktestSummaryMetrics:
    """Aggregate accuracy metrics computed strictly on comparable complete-year transitions."""
    n_evaluations: int
    mae: float
    rmse: float
    standard_mape: float  # Standard MAPE using actual values as denominators (~611.01%)
    mean_absolute_forecast_relative_deviation: float  # Non-standard using forecast denominators (~73.90%)
    statistical_reliability_note: str

    def to_dict(self) -> Dict[str, Any]:
        return asdict(self)


@dataclass
class CategorizedBacktestResult:
    """Container separating comparable complete-year evaluations from partial-year experimental tests."""
    complete_year_evaluations: List[HistoricalEvaluationPoint]
    complete_year_metrics: BacktestSummaryMetrics
    partial_year_evaluation: Optional[HistoricalEvaluationPoint]
    all_evaluations: List[HistoricalEvaluationPoint]
    disclaimer: str

    def to_dict(self) -> Dict[str, Any]:
        return {
            "complete_year_evaluations": [e.to_dict() for e in self.complete_year_evaluations],
            "complete_year_metrics": self.complete_year_metrics.to_dict(),
            "partial_year_evaluation": self.partial_year_evaluation.to_dict() if self.partial_year_evaluation else None,
            "all_evaluations": [e.to_dict() for e in self.all_evaluations],
            "disclaimer": self.disclaimer
        }


class GuardedNaiveForecaster:
    """Statistical persistence baseline forecaster with input integrity guards and backtesting separation."""

    METHODOLOGY = "Naive Persistence Model (y_hat_(t+1) = y_t) — Statistical benchmark, not trained Machine Learning."
    DISCLAIMER = (
        "Statistical Baseline Disclaimer: Naive forecasting provides an unparameterized reference point. "
        "It does not model biological stock dynamics, environmental interactions, or future fishing effort. "
        "Forecasts based on partial-year periods are prohibited. Complete-year backtest sample size (N=3) "
        "is strictly insufficient to establish statistical predictive reliability. Do not convert error metrics "
        "into a model accuracy percentage."
    )

    def __init__(self, target_metric: str = "CPUE", target_units: str = "kg/trip"):
        self.target_metric = target_metric
        self.target_units = target_units

    def validate_series(self, years: List[int], values: List[float]) -> None:
        """Verify chronological order, non-empty state, and absence of nulls."""
        if len(years) != len(values):
            raise ValueError(f"Length mismatch: {len(years)} years vs {len(values)} values.")
        if len(years) < 2:
            raise ValueError(f"Series too short for time-series forecasting: N={len(years)}.")
        for i in range(1, len(years)):
            if years[i] <= years[i - 1]:
                raise ValueError(f"Series is not strictly chronological: {years[i-1]} followed by {years[i]}.")
        for v in values:
            if v is None or pd.isna(v) or v <= 0:
                raise ValueError(f"Invalid observation value: {v}. Must be positive numeric.")

    def predict_next_period(
        self,
        years: List[int],
        values: List[float],
        completeness_flags: Optional[List[bool]] = None,
        allow_unverified_latest_period: bool = False
    ) -> GuardedForecastResult:
        """Produce next-period persistence forecast with operational safety guards."""
        self.validate_series(years, values)

        base_year = years[-1]
        forecast_year = base_year + 1
        base_val = values[-1]

        latest_is_complete = True
        if completeness_flags is not None:
            latest_is_complete = completeness_flags[-1]

        if not latest_is_complete and not allow_unverified_latest_period:
            return GuardedForecastResult(
                status="BLOCKED_PARTIAL_YEAR_PERIOD",
                target_metric=self.target_metric,
                target_units=self.target_units,
                base_year=base_year,
                forecast_horizon_year=forecast_year,
                base_value=base_val,
                forecast_value=None,
                is_blocked=True,
                blocking_reason=(
                    f"Operational full-year forecast for {forecast_year} is STRICTLY BLOCKED because the latest observation "
                    f"period ({base_year}) is a PARTIAL_YEAR_THROUGH_OCTOBER record covering only 10 months. "
                    "In capture fisheries, projecting full-year annual performance from an incomplete 10-month period "
                    "introduces severe seasonal bias and violates scientific forecasting standards."
                ),
                methodology=self.METHODOLOGY,
                disclaimer=self.DISCLAIMER
            )

        return GuardedForecastResult(
            status="SUCCESS_BASELINE_COMPUTED",
            target_metric=self.target_metric,
            target_units=self.target_units,
            base_year=base_year,
            forecast_horizon_year=forecast_year,
            base_value=base_val,
            forecast_value=round(base_val, 2),
            is_blocked=False,
            blocking_reason=None,
            methodology=self.METHODOLOGY,
            disclaimer=self.DISCLAIMER
        )

    def evaluate_categorized_backtest(
        self,
        years: List[int],
        values: List[float],
        completeness_flags: Optional[List[bool]] = None
    ) -> CategorizedBacktestResult:
        """Perform backtesting strictly separating comparable full-year transitions from partial-year 2026.

        Category A: Complete-Year Comparable (2023 from 2022, 2024 from 2023, 2025 from 2024 - N=3).
        Category B: Partial-Year Experimental (2026 from 2025 - marked non-comparable, excluded from aggregate metrics).
        """
        self.validate_series(years, values)

        if completeness_flags is None:
            completeness_flags = [y != 2026 for y in years]

        all_points: List[HistoricalEvaluationPoint] = []
        complete_points: List[HistoricalEvaluationPoint] = []
        partial_point: Optional[HistoricalEvaluationPoint] = None

        for i in range(1, len(years)):
            eval_yr = years[i]
            prior_yr = years[i - 1]
            actual = values[i]
            pred = values[i - 1]

            err = actual - pred
            abs_err = abs(err)

            # Standard percentage error relative to actual: (actual - forecast) / actual * 100
            std_pct_err = (err / actual) * 100.0 if actual > 0 else 0.0
            std_abs_pct_err = abs(std_pct_err)

            # Non-standard forecast-relative deviation: abs(actual - forecast) / forecast * 100
            f_rel_dev = (abs_err / pred) * 100.0 if pred > 0 else 0.0

            is_eval_complete = completeness_flags[i]
            is_prior_complete = completeness_flags[i - 1]

            if is_eval_complete and is_prior_complete:
                cat = "COMPLETE_YEAR_COMPARABLE"
                is_comp = True
                note = f"Comparable 12-month annual transition ({prior_yr} -> {eval_yr})."
            else:
                cat = "PARTIAL_PERIOD_NOT_COMPARABLE_TO_FULL_YEAR"
                is_comp = False
                note = (
                    f"Experimental partial-period transition ({prior_yr} full-year -> {eval_yr} Jan-Oct cumulative). "
                    "Excluded from full-year aggregate accuracy metrics."
                )

            pt = HistoricalEvaluationPoint(
                evaluation_year=eval_yr,
                prior_year=prior_yr,
                actual_value=round(actual, 4),
                naive_predicted_value=round(pred, 4),
                error=round(err, 4),
                absolute_error=round(abs_err, 4),
                percentage_error=round(std_pct_err, 2),
                absolute_percentage_error=round(std_abs_pct_err, 2),
                forecast_relative_deviation_pct=round(f_rel_dev, 2),
                transition_category=cat,
                is_comparable_full_year=is_comp,
                notes=note
            )

            all_points.append(pt)
            if is_comp:
                complete_points.append(pt)
            else:
                partial_point = pt

        # Compute aggregate metrics STRICTLY on complete_points
        n_comp = len(complete_points)
        if n_comp > 0:
            mae = sum(p.absolute_error for p in complete_points) / n_comp
            mse = sum((p.error ** 2) for p in complete_points) / n_comp
            rmse = math.sqrt(mse)
            # Standard MAPE using actuals as denominator
            std_mape = sum(p.absolute_percentage_error for p in complete_points) / n_comp
            # Non-standard using forecasts as denominator
            mafrd = sum(p.forecast_relative_deviation_pct for p in complete_points) / n_comp
        else:
            mae = rmse = std_mape = mafrd = 0.0

        metrics = BacktestSummaryMetrics(
            n_evaluations=n_comp,
            mae=round(mae, 4),
            rmse=round(rmse, 4),
            standard_mape=round(std_mape, 2),
            mean_absolute_forecast_relative_deviation=round(mafrd, 2),
            statistical_reliability_note=(
                f"Computed over N={n_comp} complete-year transitions (2023, 2024, 2025). "
                f"Standard MAPE = {std_mape:.2f}% (using actual observed values as denominators). "
                f"MEAN_ABSOLUTE_FORECAST_RELATIVE_DEVIATION = {mafrd:.2f}% (using forecast values as denominators). "
                "WARNING: N=3 sample size is strictly insufficient to claim statistically reliable predictive accuracy. "
                "Do NOT convert any error metric into a model accuracy percentage. "
                "2026 partial-year transition is excluded from these metrics."
            )
        )

        return CategorizedBacktestResult(
            complete_year_evaluations=complete_points,
            complete_year_metrics=metrics,
            partial_year_evaluation=partial_point,
            all_evaluations=all_points,
            disclaimer=self.DISCLAIMER
        )

    def evaluate_historical_one_step(
        self,
        years: List[int],
        values: List[float]
    ) -> List[HistoricalEvaluationPoint]:
        """Convenience method returning all historical points with category tags."""
        result = self.evaluate_categorized_backtest(years, values)
        return result.all_evaluations

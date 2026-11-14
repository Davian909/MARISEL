"""Robust Damped Trend Model implementation for MARISEL Task 5.3.2.

Combines Theil-Sen robust linear trend estimation with damped multi-step projection.
"""

from typing import List, Dict, Tuple, Optional
import numpy as np


class RobustDampedTrend:
    """Robust Damped Trend model using Theil-Sen slope and exponential damping."""

    def __init__(self, phi: float = 0.90):
        """Initialize with damping parameter phi.

        Args:
            phi: Damping parameter (typically 0.80 to 0.98, default 0.90).
        """
        self.phi = phi
        self.slope_b: Optional[float] = None
        self.intercept_a: Optional[float] = None
        self.level_T: Optional[float] = None
        self.T_origin: Optional[int] = None
        self.n_pairs: int = 0
        self.fitted_training_t: Optional[np.ndarray] = None
        self.fitted_training_y: Optional[np.ndarray] = None

    def fit(self, t_series: List[int], y_series: List[float], T_origin: Optional[int] = None) -> "RobustDampedTrend":
        """Fit Theil-Sen slope, robust intercept, and origin level.

        Args:
            t_series: Chronological time indices (e.g., 1 to 19).
            y_series: Eligible historical CPUE values (kg/trip).
            T_origin: Forecast origin index (defaults to max(t_series)).

        Returns:
            self
        """
        t_vals = np.array(t_series, dtype=float)
        y_vals = np.array(y_series, dtype=float)
        n = len(t_vals)

        if n < 2:
            raise ValueError("Theil-Sen estimation requires at least 2 observations.")

        self.fitted_training_t = t_vals
        self.fitted_training_y = y_vals
        self.T_origin = int(T_origin if T_origin is not None else np.max(t_vals))

        slopes = []
        for i in range(n):
            for j in range(i + 1, n):
                dt = t_vals[j] - t_vals[i]
                if dt != 0:
                    dy = y_vals[j] - y_vals[i]
                    slopes.append(dy / dt)

        self.n_pairs = len(slopes)
        self.slope_b = float(np.median(slopes))
        self.intercept_a = float(np.median(y_vals - self.slope_b * t_vals))
        self.level_T = float(np.median(y_vals - self.slope_b * (t_vals - self.T_origin)))

        return self

    def predict(self, horizons: List[int], phi: Optional[float] = None) -> List[Dict]:
        """Generate damped trend multi-step forecasts.

        Formula:
            forecast(T+h) = level_T + b * sum(phi^k for k in 1..h)
                          = level_T + b * (phi * (1 - phi^h) / (1 - phi))

        Args:
            horizons: List of integer horizon steps (e.g., [1, 2, 3, 4, 5]).
            phi: Optional override of damping parameter.

        Returns:
            List of forecast detail dictionaries.
        """
        if self.slope_b is None or self.level_T is None:
            raise ValueError("Model must be fitted before calling predict.")

        damping_param = phi if phi is not None else self.phi
        results = []

        for h in horizons:
            if damping_param == 1.0:
                cum_damping = float(h)
            else:
                cum_damping = float(damping_param * (1.0 - damping_param**h) / (1.0 - damping_param))

            unconstrained_val = self.level_T + self.slope_b * cum_damping
            clamped_val = max(0.0, unconstrained_val)

            results.append({
                "horizon": h,
                "cumulative_damping_factor": round(cum_damping, 6),
                "trend_contribution": round(self.slope_b * cum_damping, 6),
                "unconstrained_forecast": round(unconstrained_val, 6),
                "predicted_cpue_kg_per_trip": round(clamped_val, 4),
                "is_non_negative_clamped": (clamped_val != unconstrained_val),
                "phi_applied": damping_param,
                "origin_level_T": round(self.level_T, 6) if self.level_T is not None else None,
                "slope_b": round(self.slope_b, 6) if self.slope_b is not None else None,
                "intercept_a": round(self.intercept_a, 6) if self.intercept_a is not None else None,
                "origin_T": self.T_origin
            })

        return results

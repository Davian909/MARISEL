"""
Task 5.6 — Damped ETS Trend Challenger Model
Additive damped-trend ETS model using scipy.optimize.minimize (Nelder-Mead).
No statsmodels dependency. Compatible with numpy 2.0.2 and scipy 1.13.1.

Parameters:
    alpha  — level smoothing (0 < alpha < 1)
    beta   — trend smoothing (0 < beta < alpha)
    phi    — damping factor (0 < phi < 1; phi=1 means no damping)

Forecast up to 5 steps ahead (beyond that: HORIZON_OUTSIDE_VALIDATED_RANGE).
"""

import numpy as np
from scipy.optimize import minimize
from typing import List, Optional, Tuple, Dict, Any


class DampedETSTrend:
    """
    Non-seasonal additive damped-trend ETS model.
    
    Fit using SSE minimization via scipy Nelder-Mead.
    Training on provided series, fit within fold only (no future leakage).
    
    Usage:
        model = DampedETSTrend()
        model.fit(train_series)
        forecasts = model.forecast(h=4)
    """

    MAX_HORIZON = 5
    HORIZON_SENTINEL = 'HORIZON_OUTSIDE_VALIDATED_RANGE'

    def __init__(self):
        self.alpha: Optional[float] = None
        self.beta: Optional[float] = None
        self.phi: Optional[float] = None
        self._level: Optional[float] = None
        self._trend: Optional[float] = None
        self._fitted_values: List[float] = []
        self._residuals: List[float] = []
        self._is_fitted: bool = False
        self._n: int = 0

    # ------------------------------------------------------------------ #
    # Fitting                                                              #
    # ------------------------------------------------------------------ #
    def fit(self, series: List[float]) -> 'DampedETSTrend':
        """Fit model to training series. Series must have no NaN values."""
        y = np.array(series, dtype=float)
        n = len(y)
        if n < 4:
            raise ValueError(f'Need at least 4 observations to fit DampedETSTrend, got {n}.')
        self._n = n

        def sse(params):
            a, b, p = params
            if not (1e-4 < a < 0.9999 and 1e-4 < b < a and 1e-4 < p < 0.9999):
                return 1e18
            return self._compute_sse(y, a, b, p)

        # Initial params: moderate smoothing, moderate damping
        best_result = None
        best_sse = np.inf
        starts = [
            [0.3, 0.1, 0.9],
            [0.5, 0.2, 0.85],
            [0.2, 0.05, 0.95],
            [0.7, 0.3, 0.8],
        ]
        for x0 in starts:
            try:
                res = minimize(sse, x0, method='Nelder-Mead',
                               options={'maxiter': 2000, 'xatol': 1e-6, 'fatol': 1e-6})
                if res.fun < best_sse:
                    best_sse = res.fun
                    best_result = res
            except Exception:
                continue

        if best_result is None:
            raise RuntimeError('DampedETSTrend optimization failed to converge.')

        a, b, p = best_result.x
        # Clip to valid range
        a = float(np.clip(a, 1e-4, 0.9999))
        b = float(np.clip(b, 1e-4, min(a - 1e-4, 0.9999)))
        p = float(np.clip(p, 1e-4, 0.9999))

        self.alpha, self.beta, self.phi = a, b, p

        # Compute fitted values and residuals
        L, T, fitted = self._filter(y, a, b, p)
        self._level = L
        self._trend = T
        self._fitted_values = fitted
        self._residuals = (y - np.array(fitted)).tolist()
        self._is_fitted = True
        return self

    def _compute_sse(self, y: np.ndarray, alpha: float, beta: float, phi: float) -> float:
        """Compute SSE for given parameters."""
        n = len(y)
        L = y[0]
        T = (y[1] - y[0]) if n >= 2 else 0.0
        sse = 0.0
        for t in range(1, n):
            L_prev, T_prev = L, T
            L = alpha * y[t] + (1 - alpha) * (L_prev + phi * T_prev)
            T = beta * (L - L_prev) + (1 - beta) * phi * T_prev
            y_hat = L_prev + phi * T_prev
            sse += (y[t] - y_hat) ** 2
        return sse

    def _filter(self, y: np.ndarray, alpha: float, beta: float, phi: float) -> Tuple[float, float, List[float]]:
        """Run ETS filter and return final level, trend, and fitted values."""
        n = len(y)
        L = y[0]
        T = (y[1] - y[0]) if n >= 2 else 0.0
        fitted = [float(y[0])]
        for t in range(1, n):
            y_hat = L + phi * T
            fitted.append(float(y_hat))
            L_new = alpha * y[t] + (1 - alpha) * (L + phi * T)
            T_new = beta * (L_new - L) + (1 - beta) * phi * T
            L, T = L_new, T_new
        return float(L), float(T), fitted

    # ------------------------------------------------------------------ #
    # Forecasting                                                          #
    # ------------------------------------------------------------------ #
    def forecast(self, h: int = 4) -> List[Any]:
        """
        Generate h-step-ahead forecasts.
        Steps beyond MAX_HORIZON return HORIZON_OUTSIDE_VALIDATED_RANGE sentinel.
        """
        if not self._is_fitted:
            raise RuntimeError('Model must be fitted before forecasting.')

        forecasts = []
        L = self._level
        T = self._trend
        phi = self.phi

        for i in range(1, h + 1):
            if i > self.MAX_HORIZON:
                forecasts.append(self.HORIZON_SENTINEL)
            else:
                # Damped trend: cumulative phi^1 + phi^2 + ... + phi^i
                phi_sum = sum(phi ** j for j in range(1, i + 1))
                f = L + phi_sum * T
                # Clamp to non-negative (CPUE cannot be negative)
                forecasts.append(max(0.0, float(f)))

        return forecasts

    # ------------------------------------------------------------------ #
    # Diagnostics                                                          #
    # ------------------------------------------------------------------ #
    def get_params(self) -> Dict[str, float]:
        if not self._is_fitted:
            raise RuntimeError('Model not fitted.')
        return {'alpha': self.alpha, 'beta': self.beta, 'phi': self.phi}

    def get_metrics(self) -> Dict[str, float]:
        if not self._is_fitted:
            raise RuntimeError('Model not fitted.')
        residuals = np.array(self._residuals)
        actual = np.array(self._fitted_values) + residuals
        with np.errstate(divide='ignore', invalid='ignore'):
            mape_values = np.where(actual != 0, np.abs(residuals / actual) * 100, np.nan)
        return {
            'rmse': float(np.sqrt(np.mean(residuals ** 2))),
            'mae': float(np.mean(np.abs(residuals))),
            'mape': float(np.nanmean(mape_values)),
            'n_obs': len(residuals),
        }

    def expanding_window_backtest(self, series: List[float],
                                   min_train: int = 8) -> Dict[str, Any]:
        """
        Chronological expanding-window cross-validation.
        Returns per-fold metrics and aggregate summary.
        Compatible with existing Task 5.3.2 backtesting framework.
        """
        y = series
        n = len(y)
        folds = []
        all_errors = []

        for train_end in range(min_train, n):
            train = y[:train_end]
            actual_next = y[train_end]
            try:
                m = DampedETSTrend()
                m.fit(train)
                pred = m.forecast(h=1)[0]
                if isinstance(pred, str):
                    continue
                error = actual_next - pred
                all_errors.append(error)
                folds.append({
                    'fold': train_end - min_train + 1,
                    'train_size': train_end,
                    'predicted': round(pred, 6),
                    'actual': round(actual_next, 6),
                    'error': round(error, 6),
                    'abs_error': round(abs(error), 6),
                })
            except Exception as e:
                folds.append({
                    'fold': train_end - min_train + 1,
                    'train_size': train_end,
                    'error_msg': str(e),
                })

        if not all_errors:
            return {'folds': folds, 'summary': {'rmse': None, 'mae': None, 'mape': None, 'n_folds': 0}}

        errors = np.array(all_errors)
        actuals_arr = np.array([f['actual'] for f in folds if 'actual' in f])
        with np.errstate(divide='ignore', invalid='ignore'):
            mape_vals = np.where(actuals_arr != 0, np.abs(errors / actuals_arr) * 100, np.nan)

        return {
            'folds': folds,
            'summary': {
                'rmse': float(np.sqrt(np.mean(errors ** 2))),
                'mae': float(np.mean(np.abs(errors))),
                'mape': float(np.nanmean(mape_vals)),
                'n_folds': len(all_errors),
            }
        }

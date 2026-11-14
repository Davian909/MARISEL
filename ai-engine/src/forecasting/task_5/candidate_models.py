"""Task 5.1 Candidate Model Definitions and Registry.

Defines parsimonious forecasting candidate models for provisional quarterly CPUE:
Mandatory Baselines:
1. Naive Persistence (y_hat_(t+h) = y_t)
2. Historical Median (y_hat_(t+h) = median(y_1..y_t))
3. Historical Mean (y_hat_(t+h) = mean(y_1..y_t))
4. Drift Baseline (y_hat_(t+h) = y_t + h * (y_t - y_1)/(t-1))
5. Simple Exponential Smoothing (SES)
6. Seasonal Naive (Lag 4)

Parsimonious Statistical / ML Models:
7. Autoregressive AR(1) (OLS / closed-form)
8. Ridge Regression (Lag 1 + Time Trend, lambda=1.0)
9. Huber Robust Regression (AR(1) with Huber loss, delta=1.345)

Also supports fold-level log1p transformation and exports candidate_model_registry.json.
"""

from __future__ import annotations

import json
import math
import os
from abc import ABC, abstractmethod
from typing import Any, Dict, List, Optional, Tuple

import numpy as np
from scipy.optimize import minimize


class BaseCPUEModel(ABC):
    """Abstract base class for all MARISEL candidate CPUE models."""

    def __init__(self, name: str, model_type: str, use_log1p: bool = False):
        self.name = name
        self.model_type = model_type  # "baseline", "statistical", "machine_learning"
        self.use_log1p = use_log1p
        self.fitted = False
        self.training_size = 0
        self.fitted_params: Dict[str, Any] = {}

    @abstractmethod
    def fit(self, y_train: np.ndarray, periods_train: Optional[List[str]] = None) -> None:
        """Fit model strictly on historical training data."""
        pass

    @abstractmethod
    def predict_step(self, history: np.ndarray, h: int) -> float:
        """Predict 1 step ahead given history (which may include earlier recursive predictions)."""
        pass

    def predict_recursive(self, history: np.ndarray, horizon: int = 5) -> List[float]:
        """Generate recursive multi-step forecasts for h=1..horizon without intermediate actuals."""
        if not self.fitted:
            raise RuntimeError(f"Model {self.name} must be fitted before predict_recursive.")

        preds: List[float] = []
        current_history = history.copy()

        for step in range(1, horizon + 1):
            pred_val = self.predict_step(current_history, h=step)
            # Enforce non-negative CPUE domain constraint
            pred_val = max(0.0, float(pred_val))
            preds.append(pred_val)
            # Append recursive prediction to history for subsequent steps
            current_history = np.append(current_history, pred_val)

        return preds

    @abstractmethod
    def get_hyperparameters(self) -> Dict[str, Any]:
        """Return model hyperparameters."""
        pass

    @abstractmethod
    def get_complexity_notes(self) -> str:
        """Return scientific notes regarding model parameter complexity."""
        pass


class NaivePersistenceModel(BaseCPUEModel):
    """Primary historical benchmark: forecast(t+h) = actual(t)."""

    def __init__(self):
        super().__init__(name="Naive_Persistence", model_type="baseline")

    def fit(self, y_train: np.ndarray, periods_train: Optional[List[str]] = None) -> None:
        if len(y_train) < 1:
            raise ValueError("Naive Persistence requires at least 1 training observation.")
        self.fitted_params["last_value"] = float(y_train[-1])
        self.fitted = True
        self.training_size = len(y_train)

    def predict_step(self, history: np.ndarray, h: int) -> float:
        return float(history[-1])

    def get_hyperparameters(self) -> Dict[str, Any]:
        return {"parameters": 0, "strategy": "last_known_observation"}

    def get_complexity_notes(self) -> str:
        return "0 parameters. Primary benchmark. Carries forward the last known complete quarterly observation."


class HistoricalMedianModel(BaseCPUEModel):
    """Robust baseline: forecast(t+h) = median(y_1..y_t). Highly resistant to 2022-Q1 outlier."""

    def __init__(self):
        super().__init__(name="Historical_Median", model_type="baseline")

    def fit(self, y_train: np.ndarray, periods_train: Optional[List[str]] = None) -> None:
        if len(y_train) < 1:
            raise ValueError("Historical Median requires at least 1 training observation.")
        self.fitted_params["median"] = float(np.median(y_train))
        self.fitted = True
        self.training_size = len(y_train)

    def predict_step(self, history: np.ndarray, h: int) -> float:
        return float(self.fitted_params["median"])

    def get_hyperparameters(self) -> Dict[str, Any]:
        return {"parameters": 1, "estimator": "sample_median"}

    def get_complexity_notes(self) -> str:
        return "1 parameter (sample median). Extremely robust against heavy right-tailed skewness and 2022-Q1 spike."


class HistoricalMeanModel(BaseCPUEModel):
    """Reference baseline: forecast(t+h) = mean(y_1..y_t). Sensitive to 2022-Q1 outlier."""

    def __init__(self):
        super().__init__(name="Historical_Mean", model_type="baseline")

    def fit(self, y_train: np.ndarray, periods_train: Optional[List[str]] = None) -> None:
        if len(y_train) < 1:
            raise ValueError("Historical Mean requires at least 1 training observation.")
        self.fitted_params["mean"] = float(np.mean(y_train))
        self.fitted = True
        self.training_size = len(y_train)

    def predict_step(self, history: np.ndarray, h: int) -> float:
        return float(self.fitted_params["mean"])

    def get_hyperparameters(self) -> Dict[str, Any]:
        return {"parameters": 1, "estimator": "sample_mean"}

    def get_complexity_notes(self) -> str:
        return "1 parameter (sample mean). Severely distorted by 2022-Q1 spike; serves as sensitivity contrast."


class DriftBaselineModel(BaseCPUEModel):
    """Drift baseline: forecast(t+h) = max(0, y_t + h * (y_t - y_1)/(t-1))."""

    def __init__(self):
        super().__init__(name="Drift_Baseline", model_type="baseline")

    def fit(self, y_train: np.ndarray, periods_train: Optional[List[str]] = None) -> None:
        if len(y_train) < 2:
            raise ValueError("Drift Baseline requires at least 2 training observations.")
        t = len(y_train)
        slope = (float(y_train[-1]) - float(y_train[0])) / (t - 1)
        self.fitted_params["slope"] = slope
        self.fitted_params["last_value"] = float(y_train[-1])
        self.fitted = True
        self.training_size = t

    def predict_step(self, history: np.ndarray, h: int) -> float:
        pred = self.fitted_params["last_value"] + h * self.fitted_params["slope"]
        return max(0.0, float(pred))

    def get_hyperparameters(self) -> Dict[str, Any]:
        return {"parameters": 1, "slope_formula": "(y_t - y_1) / (t - 1)"}

    def get_complexity_notes(self) -> str:
        return "1 parameter (drift slope). Extrapolates historical trend from first to last training observation."


class SimpleExponentialSmoothingModel(BaseCPUEModel):
    """Simple Exponential Smoothing with level estimation."""

    def __init__(self, alpha: Optional[float] = None):
        super().__init__(name="Simple_Exponential_Smoothing", model_type="baseline")
        self.alpha = alpha  # If None, fitted via 1-step grid search on training data

    def fit(self, y_train: np.ndarray, periods_train: Optional[List[str]] = None) -> None:
        if len(y_train) < 3:
            raise ValueError("SES requires at least 3 training observations.")

        best_alpha = 0.3
        best_mse = float("inf")

        if self.alpha is not None:
            best_alpha = self.alpha
        else:
            # Grid search alpha in [0.05, 0.95]
            for a in np.linspace(0.05, 0.95, 19):
                level = float(y_train[0])
                mse = 0.0
                for val in y_train[1:]:
                    err = val - level
                    mse += err ** 2
                    level = a * val + (1.0 - a) * level
                if mse < best_mse:
                    best_mse = mse
                    best_alpha = a

        # Compute final level
        level = float(y_train[0])
        for val in y_train[1:]:
            level = best_alpha * val + (1.0 - best_alpha) * level

        self.fitted_params["alpha"] = round(float(best_alpha), 4)
        self.fitted_params["final_level"] = round(float(level), 4)
        self.fitted = True
        self.training_size = len(y_train)

    def predict_step(self, history: np.ndarray, h: int) -> float:
        return float(self.fitted_params["final_level"])

    def get_hyperparameters(self) -> Dict[str, Any]:
        return {"parameters": 2, "alpha": self.fitted_params.get("alpha"), "level": self.fitted_params.get("final_level")}

    def get_complexity_notes(self) -> str:
        return "2 parameters (alpha smoothing factor + final level). Multi-step forecast is flat at final level."


class SeasonalNaiveLag4Model(BaseCPUEModel):
    """Seasonal Naive (Lag 4): forecast(t+h) = y_(t+h-4)."""

    def __init__(self):
        super().__init__(name="Seasonal_Naive_Lag4", model_type="baseline")

    def fit(self, y_train: np.ndarray, periods_train: Optional[List[str]] = None) -> None:
        if len(y_train) < 4:
            raise ValueError("Seasonal Naive Lag 4 requires at least 4 training observations.")
        self.fitted_params["history"] = y_train.copy()
        self.fitted = True
        self.training_size = len(y_train)

    def predict_step(self, history: np.ndarray, h: int) -> float:
        # History contains original history + any recursive predictions made so far
        # For step h, the lag 4 is 4 steps behind the current prediction point
        if len(history) < 4:
            return float(history[-1])
        return float(history[-4])

    def get_hyperparameters(self) -> Dict[str, Any]:
        return {"parameters": 0, "seasonal_lag": 4}

    def get_complexity_notes(self) -> str:
        return "0 parameters. Reference seasonal model. Uses observation from the same quarter in previous year."


class AutoregressiveAR1Model(BaseCPUEModel):
    """Autoregressive AR(1): y_t = c + phi * y_(t-1)."""

    def __init__(self, use_log1p: bool = False):
        name = "AR1_Log1p" if use_log1p else "AR1_Linear"
        super().__init__(name=name, model_type="statistical", use_log1p=use_log1p)

    def fit(self, y_train: np.ndarray, periods_train: Optional[List[str]] = None) -> None:
        if len(y_train) < 4:
            raise ValueError("AR(1) requires at least 4 training observations.")

        y_work = np.log1p(y_train) if self.use_log1p else y_train.copy()

        # OLS design matrix: X = [1, y_(t-1)], Y = y_t
        X = np.column_stack([np.ones(len(y_work) - 1), y_work[:-1]])
        Y = y_work[1:]

        # Closed form OLS: beta = (X^T X)^-1 X^T Y
        try:
            beta, _, _, _ = np.linalg.lstsq(X, Y, rcond=None)
            c, phi = float(beta[0]), float(beta[1])
        except Exception:
            c, phi = float(np.mean(Y)), 0.0

        # Bound phi to prevent explosive explosive behavior: |phi| <= 0.99
        phi = max(-0.99, min(0.99, phi))

        self.fitted_params["c"] = c
        self.fitted_params["phi"] = phi
        self.fitted = True
        self.training_size = len(y_train)

    def predict_step(self, history: np.ndarray, h: int) -> float:
        c = self.fitted_params["c"]
        phi = self.fitted_params["phi"]
        last_y = history[-1]

        if self.use_log1p:
            last_y_trans = math.log1p(max(0.0, last_y))
            pred_trans = c + phi * last_y_trans
            # Inverse transform
            pred = math.expm1(pred_trans)
        else:
            pred = c + phi * last_y

        return max(0.0, float(pred))

    def get_hyperparameters(self) -> Dict[str, Any]:
        return {
            "parameters": 2,
            "c": self.fitted_params.get("c"),
            "phi": self.fitted_params.get("phi"),
            "use_log1p": self.use_log1p
        }

    def get_complexity_notes(self) -> str:
        trans = "log1p transformed" if self.use_log1p else "linear scale"
        return f"2 parameters (constant c, autoregressive coefficient phi). {trans}. Non-negative bounded."


class RidgeRegressionModel(BaseCPUEModel):
    """Ridge Regularized Linear Model with Lag-1 and Time Trend."""

    def __init__(self, alpha_reg: float = 1.0, use_log1p: bool = False):
        name = "Ridge_Log1p" if use_log1p else "Ridge_Linear"
        super().__init__(name=name, model_type="machine_learning", use_log1p=use_log1p)
        self.alpha_reg = alpha_reg

    def fit(self, y_train: np.ndarray, periods_train: Optional[List[str]] = None) -> None:
        if len(y_train) < 5:
            raise ValueError("Ridge Regression requires at least 5 training observations.")

        y_work = np.log1p(y_train) if self.use_log1p else y_train.copy()
        n = len(y_work)

        # Features: [Intercept, Lag 1, Time Index t]
        # For k=1..n-1: target is y_work[k], lag is y_work[k-1], trend is k+1
        X = np.column_stack([
            np.ones(n - 1),
            y_work[:-1],
            np.arange(2, n + 1, dtype=float)
        ])
        Y = y_work[1:]

        # Closed form Ridge: (X^T X + lambda * I)^-1 X^T Y
        # Do not regularize intercept:
        p = X.shape[1]
        reg_matrix = self.alpha_reg * np.eye(p)
        reg_matrix[0, 0] = 0.0

        try:
            beta = np.linalg.solve(X.T @ X + reg_matrix, X.T @ Y)
        except Exception:
            beta, _, _, _ = np.linalg.lstsq(X, Y, rcond=None)

        self.fitted_params["beta_0"] = float(beta[0])
        self.fitted_params["beta_lag1"] = float(beta[1])
        self.fitted_params["beta_trend"] = float(beta[2])
        self.fitted = True
        self.training_size = n

    def predict_step(self, history: np.ndarray, h: int) -> float:
        b0 = self.fitted_params["beta_0"]
        b_lag = self.fitted_params["beta_lag1"]
        b_trend = self.fitted_params["beta_trend"]

        # Current time step is original training size + h
        t_current = float(self.training_size + h)
        last_y = history[-1]

        if self.use_log1p:
            last_y_trans = math.log1p(max(0.0, last_y))
            pred_trans = b0 + b_lag * last_y_trans + b_trend * t_current
            pred = math.expm1(pred_trans)
        else:
            pred = b0 + b_lag * last_y + b_trend * t_current

        return max(0.0, float(pred))

    def get_hyperparameters(self) -> Dict[str, Any]:
        return {
            "parameters": 3,
            "lambda_regularization": self.alpha_reg,
            "coefficients": {
                "intercept": self.fitted_params.get("beta_0"),
                "lag_1": self.fitted_params.get("beta_lag1"),
                "trend": self.fitted_params.get("beta_trend")
            },
            "use_log1p": self.use_log1p
        }

    def get_complexity_notes(self) -> str:
        trans = "log1p transformed" if self.use_log1p else "linear scale"
        return f"3 parameters (intercept, lag-1 coefficient, linear trend term) with L2 regularization penalty {self.alpha_reg}. {trans}."


class HuberRobustRegressionModel(BaseCPUEModel):
    """Huber M-Estimator AR(1) Model: resistant to outlier leverage (2022-Q1)."""

    def __init__(self, delta: float = 1.345):
        super().__init__(name="Huber_Robust_AR1", model_type="statistical", use_log1p=False)
        self.delta = delta

    def fit(self, y_train: np.ndarray, periods_train: Optional[List[str]] = None) -> None:
        if len(y_train) < 4:
            raise ValueError("Huber Regression requires at least 4 training observations.")

        X = np.column_stack([np.ones(len(y_train) - 1), y_train[:-1]])
        Y = y_train[1:]

        def huber_loss(beta: np.ndarray) -> float:
            res = Y - X @ beta
            abs_res = np.abs(res)
            quad = np.minimum(abs_res, self.delta)
            lin = abs_res - quad
            return float(np.sum(0.5 * quad ** 2 + self.delta * lin))

        # Initial point from median
        init_beta = np.array([float(np.median(Y)), 0.0])
        res_opt = minimize(huber_loss, init_beta, method="L-BFGS-B")
        c = float(res_opt.x[0])
        phi = float(res_opt.x[1])
        # Bound phi
        phi = max(-0.99, min(0.99, phi))

        self.fitted_params["c"] = c
        self.fitted_params["phi"] = phi
        self.fitted = True
        self.training_size = len(y_train)

    def predict_step(self, history: np.ndarray, h: int) -> float:
        c = self.fitted_params["c"]
        phi = self.fitted_params["phi"]
        pred = c + phi * history[-1]
        return max(0.0, float(pred))

    def get_hyperparameters(self) -> Dict[str, Any]:
        return {
            "parameters": 2,
            "delta_huber": self.delta,
            "c": self.fitted_params.get("c"),
            "phi": self.fitted_params.get("phi")
        }

    def get_complexity_notes(self) -> str:
        return f"2 parameters (constant c, slope phi). Fitted with Huber loss (delta={self.delta}). Provides robustness against 2022-Q1 leverage."


class CandidateModelRegistry:
    """Manages candidate models, experimental metadata, and registry export."""

    @staticmethod
    def get_all_candidate_models() -> List[BaseCPUEModel]:
        """Instantiate all 9 eligible candidate models."""
        return [
            NaivePersistenceModel(),
            HistoricalMedianModel(),
            HistoricalMeanModel(),
            DriftBaselineModel(),
            SimpleExponentialSmoothingModel(alpha=None),
            SeasonalNaiveLag4Model(),
            AutoregressiveAR1Model(use_log1p=False),
            AutoregressiveAR1Model(use_log1p=True),
            RidgeRegressionModel(alpha_reg=1.0, use_log1p=False),
            HuberRobustRegressionModel(delta=1.345)
        ]

    @staticmethod
    def export_registry_json(file_path: str) -> None:
        """Export candidate_model_registry.json documenting eligible and excluded models."""
        registry = {
            "metadata": {
                "task": "Task 5.1 Candidate Model Registry",
                "target": "Provisional Quarterly CPUE (Selaroides leptolepis)",
                "governing_policy": "Parsimony First; Chronological Expanding-Window Validation"
            },
            "eligible_candidate_models": [
                {
                    "name": "Naive_Persistence",
                    "type": "baseline",
                    "parameters": 0,
                    "required_observations": 1,
                    "status": "ACTIVE_BENCHMARK_CHAMPION",
                    "description": "Historical persistence baseline carrying forward the last known complete quarterly observation."
                },
                {
                    "name": "Historical_Median",
                    "type": "baseline",
                    "parameters": 1,
                    "required_observations": 1,
                    "status": "ACTIVE_ROBUST_BASELINE",
                    "description": "Predicts expanding sample median; highly resistant to 2022-Q1 catch spike."
                },
                {
                    "name": "Historical_Mean",
                    "type": "baseline",
                    "parameters": 1,
                    "required_observations": 1,
                    "status": "ACTIVE_REFERENCE_BASELINE",
                    "description": "Predicts expanding sample mean; provides sensitivity contrast for outlier inflation."
                },
                {
                    "name": "Drift_Baseline",
                    "type": "baseline",
                    "parameters": 1,
                    "required_observations": 2,
                    "status": "ACTIVE_TREND_BASELINE",
                    "description": "Simple linear drift extrapolating slope between first and last historical observations."
                },
                {
                    "name": "Simple_Exponential_Smoothing",
                    "type": "baseline",
                    "parameters": 2,
                    "required_observations": 3,
                    "status": "ACTIVE_SMOOTHING_BASELINE",
                    "description": "Grid-searched alpha smoothing factor producing flat multi-step level forecast."
                },
                {
                    "name": "Seasonal_Naive_Lag4",
                    "type": "baseline",
                    "parameters": 0,
                    "required_observations": 4,
                    "status": "ACTIVE_SEASONAL_BASELINE",
                    "description": "Seasonal benchmark carrying forward observation from same quarter of prior year."
                },
                {
                    "name": "AR1_Linear",
                    "type": "statistical",
                    "parameters": 2,
                    "required_observations": 4,
                    "status": "ACTIVE_STATISTICAL_CANDIDATE",
                    "description": "First-order autoregressive model fitted via OLS with non-negative bounded predictions."
                },
                {
                    "name": "AR1_Log1p",
                    "type": "statistical",
                    "parameters": 2,
                    "required_observations": 4,
                    "status": "ACTIVE_STATISTICAL_CANDIDATE",
                    "description": "First-order autoregressive model fitted on log(1+y) scale to stabilize variance."
                },
                {
                    "name": "Ridge_Linear",
                    "type": "machine_learning",
                    "parameters": 3,
                    "required_observations": 5,
                    "status": "ACTIVE_ML_CANDIDATE",
                    "description": "Regularized linear regression using Lag-1 and linear time index with L2 penalty."
                },
                {
                    "name": "Huber_Robust_AR1",
                    "type": "statistical",
                    "parameters": 2,
                    "required_observations": 4,
                    "status": "ACTIVE_ROBUST_CANDIDATE",
                    "description": "AR(1) model fitted via Huber loss (delta=1.345) to mitigate 2022-Q1 leverage."
                }
            ],
            "excluded_complex_models": [
                {
                    "name": "Random_Forest_Regressor",
                    "type": "ensemble_tree",
                    "status": "EXCLUDED_UNJUSTIFIED_COMPLEXITY_AND_SAMPLE_SIZE_LIMITATION",
                    "justification": "Requires dozens of split samples. With N <= 19 quarterly observations, tree bagging leads to extreme overfitting and arbitrary step functions."
                },
                {
                    "name": "XGBoost_LightGBM",
                    "type": "gradient_boosted_trees",
                    "status": "EXCLUDED_UNJUSTIFIED_COMPLEXITY_AND_SAMPLE_SIZE_LIMITATION",
                    "justification": "Gradient boosted trees require extensive hyperparameter tuning and cross-validation impossible on 19 points without severe data leakage."
                },
                {
                    "name": "LSTM_GRU_Recurrent_Neural_Networks",
                    "type": "deep_learning",
                    "status": "EXCLUDED_UNJUSTIFIED_COMPLEXITY_AND_SAMPLE_SIZE_LIMITATION",
                    "justification": "Recurrent neural networks require thousands of parameters, completely unidentifiable on 19 quarterly observations."
                },
                {
                    "name": "SARIMAX_with_Environmental_Exogenous",
                    "type": "exogenous_time_series",
                    "status": "EXCLUDED_TASK_5_SCOPE_DECOUPLING",
                    "justification": "Environmental data integration is strictly deferred to the Hotspell phase. No unverified environmental predictors may enter Task 5 models."
                }
            ]
        }
        os.makedirs(os.path.dirname(file_path), exist_ok=True)
        with open(file_path, "w", encoding="utf-8") as f:
            json.dump(registry, f, indent=2)


if __name__ == "__main__":
    registry_path = "ai-engine/models/experimental/task_5/candidate_model_registry.json"
    CandidateModelRegistry.export_registry_json(registry_path)
    print("Candidate models instantiated successfully:")
    for m in CandidateModelRegistry.get_all_candidate_models():
        print(f"  - {m.name:30s} | Type: {m.model_type:18s} | Log1p: {m.use_log1p}")

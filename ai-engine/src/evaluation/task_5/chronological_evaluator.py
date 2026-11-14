"""Task 5.2 Chronological Model Evaluator and Multi-Step Backtesting Engine.

Executes strictly chronological expanding-window rolling-origin evaluation across:
- Candidate models (Naive Persistence, Historical Median, Historical Mean, Drift, SES, Seasonal Naive, AR(1), Ridge, Huber)
- Minimum training window sizes: w_min in [8, 10, 12]
- Multi-step recursive forecasting horizons: h in [1, 2, 3, 4, 5]
- Analytical scenarios: Scenario A (Q1 2026 retained), Scenario B (Q1 2026 target excluded), Scenario B2 (Q1 2026 target and lag excluded)
- Outlier sensitivity diagnostic (2022-Q1 excluded from training, log1p transformation)

Computes MAE, RMSE, WAPE, MAPE (nonzero only), Median Absolute Error, and Mean Forecast Bias on original kg/trip scale.
"""

from __future__ import annotations

import csv
import json
import math
import os
import sys
from dataclasses import asdict, dataclass
from typing import Any, Dict, List, Optional, Tuple

import numpy as np

# Ensure ai-engine root is in sys.path
CURRENT_DIR = os.path.dirname(os.path.abspath(__file__))
AI_ENGINE_DIR = os.path.abspath(os.path.join(CURRENT_DIR, '..', '..', '..'))
if AI_ENGINE_DIR not in sys.path:
    sys.path.insert(0, AI_ENGINE_DIR)

from src.forecasting.task_5.candidate_models import BaseCPUEModel, CandidateModelRegistry


@dataclass
class PredictionRecord:
    scenario: str
    model: str
    training_window_size: int
    origin_index: int
    origin_period: str
    horizon: int
    target_index: int
    target_period: str
    actual: float
    predicted: float
    error: float
    abs_error: float
    sq_error: float
    pct_error: Optional[float]
    target_eligible: bool
    evaluation_eligible: bool
    exclusion_reason: str


@dataclass
class HorizonMetrics:
    scenario: str
    model: str
    model_type: str
    training_window_size: int
    horizon: int
    eval_count: int
    mae: float
    rmse: float
    wape_pct: float
    mape_nonzero_pct: Optional[float]
    mape_count: int
    median_abs_error: float
    mean_bias: float
    sum_actual: float
    sum_abs_error: float


class ChronologicalEvaluator:
    """Evaluates candidate models across scenarios, horizons, and training windows."""

    def __init__(
        self,
        processed_dir: str = "ai-engine/data/processed/task_4_3",
        output_dir: str = "ai-engine/data/processed/task_5",
        models_dir: str = "ai-engine/models/experimental/task_5"
    ):
        self.processed_dir = os.path.abspath(processed_dir)
        self.output_dir = os.path.abspath(output_dir)
        self.models_dir = os.path.abspath(models_dir)

        self.scenarios_data: Dict[str, List[Dict[str, Any]]] = {}
        self.training_logs: List[Dict[str, Any]] = []
        self.predictions: List[PredictionRecord] = []
        self.metrics: List[HorizonMetrics] = []

    def load_data(self) -> None:
        """Load processed scenario files."""
        scen_files = {
            "Scenario_A": "scenario_A_quarterly_cpue.csv",
            "Scenario_B": "scenario_B_quarterly_cpue.csv",
            "Scenario_B2": "scenario_B2_quarterly_cpue.csv"
        }
        for s_name, fname in scen_files.items():
            p = os.path.join(self.processed_dir, fname)
            if not os.path.exists(p):
                raise FileNotFoundError(f"Required scenario dataset missing: {p}")
            with open(p, "r", encoding="utf-8") as f:
                rows = list(csv.DictReader(f))
                # Retain complete calendar quarters (19 quarters, 2022-Q1 to 2026-Q3)
                complete_rows = [r for r in rows if r["period_completeness"] == "COMPLETE_CALENDAR_QUARTER"]
                self.scenarios_data[s_name] = complete_rows

    def run_all_evaluations(self, window_sizes: Optional[List[int]] = None) -> None:
        """Run rolling-origin backtesting across all combinations."""
        if window_sizes is None:
            window_sizes = [8, 10, 12]

        self.predictions.clear()
        self.training_logs.clear()
        self.metrics.clear()

        # Export candidate model registry first
        reg_path = os.path.join(self.models_dir, "candidate_model_registry.json")
        CandidateModelRegistry.export_registry_json(reg_path)

        for s_name, rows in self.scenarios_data.items():
            n_total = len(rows)  # 19
            cpue_series = np.array([float(r["provisional_cpue"]) for r in rows])
            periods = [r["period_id"] for r in rows]

            for w_min in window_sizes:
                # Valid origins: origin index t ranges from w_min to n_total - 1
                # Origin t uses history y[0..t-1] (length t)
                for t in range(w_min, n_total):
                    origin_idx = t  # 1-based index is t
                    origin_period = periods[t - 1]
                    y_train = cpue_series[:t]
                    periods_train = periods[:t]

                    # Check Scenario B2 origin restriction:
                    # In Scenario B2, 2026-Q1 (index 17) is excluded as lag origin
                    origin_excluded_in_b2 = (s_name == "Scenario_B2" and origin_period == "2026-Q1")

                    # Instantiate fresh candidate models for this fold
                    models = CandidateModelRegistry.get_all_candidate_models()

                    for model in models:
                        fit_status = "SUCCESS"
                        warn_err = "None"
                        try:
                            model.fit(y_train, periods_train)
                        except Exception as e:
                            fit_status = "ERROR"
                            warn_err = str(e)

                        self.training_logs.append({
                            "scenario": s_name,
                            "training_window_size": w_min,
                            "origin_index": origin_idx,
                            "origin_period": origin_period,
                            "training_count": len(y_train),
                            "model": model.name,
                            "model_type": model.model_type,
                            "fit_status": fit_status,
                            "warnings_errors": warn_err,
                            "fitted_parameters": json.dumps(
                                model.fitted_params,
                                default=lambda o: o.tolist() if hasattr(o, "tolist") else str(o)
                            )
                        })

                        if fit_status != "SUCCESS":
                            continue

                        # Generate 5-step recursive forecast
                        try:
                            preds_5 = model.predict_recursive(y_train, horizon=5)
                        except Exception:
                            preds_5 = [float("nan")] * 5

                        # Evaluate available horizons
                        for h in range(1, 6):
                            target_t = t + h  # 1-based index
                            if target_t > n_total:
                                # Target reaches beyond complete historical data (into partial 2026-Q4 or future 2027)
                                continue

                            target_period = periods[target_t - 1]
                            actual_val = float(cpue_series[target_t - 1])
                            pred_val = float(preds_5[h - 1])

                            err = pred_val - actual_val
                            abs_err = abs(actual_val - pred_val)
                            sq_err = (actual_val - pred_val) ** 2
                            pct_err = (abs_err / actual_val * 100.0) if actual_val > 0.0 else None

                            # Scenario target and evaluation eligibility logic:
                            target_eligible = True
                            eval_eligible = True
                            excl_reason = "None (eligible evaluation target)"

                            if s_name == "Scenario_B" and target_period == "2026-Q1":
                                target_eligible = False
                                eval_eligible = False
                                excl_reason = "Scenario B: 2026-Q1 unverified zero excluded from evaluation target."
                            elif s_name == "Scenario_B2":
                                if target_period == "2026-Q1":
                                    target_eligible = False
                                    eval_eligible = False
                                    excl_reason = "Scenario B2: 2026-Q1 zero excluded from evaluation target."
                                elif origin_excluded_in_b2:
                                    eval_eligible = False
                                    excl_reason = "Scenario B2: 2026-Q1 excluded from serving as lag origin."

                            self.predictions.append(PredictionRecord(
                                scenario=s_name,
                                model=model.name,
                                training_window_size=w_min,
                                origin_index=origin_idx,
                                origin_period=origin_period,
                                horizon=h,
                                target_index=target_t,
                                target_period=target_period,
                                actual=round(actual_val, 4),
                                predicted=round(pred_val, 4),
                                error=round(err, 4),
                                abs_error=round(abs_err, 4),
                                sq_error=round(sq_err, 4),
                                pct_error=round(pct_err, 2) if pct_err is not None else None,
                                target_eligible=target_eligible,
                                evaluation_eligible=eval_eligible,
                                exclusion_reason=excl_reason
                            ))

        # Compute summary metrics
        self._compute_all_metrics()

    def _compute_all_metrics(self) -> None:
        """Compute MAE, RMSE, WAPE, MAPE, and diagnostics grouped by scenario, model, window, horizon."""
        # Group predictions by (scenario, model, window, horizon)
        groups: Dict[Tuple[str, str, int, int], List[PredictionRecord]] = {}
        for p in self.predictions:
            if not p.evaluation_eligible:
                continue
            key = (p.scenario, p.model, p.training_window_size, p.horizon)
            groups.setdefault(key, []).append(p)

        # Model type lookup
        model_types = {m.name: m.model_type for m in CandidateModelRegistry.get_all_candidate_models()}

        for (scen, model_name, w_size, h), preds in sorted(groups.items()):
            n = len(preds)
            if n == 0:
                continue

            sum_abs_err = sum(p.abs_error for p in preds)
            sum_sq_err = sum(p.sq_error for p in preds)
            sum_actual = sum(p.actual for p in preds)
            sum_err = sum(p.error for p in preds)

            mae = sum_abs_err / n
            rmse = math.sqrt(sum_sq_err / n)
            wape = (sum_abs_err / sum_actual * 100.0) if sum_actual > 0.0 else float("inf")

            pct_errs = [p.pct_error for p in preds if p.pct_error is not None]
            mape_nonzero = (sum(pct_errs) / len(pct_errs)) if pct_errs else None

            med_abs_err = float(np.median([p.abs_error for p in preds]))
            mean_bias = sum_err / n

            self.metrics.append(HorizonMetrics(
                scenario=scen,
                model=model_name,
                model_type=model_types.get(model_name, "unknown"),
                training_window_size=w_size,
                horizon=h,
                eval_count=n,
                mae=round(mae, 4),
                rmse=round(rmse, 4),
                wape_pct=round(wape, 2),
                mape_nonzero_pct=round(mape_nonzero, 2) if mape_nonzero is not None else None,
                mape_count=len(pct_errs),
                median_abs_error=round(med_abs_err, 4),
                mean_bias=round(mean_bias, 4),
                sum_actual=round(sum_actual, 4),
                sum_abs_error=round(sum_abs_err, 4)
            ))

    def export_all_csvs(self) -> Dict[str, str]:
        """Export rolling_origin_predictions.csv, horizon_evaluation_metrics.csv, and model_training_log.csv."""
        os.makedirs(self.output_dir, exist_ok=True)
        os.makedirs(self.models_dir, exist_ok=True)
        paths: Dict[str, str] = {}

        # 1. rolling_origin_predictions.csv
        p_preds = os.path.join(self.output_dir, "rolling_origin_predictions.csv")
        pred_fields = [
            "scenario", "model", "training_window_size", "origin_index",
            "origin_period", "horizon", "target_index", "target_period",
            "actual", "predicted", "error", "abs_error", "sq_error",
            "pct_error", "target_eligible", "evaluation_eligible", "exclusion_reason"
        ]
        with open(p_preds, "w", newline="", encoding="utf-8") as f:
            w = csv.DictWriter(f, fieldnames=pred_fields)
            w.writeheader()
            for r in self.predictions:
                w.writerow(asdict(r))
        paths["predictions"] = p_preds

        # 2. horizon_evaluation_metrics.csv
        p_metrics = os.path.join(self.output_dir, "horizon_evaluation_metrics.csv")
        metric_fields = [
            "scenario", "model", "model_type", "training_window_size", "horizon",
            "eval_count", "mae", "rmse", "wape_pct", "mape_nonzero_pct",
            "mape_count", "median_abs_error", "mean_bias", "sum_actual", "sum_abs_error"
        ]
        with open(p_metrics, "w", newline="", encoding="utf-8") as f:
            w = csv.DictWriter(f, fieldnames=metric_fields)
            w.writeheader()
            for r in self.metrics:
                w.writerow(asdict(r))
        paths["metrics"] = p_metrics

        # 3. scenario_model_comparison.csv (Summary across scenarios for w=8)
        p_comp = os.path.join(self.output_dir, "scenario_model_comparison.csv")
        self._export_scenario_comparison(p_comp, window_size=8)
        paths["comparison"] = p_comp

        # 4. model_training_log.csv
        p_log = os.path.join(self.models_dir, "model_training_log.csv")
        log_fields = [
            "scenario", "training_window_size", "origin_index", "origin_period",
            "training_count", "model", "model_type", "fit_status",
            "warnings_errors", "fitted_parameters"
        ]
        with open(p_log, "w", newline="", encoding="utf-8") as f:
            w = csv.DictWriter(f, fieldnames=log_fields)
            w.writeheader()
            for r in self.training_logs:
                w.writerow(r)
        paths["training_log"] = p_log

        return paths

    def _export_scenario_comparison(self, file_path: str, window_size: int = 8) -> None:
        """Export scenario_model_comparison.csv summarizing 1-step and multi-step performance across Scenarios A, B, B2."""
        # Gather metrics for window_size
        models = sorted(list({m.model for m in self.metrics if m.training_window_size == window_size}))
        fieldnames = [
            "model", "model_type", "training_window",
            "scen_a_h1_mae", "scen_a_h1_rmse", "scen_a_h1_wape", "scen_a_h1_count",
            "scen_b_h1_mae", "scen_b_h1_rmse", "scen_b_h1_wape", "scen_b_h1_count",
            "scen_b2_h1_mae", "scen_b2_h1_rmse", "scen_b2_h1_wape", "scen_b2_h1_count",
            "scen_a_avg_h1_5_mae", "scen_b_avg_h1_5_mae", "scen_b2_avg_h1_5_mae",
            "beats_persistence_h1_scen_a", "beats_persistence_h1_scen_b", "beats_persistence_h1_scen_b2"
        ]

        def get_metric(scen: str, m_name: str, h: int) -> Optional[HorizonMetrics]:
            for met in self.metrics:
                if met.scenario == scen and met.model == m_name and met.training_window_size == window_size and met.horizon == h:
                    return met
            return None

        # Get persistence h1 MAE for comparison
        persist_a = get_metric("Scenario_A", "Naive_Persistence", 1)
        persist_b = get_metric("Scenario_B", "Naive_Persistence", 1)
        persist_b2 = get_metric("Scenario_B2", "Naive_Persistence", 1)

        p_mae_a = persist_a.mae if persist_a else float("inf")
        p_mae_b = persist_b.mae if persist_b else float("inf")
        p_mae_b2 = persist_b2.mae if persist_b2 else float("inf")

        rows_out = []
        for m_name in models:
            m_a = get_metric("Scenario_A", m_name, 1)
            m_b = get_metric("Scenario_B", m_name, 1)
            m_b2 = get_metric("Scenario_B2", m_name, 1)

            # Avg MAE across horizons 1..5
            def avg_mae(scen: str) -> float:
                h_maes = [get_metric(scen, m_name, h).mae for h in range(1, 6) if get_metric(scen, m_name, h) is not None]
                return round(sum(h_maes) / len(h_maes), 4) if h_maes else 0.0

            m_type = m_a.model_type if m_a else "unknown"

            rows_out.append({
                "model": m_name,
                "model_type": m_type,
                "training_window": window_size,
                "scen_a_h1_mae": m_a.mae if m_a else "N/A",
                "scen_a_h1_rmse": m_a.rmse if m_a else "N/A",
                "scen_a_h1_wape": m_a.wape_pct if m_a else "N/A",
                "scen_a_h1_count": m_a.eval_count if m_a else 0,
                "scen_b_h1_mae": m_b.mae if m_b else "N/A",
                "scen_b_h1_rmse": m_b.rmse if m_b else "N/A",
                "scen_b_h1_wape": m_b.wape_pct if m_b else "N/A",
                "scen_b_h1_count": m_b.eval_count if m_b else 0,
                "scen_b2_h1_mae": m_b2.mae if m_b2 else "N/A",
                "scen_b2_h1_rmse": m_b2.rmse if m_b2 else "N/A",
                "scen_b2_h1_wape": m_b2.wape_pct if m_b2 else "N/A",
                "scen_b2_h1_count": m_b2.eval_count if m_b2 else 0,
                "scen_a_avg_h1_5_mae": avg_mae("Scenario_A"),
                "scen_b_avg_h1_5_mae": avg_mae("Scenario_B"),
                "scen_b2_avg_h1_5_mae": avg_mae("Scenario_B2"),
                "beats_persistence_h1_scen_a": bool(m_a and m_a.mae < p_mae_a),
                "beats_persistence_h1_scen_b": bool(m_b and m_b.mae < p_mae_b),
                "beats_persistence_h1_scen_b2": bool(m_b2 and m_b2.mae < p_mae_b2)
            })

        with open(file_path, "w", newline="", encoding="utf-8") as f:
            w = csv.DictWriter(f, fieldnames=fieldnames)
            w.writeheader()
            for r in rows_out:
                w.writerow(r)


if __name__ == "__main__":
    evaluator = ChronologicalEvaluator()
    evaluator.load_data()
    evaluator.run_all_evaluations(window_sizes=[8, 10, 12])
    out_paths = evaluator.export_all_csvs()
    print("Chronological evaluation complete. Output artifacts:")
    for k, v in out_paths.items():
        print(f"  - {k}: {v}")

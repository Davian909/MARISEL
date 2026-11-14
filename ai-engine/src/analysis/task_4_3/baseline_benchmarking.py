"""Task 4.3 Baseline Benchmarking and Exploratory Data Analysis.

Implements chronological rolling-origin backtesting for:
1. Naive Persistence Baseline: y_hat_(t+1) = y_t
2. Historical Mean Baseline: y_hat_(t+1) = mean(y_1 ... y_t)
3. Seasonal Naive Baseline: y_hat_(t+1) = y_(t-3) (lag 4)

Evaluates Scenario A (Q1 2026 zero retained) vs Scenario B (Q1 2026 target excluded),
computes MAE, RMSE, MAPE (actual > 0), and WAPE, and performs comprehensive EDA.
"""

from __future__ import annotations

import csv
import math
import os
from dataclasses import dataclass
from typing import Any, Dict, List, Optional, Tuple


@dataclass
class BacktestTransition:
    origin_index: int
    origin_period: str
    target_index: int
    target_period: str
    target_quarter: str
    actual: float
    predicted: float
    error: float
    abs_error: float
    sq_error: float
    pct_error: Optional[float]  # None if actual == 0


@dataclass
class BenchmarkSummary:
    model_name: str
    scenario: str
    eval_count: int
    mae: float
    rmse: float
    mape_nonzero: Optional[float]
    mape_valid_count: int
    wape: float
    sum_actual: float
    sum_abs_error: float
    transitions: List[BacktestTransition]


class BaselineBenchmarker:
    """Chronological benchmark evaluator and exploratory statistical analyzer."""

    def __init__(self, processed_dir: str = "ai-engine/data/processed/task_4_3"):
        self.processed_dir = os.path.abspath(processed_dir)
        self.scenario_a_rows: List[Dict[str, Any]] = []
        self.scenario_b_rows: List[Dict[str, Any]] = []
        self.scenario_b2_rows: List[Dict[str, Any]] = []
        self.scenario_c_rows: List[Dict[str, Any]] = []

    def load_data(self) -> None:
        """Load processed scenario files."""
        p_a = os.path.join(self.processed_dir, "scenario_A_quarterly_cpue.csv")
        p_b = os.path.join(self.processed_dir, "scenario_B_quarterly_cpue.csv")
        p_b2 = os.path.join(self.processed_dir, "scenario_B2_quarterly_cpue.csv")
        p_c = os.path.join(self.processed_dir, "scenario_C_annual_cpue.csv")

        with open(p_a, 'r', encoding='utf-8') as f:
            self.scenario_a_rows = list(csv.DictReader(f))
        with open(p_b, 'r', encoding='utf-8') as f:
            self.scenario_b_rows = list(csv.DictReader(f))
        if os.path.exists(p_b2):
            with open(p_b2, 'r', encoding='utf-8') as f:
                self.scenario_b2_rows = list(csv.DictReader(f))
        with open(p_c, 'r', encoding='utf-8') as f:
            self.scenario_c_rows = list(csv.DictReader(f))

    def run_all_benchmarks(self) -> Dict[str, Dict[str, BenchmarkSummary]]:
        """Run all candidate baseline models on Scenarios A, B, and B2."""
        results: Dict[str, Dict[str, BenchmarkSummary]] = {
            "Scenario_A": {},
            "Scenario_B": {},
            "Scenario_B2": {}
        }

        # Scenario A (Primary Provisional: 18 one-step transitions)
        results["Scenario_A"]["naive_persistence"] = self._run_naive_persistence(
            self.scenario_a_rows, scenario_name="Scenario_A", exclude_q1_2026=False
        )
        results["Scenario_A"]["historical_mean"] = self._run_historical_mean(
            self.scenario_a_rows, scenario_name="Scenario_A", exclude_q1_2026=False
        )
        results["Scenario_A"]["seasonal_naive"] = self._run_seasonal_naive(
            self.scenario_a_rows, scenario_name="Scenario_A", exclude_q1_2026=False
        )

        # Scenario B (Target Exclusion, Zero Retained in History: 17 one-step transitions)
        results["Scenario_B"]["naive_persistence"] = self._run_naive_persistence(
            self.scenario_b_rows, scenario_name="Scenario_B", exclude_q1_2026=True
        )
        results["Scenario_B"]["historical_mean"] = self._run_historical_mean(
            self.scenario_b_rows, scenario_name="Scenario_B", exclude_q1_2026=True
        )
        results["Scenario_B"]["seasonal_naive"] = self._run_seasonal_naive(
            self.scenario_b_rows, scenario_name="Scenario_B", exclude_q1_2026=True
        )

        # Scenario B2 (Zero Excluded from Target AND Lag Origin: 16 one-step transitions)
        results["Scenario_B2"]["naive_persistence"] = self._run_naive_persistence_b2(
            self.scenario_a_rows, scenario_name="Scenario_B2"
        )
        results["Scenario_B2"]["historical_mean"] = self._run_historical_mean_b2(
            self.scenario_a_rows, scenario_name="Scenario_B2"
        )
        results["Scenario_B2"]["seasonal_naive"] = self._run_seasonal_naive_b2(
            self.scenario_a_rows, scenario_name="Scenario_B2"
        )

        return results

    def _run_naive_persistence(
        self,
        rows: List[Dict[str, Any]],
        scenario_name: str,
        exclude_q1_2026: bool
    ) -> BenchmarkSummary:
        """Evaluate Naive Persistence: y_hat_(t+1) = y_t.
        
        Evaluated chronologically for complete quarters. Q4 2026 is excluded as partial.
        If exclude_q1_2026 is True, Q1 2026 is excluded from target evaluation.
        """
        transitions: List[BacktestTransition] = []
        # Exclude Q4 2026
        eligible_rows = [r for r in rows if r['period_completeness'] == 'COMPLETE_CALENDAR_QUARTER']

        for i in range(len(eligible_rows) - 1):
            origin = eligible_rows[i]
            target = eligible_rows[i + 1]

            # In Scenario B, exclude Q1 2026 as target
            if exclude_q1_2026 and target['period_id'] == '2026-Q1':
                continue

            actual = float(target['provisional_cpue'])
            predicted = float(origin['provisional_cpue'])
            err = actual - predicted
            abs_err = abs(err)
            sq_err = err ** 2
            pct_err = (abs_err / actual * 100.0) if actual > 0 else None

            transitions.append(BacktestTransition(
                origin_index=int(origin['time_index']),
                origin_period=origin['period_id'],
                target_index=int(target['time_index']),
                target_period=target['period_id'],
                target_quarter=target['quarter'],
                actual=actual,
                predicted=predicted,
                error=err,
                abs_error=abs_err,
                sq_error=sq_err,
                pct_error=pct_err
            ))

        return self._compute_summary("Naive Persistence (y_t)", scenario_name, transitions)

    def _run_historical_mean(
        self,
        rows: List[Dict[str, Any]],
        scenario_name: str,
        exclude_q1_2026: bool
    ) -> BenchmarkSummary:
        """Evaluate Historical Mean: y_hat_(t+1) = (1/t) sum(y_1 ... y_t)."""
        transitions: List[BacktestTransition] = []
        eligible_rows = [r for r in rows if r['period_completeness'] == 'COMPLETE_CALENDAR_QUARTER']

        history: List[float] = []
        for i in range(len(eligible_rows) - 1):
            origin = eligible_rows[i]
            target = eligible_rows[i + 1]
            history.append(float(origin['provisional_cpue']))

            if exclude_q1_2026 and target['period_id'] == '2026-Q1':
                continue

            actual = float(target['provisional_cpue'])
            predicted = sum(history) / len(history)
            err = actual - predicted
            abs_err = abs(err)
            sq_err = err ** 2
            pct_err = (abs_err / actual * 100.0) if actual > 0 else None

            transitions.append(BacktestTransition(
                origin_index=int(origin['time_index']),
                origin_period=origin['period_id'],
                target_index=int(target['time_index']),
                target_period=target['period_id'],
                target_quarter=target['quarter'],
                actual=actual,
                predicted=predicted,
                error=err,
                abs_error=abs_err,
                sq_error=sq_err,
                pct_error=pct_err
            ))

        return self._compute_summary("Historical Mean", scenario_name, transitions)

    def _run_seasonal_naive(
        self,
        rows: List[Dict[str, Any]],
        scenario_name: str,
        exclude_q1_2026: bool
    ) -> BenchmarkSummary:
        """Evaluate Seasonal Naive: y_hat_(t+1) = y_(t-3) (same quarter last year).
        
        Requires 4 preceding quarters. First target is 2023-Q1 (predicted from 2022-Q1).
        """
        transitions: List[BacktestTransition] = []
        eligible_rows = [r for r in rows if r['period_completeness'] == 'COMPLETE_CALENDAR_QUARTER']

        for i in range(4, len(eligible_rows)):
            target = eligible_rows[i]
            origin = eligible_rows[i - 4]

            if exclude_q1_2026 and target['period_id'] == '2026-Q1':
                continue

            actual = float(target['provisional_cpue'])
            predicted = float(origin['provisional_cpue'])
            err = actual - predicted
            abs_err = abs(err)
            sq_err = err ** 2
            pct_err = (abs_err / actual * 100.0) if actual > 0 else None

            transitions.append(BacktestTransition(
                origin_index=int(origin['time_index']),
                origin_period=origin['period_id'],
                target_index=int(target['time_index']),
                target_period=target['period_id'],
                target_quarter=target['quarter'],
                actual=actual,
                predicted=predicted,
                error=err,
                abs_error=abs_err,
                sq_error=sq_err,
                pct_error=pct_err
            ))

        return self._compute_summary("Seasonal Naive (Lag 4)", scenario_name, transitions)

    def _run_naive_persistence_b2(
        self,
        rows: List[Dict[str, Any]],
        scenario_name: str
    ) -> BenchmarkSummary:
        """Evaluate Naive Persistence for Scenario B2:
        Exclude transitions where Q1 2026 is target OR where Q1 2026 is lag origin.
        Validation count: 16 transitions.
        """
        transitions: List[BacktestTransition] = []
        eligible_rows = [r for r in rows if r['period_completeness'] == 'COMPLETE_CALENDAR_QUARTER']

        for i in range(len(eligible_rows) - 1):
            origin = eligible_rows[i]
            target = eligible_rows[i + 1]

            # Exclude target 2026-Q1 and origin 2026-Q1
            if target['period_id'] == '2026-Q1' or origin['period_id'] == '2026-Q1':
                continue

            actual = float(target['provisional_cpue'])
            predicted = float(origin['provisional_cpue'])
            err = actual - predicted
            abs_err = abs(err)
            sq_err = err ** 2
            pct_err = (abs_err / actual * 100.0) if actual > 0 else None

            transitions.append(BacktestTransition(
                origin_index=int(origin['time_index']),
                origin_period=origin['period_id'],
                target_index=int(target['time_index']),
                target_period=target['period_id'],
                target_quarter=target['quarter'],
                actual=actual,
                predicted=predicted,
                error=err,
                abs_error=abs_err,
                sq_error=sq_err,
                pct_error=pct_err
            ))

        return self._compute_summary("Naive Persistence (y_t)", scenario_name, transitions)

    def _run_historical_mean_b2(
        self,
        rows: List[Dict[str, Any]],
        scenario_name: str
    ) -> BenchmarkSummary:
        """Evaluate Historical Mean for Scenario B2:
        Exclude transitions where Q1 2026 is target OR origin, and exclude Q1 2026 from history.
        Validation count: 16 transitions.
        """
        transitions: List[BacktestTransition] = []
        eligible_rows = [r for r in rows if r['period_completeness'] == 'COMPLETE_CALENDAR_QUARTER']

        history: List[float] = []
        for i in range(len(eligible_rows) - 1):
            origin = eligible_rows[i]
            target = eligible_rows[i + 1]
            if origin['period_id'] != '2026-Q1':
                history.append(float(origin['provisional_cpue']))

            if target['period_id'] == '2026-Q1' or origin['period_id'] == '2026-Q1':
                continue

            actual = float(target['provisional_cpue'])
            predicted = sum(history) / len(history)
            err = actual - predicted
            abs_err = abs(err)
            sq_err = err ** 2
            pct_err = (abs_err / actual * 100.0) if actual > 0 else None

            transitions.append(BacktestTransition(
                origin_index=int(origin['time_index']),
                origin_period=origin['period_id'],
                target_index=int(target['time_index']),
                target_period=target['period_id'],
                target_quarter=target['quarter'],
                actual=actual,
                predicted=predicted,
                error=err,
                abs_error=abs_err,
                sq_error=sq_err,
                pct_error=pct_err
            ))

        return self._compute_summary("Historical Mean", scenario_name, transitions)

    def _run_seasonal_naive_b2(
        self,
        rows: List[Dict[str, Any]],
        scenario_name: str
    ) -> BenchmarkSummary:
        """Evaluate Seasonal Naive (Lag 4) for Scenario B2:
        Exclude target Q1 2026. Origins for remaining targets (2026-Q2, 2026-Q3) are from 2025-Q2/Q3, not 2026-Q1.
        Validation count: 14 transitions.
        """
        transitions: List[BacktestTransition] = []
        eligible_rows = [r for r in rows if r['period_completeness'] == 'COMPLETE_CALENDAR_QUARTER']

        for i in range(4, len(eligible_rows)):
            target = eligible_rows[i]
            origin = eligible_rows[i - 4]

            if target['period_id'] == '2026-Q1':
                continue

            actual = float(target['provisional_cpue'])
            predicted = float(origin['provisional_cpue'])
            err = actual - predicted
            abs_err = abs(err)
            sq_err = err ** 2
            pct_err = (abs_err / actual * 100.0) if actual > 0 else None

            transitions.append(BacktestTransition(
                origin_index=int(origin['time_index']),
                origin_period=origin['period_id'],
                target_index=int(target['time_index']),
                target_period=target['period_id'],
                target_quarter=target['quarter'],
                actual=actual,
                predicted=predicted,
                error=err,
                abs_error=abs_err,
                sq_error=sq_err,
                pct_error=pct_err
            ))

        return self._compute_summary("Seasonal Naive (Lag 4)", scenario_name, transitions)

    @staticmethod
    def _compute_summary(
        model_name: str,
        scenario: str,
        transitions: List[BacktestTransition]
    ) -> BenchmarkSummary:
        n = len(transitions)
        if n == 0:
            return BenchmarkSummary(
                model_name=model_name, scenario=scenario, eval_count=0,
                mae=0.0, rmse=0.0, mape_nonzero=None, mape_valid_count=0,
                wape=0.0, sum_actual=0.0, sum_abs_error=0.0, transitions=[]
            )

        sum_abs_err = sum(t.abs_error for t in transitions)
        sum_sq_err = sum(t.sq_error for t in transitions)
        sum_act = sum(t.actual for t in transitions)

        mae = sum_abs_err / n
        rmse = math.sqrt(sum_sq_err / n)
        wape = (sum_abs_err / sum_act * 100.0) if sum_act > 0 else 0.0

        pct_errors = [t.pct_error for t in transitions if t.pct_error is not None]
        mape_nonzero = (sum(pct_errors) / len(pct_errors)) if pct_errors else None

        return BenchmarkSummary(
            model_name=model_name,
            scenario=scenario,
            eval_count=n,
            mae=round(mae, 4),
            rmse=round(rmse, 4),
            mape_nonzero=round(mape_nonzero, 2) if mape_nonzero is not None else None,
            mape_valid_count=len(pct_errors),
            wape=round(wape, 2),
            sum_actual=round(sum_act, 4),
            sum_abs_error=round(sum_abs_err, 4),
            transitions=transitions
        )

    def compute_eda_statistics(self) -> Dict[str, Any]:
        """Compute comprehensive descriptive statistics across scenarios and quarters."""
        all_cpue = [float(r['provisional_cpue']) for r in self.scenario_a_rows]
        all_catch = [int(r['catch_kg']) for r in self.scenario_a_rows]
        complete_cpue = [float(r['provisional_cpue']) for r in self.scenario_a_rows if r['period_completeness'] == 'COMPLETE_CALENDAR_QUARTER']
        complete_catch = [int(r['catch_kg']) for r in self.scenario_a_rows if r['period_completeness'] == 'COMPLETE_CALENDAR_QUARTER']
        q1_excl_cpue = [float(r['provisional_cpue']) for r in self.scenario_b_rows if r['target_eligible'] == 'True']

        total_catch_all_20 = sum(all_catch)
        total_catch_19_complete = sum(complete_catch)
        q1_2022_catch = all_catch[0] if all_catch else 0
        q1_2022_pct_20 = round(q1_2022_catch / total_catch_all_20 * 100.0, 4) if total_catch_all_20 > 0 else 0.0
        q1_2022_pct_19 = round(q1_2022_catch / total_catch_19_complete * 100.0, 4) if total_catch_19_complete > 0 else 0.0

        # By quarter catch and cpue
        by_quarter: Dict[str, List[float]] = {'Q1': [], 'Q2': [], 'Q3': [], 'Q4': []}
        by_quarter_catch: Dict[str, int] = {'Q1': 0, 'Q2': 0, 'Q3': 0, 'Q4': 0}
        for r in self.scenario_a_rows:
            by_quarter_catch[r['quarter']] += int(r['catch_kg'])
            if r['period_completeness'] == 'COMPLETE_CALENDAR_QUARTER':
                by_quarter[r['quarter']].append(float(r['provisional_cpue']))

        q_stats: Dict[str, Any] = {}
        for q, vals in by_quarter.items():
            q_stats[q] = {
                "count": len(vals),
                "mean": round(sum(vals) / len(vals), 4) if vals else 0.0,
                "min": round(min(vals), 4) if vals else 0.0,
                "max": round(max(vals), 4) if vals else 0.0,
                "values": vals,
                "total_catch_kg": by_quarter_catch[q]
            }

        return {
            "all_20_rows": {
                "count": len(all_cpue),
                "total_catch_kg": total_catch_all_20,
                "mean_cpue": round(sum(all_cpue) / len(all_cpue), 4),
                "min_cpue": round(min(all_cpue), 4),
                "max_cpue": round(max(all_cpue), 4),
                "mean_catch_kg": round(total_catch_all_20 / len(all_catch), 2),
                "q1_2022_catch_kg": q1_2022_catch,
                "q1_2022_pct_of_20_rows": q1_2022_pct_20,
                "remaining_19_quarters_catch_kg": total_catch_all_20 - q1_2022_catch,
                "by_quarter_catch_kg": by_quarter_catch
            },
            "scenario_a_complete_19": {
                "count": len(complete_cpue),
                "total_catch_kg": total_catch_19_complete,
                "mean": round(sum(complete_cpue) / len(complete_cpue), 4),
                "min": round(min(complete_cpue), 4),
                "max": round(max(complete_cpue), 4),
                "median": round(sorted(complete_cpue)[len(complete_cpue)//2], 4),
                "q1_2022_pct_of_19_complete": q1_2022_pct_19,
                "remaining_18_complete_quarters_catch_kg": total_catch_19_complete - q1_2022_catch
            },
            "scenario_b_eligible_18": {
                "count": len(q1_excl_cpue),
                "mean": round(sum(q1_excl_cpue) / len(q1_excl_cpue), 4),
                "min": round(min(q1_excl_cpue), 4),
                "max": round(max(q1_excl_cpue), 4),
                "median": round(sorted(q1_excl_cpue)[len(q1_excl_cpue)//2], 4)
            },
            "by_quarter_seasonality": q_stats
        }


if __name__ == "__main__":
    bm = BaselineBenchmarker()
    bm.load_data()
    res = bm.run_all_benchmarks()
    eda = bm.compute_eda_statistics()

    print("=== BENCHMARK RESULTS ===")
    for sc, models in res.items():
        print(f"\n--- {sc} ---")
        for m_name, s in models.items():
            print(f"  {m_name:30s} | N={s.eval_count:2d} | MAE={s.mae:7.4f} | RMSE={s.rmse:7.4f} | WAPE={s.wape:6.2f}% | MAPE={s.mape_nonzero}")

    print("\n=== EDA SUMMARY ===")
    print("Scenario A Complete 19 Quarters:", eda["scenario_a_complete_19"])
    print("Scenario B Eligible 18 Quarters:", eda["scenario_b_eligible_18"])

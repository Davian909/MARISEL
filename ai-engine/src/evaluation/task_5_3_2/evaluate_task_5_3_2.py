"""Chronological backtesting and evaluation for MARISEL Task 5.3.2.

Evaluates Robust_Damped_Trend and compares against Huber_Robust_AR1, Historical_Median,
and Naive_Persistence across expanding windows [8, 10, 12] and horizons [1..5].

Outputs:
4. damped_trend_rolling_origin_predictions.csv
5. damped_trend_horizon_metrics.csv
6. damped_trend_balanced_cohort_metrics.csv
"""

import os
import sys
import pandas as pd
import numpy as np

ROOT_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), "../../../../"))
AI_ENGINE_DIR = os.path.join(ROOT_DIR, "ai-engine")
sys.path.insert(0, AI_ENGINE_DIR)

from src.forecasting.task_5_3_2.robust_damped_trend import RobustDampedTrend

DATA_TASK_43 = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_4_3")
DATA_TASK_5 = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_5")
DATA_TASK_532 = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_5_3_2")


def run():
    print("Running Task 5.3.2 chronological evaluation...")

    # Load historical series
    df_scen_a = pd.read_csv(os.path.join(DATA_TASK_43, "scenario_A_quarterly_cpue.csv"))
    cpue_map = dict(zip(df_scen_a["time_index"], df_scen_a["provisional_cpue"]))
    period_map = dict(zip(df_scen_a["time_index"], df_scen_a["period_id"]))

    # Load existing rolling origin predictions for the 3 models
    df_existing_rolling = pd.read_csv(os.path.join(DATA_TASK_5, "rolling_origin_predictions.csv"))
    target_models = ["Huber_Robust_AR1", "Historical_Median", "Naive_Persistence"]
    df_existing_sub = df_existing_rolling[df_existing_rolling["model"].isin(target_models)].copy()

    # Generate rolling origin predictions for Robust_Damped_Trend
    damped_rolling_rows = []

    windows = [8, 10, 12]
    scenarios = ["Scenario_A", "Scenario_B", "Scenario_B2"]
    horizons = [1, 2, 3, 4, 5]

    for sc in scenarios:
        for w in windows:
            for T in range(w, 19):
                # Construct training indices up to T
                if sc == "Scenario_B2":
                    train_indices = [t for t in range(1, T + 1) if t != 17]
                else:
                    train_indices = [t for t in range(1, T + 1)]

                if len(train_indices) < 2:
                    continue

                train_t = train_indices
                train_y = [cpue_map[t] for t in train_t]

                model = RobustDampedTrend(phi=0.90)
                model.fit(train_t, train_y, T_origin=T)

                for h in horizons:
                    target_idx = T + h
                    if target_idx > 19:
                        continue  # Index 20 is Q4 2026, excluded

                    actual_val = cpue_map[target_idx]
                    pred_res = model.predict([h], phi=0.90)[0]
                    pred_val = pred_res["predicted_cpue_kg_per_trip"]

                    err = pred_val - actual_val
                    abs_err = abs(err)
                    sq_err = err ** 2
                    pct_err = (err / actual_val * 100.0) if actual_val > 0 else np.nan

                    # Eligibility logic
                    target_eligible = True
                    eval_eligible = True
                    excl_reason = "NONE"

                    if sc == "Scenario_B":
                        if target_idx == 17:
                            target_eligible = False
                            eval_eligible = False
                            excl_reason = "SCENARIO_B_Q1_2026_TARGET_EXCLUDED"
                    elif sc == "Scenario_B2":
                        if target_idx == 17:
                            target_eligible = False
                            eval_eligible = False
                            excl_reason = "SCENARIO_B2_Q1_2026_TARGET_EXCLUDED"
                        elif T == 17:
                            eval_eligible = False
                            excl_reason = "SCENARIO_B2_Q1_2026_LAG_ORIGIN_EXCLUDED"

                    damped_rolling_rows.append({
                        "scenario": sc,
                        "model": "Robust_Damped_Trend",
                        "training_window_size": w,
                        "origin_index": T,
                        "origin_period": period_map[T],
                        "horizon": h,
                        "target_index": target_idx,
                        "target_period": period_map[target_idx],
                        "actual": actual_val,
                        "predicted": pred_val,
                        "error": round(err, 4),
                        "abs_error": round(abs_err, 4),
                        "sq_error": round(sq_err, 4),
                        "pct_error": round(pct_err, 4) if np.isfinite(pct_err) else np.nan,
                        "target_eligible": target_eligible,
                        "evaluation_eligible": eval_eligible,
                        "exclusion_reason": excl_reason
                    })

    df_damped_rolling = pd.DataFrame(damped_rolling_rows)

    # Combine into 4-model rolling origin predictions
    df_all_rolling = pd.concat([df_existing_sub, df_damped_rolling], ignore_index=True)
    df_all_rolling.to_csv(
        os.path.join(DATA_TASK_532, "damped_trend_rolling_origin_predictions.csv"), index=False
    )
    print(f"All rolling predictions saved: {len(df_all_rolling)} rows.")

    # 5. Compute Horizon Evaluation Metrics across all 4 models
    def compute_metrics_table(df_source, group_cols):
        records = []
        for keys, group in df_source.groupby(group_cols):
            eval_sub = group[group["evaluation_eligible"] == True]
            count = len(eval_sub)
            if count == 0:
                continue

            sum_actual = eval_sub["actual"].sum()
            sum_abs_err = eval_sub["abs_error"].sum()
            mae = eval_sub["abs_error"].mean()
            rmse = np.sqrt(eval_sub["sq_error"].mean())
            wape = (sum_abs_err / sum_actual * 100.0) if sum_actual > 0 else np.nan

            nonzero_sub = eval_sub[eval_sub["actual"] > 0]
            mape_nonzero = nonzero_sub["pct_error"].abs().mean() if len(nonzero_sub) > 0 else np.nan
            mape_count = len(nonzero_sub)
            med_abs_err = eval_sub["abs_error"].median()
            mean_bias = eval_sub["error"].mean()

            row_dict = dict(zip(group_cols, keys))
            row_dict.update({
                "eval_count": count,
                "mae": round(mae, 4),
                "rmse": round(rmse, 4),
                "wape_pct": round(wape, 2),
                "mape_nonzero_pct": round(mape_nonzero, 2) if np.isfinite(mape_nonzero) else np.nan,
                "mape_count": mape_count,
                "median_abs_error": round(med_abs_err, 4),
                "mean_bias": round(mean_bias, 4),
                "sum_actual": round(sum_actual, 4),
                "sum_abs_error": round(sum_abs_err, 4)
            })
            records.append(row_dict)
        return pd.DataFrame(records)

    horizon_cols = ["scenario", "model", "training_window_size", "horizon"]
    df_horizon_metrics = compute_metrics_table(df_all_rolling, horizon_cols)
    df_horizon_metrics.to_csv(
        os.path.join(DATA_TASK_532, "damped_trend_horizon_metrics.csv"), index=False
    )
    print(f"Horizon metrics saved: {len(df_horizon_metrics)} rows.")

    # 6. Compute Balanced Cohort Metrics (Origins T in [w, 14] for which all h=1..5 are available)
    # Filter to balanced origins where target_idx <= 19 for all h in [1..5], i.e., T <= 14
    df_balanced_sub = df_all_rolling[
        (df_all_rolling["origin_index"] <= 14) &
        (df_all_rolling["evaluation_eligible"] == True)
    ].copy()

    balanced_cols = ["scenario", "model", "training_window_size", "horizon"]
    df_balanced_metrics = compute_metrics_table(df_balanced_sub, balanced_cols)

    # Also compute aggregate across all horizons for the balanced cohort
    balanced_agg_cols = ["scenario", "model", "training_window_size"]
    df_balanced_agg = compute_metrics_table(df_balanced_sub, balanced_agg_cols)
    df_balanced_agg["horizon"] = "ALL_HORIZONS_BALANCED"

    df_balanced_all = pd.concat([df_balanced_metrics, df_balanced_agg], ignore_index=True)
    df_balanced_all.to_csv(
        os.path.join(DATA_TASK_532, "damped_trend_balanced_cohort_metrics.csv"), index=False
    )
    print(f"Balanced cohort metrics saved: {len(df_balanced_all)} rows.")

    print("Task 5.3.2 evaluation completed successfully.")


if __name__ == "__main__":
    run()

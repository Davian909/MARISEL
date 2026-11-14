"""Generate Task 5.3.2 2027 forecasts and model comparison datasets.

Outputs:
1. robust_damped_trend_forecasts.csv
2. all_model_comparison_forecasts.csv (4 models x 3 scenarios x 4 quarters = 48 rows)
3. damped_trend_recursive_bridge.csv (4 models x 3 scenarios = 12 rows)
4. damped_trend_training_ledger.csv
5. damped_trend_parameter_sensitivity.csv
6. damped_trend_outlier_sensitivity.csv
7. damped_trend_scenario_comparison.csv
"""

import os
import sys
import json
import pandas as pd
import numpy as np

# Ensure path
ROOT_DIR = os.path.abspath(os.path.join(os.path.dirname(__file__), "../../../../"))
AI_ENGINE_DIR = os.path.join(ROOT_DIR, "ai-engine")
sys.path.insert(0, AI_ENGINE_DIR)

from src.forecasting.task_5_3_2.robust_damped_trend import RobustDampedTrend

DATA_TASK_43 = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_4_3")
DATA_TASK_53 = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_5_3")
DATA_TASK_532 = os.path.join(AI_ENGINE_DIR, "data", "processed", "task_5_3_2")

os.makedirs(DATA_TASK_532, exist_ok=True)


def run():
    print("Generating Task 5.3.2 forecasts and comparisons...")

    # 1. Load historical series
    df_scen_a = pd.read_csv(os.path.join(DATA_TASK_43, "scenario_A_quarterly_cpue.csv"))
    complete_a = df_scen_a[df_scen_a["time_index"] <= 19].copy()

    # Load existing 3 models from Task 5.3
    df_existing_forecasts = pd.read_csv(os.path.join(DATA_TASK_53, "exploratory_2027_forecasts.csv"))
    df_existing_bridge = pd.read_csv(os.path.join(DATA_TASK_53, "forecast_recursive_bridge_2026_q4.csv"))

    # Reference 2025 CPUE
    ref_2025 = {
        "Q1": 0.6672,
        "Q2": 5.6176,
        "Q3": 18.1461,
        "Q4": 2.6044
    }

    # Quarters definition
    quarters_2027 = [
        {"period_id": "2027-Q1", "quarter": "Q1", "horizon": 2, "month_label": "Maret 2027"},
        {"period_id": "2027-Q2", "quarter": "Q2", "horizon": 3, "month_label": "Juni 2027"},
        {"period_id": "2027-Q3", "quarter": "Q3", "horizon": 4, "month_label": "September 2027"},
        {"period_id": "2027-Q4", "quarter": "Q4", "horizon": 5, "month_label": "Desember 2027"},
    ]

    # Scenarios training subsets
    scenario_training = {
        "Scenario_A": complete_a.copy(),
        "Scenario_B": complete_a.copy(),
        "Scenario_B2": complete_a[complete_a["time_index"] != 17].copy()
    }

    # 2. Fit Robust Damped Trend model across scenarios
    damped_models = {}
    training_ledger_rows = []

    for sc_name, train_data in scenario_training.items():
        t_list = train_data["time_index"].tolist()
        y_list = train_data["provisional_cpue"].tolist()
        model = RobustDampedTrend(phi=0.90)
        model.fit(t_list, y_list, T_origin=19)
        damped_models[sc_name] = model

        # Record training ledger
        for _, row in train_data.iterrows():
            training_ledger_rows.append({
                "scenario": sc_name,
                "model_name": "Robust_Damped_Trend",
                "time_index": int(row["time_index"]),
                "period_id": row["period_id"],
                "catch_kg": row["catch_kg"],
                "derived_trips": row["derived_trips"],
                "provisional_cpue": row["provisional_cpue"],
                "included_in_theil_sen_fit": True,
                "theil_sen_slope_b": round(model.slope_b, 6),
                "robust_intercept_a": round(model.intercept_a, 6),
                "origin_level_T": round(model.level_T, 6),
                "total_valid_pairs": model.n_pairs
            })

    # Save training ledger
    pd.DataFrame(training_ledger_rows).to_csv(
        os.path.join(DATA_TASK_532, "damped_trend_training_ledger.csv"), index=False
    )

    # 3. Generate forecasts for Robust_Damped_Trend
    damped_forecast_rows = []
    damped_bridge_rows = []

    for sc_name, model in damped_models.items():
        # Predict horizons 1..5
        preds = model.predict([1, 2, 3, 4, 5], phi=0.90)
        bridge_pred = [p for p in preds if p["horizon"] == 1][0]
        q_preds = [p for p in preds if p["horizon"] >= 2]

        # Record bridge (h=1, 2026-Q4)
        damped_bridge_rows.append({
            "scenario": sc_name,
            "model_name": "Robust_Damped_Trend",
            "forecast_origin": "2026-Q3",
            "origin_index": 19,
            "origin_cpue": 2.5611,
            "horizon": 1,
            "bridge_period": "2026-Q4",
            "predicted_bridge_cpue_kg_per_trip": bridge_pred["predicted_cpue_kg_per_trip"],
            "unconstrained_forecast": bridge_pred["unconstrained_forecast"],
            "actual_october_only_reference_kg_per_trip": 1.1140,
            "theil_sen_slope": round(model.slope_b, 6),
            "origin_level_T": round(model.level_T, 6),
            "status": "RECURSIVE_BRIDGE_UNOBSERVED_STATE",
            "notes": "Full-quarter equivalent recursive bridge for Robust_Damped_Trend; not complete-quarter actual"
        })

        # Record 2027 forecasts
        for q_info, p_info in zip(quarters_2027, q_preds):
            pred_val = p_info["predicted_cpue_kg_per_trip"]
            ref_val = ref_2025[q_info["quarter"]]
            abs_change = round(pred_val - ref_val, 4)
            pct_change = round(((pred_val - ref_val) / ref_val) * 100.0, 2)

            damped_forecast_rows.append({
                "scenario": sc_name,
                "model_name": "Robust_Damped_Trend",
                "forecast_origin": "2026-Q3",
                "forecast_year": 2027,
                "forecast_quarter": q_info["quarter"],
                "period_id": q_info["period_id"],
                "horizon": q_info["horizon"],
                "predicted_cpue_kg_per_trip": pred_val,
                "unconstrained_prediction": p_info["unconstrained_forecast"],
                "is_non_negative_clamped": p_info["is_non_negative_clamped"],
                "phi_parameter": 0.90,
                "theil_sen_slope_b": round(model.slope_b, 6),
                "robust_intercept_a": round(model.intercept_a, 6),
                "origin_level_T": round(model.level_T, 6),
                "reference_period_2025": f"2025-{q_info['quarter']}",
                "reference_cpue_2025": ref_val,
                "absolute_change_vs_2025": abs_change,
                "percentage_change_vs_2025": pct_change,
                "model_status": "EXPLORATORY_DAMPED_TREND",
                "interpretation_note": f"Damped trend projection (h={q_info['horizon']}) with Theil-Sen slope b={model.slope_b:.4f}"
            })

    # Save Robust Damped Trend specific forecasts
    df_damped_forecasts = pd.DataFrame(damped_forecast_rows)
    df_damped_forecasts.to_csv(
        os.path.join(DATA_TASK_532, "robust_damped_trend_forecasts.csv"), index=False
    )

    # 4. Combine all 4 models into all_model_comparison_forecasts.csv (48 rows)
    all_comparison_rows = []

    # Add existing 3 models (36 rows)
    for _, r in df_existing_forecasts.iterrows():
        sc = r["scenario"]
        m = r["model_name"]
        q = r["forecast_quarter"]
        p_id = r["period_id"]
        h = int(r["horizon"])
        pred_val = float(r["predicted_cpue_kg_per_trip"])
        ref_val = ref_2025[q]
        abs_change = round(pred_val - ref_val, 4)
        pct_change = round(((pred_val - ref_val) / ref_val) * 100.0, 2)

        all_comparison_rows.append({
            "scenario": sc,
            "model_name": m,
            "forecast_origin": "2026-Q3",
            "forecast_year": 2027,
            "forecast_quarter": q,
            "period_id": p_id,
            "horizon": h,
            "predicted_cpue_kg_per_trip": pred_val,
            "reference_period_2025": f"2025-{q}",
            "reference_cpue_2025": ref_val,
            "absolute_change_vs_2025": abs_change,
            "percentage_change_vs_2025": pct_change,
            "model_type": "Existing_Task_5" if m != "Robust_Damped_Trend" else "New_Task_5_3_2",
            "model_status": r["model_status"]
        })

    # Add Robust Damped Trend (12 rows)
    for r in damped_forecast_rows:
        all_comparison_rows.append({
            "scenario": r["scenario"],
            "model_name": r["model_name"],
            "forecast_origin": r["forecast_origin"],
            "forecast_year": r["forecast_year"],
            "forecast_quarter": r["forecast_quarter"],
            "period_id": r["period_id"],
            "horizon": r["horizon"],
            "predicted_cpue_kg_per_trip": r["predicted_cpue_kg_per_trip"],
            "reference_period_2025": r["reference_period_2025"],
            "reference_cpue_2025": r["reference_cpue_2025"],
            "absolute_change_vs_2025": r["absolute_change_vs_2025"],
            "percentage_change_vs_2025": r["percentage_change_vs_2025"],
            "model_type": "New_Task_5_3_2",
            "model_status": r["model_status"]
        })

    df_all_comparisons = pd.DataFrame(all_comparison_rows)
    df_all_comparisons.to_csv(
        os.path.join(DATA_TASK_532, "all_model_comparison_forecasts.csv"), index=False
    )
    print(f"All model comparisons saved: {len(df_all_comparisons)} rows (expected 48).")

    # 5. Combine all 4 model bridges into damped_trend_recursive_bridge.csv (12 rows)
    all_bridge_rows = []
    # Add existing 9 bridge rows
    for _, r in df_existing_bridge.iterrows():
        all_bridge_rows.append({
            "scenario": r["scenario"],
            "model_name": r["model_name"],
            "forecast_origin": r["forecast_origin"],
            "horizon": int(r["horizon"]),
            "bridge_period": r["bridge_period"],
            "predicted_bridge_cpue_kg_per_trip": float(r["predicted_bridge_cpue_kg_per_trip"]),
            "actual_october_only_reference_kg_per_trip": 1.1140,
            "status": r["status"],
            "notes": r["notes"]
        })
    # Add 3 Robust Damped Trend bridge rows
    for r in damped_bridge_rows:
        all_bridge_rows.append({
            "scenario": r["scenario"],
            "model_name": r["model_name"],
            "forecast_origin": r["forecast_origin"],
            "horizon": r["horizon"],
            "bridge_period": r["bridge_period"],
            "predicted_bridge_cpue_kg_per_trip": r["predicted_bridge_cpue_kg_per_trip"],
            "actual_october_only_reference_kg_per_trip": r["actual_october_only_reference_kg_per_trip"],
            "status": r["status"],
            "notes": r["notes"]
        })

    df_all_bridges = pd.DataFrame(all_bridge_rows)
    df_all_bridges.to_csv(
        os.path.join(DATA_TASK_532, "damped_trend_recursive_bridge.csv"), index=False
    )
    print(f"All bridge rows saved: {len(df_all_bridges)} rows (expected 12).")

    # 6. Parameter sensitivity for phi in [0.85, 0.90, 0.95]
    param_sens_rows = []
    for sc_name, model in damped_models.items():
        for phi_val in [0.85, 0.90, 0.95]:
            preds = model.predict([1, 2, 3, 4, 5], phi=phi_val)
            for p in preds:
                param_sens_rows.append({
                    "scenario": sc_name,
                    "model_name": "Robust_Damped_Trend",
                    "phi_parameter": phi_val,
                    "horizon": p["horizon"],
                    "period_id": "2026-Q4" if p["horizon"] == 1 else f"2027-Q{p['horizon']-1}",
                    "theil_sen_slope_b": round(model.slope_b, 6),
                    "origin_level_T": round(model.level_T, 6),
                    "cumulative_damping_factor": p["cumulative_damping_factor"],
                    "predicted_cpue_kg_per_trip": p["predicted_cpue_kg_per_trip"],
                    "unconstrained_forecast": p["unconstrained_forecast"]
                })
    pd.DataFrame(param_sens_rows).to_csv(
        os.path.join(DATA_TASK_532, "damped_trend_parameter_sensitivity.csv"), index=False
    )

    # 7. Outlier and window sensitivity
    outlier_sens_rows = []
    # Configurations:
    # 1. Full history (N=19)
    # 2. Exclude 2022-Q1 (N=18)
    # 3. Recent 12 quarters (indices 8..19)
    # 4. Recent 8 quarters (indices 12..19)
    configs = [
        {"config_name": "Full_History_N19", "data": complete_a},
        {"config_name": "Without_2022_Q1_Outlier_N18", "data": complete_a[complete_a["time_index"] != 1]},
        {"config_name": "Recent_12_Quarters", "data": complete_a[complete_a["time_index"] >= 8]},
        {"config_name": "Recent_8_Quarters", "data": complete_a[complete_a["time_index"] >= 12]}
    ]

    for cfg in configs:
        c_model = RobustDampedTrend(phi=0.90)
        c_model.fit(cfg["data"]["time_index"].tolist(), cfg["data"]["provisional_cpue"].tolist(), T_origin=19)
        preds = c_model.predict([1, 2, 3, 4, 5], phi=0.90)
        for p in preds:
            outlier_sens_rows.append({
                "config_name": cfg["config_name"],
                "sample_size": len(cfg["data"]),
                "theil_sen_slope_b": round(c_model.slope_b, 6),
                "robust_intercept_a": round(c_model.intercept_a, 6),
                "origin_level_T": round(c_model.level_T, 6),
                "horizon": p["horizon"],
                "period_id": "2026-Q4" if p["horizon"] == 1 else f"2027-Q{p['horizon']-1}",
                "predicted_cpue_kg_per_trip": p["predicted_cpue_kg_per_trip"],
                "unconstrained_forecast": p["unconstrained_forecast"],
                "extrapolates_historical_max": p["predicted_cpue_kg_per_trip"] > complete_a["provisional_cpue"].max()
            })
    pd.DataFrame(outlier_sens_rows).to_csv(
        os.path.join(DATA_TASK_532, "damped_trend_outlier_sensitivity.csv"), index=False
    )

    # 8. Scenario comparison table
    scen_comp_rows = []
    models = ["Huber_Robust_AR1", "Historical_Median", "Naive_Persistence", "Robust_Damped_Trend"]
    for m in models:
        for q_info in quarters_2027:
            p_id = q_info["period_id"]
            val_a = float(df_all_comparisons[(df_all_comparisons["model_name"] == m) & (df_all_comparisons["scenario"] == "Scenario_A") & (df_all_comparisons["period_id"] == p_id)]["predicted_cpue_kg_per_trip"].iloc[0])
            val_b = float(df_all_comparisons[(df_all_comparisons["model_name"] == m) & (df_all_comparisons["scenario"] == "Scenario_B") & (df_all_comparisons["period_id"] == p_id)]["predicted_cpue_kg_per_trip"].iloc[0])
            val_b2 = float(df_all_comparisons[(df_all_comparisons["model_name"] == m) & (df_all_comparisons["scenario"] == "Scenario_B2") & (df_all_comparisons["period_id"] == p_id)]["predicted_cpue_kg_per_trip"].iloc[0])

            max_v = max(val_a, val_b, val_b2)
            min_v = min(val_a, val_b, val_b2)
            spread = round(max_v - min_v, 4)

            scen_comp_rows.append({
                "model_name": m,
                "forecast_year": 2027,
                "forecast_quarter": q_info["quarter"],
                "horizon": q_info["horizon"],
                "period_id": p_id,
                "Scenario_A": val_a,
                "Scenario_B": val_b,
                "Scenario_B2": val_b2,
                "abs_diff_B_minus_A": round(val_b - val_a, 4),
                "abs_diff_B2_minus_A": round(val_b2 - val_a, 4),
                "max_scenario_spread": spread
            })
    pd.DataFrame(scen_comp_rows).to_csv(
        os.path.join(DATA_TASK_532, "damped_trend_scenario_comparison.csv"), index=False
    )

    print("Task 5.3.2 forecast generation completed successfully.")


if __name__ == "__main__":
    run()

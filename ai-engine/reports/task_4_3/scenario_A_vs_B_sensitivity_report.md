# MARISEL SMART CATCH FORECAST
## TASK 4.3 — SCENARIO SENSITIVITY REPORT: SCENARIO A VS B VS B2

**Document ID:** MARISEL-43-SENSITIVITY-REPORT  
**Date:** 2026-11-09  
**Focus:** Analytical Impact of Retaining vs Excluding Q1 2026 Zero Catch from Targets and Lag Origins  

---

### 1. Sensitivity Scenario Definitions

| Attribute | Scenario A (Primary Provisional) | Scenario B (Target Exclusion, Zero in History) | Scenario B2 (Zero Excluded Target & Lag Origin) |
| :--- | :--- | :--- | :--- |
| **Designation** | `SCENARIO_A_PRIMARY_PROVISIONAL` | `SCENARIO_B_TARGET_EXCLUSION_ZERO_RETAINED_AS_HISTORY` | `SCENARIO_B2_ZERO_EXCLUDED_FROM_TARGET_AND_LAG_ORIGIN` |
| **Q1 2026 Raw Record** | Preserved ($0$ kg, $721$ trips, CPUE = $0.0$). | Preserved ($0$ kg, $721$ trips, CPUE = $0.0$). | Preserved ($0$ kg, $721$ trips, CPUE = $0.0$). |
| **Target Status** | `target_eligible = True` | `target_eligible = False` | `target_eligible = False` |
| **Lag Origin Status** | `lag_origin_eligible = True` | `lag_origin_eligible = True` | `lag_origin_eligible = False` |
| **Q2 Substitution** | Strictly prohibited. | Strictly prohibited. | Strictly prohibited. |
| **Complete Observations** | 19 quarters (2022-Q1 to 2026-Q3). | 18 eligible targets. | 18 eligible targets. |
| **1-Step Target Pairs** | 18 evaluation transitions. | 17 evaluation transitions. | 16 evaluation transitions ($t=16\to17$ and $t=17\to18$ excluded). |

---

### 2. Quantitative Comparison of Benchmark Performance

| Candidate Baseline Model | Metric | Scenario A (N=18 / 15) | Scenario B (N=17 / 14) | Scenario B2 (N=16 / 14) | Sensitivity Impact Analysis |
| :--- | :--- | :---: | :---: | :---: | :--- |
| **Naive Persistence** | **MAE (kg/trip)** | **10.7961** | **11.2780** | **11.7196** | MAE rises because Q1-adjacent errors ($2.60$, $4.21$) are lower than dataset average ($10.80$). |
| | **RMSE (kg/trip)** | **31.0753** | **31.9700** | **32.9371** | RMSE rises as low-magnitude transitions are removed. |
| | **WAPE (%)** | **359.86%** | **355.04%** | **376.61%** | WAPE handles zero targets cleanly without division-by-zero. |
| | **MAPE (nonzero %)** | 1627.90% | 1627.90% | 1723.40% | Evaluated strictly on non-zero actual targets. |
| **Historical Mean** | **MAE (kg/trip)** | 24.8292 | 25.6370 | 26.8870 | Outlier inflation persists across all scenarios. |
| | **RMSE (kg/trip)** | 38.3152 | 39.3341 | 40.5219 | High RMSE driven by expanding mean distortion. |
| | **WAPE (%)** | 827.61% | 807.07% | 864.03% | Error significantly exceeds actual magnitude. |
| **Seasonal Naive** | **MAE (kg/trip)** | 13.1456 | 14.0369 | 14.0369 | Consistently underperforms Naive Persistence. |
| | **RMSE (kg/trip)** | 34.3089 | 35.5126 | 35.5126 | Higher error than persistence across all scenarios. |
| | **WAPE (%)** | 400.01% | 398.65% | 398.65% | Confirms absence of empirical annual seasonality. |

---

### 3. Key Findings on Q1 2026 Zero Sensitivity

1. **Error Metric Distortion:** Counter-intuitively, excluding Q1 2026 from targets (Scenario B) and further from lag origins (Scenario B2) steadily **increases** MAE from $10.80$ to $11.28$ to $11.72$ kg/trip. This occurs because the absolute errors associated with Q1 2026 ($|0 - 2.60| = 2.60$ and $|4.21 - 0| = 4.21$) are lower than the dataset-wide average error ($10.80$).
2. **Denominator Robustness:** Standard MAPE cannot evaluate zero actuals. WAPE evaluates cleanly across all scenarios.
3. **Biological Interpretation Guardrail:** Neither Scenario B nor B2 represents a "corrected biological observation." They are diagnostic sensitivity experiments.
4. **Task 5 Baseline Alignment:** Naive Persistence remains the benchmark champion across Scenarios A, B, and B2.

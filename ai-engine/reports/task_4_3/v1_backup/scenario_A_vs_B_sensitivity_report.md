# MARISEL SMART CATCH FORECAST
## TASK 4.3 — SCENARIO A VS SCENARIO B SENSITIVITY REPORT

**Document ID:** MARISEL-43-SENSITIVITY-REPORT  
**Date:** 2026-11-09  
**Focus:** Analytical Impact of Retaining vs Excluded Q1 2026 Zero Catch  

---

### 1. Sensitivity Scenario Definitions

| Attribute | Scenario A (Primary Provisional) | Scenario B (Q1 2026 Target Exclusion) |
| :--- | :--- | :--- |
| **Core Concept** | Retain Q1 2026 source zero in training targets. | Exclude Q1 2026 from training targets; test sensitivity. |
| **Q1 2026 Raw Record** | Preserved ($0$ kg, $721$ trips, CPUE = $0.0$). | Preserved ($0$ kg, $721$ trips, CPUE = $0.0$). |
| **Target Status** | `target_eligible = True` | `target_eligible = False` |
| **Q2 Substitution** | Strictly prohibited. | Strictly prohibited. |
| **Complete Observations** | 19 quarters (2022-Q1 to 2026-Q3). | 18 quarters (excluding 2026-Q1 from target). |
| **1-Step Target Pairs** | 18 evaluation transitions. | 17 evaluation transitions. |

---

### 2. Quantitative Comparison of Benchmark Performance

| Candidate Baseline Model | Metric | Scenario A (N=18 / 15) | Scenario B (N=17 / 14) | Absolute Impact of Q1 Zero |
| :--- | :--- | :---: | :---: | :---: |
| **Naive Persistence** | **MAE (kg/trip)** | 10.7961 | 11.2780 | +0.4819 (+4.46%) |
| | **RMSE (kg/trip)** | 31.0753 | 31.9700 | +0.8947 (+2.88%) |
| | **WAPE (%)** | 359.86% | 355.04% | −4.82% |
| | **MAPE (nonzero %)** | 1627.90% | 1627.90% | Identical (Q1 zero excluded from MAPE denominator) |
| **Historical Mean** | **MAE (kg/trip)** | 24.8292 | 25.6370 | +0.8078 (+3.25%) |
| | **RMSE (kg/trip)** | 38.3152 | 39.3341 | +1.0189 (+2.66%) |
| | **WAPE (%)** | 827.61% | 807.07% | −20.54% |
| **Seasonal Naive** | **MAE (kg/trip)** | 13.1456 | 14.0369 | +0.8913 (+6.78%) |
| | **RMSE (kg/trip)** | 34.3089 | 35.5126 | +1.2037 (+3.51%) |
| | **WAPE (%)** | 400.01% | 398.65% | −1.36% |

---

### 3. Key Findings on Q1 2026 Zero Sensitivity

1. **Error Metric Distortion:** Counter-intuitively, excluding Q1 2026 in Scenario B slightly **increases** MAE across all three models (e.g. Naive Persistence MAE rises from $10.80$ to $11.28$ kg/trip). This occurs because in 2026-Q1, the actual is 0 and the persistence prediction from 2025-Q4 is $2.60$ kg/trip, yielding an absolute error of only $2.60$. Since $2.60$ is lower than the dataset-wide mean error ($10.80$), removing this transition slightly raises the average error!
2. **Denominator Robustness:** In Scenario A, standard MAPE cannot evaluate 2026-Q1 because $	ext{actual} = 0$ (division by zero). Evaluated only on the 17 non-zero actuals, MAPE is $1627.90\%$. WAPE, by summing actuals across all quarters, evaluates cleanly at $359.86\%$ in Scenario A and $355.04\%$ in Scenario B.
3. **Conclusion for Task 5:** The Q1 2026 zero does not alter the fundamental ranking of baseline models (Naive Persistence consistently outperforms Historical Mean and Seasonal Naive in both scenarios). Both scenarios should be carried forward into exploratory AI benchmarking.

# MARISEL SMART CATCH FORECAST
## TASK 5.3 — MODEL PARAMETER AND FIT REPORT
### PARAMETER ESTIMATION, CONVERGENCE & FUNCTIONAL MECHANICS

**Document ID:** MARISEL-53-PARAM-FIT  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Primary Output Ledger:** `ai-engine/data/processed/task_5_3/forecast_model_parameters.csv`

---

### 1. Parameter Estimation Summary Table

The table below details parameter estimates, optimization convergence, and sample sizes for the three models across all scenarios:

| Scenario | Model Name | Category | Training Elements | Intercept ($c$) | Slope ($\phi$) | Optimization Status | Functional Behavior |
|---|---|---|:---:|:---:|:---:|:---:|---|
| **Scenario A** | `Huber_Robust_AR1` | Statistical Robust | 18 pairs | **`1.714603`** | **`-0.007740`** | `CONVERGED` | Robust location proxy ($\phi \approx 0$) |
| **Scenario A** | `Historical_Median` | Robust Baseline | 19 obs | **`1.203400`** | `0.000000` | `EXACT_ORDER` | Sample median of 19 quarters |
| **Scenario A** | `Naive_Persistence` | Benchmark | 1 obs | **`2.561100`** | `0.000000` | `EXACT_ORIGIN` | Flat persistence anchored to 2026-Q3 |
| **Scenario B** | `Huber_Robust_AR1` | Statistical Robust | 17 pairs | **`1.907535`** | **`-0.009252`** | `CONVERGED` | Robust location proxy ($\phi \approx 0$) |
| **Scenario B** | `Historical_Median` | Robust Baseline | 19 obs | **`1.203400`** | `0.000000` | `EXACT_ORDER` | Sample median of 19 quarters |
| **Scenario B** | `Naive_Persistence` | Benchmark | 1 obs | **`2.561100`** | `0.000000` | `EXACT_ORIGIN` | Flat persistence anchored to 2026-Q3 |
| **Scenario B2** | `Huber_Robust_AR1` | Statistical Robust | 16 pairs | **`1.710214`** | **`-0.007525`** | `CONVERGED` | Robust location proxy ($\phi \approx 0$) |
| **Scenario B2** | `Historical_Median` | Robust Baseline | 18 obs | **`1.882250`** | `0.000000` | `EXACT_ORDER` | Sample median of 18 quarters |
| **Scenario B2** | `Naive_Persistence` | Benchmark | 1 obs | **`2.561100`** | `0.000000` | `EXACT_ORIGIN` | Flat persistence anchored to 2026-Q3 |

---

### 2. Forensic Analysis of Parameter Behaviors

#### 2.1 Stability of Huber AR(1) Parameters
Across all three scenarios:
- The autoregressive slope $\phi$ remains **locked within $[-0.0093, -0.0075]$**.
- The slope magnitude $|\phi| < 0.01$ indicates that less than **$1\%$ of the variance** in $\hat{y}_{t+1}$ is explained by the prior quarter's CPUE.
- The intercept $c$ varies between **$1.71$ and $1.91$ kg/trip**. In Scenario B (where the zero-catch target is omitted from training), the intercept rises slightly ($+0.19$ kg/trip) because the zero value no longer exerts downward pull on the linear loss component.

#### 2.2 Sensitivity of Historical Median
- In Scenarios A and B, the median is calculated over the full $N=19$ complete quarters. The 10th sorted value is **`1.2034` kg/trip** (2024-Q2).
- In Scenario B2, 2026-Q1 ($0.0000$) is excluded from observations. With $N=18$, the median falls between sorted elements 9 ($1.2034$) and 10 ($2.5611$), shifting the median upward to **`1.8823` kg/trip** ($+0.6788$ kg/trip shift).

#### 2.3 Invariance of Naive Persistence
- `Naive_Persistence` depends strictly on the most recent complete quarter ($y_{2026\text{-Q3}} = 2.5611$ kg/trip).
- Because 2026-Q3 was an active valid observation under all three scenarios, Naive Persistence yields an identically invariant forecast of **`2.5611` kg/trip** regardless of scenario filtering.

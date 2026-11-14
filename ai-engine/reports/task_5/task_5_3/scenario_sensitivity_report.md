# MARISEL SMART CATCH FORECAST
## TASK 5.3 — SCENARIO SENSITIVITY REPORT
### COMPARATIVE ANALYSIS ACROSS SCENARIOS A, B, AND B2

**Document ID:** MARISEL-53-SCENARIO-SENSITIVITY  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Primary Dataset:** `ai-engine/data/processed/task_5_3/forecast_sensitivity_analysis.csv`

---

### 1. Sensitivity Analysis Across Modeling Scenarios

To assess the operational impact of the unverified source-reported zero catch in 2026-Q1, all three candidate models were projected across Scenario A (raw zero included), Scenario B (zero excluded as evaluation target), and Scenario B2 (zero excluded as target and lag origin).

#### Detailed Scenario Comparison Matrix (CPUE in kg/trip):
| Model Name | Forecast Quarter | Scenario A (Raw Baseline) | Scenario B (Target Omitted) | Scenario B2 (Target & Origin Omitted) | Spread ($B - A$) | Spread ($B2 - A$) | Maximum Scenario Spread | Sensitivity Classification |
|---|:---:|---:|---:|---:|---:|---:|---:|:---:|
| **`Huber_Robust_AR1`** | **Q1 2027** | 1.7015 | 1.8899 | 1.6975 | $+0.1884$ | $-0.0040$ | **`0.1924`** | **`LOW_STABLE`** |
| `Huber_Robust_AR1` | **Q2 2027** | 1.7014 | 1.8898 | 1.6975 | $+0.1884$ | $-0.0039$ | **`0.1923`** | **`LOW_STABLE`** |
| `Huber_Robust_AR1` | **Q3 2027** | 1.7014 | 1.8898 | 1.6975 | $+0.1884$ | $-0.0039$ | **`0.1923`** | **`LOW_STABLE`** |
| `Huber_Robust_AR1` | **Q4 2027** | 1.7014 | 1.8898 | 1.6975 | $+0.1884$ | $-0.0039$ | **`0.1923`** | **`LOW_STABLE`** |
| **`Historical_Median`** | **Q1 2027** | 1.2034 | 1.2034 | 1.8822 | $0.0000$ | $+0.6788$ | **`0.6788`** | **`MODERATE`** |
| `Historical_Median` | **Q2 2027** | 1.2034 | 1.2034 | 1.8822 | $0.0000$ | $+0.6788$ | **`0.6788`** | **`MODERATE`** |
| `Historical_Median` | **Q3 2027** | 1.2034 | 1.2034 | 1.8822 | $0.0000$ | $+0.6788$ | **`0.6788`** | **`MODERATE`** |
| `Historical_Median` | **Q4 2027** | 1.2034 | 1.2034 | 1.8822 | $0.0000$ | $+0.6788$ | **`0.6788`** | **`MODERATE`** |
| **`Naive_Persistence`** | **Q1 2027** | 2.5611 | 2.5611 | 2.5611 | $0.0000$ | $0.0000$ | **`0.0000`** | **`INVARIANT`** |
| `Naive_Persistence` | **Q2 2027** | 2.5611 | 2.5611 | 2.5611 | $0.0000$ | $0.0000$ | **`0.0000`** | **`INVARIANT`** |
| `Naive_Persistence` | **Q3 2027** | 2.5611 | 2.5611 | 2.5611 | $0.0000$ | $0.0000$ | **`0.0000`** | **`INVARIANT`** |
| `Naive_Persistence` | **Q4 2027** | 2.5611 | 2.5611 | 2.5611 | $0.0000$ | $0.0000$ | **`0.0000`** | **`INVARIANT`** |

---

### 2. Core Sensitivity Findings

1. **`Naive_Persistence` Absolute Invariance:**
   - Naive Persistence projects exclusively from the latest complete quarter ($y_{2026\text{-Q3}} = 2.5611$ kg/trip).
   - Because 2026-Q3 is identical across all three scenarios, Naive Persistence outputs are completely invariant (scenario spread = $0.0000$ kg/trip).

2. **`Huber_Robust_AR1` High Stability:**
   - The maximum spread across all scenarios for Huber AR(1) is only **$0.1924$ kg/trip** ($1.7015$ in Scenario A vs. $1.8899$ in Scenario B).
   - In Scenario B, removing the zero target slightly elevates the fitted intercept ($c = 1.91$ vs $1.71$), resulting in an upward shift of $+0.19$ kg/trip.
   - In Scenario B2, removing both the zero target and its role as a lag origin returns the intercept to $1.71$ kg/trip, matching Scenario A within $0.004$ kg/trip.
   - Classification: **`LOW_STABLE`**.

3. **`Historical_Median` Moderate Sensitivity:**
   - In Scenarios A and B, the median of 19 observations is **$1.2034$ kg/trip**.
   - In Scenario B2, removing the 2026-Q1 zero leaves 18 observations, which shifts the median upward to **$1.8823$ kg/trip** (a $+0.6788$ kg/trip spread).
   - Classification: **`MODERATE`**.

4. **Model Trajectory Convergence:**
   - Regardless of scenario filtering, all three models converge upon a narrow physical range (**$1.20$ to $2.56$ kg/trip**).
   - No scenario causes any model to predict negative catch rates, explosive growth, or structural collapse.

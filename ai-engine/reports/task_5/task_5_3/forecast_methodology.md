# MARISEL SMART CATCH FORECAST
## TASK 5.3 — EXPLORATORY FORECASTING METHODOLOGY
### RECURSIVE BRIDGE, MULTI-STEP PROJECTION & SCENARIO PROTOCOLS

**Document ID:** MARISEL-53-METHODOLOGY  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Primary Authoritative Source:** `ai-engine/data/raw/semua tahun (2).xlsx`  
**Forecast Origin:** `2026-Q3` (Index 19, Provisional CPUE = **2.5611 kg/trip**)  
**Forecast Horizons:** $h \in [1, 2, 3, 4, 5]$ ($h=1$ as recursive bridge, $h=2..5$ for 2027-Q1..Q4)

---

### 1. Forecast Origin & Historical Data Domain

The historical forecasting foundation comprises exactly **19 complete calendar quarters** (2022-Q1 through 2026-Q3):
- **Forecast Origin ($t = 19$):** **`2026-Q3`** (observed catch = 922 kg, effort = 360 trips, provisional CPUE = **2.5611 kg/trip**).
- **Partial Quarter Exclusion (2026-Q4):**
  The physical workbook record for 2026-Q4 represents **October 2026 only** (1 month of catch: 938 kg; annual allocated effort: 842 trips). It is missing November and December. In strict adherence to scientific time-series principles, 2026-Q4 is **strictly excluded** from complete-quarter model fitting and cannot serve as a valid observation origin.

---

### 2. The Recursive Bridge Protocol ($h=1 \implies \text{2026-Q4}$)

To generate forecasts for the four quarters of 2027 without lookahead contamination or temporal gaps, a **model-generated recursive bridge** was established:

$$\begin{aligned}
h=1 & : \hat{y}_{2026\text{-Q4}|2026\text{-Q3}} = f(y_{2026\text{-Q3}}) \quad \text{[Recursive Bridge Only]} \\
h=2 & : \hat{y}_{2027\text{-Q1}|2026\text{-Q3}} = f(\hat{y}_{2026\text{-Q4}|2026\text{-Q3}}) \\
h=3 & : \hat{y}_{2027\text{-Q2}|2026\text{-Q3}} = f(\hat{y}_{2027\text{-Q1}|2026\text{-Q3}}) \\
h=4 & : \hat{y}_{2027\text{-Q3}|2026\text{-Q3}} = f(\hat{y}_{2027\text{-Q2}|2026\text{-Q3}}) \\
h=5 & : \hat{y}_{2027\text{-Q4}|2026\text{-Q3}} = f(\hat{y}_{2027\text{-Q3}|2026\text{-Q3}})
\end{aligned}$$

#### Critical Methodological Safeguards:
1. **Never Substitute Actual October CPUE:** The partial October-only CPUE ($1.1140$ kg/trip) is **never substituted** into the recursive path.
2. **Bridge Unobserved Nature:** The bridge $\hat{y}_{2026\text{-Q4}}$ is a synthetic model-projected full-quarter equivalent; it is **never presented as an observed or completed quarterly catch rate**.
3. **Display Separation:** The bridge is preserved strictly in technical ledgers ([`forecast_recursive_bridge_2026_q4.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/data/processed/task_5_3/forecast_recursive_bridge_2026_q4.csv)) and is excluded from the four requested 2027 quarterly forecast cards.

---

### 3. Model Formulations & Parameter Mechanics

In accordance with Tasks 5.2.1 and 5.2.2 audit determinations, three candidate models are evaluated side-by-side:

#### Model 1: Huber_Robust_AR1 (Unscaled Empirical Formulation)
- **Formulation:** $\hat{y}_{t+1} = \max(0, c + \phi y_t)$.
- **Optimization:** Minimizes Huber loss $\sum \rho_\delta(y_{i+1} - [c + \phi y_i])$ with unstandardized $\delta = 1.345$.
- **Audit Characterization:** Due to 2022-Q1 leverage ($130.31$ kg/trip), the fitted slope collapses to near zero ($\phi \approx -0.007$). The model acts as an **adaptive robust location estimator**, not a dynamic autoregressive process.

#### Model 2: Historical_Median (Robust Location Baseline)
- **Formulation:** $\hat{y}_{t+h|t} = \text{median}(y_{1:t})$.
- **Characterization:** Non-parametric order statistic on eligible historical observations. Inherently resistant to extreme skewness and right-tail outliers.

#### Model 3: Naive_Persistence (Mandatory Reference Benchmark)
- **Formulation:** $\hat{y}_{t+h|t} = y_t = y_{2026\text{-Q3}} = \mathbf{2.5611\text{ kg/trip}}$.
- **Characterization:** Projects a constant flat line from the latest valid complete quarter.

---

### 4. Scenario-Specific Training Specifications

To assess sensitivity to the unverified source-reported zero catch in 2026-Q1, forecasts are generated across three distinct scenarios:

| Scenario | Definition & Observation Inclusion | Supervised Transition Pairs $(X, Y)$ | Historical Median Base |
|---|---|:---:|:---:|
| **Scenario A** | All 19 complete quarters retained, including 2026-Q1 zero. | 18 pairs (all chronological transitions) | 19 observations ($N=19$) |
| **Scenario B** | 2026-Q1 zero excluded from evaluation target pairs. | 17 pairs (pair targeting 2026-Q1 omitted) | 19 observations ($N=19$) |
| **Scenario C / B2** | 2026-Q1 zero excluded as target AND as lag origin. | 16 pairs (both transitions involving 2026-Q1 omitted) | 18 observations ($N=18$) |

All observation inclusions and supervised pairs are documented in [`forecast_training_observation_ledger.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/data/processed/task_5_3/forecast_training_observation_ledger.csv).

# MARISEL SMART CATCH FORECAST
## TASK 5.3.2 — EXPLORATORY 2027 FORECAST REPORT
### FOUR-MODEL QUARTERLY PROJECTIONS & SAME-QUARTER 2025 BENCHMARK EVALUATION

**Document ID:** MARISEL-532-FORECAST-REPORT  
**Date:** 2026-11-09  
**Role:** Senior Data Scientist, Fisheries Time-Series Forecaster, and Analytical Methodologist  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Forecast Origin:** `2026-Q3` (Index $T=19$, CPUE = **2.5611 kg/trip**)  
**Benchmark Reference:** Verified complete quarterly observations of calendar year **2025**

---

### 1. Complete Four-Model 2027 Projections Ledger (Scenario A)

All figures in **kg/trip**. Projections cover horizons $h=1$ through $h=5$:

| Forecast Period | Target Month | Horizon ($h$) | Huber Robust AR(1) | Historical Median | Naive Persistence | **Robust Damped Trend ($\phi=0.90$)** |
|:---:|:---:|:---:|---:|---:|---:|---:|
| **2026-Q4 (Bridge)** | *Oktober 2026* | $h=1$ | *1.6948* | *1.2034* | *2.5611* | ***1.1010*** |
| **2027-Q1** | **Maret 2027** | $h=2$ | **1.7015** | **1.2034** | **2.5611** | **1.0926** |
| **2027-Q2** | **Juni 2027** | $h=3$ | **1.7014** | **1.2034** | **2.5611** | **1.0851** |
| **2027-Q3** | **September 2027** | $h=4$ | **1.7014** | **1.2034** | **2.5611** | **1.0783** |
| **2027-Q4** | **Desember 2027** | $h=5$ | **1.7014** | **1.2034** | **2.5611** | **1.0722** |

*(Note: 2026-Q4 is the intermediate recursive bridge and is excluded from the four primary forecast cards).*

---

### 2. Reference Comparison Against Same Quarter in 2025

Differences are evaluated strictly against verified quarterly observations of calendar year 2025:
- **2025-Q1 Observed:** `0.6672` kg/trip
- **2025-Q2 Observed:** `5.6176` kg/trip
- **2025-Q3 Observed:** `18.1461` kg/trip
- **2025-Q4 Observed:** `2.6044` kg/trip

$$\Delta_{\text{abs}} = \hat{y}_{2027} - y_{2025}, \quad \Delta_{\%} = \frac{\hat{y}_{2027} - y_{2025}}{y_{2025}} \times 100\%$$

#### Reference Comparison Matrix (Scenario A):
| Target Quarter | 2025 Reference CPUE | Model Name | Projected 2027 CPUE | Absolute Change | Percentage Change | Reference Context & Seasonal Dynamics |
|:---:|---:|---|---:|---:|---:|---|
| **2027-Q1** | 0.6672 kg/trip | **`Robust_Damped_Trend`** | **1.0926** | **$+0.4254$** | **$+63.76\%$** | Compared to low seasonal trough in 2025 |
| | | `Huber_Robust_AR1` | 1.7015 | $+1.0343$ | $+155.02\%$ | Compared to low seasonal trough in 2025 |
| | | `Historical_Median` | 1.2034 | $+0.5362$ | $+80.37\%$ | Compared to low seasonal trough in 2025 |
| | | `Naive_Persistence` | 2.5611 | $+1.8939$ | $+283.86\%$ | Compared to low seasonal trough in 2025 |
| **2027-Q2** | 5.6176 kg/trip | **`Robust_Damped_Trend`** | **1.0851** | **$-4.5325$** | **$-80.68\%$** | Compared to high mid-year catch surge in 2025 |
| | | `Huber_Robust_AR1` | 1.7014 | $-3.9162$ | $-69.71\%$ | Compared to high mid-year catch surge in 2025 |
| | | `Historical_Median` | 1.2034 | $-4.4142$ | $-78.58\%$ | Compared to high mid-year catch surge in 2025 |
| | | `Naive_Persistence` | 2.5611 | $-3.0565$ | $-54.41\%$ | Compared to high mid-year catch surge in 2025 |
| **2027-Q3** | 18.1461 kg/trip | **`Robust_Damped_Trend`** | **1.0783** | **$-17.0678$** | **$-94.06\%$** | Compared to historical extreme outlier peak in 2025 |
| | | `Huber_Robust_AR1` | 1.7014 | $-16.4447$ | $-90.62\%$ | Compared to historical extreme outlier peak in 2025 |
| | | `Historical_Median` | 1.2034 | $-16.9427$ | $-93.37\%$ | Compared to historical extreme outlier peak in 2025 |
| | | `Naive_Persistence` | 2.5611 | $-15.5850$ | $-85.89\%$ | Compared to historical extreme outlier peak in 2025 |
| **2027-Q4** | 2.6044 kg/trip | **`Robust_Damped_Trend`** | **1.0722** | **$-1.5322$** | **$-58.83\%$** | Compared to moderate late-year landing rate in 2025 |
| | | `Huber_Robust_AR1` | 1.7014 | $-0.9030$ | $-34.67\%$ | Compared to moderate late-year landing rate in 2025 |
| | | `Historical_Median` | 1.2034 | $-1.4010$ | $-53.79\%$ | Compared to moderate late-year landing rate in 2025 |
| | | `Naive_Persistence` | 2.5611 | $-0.0433$ | $-1.66\%$ | High parity with Q4 2025 level |

---

### 3. Contextual Interpretation of Percentage Fluctuations

> [!TIP]
> **Understanding the Percentage Swings:**
> The large percentage swings across 2027 quarters ($+63.8\%$ in Q1 to $-94.1\%$ in Q3 for `Robust_Damped_Trend`) do **not** reflect erratic model instability. 
> 
> Rather, they occur because the empirical reference year 2025 exhibited extreme quarterly volatility ($0.67$ kg/trip in Q1 surging to $18.15$ kg/trip in Q3). When steady, trend-damped projections ($1.07$ to $1.09$ kg/trip) are compared against such volatile historical targets, large percentage shifts naturally emerge.
> 
> These values must always be communicated alongside their baseline context.

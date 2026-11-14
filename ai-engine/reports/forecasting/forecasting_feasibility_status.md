# MARISEL SMART CATCH FORECAST
## Task 2.3: Machine Learning & Forecasting Feasibility Status Report

- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)
- **Target Species:** Yellowstripe Scad (*Selaroides leptolepis*)
- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia
- **Date:** November 7, 2026 (Revised per Task 2.3 Metric Definition Correction)
- **Module:** AI Engine — Forecasting Readiness Audit

---

### 1. Executive Feasibility Matrix

| Modeling Category | Status | Supported? | Blocked? | Sample Size ($N$) | Data Frequency | Feasibility Summary |
| :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| **Historical Annual CPUE Analysis** | `FEASIBLE` | YES | `UNBLOCKED` | $N=4$ | Annual (2022-2025 complete, 2026 partial) | Historical trajectory profiling and year-to-year change tracking are mathematically sound for complete calendar years 2022-2025. |
| **Guarded Naive Forecast Baseline** | `FEASIBLE_AS_BENCHMARK` | YES | `UNBLOCKED` | $N=3$ | Annual Baseline | The persistence heuristic (y_hat_(t+1) = y_t) requires zero parameter estimation. |
| **Reliable Annual CPUE Machine Learning Forecast** | `NOT_ESTABLISHED` | NO | `BLOCKED` | $N=5$ | Annual | N=5 yields only 3 degrees of freedom for simple bivariate regressions and <=2 when environmental covariates are added. |
| **SARIMAX Seasonal Time-Series Model** | `NOT_JUSTIFIED_BY_CURRENT_DATA` | NO | `BLOCKED` | $N=5$ | Annual | Seasonal ARIMA requires multiple complete seasonal cycles (s=4 for quarterly data, requiring N >= 16-24 observations). |
| **Random Forest Regressor** | `NOT_JUSTIFIED_BY_CURRENT_DATA` | NO | `BLOCKED` | $N=5$ | Annual | Decision tree ensembles cannot learn generalizable decision splits on tabular data with N=5 (or N=4 after lag-1 feature construction). |
| **XGBoost Regressor** | `NOT_JUSTIFIED_BY_CURRENT_DATA` | NO | `BLOCKED` | $N=5$ | Annual | Gradient-boosted decision trees optimize second-order loss gradients across iterative validation splits. |
| **Quarterly CPUE Forecast (Q1, Q2, Q3, Q4)** | `BLOCKED_DUE_TO_LACK_OF_QUARTERLY_DATA` | NO | `BLOCKED` | $N=0$ | None (Zero Quarterly Records) | There are zero empirical quarterly observations in the research dataset. |

---

### 2. Corrected Naive Baseline Backtesting Evaluation (Task 2.3 Revision)

The rolling one-step backtesting evaluation separates comparable complete-year transitions from the 2026 partial year, with standard and relative percentage error formulations clearly delineated:

#### Scope A: Comparable Complete-Year Backtesting ($N=3$)
Includes only complete calendar-year transitions:
- **2023 from 2022:** Forecast: $40.51 \rightarrow$ Actual: $2.36$ kg/trip
  - Absolute Error: $|2.36 - 40.51| = 38.15 \text{ kg/trip}$
  - Standard APE (Actual Denominator): $\frac{38.15}{2.36} \times 100\% = \mathbf{1616.53\%}$
  - Forecast-Relative Deviation (Forecast Denominator): $\frac{38.15}{40.51} \times 100\% = 94.17\%$
- **2024 from 2023:** Forecast: $2.36 \rightarrow$ Actual: $0.85$ kg/trip
  - Absolute Error: $|0.85 - 2.36| = 1.51 \text{ kg/trip}$
  - Standard APE (Actual Denominator): $\frac{1.51}{0.85} \times 100\% = \mathbf{177.65\%}$
  - Forecast-Relative Deviation (Forecast Denominator): $\frac{1.51}{2.36} \times 100\% = 63.98\%$
- **2025 from 2024:** Forecast: $0.85 \rightarrow$ Actual: $1.39$ kg/trip
  - Absolute Error: $|1.39 - 0.85| = 0.54 \text{ kg/trip}$
  - Standard APE (Actual Denominator): $\frac{0.54}{1.39} \times 100\% = \mathbf{38.85\%}$
  - Forecast-Relative Deviation (Forecast Denominator): $\frac{0.54}{0.85} \times 100\% = 63.53\%$

**Aggregate Evaluation Metrics (Complete Years Only):**
- **Mean Absolute Error (MAE):** **$13.40 \text{ kg/trip}$**
- **Root Mean Squared Error (RMSE):** **$22.05 \text{ kg/trip}$**
- **Standard MAPE (Actual Denominators):** **$611.01\%$**
  $$\text{Standard MAPE} = \frac{1616.53\% + 177.65\% + 38.85\%}{3} = \mathbf{611.01\%}$$
- **Mean Absolute Forecast-Relative Deviation (Forecast Denominators):** **$73.90\%$**
  $$\text{MAFRD} = \frac{94.17\% + 63.98\% + 63.53\%}{3} = \mathbf{73.90\%}$$

> [!CAUTION]
> **Standard Metric Definition Warning:**
> Standard MAPE requires actual observed values as denominators. Because the fishery suffered an abrupt biological/operational collapse in 2023 (CPUE collapsed from $40.51$ down to $2.36$), using the small actual value ($2.36$) in the denominator produces a $1616.53\%$ error, resulting in a standard MAPE of **$611.01\%$**.
> The previous $73.90\%$ metric used forecast values as denominators and is therefore cataloged as `MEAN_ABSOLUTE_FORECAST_RELATIVE_DEVIATION`.

> [!WARNING]
> **Anti-Accuracy Inversion Mandate:**
> Three evaluation transitions ($N=3$) are strictly insufficient to claim statistically reliable predictive accuracy.
> **Do NOT convert any error metric into a misleading model accuracy percentage** (e.g. attempting to subtract MAPE from $100\%$).

#### Scope B: Partial-Year Experimental Comparison (2026 from 2025)
- **2026 from 2025:** Forecast from 2025 full-year: $1.39 \rightarrow$ Actual (Jan–Oct cumulative): $3.47$ kg/trip
  - Absolute Error: $2.08 \text{ kg/trip}$
  - Standard APE (Actual Denominator): $\frac{2.08}{3.47} \times 100\% = 59.94\%$
- **Classification:** `PARTIAL_PERIOD_NOT_COMPARABLE_TO_FULL_YEAR`
- **Rule:** Strictly excluded from full-year aggregate metrics (MAE, RMSE, MAPE) because a 10-month cumulative ratio cannot be statistically pooled with full 12-month annual periods.

---

### 3. Data Requirements for Machine Learning Upgrades

To transition the MARISEL forecasting engine from a statistical baseline to true Machine Learning (SARIMAX / XGBoost), the research team must acquire:
1. **Monthly Landing Series:** Minimum 36 consecutive months of yellowstripe scad landings from landing bases (PPN Karangantu, TPI Anyer).
2. **Standardized Fishing Effort:** Effort recorded by specific gear type to calculate Fishing Power Effort (FPE) indices.
3. **Synchronized Monthly Environmental Rasters:** Monthly composite SPL, Chlorophyll-a, and TSS layers for the Pulau Sangiang polygon.
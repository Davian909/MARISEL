# Model Readiness Assessment Report
# MARISEL Smart Catch Forecast — Task 4 & 4.1

**Report Generated:** 2026-11-07  
**Task:** Task 4.1 — Final Forecasting Methodology and Feasibility Correction  
**Prepared by:** Senior Machine Learning Engineer, Statistical Modeler & Data Auditor  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. PURPOSE & COMPARATIVE FRAMEWORK

This report evaluates the operational readiness and statistical viability of five candidate forecasting architectures for the MARISEL Smart Catch Forecast module, strictly evaluated against the **currently available empirical data** ($N=5$ annual observations, zero quarterly observations).

### Task 4.1 Methodological Revision
1. **Sample Size Evaluation:** Removes universal mathematical minimum assertions ($N \ge 8$, $N \ge 30-50$, $N \ge 50$) and evaluates models based on degrees of freedom, parameter counts, seasonal structures, chronological validation windows, and future covariate availability.
2. **Baseline Persistence Status:** The 2025 CPUE ($1.39\text{ kg/trip}$) is the last complete-year persistence reference, classified strictly as an **`EXPLORATORY_BASELINE_REFERENCE`**. It is not a validated one-year-ahead 2027 forecast, and operational 2027 prediction is blocked.

---

## 2. REVISED MODEL COMPARISON MATRIX

| Evaluation Dimension | 1. Naive Persistence | 2. Seasonal Naive | 3. SARIMAX | 4. Random Forest | 5. XGBoost |
|---|---|---|---|---|---|
| **Mathematical Formulation** | $\hat{y}_{t+h} = y_t$ | $\hat{y}_{t+h} = y_{t+h-m}$ | $\Phi(B)\nabla^d y_t = \Theta(B)\epsilon_t + \beta X_t$ | $\hat{y} = \frac{1}{B}\sum T_b(x)$ | $\hat{y}^{(m)} = \hat{y}^{(m-1)} + f_m(x)$ |
| **Methodological Basis** | Last observed point | Corresponding season | Autoregressive moving average + exogenous covariates | Ensemble of orthogonal decision trees | Gradient-boosted shallow decision trees |
| **Current Data Availability** | $N=5$ annual points | $N=0$ quarterly points | $N=5$ annual points | $N=5$ annual points | $N=5$ annual points |
| **Readiness Status** | **EXPLORATORY_BASELINE_REFERENCE** | **BLOCKED_NO_QUARTERLY_DATA** | **NOT_JUSTIFIED_BY_CURRENT_DATA** | **NOT_JUSTIFIED_BY_CURRENT_DATA** | **NOT_JUSTIFIED_BY_CURRENT_DATA** |
| **Operational 2027 Forecast** | **BLOCKED** | **BLOCKED** | **BLOCKED** | **BLOCKED** | **BLOCKED** |
| **Quarterly Support** | No (Annual Only) | Feasible if genuine quarters exist | Feasible if genuine quarters exist | Feasible if genuine quarters exist | Feasible if genuine quarters exist |
| **Environmental Covariates** | None (Univariate) | None (Univariate) | Requires future $X_{t+h}$ | Requires future $X_{t+h}$ | Requires future $X_{t+h}$ |
| **Overfitting Evaluation** | Zero (Parameter-free) | Zero (Parameter-free) | Severe: Parameters exceed degrees of freedom | Severe: Leaf node isolation on N=3 transitions | Severe: Pseudo-residual memorization on N=3 |

---

## 3. IN-DEPTH ARCHITECTURAL EVALUATIONS

### 3.1 Model 1: Naive / Persistence Forecast
- **Status:** **`EXPLORATORY_BASELINE_REFERENCE`**
- **Methodological Evaluation:**  
  - Predicts the next period using the most recent observation ($y_{t+h} = y_t$).
  - **Task 4.1 Baseline Correction:**
    1. The 2025 complete calendar-year CPUE ($1.39\text{ kg/trip}$) is preserved as the **last complete-year persistence reference**.
    2. It must **not** be labeled as a validated one-year-ahead 2027 operational forecast. Predicting calendar-year 2027 from 2025 constitutes an unvalidated **two-year projection horizon** across an incomplete 2026 reporting period.
    3. The January–October 2026 cumulative CPUE ($3.47\text{ kg/trip}$) **cannot** be used as a full-calendar-year 2027 forecast origin due to non-equivalent observation periods.
    4. **Operational 2027 annual forecast is strictly blocked** until a defensible comparable forecast origin and target period are established.
- **Historical Backtesting Performance (Complete Years N=3):**
  - Standard MAPE: $611.01\%$ (using actuals as denominators).
  - MAE: $13.40\text{ kg/trip}$.
  - RMSE: $22.05\text{ kg/trip}$.

---

### 3.2 Model 2: Seasonal Naive Forecast
- **Status:** **`BLOCKED_NO_QUARTERLY_DATA`**
- **Methodological Evaluation:**  
  - Predicts each period from the most recent observation of the corresponding season ($\hat{y}_{Q_i, t} = y_{Q_i, t-1}$).
  - Feasibility is determined by:
    1. Availability of genuine empirical quarterly observations (currently zero).
    2. Seasonal period ($m=4$ for quarterly fisheries).
    3. Presence of repeated seasonal cycles.
    4. Availability of chronological rolling validation windows.
  - **Verdict:** Blocked due to absence of empirical quarterly records, not due to an arbitrary observation threshold.

---

### 3.3 Model 3: SARIMAX
- **Status:** **`NOT_JUSTIFIED_BY_CURRENT_DATA`**
- **Methodological Evaluation:**  
  - Evaluated on:
    1. **Parameter Count vs. Observations:** A standard SARIMAX model with order $(1,1,0)(1,0,0)_4$ and 3 exogenous environmental covariates requires estimating 5–6 parameters. On $N=5$ annual observations, parameters exceed sample size, resulting in non-convergence or singular covariance matrices.
    2. **Stationarity & Differencing:** Cannot test unit roots (ADF / KPSS tests) reliably on 5 data points.
    3. **Residual Diagnostics:** Ljung-Box test for white noise residuals cannot be computed.
    4. **Exogenous Predictor Requirement:** SARIMAX requires that future environmental predictors ($X_{t+h}$) be available at forecast time. Observed environmental data does not exist for 2027.
  - **Verdict:** Not justified by current data.

---

### 3.4 Model 4: Random Forest Regressor
- **Status:** **`NOT_JUSTIFIED_BY_CURRENT_DATA`**
- **Methodological Evaluation:**  
  - Evaluated on:
    1. **Usable Chronological Observations:** Only 3 comparable training transitions exist (2023, 2024, 2025).
    2. **Overfitting & Leaf Node Isolation:** With 3 training points and 3 environmental features, decision trees isolate single observations in terminal leaves, memorizing noise ($R^2 = 1.0$) and failing completely out-of-sample.
    3. **Temporal Leakage & Validation Windows:** Cannot construct meaningful rolling-origin train/validation splits.
  - **Verdict:** Not justified by current data.

---

### 3.5 Model 5: XGBoost Regressor
- **Status:** **`NOT_JUSTIFIED_BY_CURRENT_DATA`**
- **Methodological Evaluation:**  
  - Evaluated on:
    1. **Gradient Boosting Dynamics:** Iteratively boosting shallow trees on pseudo-residuals over 3 observations collapses immediately into catastrophic overfitting.
    2. **Generalization Performance:** Zero out-of-sample predictive validity can be demonstrated.
  - **Verdict:** Not justified by current data.

---

## 4. SCIENTIFIC INTEGRITY ENFORCEMENT

```
+-----------------------------------------------------------------------------------------+
|                              NO MODEL ACCURACY FABRICATION                              |
|                                                                                         |
|   1. No universal sample-size minimums are asserted as mathematical laws.              |
|   2. Models are evaluated strictly on parameter counts, degrees of freedom, and data.   |
|   3. 2025 persistence (1.39 kg/trip) is an EXPLORATORY BASELINE REFERENCE only.        |
|   4. Operational 2027 forecast is BLOCKED.                                              |
|                                                                                         |
|         NO ADVANCED MACHINE LEARNING MODEL IS JUSTIFIED BY CURRENT DATA                 |
+-----------------------------------------------------------------------------------------+
```

---

## 5. SUMMARY RECOMMENDATION

The MARISEL system must maintain the **Guarded Naive Persistence** as an exploratory baseline reference only. All operational forecasts for 2027 and quarterly projections remain blocked, and advanced algorithms are classified as `NOT_JUSTIFIED_BY_CURRENT_DATA`.

---
*Report end. See `forecasting_data_contract.md` for output schema specification.*

# MARISEL SMART CATCH FORECAST
## TASK 4.3.1 — BASELINE BENCHMARK PERFORMANCE & FORECAST HORIZON LIMITATIONS

**Document ID:** MARISEL-431-HORIZON-LIMITATIONS  
**Task:** Task 4.3.1 Data Output Integrity Audit & Methodological Correction  
**Focus:** 1-Step Backtest Constraints vs 5-Step Operational Forecast Targets; Metric Interpretation Guardrails  

---

### 1. The Horizon Disconnect: $h=1$ vs $h=5$

A critical methodological boundary in MARISEL is the distinction between:
1. **One-Step-Ahead Backtesting ($h=1$):**
   Evaluating candidate models on immediate sequential transitions ($y_t \to y_{t+1}$).
2. **Five-Step-Ahead Operational Forecasting ($h=5$):**
   Predicting 2027 quarters from the last calendar-complete observation (2026-Q3), which requires a multi-step recursive or direct horizon:
   - Step 1: Predict 2026-Q4 (bridge step across partial October-only data).
   - Step 2: Predict 2027-Q1 (March 2027).
   - Step 3: Predict 2027-Q2 (June 2027).
   - Step 4: Predict 2027-Q3 (September 2027).
   - Step 5: Predict 2027-Q4 (December 2027).

#### Scientific Limitation:
- **Naive Persistence ($\hat{y}_{t+1} = y_t$) is the champion baseline for ONE-STEP evaluation ONLY.**
- It is **not automatically the best 5-step forecasting method**.
- In multi-step recursive persistence, $\hat{y}_{t+h} = y_t$ for all $h \in [1, 5]$. If the origin $y_t$ is an extreme or anomalous observation (such as 2026-Q3 at $2.56$ kg/trip or 2026-Q1 at $0.0$), recursive persistence freezes that value across all 5 quarters without accounting for mean-reversion, effort cycles, or seasonal variance.
- One-step chronological backtesting **does not establish multi-step forecast reliability**.

---

### 2. Sample-Size & Training Window Constraints

1. **Expanding Window Origins ($t=1$ Initial Origin):**
   In the tested expanding-window protocol, the first evaluation step predicts 2022-Q2 ($t=2$) using only 2022-Q1 ($t=1$) as historical context. 
   - For Naive Persistence, a 1-sample origin is mathematically valid ($\hat{y}_2 = y_1$).
   - For Historical Mean, $\hat{y}_2 = y_1$, meaning Historical Mean is identical to Persistence at step 1.
   - For statistical and machine learning models in Task 5, fitting parameters on $t < 4$ is statistically unstable.
2. **Minimum Window Protocol for Task 5:**
   Task 5 must test alternative minimum training windows ($t_{\text{min}} = 4$ or $t_{\text{min}} = 8$) to ensure models possess sufficient degrees of freedom before parameter estimation.

---

### 3. Metric Interpretation & Integrity Guardrails

To prevent misrepresentation in stakeholder communications, the following metric interpretation rules are strictly enforced:

#### Rule 1: WAPE Above 100%
- Weighted Absolute Percentage Error is defined as:
  $$\text{WAPE} = \frac{\sum_{i=1}^n |y_i - \hat{y}_i|}{\sum_{i=1}^n y_i} \times 100\%$$
- In Scenario A, Naive Persistence achieved $\text{WAPE} = \mathbf{359.86\%}$.
- **Correct Interpretation:** The aggregate magnitude of prediction error exceeds the aggregate magnitude of actual observed CPUE by a factor of 3.6. This is common in time-series characterized by massive early spikes followed by near-zero baselines.
- **Prohibited Interpretation:** WAPE $> 100\%$ does NOT mean "negative accuracy" or an invalid metric calculation.

#### Rule 2: MAPE with Zero Actuals
- Mean Absolute Percentage Error is defined as:
  $$\text{MAPE} = \frac{1}{n} \sum_{i=1}^n \left|\frac{y_i - \hat{y}_i}{y_i}\right| \times 100\%$$
- When $y_i = 0$ (as in 2026-Q1), $\text{MAPE}$ is mathematically undefined (division by zero).
- In Task 4.3, MAPE was evaluated strictly on non-zero actual targets ($N=17$ in A, $N=17$ in B, $N=16$ in B2).
- **Enforcement:** Whenever MAPE is presented, it must be explicitly labelled as `MAPE_NONZERO_ONLY`.

#### Rule 3: Prohibition of Fabricated Universal Accuracy Percentages
- Under no circumstances may MAE, RMSE, WAPE, or MAPE be arbitrarily converted into a single "universal AI accuracy percentage" (e.g. claiming "$100\% - \text{WAPE}$" or claiming "MARISEL AI has 85% accuracy").
- All evaluation reports must present raw scale-dependent metrics (MAE, RMSE) alongside scale-independent metrics (WAPE) with sample counts.

---

### 4. Operational Forecast Blocking

No operational forecast for calendar year 2027 may be generated in this task or in Task 5 without explicit field validation and multi-step evaluation against simple baselines.

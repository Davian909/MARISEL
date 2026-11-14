# MARISEL SMART CATCH FORECAST
## TASK 5.2 — PREDICTION INTERVAL FEASIBILITY ASSESSMENT

**Document ID:** MARISEL-52-INTERVAL-FEASIBILITY-REPORT  
**Date:** 2026-11-09  
**Assessment Finding:** `PREDICTION_INTERVAL_NOT_RELIABLY_CALIBRATED`  

---

### 1. Methodological Criteria for Uncertainty Quantification

Scientific forecasting standards require that prediction intervals (e.g. 80% or 95% nominal bounds) possess demonstrated empirical coverage on historical validation folds before being presented to users or fishers.

---

### 2. Available Error Sample Size per Horizon

Under the chronological expanding-window backtesting protocol ($w_{	ext{min}} = 8$):
- Horizon $h=1$: **11 historical errors** ($N_1 = 11$).
- Horizon $h=2$: **10 historical errors** ($N_2 = 10$).
- Horizon $h=3$: **9 historical errors** ($N_3 = 9$).
- Horizon $h=4$: **8 historical errors** ($N_4 = 8$).
- Horizon $h=5$: **7 historical errors** ($N_5 = 7$).

When training windows are increased to $w_{	ext{min}} = 12$, horizon $h=5$ yields **only 3 historical error observations**.

---

### 3. Mathematical Assessment of Coverage Feasibility

1. **Non-Parametric Quantile Limitations:**
   - To estimate a non-parametric two-sided 95% prediction interval ($2.5\%$ and $97.5\%$ quantiles), order statistics require at least $\lceil 1 / 0.025 ceil = \mathbf{40	ext{ observations}}$.
   - With $N \le 11$, empirical quantiles cannot reach the tails without extreme and unverifiable parametric extrapolation.
2. **Parametric Gaussian Assumption Breakdown:**
   - Constructing Gaussian intervals $\hat{y} \pm 1.96 \hat{\sigma}_e$ assumes normal, homoscedastic, symmetric errors.
   - Because CPUE is non-negative and heavily skewed, Gaussian intervals frequently compute **negative lower bounds** (e.g. $\hat{y} = 2.5 \pm 5.2 \implies [-2.7, 7.7]$), which are biologically meaningless.
   - Truncating lower bounds at zero without adjusting the upper bound violates nominal coverage.

---

### 4. Definitive Recommendation

**Prediction intervals must remain strictly withheld from MARISEL operational interfaces.**

Declaring an uncalibrated 80% or 95% interval would give fishers a false sense of certainty regarding stock availability.

Status Classification: **`PREDICTION_INTERVAL_NOT_RELIABLY_CALIBRATED`**.

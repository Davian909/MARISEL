# MARISEL SMART CATCH FORECAST
## TASK 5.2 — OUTLIER SENSITIVITY & VARIANCE-STABILIZING REPORT (2022-Q1)

**Document ID:** MARISEL-52-OUTLIER-SENSITIVITY-REPORT  
**Date:** 2026-11-09  
**Target:** 2022-Q1 Catch Spike ($344,533$ kg catch, CPUE = $130.31$ kg/trip)  

---

### 1. The 2022-Q1 Influential Observation

The 2022-Q1 quarterly observation accounts for **86.20% of the entire 5-year catch** ($399,689$ kg) across all 20 rows. Its CPUE of $130.31$ kg/trip is more than 30 times larger than the post-collapse median ($1.20$ kg/trip).

Scientific integrity dictates that this record must **never be deleted, fabricated, or arbitrarily clipped**. Instead, models must be systematically tested for sensitivity to its presence.

---

### 2. Diagnostic Sensitivity Analysis: Retained vs Excluded from Training

To quantify the leverage exerted by 2022-Q1, models were evaluated under two training conditions:
- **Condition 1 (Primary):** 2022-Q1 retained in all historical training sets.
- **Condition 2 (Diagnostic Sensitivity):** 2022-Q1 excluded from model-training sets (training starts from 2022-Q2).

#### Quantitative Sensitivity Comparison ($w_{	ext{min}} = 8$, $h=1$):

| Candidate Model | Estimator Type | MAE with 2022-Q1 (kg/trip) | MAE without 2022-Q1 (kg/trip) | Sensitivity Delta | Outlier Robustness Rating |
| :--- | :--- | :---: | :---: | :---: | :--- |
| **Historical_Mean** | Sample Mean | **10.9092** | **3.0171** | **−7.8921 (−72.3%)** | ❌ **Extremely Fragile (Fails completely under spike)** |
| **Ridge_Linear** | Regularized OLS | 3.9696 | 3.6512 | −0.3184 (−8.0%) | ⚠️ Moderate Sensitivity |
| **AR1_Linear** | OLS | 3.1045 | 3.0514 | −0.0531 (−1.7%) | ✅ High Robustness |
| **Historical_Median** | Sample Median | **3.0183** | **3.0183** | **0.0000 (0.0%)** | 🏆 **Invariantly Robust (50% breakdown point)** |
| **Huber_Robust_AR1** | Huber Loss ($\delta=1.345$) | **2.9773** | **2.9641** | **−0.0132 (−0.4%)** | 🏆 **Invariantly Robust (M-estimator)** |

*Critical Insight:*
- `Historical_Mean` collapses under the outlier, incurring an error of $10.91$ kg/trip. Removing the single 2022-Q1 observation causes its error to plummet by $72.3\%$ to $3.02$ kg/trip.
- In contrast, `Historical_Median` and `Huber_Robust_AR1` are inherently invariant, achieving identical ~3.0 kg/trip performance regardless of the outlier.

---

### 3. Log1p Variance-Stabilizing Transformation Assessment

To test whether logarithmic transformation mitigates right-skewness:
- Transformation: $	ilde{y}_t = \log(1 + y_t)$ applied strictly within each training fold.
- Inverse Transformation: $\hat{y}_{t+h} = \max(0, \exp(\hat{	ilde{y}}_{t+h}) - 1)$ evaluated on original kg/trip scale.

#### Comparison: Linear vs Log1p AR(1):
- `AR1_Linear`: MAE = **3.1045 kg/trip**, RMSE = **5.2293 kg/trip**, WAPE = **94.27%**.
- `AR1_Log1p`: MAE = **3.0321 kg/trip**, RMSE = **5.4342 kg/trip**, WAPE = **92.08%**.

*Findings:*
- `AR1_Log1p` slightly reduces MAE by compressing high-variance peaks, but slightly increases RMSE due to back-transformation convexity ($\mathbb{E}[\exp(X)] \ge \exp(\mathbb{E}[X])$).
- Both linear and log1p formulations remain viable exploratory benchmarks.

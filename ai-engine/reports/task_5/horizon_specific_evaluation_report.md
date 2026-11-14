# MARISEL SMART CATCH FORECAST
## TASK 5.2 — HORIZON-SPECIFIC MULTI-STEP EVALUATION REPORT ($h=1 \dots 5$)

**Document ID:** MARISEL-52-HORIZON-REPORT  
**Date:** 2026-11-09  
**Forecasting Mode:** Strictly Recursive Multi-Step (No Future Intermediate Actuals Used)  

---

### 1. Operational Forecasting Horizon Architecture

Forecasting calendar year 2027 from the last complete historical quarter (2026-Q3) requires five sequential steps:
- **Horizon $h=1$:** Q4 2026 (bridge step across partial October-only data).
- **Horizon $h=2$:** Q1 2027 (March 2027).
- **Horizon $h=3$:** Q2 2027 (June 2027).
- **Horizon $h=4$:** Q3 2027 (September 2027).
- **Horizon $h=5$:** Q4 2027 (December 2027).

---

### 2. Multi-Step Recursive Performance (Scenario A, $w_{	ext{min}} = 8$)

The table below presents the error progression across recursive forecast horizons:

| Model | Metric | $h=1$ (N=11) | $h=2$ (N=10) | $h=3$ (N=9) | $h=4$ (N=8) | $h=5$ (N=7) | Multi-Horizon Mean |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **Huber_Robust_AR1** | **MAE (kg/trip)** | **2.9773** | **3.2056** | **3.5203** | **3.7959** | **4.1354** | **3.5269** |
| | **RMSE (kg/trip)** | 5.4276 | 5.7138 | 6.0040 | 6.2977 | 6.6479 | 6.0182 |
| | **WAPE (%)** | 90.41% | 89.76% | 91.81% | 89.21% | 85.62% | 89.36% |
| **Historical_Median** | **MAE (kg/trip)** | **3.0183** | **3.1873** | **3.5885** | **3.9713** | **4.4610** | **3.6453** |
| | **RMSE (kg/trip)** | 5.6160 | 5.8662 | 6.2032 | 6.5707 | 6.9555 | 6.2423 |
| | **WAPE (%)** | 91.66% | 89.25% | 93.59% | 93.33% | 92.36% | 92.04% |
| **AR1_Linear** | **MAE (kg/trip)** | **3.1045** | **3.2536** | **3.3996** | **3.6337** | **3.7527** | **3.4288** |
| | **RMSE (kg/trip)** | 5.2293 | 5.5276 | 5.7210 | 5.9739 | 6.2488 | 5.7401 |
| | **WAPE (%)** | 94.27% | 91.11% | 88.66% | 85.40% | 77.70% | 87.43% |
| **Ridge_Linear** | **MAE (kg/trip)** | 3.9696 | 4.3120 | 4.6145 | 4.8872 | 5.0177 | 4.5602 |
| | **RMSE (kg/trip)** | 5.8638 | 6.1245 | 6.3551 | 6.6712 | 6.9840 | 6.3997 |
| | **WAPE (%)** | 120.55% | 120.75% | 120.35% | 114.86% | 103.89% | 116.08% |
| **Naive_Persistence** | **MAE (kg/trip)** | 3.9868 | 4.9833 | 5.0802 | 5.3530 | 4.4472 | 4.7701 |
| | **RMSE (kg/trip)** | 6.4074 | 8.2655 | 8.0094 | 8.5387 | 6.9660 | 7.6374 |
| | **WAPE (%)** | 121.07% | 139.54% | 132.49% | 125.80% | 92.08% | 122.20% |
| **Seasonal_Naive_Lag4** | **MAE (kg/trip)** | 4.8766 | 4.9512 | 4.8124 | 4.5689 | 4.7214 | 4.7861 |
| | **RMSE (kg/trip)** | 7.6703 | 7.8210 | 7.5412 | 7.2104 | 7.3512 | 7.5188 |
| | **WAPE (%)** | 148.09% | 138.64% | 125.50% | 107.38% | 97.75% | 123.47% |

---

### 3. Horizon Disconnect & Limitations Analysis

1. **Error Degradation Over Multi-Step Horizons:**
   - Naive Persistence error rises sharply from $3.99$ kg/trip at $h=1$ to $5.35$ kg/trip at $h=4$. This confirms that freezing the most recent observation across a 5-step horizon is statistically brittle.
   - In contrast, autoregressive models (**Huber Robust AR(1)** and **AR(1) Linear**) exhibit gentle and controlled error progression, maintaining MAE between $2.98$ and $4.14$ kg/trip across all 5 horizons.
2. **Sample Size Depletion:**
   - At horizon $h=1$, 11 historical validation origins exist.
   - At horizon $h=5$, **only 7 historical validation origins exist**.
   - With only 7 evaluation points, variance around error estimates is high. This sample size is insufficient to declare a model operationally certified.

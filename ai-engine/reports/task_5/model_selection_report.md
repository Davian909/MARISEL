# MARISEL SMART CATCH FORECAST
## TASK 5.2 — EXPLORATORY MODEL SELECTION & BENCHMARK CHAMPION REPORT

**Document ID:** MARISEL-52-MODEL-SELECTION-REPORT  
**Date:** 2026-11-09  
**Decision Classification:** `EXPLORATORY_CHAMPION_CANDIDATE`  
**Operational Status:** `OPERATIONAL_FORECAST_NOT_VALIDATED`  

---

### 1. Selection Criteria & Policy Compliance

To select an exploratory champion candidate, models were evaluated against the 7 mandatory criteria of Section 4.2:
1. Evaluated on strictly comparable chronological origins.
2. Leakage-free transformations fitted only within training folds.
3. Demonstrable advantage over the primary benchmark (**Naive Persistence**).
4. Consistency across Scenarios A, B, and B2.
5. Explicit multi-step recursive forecasting performance ($h=1 \dots 5$).
6. Parameter complexity strictly justified by sample size.
7. No reliance on training error alone.

---

### 2. Comprehensive Model Ranking ($w_{	ext{min}} = 8$, Scenario A)

| Rank | Model Identity | Model Type | Parameters | $h=1$ MAE (kg/trip) | $h=1$ RMSE | Multi-Horizon Mean MAE ($h=1..5$) | Advantage vs Naive Persistence | Overall Assessment |
| :---: | :--- | :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| **1** | **Huber_Robust_AR1** | Statistical | 2 | **2.9773** | **5.4276** | **3.5269** | **−25.3% MAE** | 🏆 **Exploratory Champion Candidate** |
| **2** | **Historical_Median** | Baseline | 1 | **3.0183** | **5.6160** | **3.6453** | **−24.3% MAE** | 🥈 Robust Baseline Champion |
| **3** | **AR1_Log1p** | Statistical | 2 | **3.0321** | **5.4342** | **3.4788** | **−23.9% MAE** | 🥉 Strong Log-Scale Alternative |
| **4** | **AR1_Linear** | Statistical | 2 | **3.1045** | **5.2293** | **3.4288** | **−22.1% MAE** | Strong Linear Alternative |
| **5** | **Drift_Baseline** | Baseline | 1 | 3.7408 | 6.3552 | 4.0887 | −6.2% MAE | Moderate trend extrapolation |
| **6** | **Ridge_Linear** | Machine Learning | 3 | 3.9696 | 5.8638 | 4.5602 | −0.4% MAE | Parity with persistence |
| **7** | **Naive_Persistence** | Baseline | 0 | 3.9868 | 6.4074 | 4.7701 | 0.0% (Reference) | Primary historical benchmark |
| **8** | **Simple_Exponential_Smoothing** | Baseline | 2 | 4.0147 | 6.3339 | 4.7235 | +0.7% MAE | Marginally worse than persistence |
| **9** | **Seasonal_Naive_Lag4** | Baseline | 0 | 4.8766 | 7.6703 | 4.7861 | +22.3% MAE | Ineffective seasonal heuristic |
| **10** | **Historical_Mean** | Baseline | 1 | 10.9092 | 11.5814 | 10.7466 | +173.6% MAE | Severely distorted by 2022-Q1 |

---

### 3. Champion Designation & Scientific Findings

1. **Designation:**
   **`Huber_Robust_AR1`** is designated as the **Exploratory Champion Candidate** (`EXPLORATORY_CHAMPION_CANDIDATE`).
   - Achieves the lowest 1-step MAE (**2.9773 kg/trip**) and WAPE (**90.41%**).
   - Maintains superior multi-horizon stability ($h=1..5$ mean MAE = **3.5269 kg/trip** vs Persistence **4.7701 kg/trip**).
   - Invariant to the 2022-Q1 catch spike due to Huber M-estimation.
2. **Robust Baseline Alternative:**
   **`Historical_Median`** is designated as the primary robust baseline alternative. With only 1 parameter, it achieves an MAE of **3.0183 kg/trip**, providing an effortless, non-parametric heuristic that outperforms Naive Persistence by 24.3%.
3. **Operational Boundary:**
   Despite superior backtest performance, **operational deployment remains strictly blocked**:
   - Status: `OPERATIONAL_FORECAST_NOT_VALIDATED`.
   - Reason: The effort denominator is synthetically derived ($30/20/15/35\%$), and available validation origins at $h=5$ ($N=7$) are insufficient for commercial certification.

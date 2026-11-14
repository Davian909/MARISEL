# MARISEL SMART CATCH FORECAST
## TASK 5.2 — CHRONOLOGICAL BACKTESTING & EVALUATION REPORT

**Document ID:** MARISEL-52-BACKTESTING-REPORT  
**Date:** 2026-11-09  
**Protocol:** Expanding-Window Rolling-Origin Backtesting (Zero Future Leakage)  

---

### 1. Backtesting Protocol & Experimental Standards

To prevent data snooping, all model candidates were evaluated using strictly chronological expanding windows:
- **Origin Progression:** For each origin $t \in [w_{	ext{min}}, 18]$, models were fitted solely on $y_1 \dots y_t$.
- **Window Sensitivity:** Evaluated across initial minimum training windows $w_{	ext{min}} \in [8, 10, 12]$.
- **Leakage Prevention:** Fold-level transformations (such as `log1p`) were computed strictly within each training fold and inverted before computing evaluation metrics.
- **Scenarios Evaluated:**
  - `Scenario_A`: 2026-Q1 zero retained as evaluation target.
  - `Scenario_B`: 2026-Q1 zero excluded from evaluation targets, retained in historical inputs.
  - `Scenario_B2`: 2026-Q1 zero excluded from evaluation targets and excluded as lag origin.

---

### 2. One-Step-Ahead ($h=1$) Performance Comparison ($w_{	ext{min}} = 8$)

The table below summarizes performance across candidate models for $w_{	ext{min}} = 8$ ($N=11$ in Scenario A, $N=10$ in Scenario B, $N=9$ in Scenario B2):

| Candidate Model | Category | Scenario A MAE (kg/trip) | Scenario A RMSE | Scenario A WAPE (%) | Scenario B MAE (kg/trip) | Scenario B2 MAE (kg/trip) | Beats Naive Persistence (Scen A)? |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **Huber_Robust_AR1** | Statistical | **2.9773** | **5.4276** | **90.41%** | **3.1187** | **3.1548** | ✅ **YES** |
| **Historical_Median** | Baseline | **3.0183** | **5.6160** | **91.66%** | **3.2210** | **3.1973** | ✅ **YES** |
| **AR1_Log1p** | Statistical | **3.0321** | **5.4342** | **92.08%** | **3.1543** | **3.2139** | ✅ **YES** |
| **AR1_Linear** | Statistical | **3.1045** | **5.2293** | **94.27%** | **3.0836** | **3.3063** | ✅ **YES** |
| **Drift_Baseline** | Baseline | 3.7408 | 6.3552 | 113.60% | 4.1149 | 4.1040 | ✅ YES |
| **Ridge_Linear** | Machine Learning | 3.9696 | 5.8638 | 120.55% | 3.7506 | 4.0854 | ✅ YES |
| **Naive_Persistence** | Baseline (Champion) | 3.9868 | 6.4074 | 121.07% | 4.1250 | 4.1153 | — (Benchmark) |
| **Simple_Exponential_Smoothing** | Baseline | 4.0147 | 6.3339 | 121.92% | 4.0812 | 4.0852 | ❌ NO |
| **Seasonal_Naive_Lag4** | Baseline | 4.8766 | 7.6703 | 148.09% | 5.2975 | 5.7300 | ❌ NO |
| **Historical_Mean** | Baseline | 10.9092 | 11.5814 | 331.28% | 10.8905 | 11.4083 | ❌ NO (Severe Outlier Inflation) |

---

### 3. Key Findings on Window Sensitivity

1. **Why Baseline MAE Dropped from 10.80 to 3.99 kg/trip:**
   - In Task 4.3, Naive Persistence was evaluated with $w_{	ext{min}} = 1$. The very first transition ($2022	ext{-Q1} 	o 2022	ext{-Q2}$) produced an absolute error of $|0.56 - 130.31| = \mathbf{129.75	ext{ kg/trip}}$, inflating the average error across the entire series.
   - When training windows require $w_{	ext{min}} \ge 8$ (evaluating origins $t \ge 8$, which correspond to 2024–2026), this extreme initial transition is contained entirely within the training set, allowing realistic post-collapse CPUE benchmarking.
2. **Robustness of Sample Median and Huber AR(1):**
   - Both **Historical Median** (MAE $3.02$) and **Huber Robust AR(1)** (MAE $2.98$) achieve lower error than Naive Persistence (MAE $3.99$) because they naturally disregard the 2022-Q1 catch spike while preserving historical data integrity.

# MARISEL SMART CATCH FORECAST
## TASK 4.3 — BASELINE BENCHMARKING REPORT

**Document ID:** MARISEL-43-BENCHMARK-REPORT  
**Date:** 2026-11-09  
**Evaluation Protocol:** Strictly Chronological Expanding-Window Rolling-Origin Backtesting  

---

### 1. Benchmarking Protocol & Methodological Standards

- **Candidate Baselines Tested:**
  1. *Naive Persistence:* $\hat{y}_{t+1} = y_t$
  2. *Historical Mean:* $\hat{y}_{t+1} = \frac{1}{t}\sum_{i=1}^t y_i$
  3. *Seasonal Naive (Lag 4):* $\hat{y}_{t+1} = y_{t-3}$
- **Validation Constraints:**
  - Strictly chronological: no lookahead, no future information used.
  - No random train/test splits.
  - Evaluation performed separately on Scenario A (Q1 2026 zero included) and Scenario B (Q1 2026 target excluded).

---

### 2. Consolidated Performance Results

| Model Identity | Scenario | Eval Transitions (N) | MAE (kg/trip) | RMSE (kg/trip) | WAPE (%) | MAPE (actual > 0) |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: |
| **Naive Persistence** | **Scenario A** | **18** | **10.7961** | **31.0753** | **359.86%** | **1627.90%** |
| **Historical Mean** | **Scenario A** | 18 | 24.8292 | 38.3152 | 827.61% | 4332.27% |
| **Seasonal Naive** | **Scenario A** | 15 | 13.1456 | 34.3089 | 400.01% | 6131.95% |
| **Naive Persistence** | **Scenario B** | **17** | **11.2780** | **31.9700** | **355.04%** | **1627.90%** |
| **Historical Mean** | **Scenario B** | 17 | 25.6370 | 39.3341 | 807.07% | 4332.27% |
| **Seasonal Naive** | **Scenario B** | 14 | 14.0369 | 35.5126 | 398.65% | 6131.95% |

---

### 3. Model-by-Model Analysis

1. **Naive Persistence is the Best-Performing Baseline:**
   - In both Scenario A (MAE = 10.80) and Scenario B (MAE = 11.28), Naive Persistence achieves lower MAE, RMSE, and WAPE than Historical Mean and Seasonal Naive.
2. **Seasonal Naive Underperforms Persistence:**
   - Seasonal Naive incurs higher MAE (13.15 vs 10.80 kg/trip) and higher WAPE (400.0% vs 359.9%). This mathematically confirms that the series does not follow reliable lag-4 annual seasonal cycles.
3. **Historical Mean Fails Due to Outlier Inflation:**
   - The 2022-Q1 catch spike permanently inflates the expanding mean for multiple years, producing the highest errors across all metrics (MAE ~ 25 kg/trip).

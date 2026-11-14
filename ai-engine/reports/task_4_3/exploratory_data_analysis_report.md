# MARISEL SMART CATCH FORECAST
## TASK 4.3 — EXPLORATORY DATA ANALYSIS (EDA) REPORT

**Document ID:** MARISEL-43-EDA-REPORT  
**Date:** 2026-11-09  
**Target:** Yellowstripe Scad Provisional Catch and Effort Time-Series  

---

### 1. Catch Dynamics & Discrepancies Reconciliation

1. **Influential Observation in 2022-Q1:**
   - 2022-Q1 recorded $344,533$ kg of Yellowstripe scad. The remaining 19 available quarterly rows combined total $55,156$ kg (or $54,218$ kg across the remaining 18 calendar-complete quarters).
   - 2022-Q1 represents **86.20% of the entire 20-row catch total** ($399,689$ kg) and **86.40% of the 19 calendar-complete quarters total** ($398,751$ kg).
   - The data contain an extreme influential observation and substantial positive skewness (sample skewness > 4.2). Formal stationarity is not established solely from raw-series properties or the presence of an outlier.

2. **Quarterly Catch Trajectory by Season (All 20 Available Rows):**

| Quarter | Total Catch Across 5 Years (kg) | Percentage of Total Catch (N=20) | Average Catch / Quarter (kg) | Max Single Catch (kg) |
| :---: | ---: | :---: | ---: | ---: |
| **Q1** | 346,721 | 86.75% | 69,344 | 344,533 (2022) |
| **Q2** | 14,491 | 3.63% | 2,898 | 4,927 (2023) |
| **Q3** | 21,048 | 5.27% | 4,210 | 11,922 (2025) |
| **Q4** | 17,429 | 4.36% | 3,486 | 10,395 (2022) |
| **Total** | **399,689** | **100.00%** | **19,984** | **344,533** |

*Note on 19 Calendar-Complete Quarters:* Excluding the partial 2026-Q4 period (938 kg), the 19 complete quarters total **398,751 kg** (complete Q4 total across 2022–2025 is 16,491 kg).

---

### 2. Investigation of Quarterly Seasonality

To assess whether seasonal models are methodologically justified, provisional CPUE was examined by quarter across calendar years:

| Quarter | 2022 CPUE | 2023 CPUE | 2024 CPUE | 2025 CPUE | 2026 CPUE | Seasonal Mean | Variance |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **Q1** | 130.31 | 0.16 | 0.51 | 0.67 | 0.00 | **26.33** | 3,369.8 |
| **Q2** | 0.56 | 4.31 | 1.20 | 5.62 | 4.21 | **3.18** | 4.8 |
| **Q3** | 0.78 | 7.82 | 0.47 | 18.15 | 2.56 | **5.96** | 54.4 |
| **Q4** | 3.37 | 0.78 | 0.23 | 2.60 | 1.11* | **1.62** | 1.9 |

*Findings & Evidence-Calibrated Interpretation:*
- The apparent seasonal peak in Q1 is an artifact of 2022-Q1 ($130.31$ kg/trip). If 2022-Q1 is excluded, Q1 CPUE averages only **0.33 kg/trip**, lower than any other quarter.
- Q3 shows peaks in 2023 ($7.82$) and 2025 ($18.15$), but troughs in 2022 ($0.78$) and 2024 ($0.47$).
- **Conclusion:** The current dataset does not provide sufficient empirical evidence to establish reliable quarterly seasonality. Seasonal Naive lag-4 performed worse than Naive Persistence on the available one-step chronological backtest. Fixed quarterly trip proportions (30/20/15/35%) are derived allocation assumptions and cannot be interpreted as observed seasonal fishing behavior.

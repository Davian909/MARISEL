# MARISEL SMART CATCH FORECAST
## TASK 4.3 — EXPLORATORY DATA ANALYSIS (EDA) REPORT

**Document ID:** MARISEL-43-EDA-REPORT  
**Date:** 2026-11-09  
**Target:** Yellowstripe Scad Provisional Catch and Effort Time-Series  

---

### 1. Catch Dynamics & Extreme Discrepancies

1. **Extreme Concentration in 2022-Q1:**
   - 2022-Q1 recorded $344,533$ kg of Yellowstripe scad. The remaining 19 quarters combined total only $57,808$ kg!
   - 2022-Q1 represents **85.6% of the entire 5-year catch** in the dataset.
   - This creates extreme non-stationarity and heavy right-tailed skewness.

2. **Quarterly Catch Trajectory by Season:**

| Quarter | Total Catch Across 5 Years (kg) | Percentage of Total Catch | Average Catch / Quarter (kg) | Max Single Catch (kg) |
| :---: | ---: | :---: | ---: | ---: |
| **Q1** | 346,721 | 86.17% | 69,344 | 344,533 (2022) |
| **Q2** | 14,501 | 3.60% | 2,900 | 4,927 (2023) |
| **Q3** | 21,048 | 5.23% | 4,210 | 11,922 (2025) |
| **Q4** | 20,470 | 5.09% | 4,094 | 10,395 (2022) |

---

### 2. Investigation of Quarterly Seasonality

To assess whether seasonal models are methodologically justified, provisional CPUE was examined by quarter across calendar years:

| Quarter | 2022 CPUE | 2023 CPUE | 2024 CPUE | 2025 CPUE | 2026 CPUE | Seasonal Mean | Variance |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **Q1** | 130.31 | 0.16 | 0.51 | 0.67 | 0.00 | **26.33** | 3,369.8 |
| **Q2** | 0.56 | 4.31 | 1.20 | 5.62 | 4.21 | **3.18** | 4.8 |
| **Q3** | 0.78 | 7.82 | 0.47 | 18.15 | 2.56 | **5.96** | 54.4 |
| **Q4** | 3.37 | 0.78 | 0.23 | 2.60 | 1.11* | **1.62** | 1.9 |

*Findings:*
- The apparent seasonal pattern (e.g. Q1 peak) is entirely an artifact of 2022-Q1 ($130.31$ kg/trip). If 2022-Q1 is excluded, Q1 CPUE averages only **0.33 kg/trip**, making it the *lowest* catching quarter rather than the highest!
- Q3 shows peaks in 2023 ($7.82$) and 2025 ($18.15$), but troughs in 2022 ($0.78$) and 2024 ($0.47$).
- **Conclusion:** There is **no stable, repeating quarterly seasonality**. The apparent seasonal structure in effort (30/20/15/35%) is purely synthetic.

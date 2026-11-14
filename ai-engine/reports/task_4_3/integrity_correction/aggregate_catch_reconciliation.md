# MARISEL SMART CATCH FORECAST
## TASK 4.3.1 — AGGREGATE CATCH RECONCILIATION & DENOMINATOR AUDIT REPORT

**Document ID:** MARISEL-431-AGGREGATE-CATCH-RECONCILIATION  
**Task:** Task 4.3.1 Data Output Integrity Audit & Methodological Correction  
**Authoritative Source:** `ai-engine/data/raw/semua tahun (2).xlsx`  
**Processed Datasets:** `scenario_A_quarterly_cpue.csv`, `scenario_B_quarterly_cpue.csv`, `scenario_C_annual_cpue.csv`  

---

### 1. Reconciled Quarterly Catch Aggregations

An audit of all 20 quarterly rows in the authoritative workbook establishes the definitive catch aggregations:

| Observation Scope | Number of Quarters ($N$) | Total Catch (kg) | 2022-Q1 Catch (kg) | 2022-Q1 Percentage | Remaining Quarters Catch (kg) |
| :--- | :---: | ---: | ---: | :---: | ---: |
| **Full Available Dataset (All Rows)** | **20** | **399,689** | 344,533 | **86.20%** | 55,156 |
| **Calendar-Complete Quarters (Excl. 2026-Q4)** | **19** | **398,751** | 344,533 | **86.40%** | 54,218 |
| **Scenario B Eligible Target Observations** | **18** | **398,751** (total) | 344,533 | **86.40%** | 54,218 |

*Note on Scenario B:* Scenario B excludes 2026-Q1 from target evaluation, but does not alter the underlying time series; 2026-Q1 catch is $0$ kg, so the sum across non-zero complete quarters remains $398,751$ kg.

---

### 2. Year-by-Year Quarterly Catch Summation

The table below reconciles quarterly catch sums against annual reported catch:

| Year | Q1 Catch (kg) | Q2 Catch (kg) | Q3 Catch (kg) | Q4 Catch (kg) | Quarterly Sum (kg) | Annual Reported Catch (kg) | Arithmetic Difference (kg) | Status |
| :---: | ---: | ---: | ---: | ---: | ---: | ---: | :---: | :--- |
| **2022** | 344,533 | 988 | 1,025 | 10,395 | **356,941** | 356,941 | 0 | `MATCH` |
| **2023** | 271 | 4,927 | 6,703 | 1,555 | **13,456** | 13,456 | 0 | `MATCH` |
| **2024** | 1,041 | 1,633 | 476 | 551 | **3,701** | 3,701 | 0 | `MATCH` |
| **2025** | 876 | 4,921 | 11,922 | 3,990 | **21,709** | 23,583 | −1,874 | `SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT` |
| **2026** | 0 | 2,022 | 922 | 938* | **3,882** | 3,342 | +540 | `SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT` |
| **Total** | **346,721** | **14,491** | **21,048** | **17,429** | **399,689** | — | — | — |

*\*2026-Q4 is partial (October only; 938 kg).*

---

### 3. Investigation of Previously Reported 402,646 kg Figure

In previous Task 4.3 documentation, two conflicting totals appeared:
1. An aggregate catch figure of **402,646 kg** with 2022-Q1 cited at **85.6%**.
2. A remaining catch figure of **57,808 kg**.

#### Traceability Analysis:
- In the previous chat response, Section 9 presented confabulated annual catch figures:
  $$\text{Sum} = 357,000 + 20,490 + 5,595 + 17,046 + 2,515 = \mathbf{402,646\text{ kg}}$$
- Dividing the true 2022-Q1 catch ($344,533$ kg) by this confabulated sum yielded:
  $$\frac{344,533}{402,646} = 85.567\% \approx \mathbf{85.6\%}$$
- Furthermore, the remaining catch was computed as:
  $$402,646 - 344,533 = \mathbf{57,808\text{ kg}}$$
- In `ai-engine/src/analysis/task_4_3/generate_task_4_3_reports.py`, the text template in `_write_eda_report()` hardcoded these approximate values.

#### Methodological Resolution:
- The authoritative 20-row aggregate catch is **399,689 kg**.
- The authoritative 19-complete-quarter aggregate catch is **398,751 kg**.
- The true 2022-Q1 contribution is **86.20%** against all 20 rows, and **86.40%** against 19 complete quarters.
- The remaining catch is **55,156 kg** across all 20 rows, and **54,218 kg** across 19 complete quarters.
- All code templates and reports have been permanently updated to reflect the verified sums.

---

### 4. Catch Distribution Across Seasonal Quarters

Summing across all 5 years (2022–2026):

| Quarter | Total Catch (kg) | % of Total (N=20) | Average per Quarter (kg) | Maximum Single Observation (kg) | Minimum Single Observation (kg) |
| :---: | ---: | :---: | ---: | :--- | :--- |
| **Q1** | 346,721 | 86.75% | 69,344 | 344,533 (2022-Q1) | 0 (2026-Q1) |
| **Q2** | 14,491 | 3.63% | 2,898 | 4,927 (2023-Q2) | 988 (2022-Q2) |
| **Q3** | 21,048 | 5.27% | 4,210 | 11,922 (2025-Q3) | 476 (2024-Q3) |
| **Q4** | 17,429 | 4.36% | 3,486 | 10,395 (2022-Q4) | 551 (2024-Q4) |
| **All** | **399,689** | **100.00%** | **19,984** | **344,533** | **0** |

*Critical Insight:* If 2022-Q1 is set aside, Q1 catches total only **2,188 kg** across the remaining 4 years (averaging 547 kg/quarter), making Q1 the lowest catching quarter rather than the highest. This confirms that the apparent Q1 dominance is an isolated historical spike, not a recurring biological season.

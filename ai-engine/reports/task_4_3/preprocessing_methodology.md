# MARISEL SMART CATCH FORECAST
## TASK 4.3 — PREPROCESSING METHODOLOGY & ROW-LEVEL AUDIT LEDGER

**Document ID:** MARISEL-43-PREPROC-METHOD  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Authoritative Source:** `ai-engine/data/raw/semua tahun (2).xlsx` (SHA-256: `4332f786...`)  
**Macro Domain:** Regional DKP Kabupaten Serang / Banten Landing Statistics  

---

### 1. Preprocessing Objectives & Scope

This document details the non-destructive preprocessing pipeline executed under Task 4.3. The pipeline ingests the authoritative workbook, resolves number-formatting artifacts, calculates provisional quarterly CPUE, constructs the row-level inclusion/exclusion ledger, establishes data quality flags, and produces three distinct analytical scenarios (A, B, and C).

---

### 2. Critical Observation Count Reconciliation

A primary mandate of Task 4.3 is resolving the count discrepancy between raw workbook rows (20), calendar-complete quarters (19), and the target observation counts cited in Task 4.2.1 (18 and 17).

#### Detailed Reconciliation Matrix:

| Level of Aggregation | Count | Included Periods | Excluded Periods | Rationale / Methodological Basis |
| :--- | :---: | :--- | :--- | :--- |
| **Total Raw Rows in Workbook** | **20** | All 20 quarters (2022-Q1 to 2026-Q4) | None | Complete enumeration of rows stored in `semua tahun (2).xlsx`. |
| **Calculable Provisional CPUE Rows** | **20** | All 20 quarters | None | All 20 rows contain positive derived trip counts and catch values (including zero). |
| **Calendar-Complete Quarters** | **19** | 2022-Q1 through 2026-Q3 | 2026-Q4 | 2026-Q4 covers October only (1 of 3 months); unrecorded Nov-Dec. |
| **Scenario A Standalone Observations** | **19** | 2022-Q1 through 2026-Q3 | 2026-Q4 | Complete quarters including source-reported zero catch for 2026-Q1. |
| **Scenario A Supervised Target Transitions** | **18** | 2022-Q2 through 2026-Q3 | 2022-Q1, 2026-Q4 | First quarter ($t=1$, 2022-Q1) has no preceding lag; 18 one-step target pairs ($y_t 	o y_{t+1}$). |
| **Scenario B Standalone Observations** | **18** | Complete quarters minus 2026-Q1 | 2026-Q1, 2026-Q4 | Standalone complete observations excluding the unverified zero. |
| **Scenario B Supervised Target Transitions** | **17** | Targets 2022-Q2 to 2026-Q3 excl. 2026-Q1 | 2022-Q1, 2026-Q1, 2026-Q4 | Target pairs excluding 2026-Q1 as evaluation target ($18 - 1 = 17$). |
| **Seasonal Naive Origins (Lag 4)** | **15** (Scen A) / **14** (Scen B) | 2023-Q1 through 2026-Q3 | 2022 (all 4), 2026-Q4 | Requires 4 prior quarters of history; first predictable target is 2023-Q1. |

*Definitive Finding:* The 18 and 17 counts reported in Task 4.2.1 represent the **supervised one-step predictive target transitions** ($N=18$ for Scenario A, $N=17$ for Scenario B), because the initial quarter (2022-Q1) cannot serve as a one-step forecast target from within the dataset.

---

### 3. Row-Level Inclusion/Exclusion Ledger (All 20 Rows)

| Time Index | Period ID | Catch (kg) | Derived Trips | Calc CPUE | Period Completeness | Scenario A Target? | Scenario B Target? | Exclusion Reason / Audit Flag |
| :---: | :---: | ---: | ---: | ---: | :--- | :---: | :---: | :--- |
| **1** | 2022-Q1 | 344,533 | 2,644 | 130.3075 | COMPLETE | Origin Only | Origin Only | Initial period (no prior lag for 1-step target); extreme catch outlier. |
| **2** | 2022-Q2 | 988 | 1,762 | 0.5607 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **3** | 2022-Q3 | 1,025 | 1,322 | 0.7753 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **4** | 2022-Q4 | 10,395 | 3,084 | 3.3706 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **5** | 2023-Q1 | 271 | 1,713 | 0.1582 | COMPLETE | ✅ YES | ✅ YES | Evaluated target (first Seasonal Naive target). |
| **6** | 2023-Q2 | 4,927 | 1,142 | 4.3144 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **7** | 2023-Q3 | 6,703 | 857 | 7.8215 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **8** | 2023-Q4 | 1,555 | 1,999 | 0.7779 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **9** | 2024-Q1 | 1,041 | 2,036 | 0.5113 | COMPLETE | ✅ YES | ✅ YES | Evaluated target (annual effort transposition flag attached). |
| **10** | 2024-Q2 | 1,633 | 1,357 | 1.2034 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **11** | 2024-Q3 | 476 | 1,018 | 0.4676 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **12** | 2024-Q4 | 551 | 2,376 | 0.2319 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **13** | 2025-Q1 | 876 | 1,313 | 0.6672 | COMPLETE | ✅ YES | ✅ YES | Evaluated target (catch reconciliation gap -1,874 kg). |
| **14** | 2025-Q2 | 4,921 | 876 | 5.6176 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **15** | 2025-Q3 | 11,922 | 657 | 18.1461 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **16** | 2025-Q4 | 3,990 | 1,532 | 2.6044 | COMPLETE | ✅ YES | ✅ YES | Evaluated target. |
| **17** | 2026-Q1 | 0 | 721 | 0.0000 | COMPLETE | ✅ YES | ❌ NO | Source-reported zero catch; excluded from Scen B targets. |
| **18** | 2026-Q2 | 2,022 | 480 | 4.2125 | COMPLETE | ✅ YES | ✅ YES | Evaluated target (never substituted into Q1). |
| **19** | 2026-Q3 | 922 | 360 | 2.5611 | COMPLETE | ✅ YES | ✅ YES | Latest complete quarterly forecast origin. |
| **20** | 2026-Q4 | 938 | 842 | 1.1140 | PARTIAL | ❌ NO | ❌ NO | Excluded: partial period (October only); synthetic effort distortion. |

---

### 4. Non-Destructive Locale and Preprocessing Rules

1. **Indonesian Decimal Separator Conversion:** OpenXML numbers stored with dots (e.g. `344.533`, `13.456`, `23.583`) are normalized to whole integer kilograms ($344,533$, $13,456$, $23,583$).
2. **Effort Allocation Preservation:** Derived trips are retained exactly as calculated from integer roundings of the annual trip total ($8,812 	imes 0.30 = 2,644$, etc.).
3. **No Target Shifting:** In Scenario B, when Q1 2026 is excluded as a target, its time index (17) and quarter identity remain fixed. Q2 2026 (index 18) is **not shifted** to index 17.

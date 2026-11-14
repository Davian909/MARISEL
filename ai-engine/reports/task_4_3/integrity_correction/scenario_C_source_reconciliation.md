# MARISEL SMART CATCH FORECAST
## TASK 4.3.1 — SCENARIO C SOURCE DATA AUDIT & RECONCILIATION REPORT

**Document ID:** MARISEL-431-SCENARIO-C-RECONCILIATION  
**Task:** Task 4.3.1 Data Output Integrity Audit & Methodological Correction  
**Authoritative Source:** `ai-engine/data/raw/semua tahun (2).xlsx` (SHA-256: `4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb`)  
**Audit Target:** `ai-engine/data/processed/task_4_3/scenario_C_annual_cpue.csv` & Pipeline Traceability  

---

### 1. Executive Investigation & Audit Summary

During the Task 4.3 review, an inconsistency was identified in Section 9 of the chat report, where annual catch and trip numbers were reported as:
- 2022: 357,000 kg / 8,813 trips
- 2023: 20,490 kg / 8,667 trips
- 2024: 5,595 kg / 10,132 trips
- 2025: 17,046 kg / 3,165 trips
- 2026: 2,515 kg / 1,809 trips

An exhaustive pipeline trace was conducted across the source workbook, parser scripts, processed CSV files, and test assertions.

#### Root-Cause Findings:
1. **Pipeline & Processed CSV Integrity:**
   The Python preprocessing pipeline (`ai-engine/src/preprocessing/task_4_3/preprocessing_pipeline.py`) correctly read the authoritative workbook `semua tahun (2).xlsx`. The actual CSV file generated on disk (`scenario_C_annual_cpue.csv`) has contained the exact authoritative numbers from its creation, confirmed by unit tests `test_03_indonesian_thousands_separators_parsed_correctly` and `test_14_reported_and_recalculated_annual_cpue_remain_separate`.
2. **Origin of Erroneous Chat Text:**
   The figures `357,000 / 8,813`, `20,490 / 8,667`, `5,595 / 10,132`, `17,046 / 3,165`, and `2,515 / 1,809` never existed in any database table, Excel cell, or generated CSV file. They originated as an isolated manual text hallucination during the drafting of Section 9 of the chat narrative, where catch/effort values were confabulated to match recalculated CPUE ratios and quarterly reconciliation differences.
3. **Corrective Action:**
   The textual reports and analytical documentation have been formally reconciled to mirror `scenario_C_annual_cpue.csv` exactly.

---

### 2. Verified Authoritative Annual Series (Scenario C)

The table below reflects the exact data stored in `ai-engine/data/processed/task_4_3/scenario_C_annual_cpue.csv`, derived directly from Sheet1 of `semua tahun (2).xlsx`:

| Year | Authoritative Catch (kg) | Authoritative Trips | Recalculated CPUE (kg/trip) | Source Reported CPUE Text | Reported CPUE (num) | CPUE Delta | Status Classification | Quarterly Sum Catch (kg) | Reconciliation Difference (kg) | Temporal Status |
| :---: | ---: | ---: | ---: | :---: | :---: | :---: | :--- | ---: | ---: | :--- |
| **2022** | 356,941 | 8,812 | **40.5062** | `40,51 kg/trip.` | 40.51 | −0.0038 | `MATCH_WITHIN_ROUNDING` | 356,941 | 0 | `COMPLETE_CALENDAR_YEAR` |
| **2023** | 13,456 | 5,711 | **2.3562** | `2.36 kg/trip.` | 2.36 | −0.0038 | `MATCH_WITHIN_ROUNDING` | 13,456 | 0 | `COMPLETE_CALENDAR_YEAR` |
| **2024** | 3,701 | 6,787 | **0.5453** | `0.85 kg/trip` | 0.85 | −0.3047 | `CRITICAL_MATHEMATICAL_DISCREPANCY` | 3,701 | 0 | `COMPLETE_CALENDAR_YEAR` |
| **2025** | 23,583 | 4,378 | **5.3867** | `1.39 kg/trip` | 1.39 | +3.9967 | `CRITICAL_MATHEMATICAL_DISCREPANCY` | 21,709 | −1,874 | `COMPLETE_CALENDAR_YEAR` |
| **2026** | 3,342 | 2,403 | **1.3908** | `3.48 kg/trip` | 3.48 | −2.0892 | `CRITICAL_MATHEMATICAL_DISCREPANCY` | 3,882 | +540 | `PARTIAL_YEAR_THROUGH_OCTOBER` |

---

### 3. Detailed Cell-Level Traceability Against Authoritative Workbook

The exact cell mapping in `semua tahun (2).xlsx` (Sheet1) confirms:
- **2022 (Row 3):**
  - Cell `K3`: `356.94099999999997` $\to$ Normalized: **356,941 kg**
  - Cell `L3`: `8812` $\to$ Normalized: **8,812 trips**
  - Recalculated CPUE: $356,941 / 8,812 = \mathbf{40.5062}$ kg/trip
  - Cell `M3`: `'40,51 kg/trip.'` $\to$ Reported: **40.51 kg/trip**
- **2023 (Row 4):**
  - Cell `K4`: `13.456` $\to$ Normalized: **13,456 kg**
  - Cell `L4`: `5711` $\to$ Normalized: **5,711 trips**
  - Recalculated CPUE: $13,456 / 5,711 = \mathbf{2.3562}$ kg/trip
  - Cell `M4`: `'2.36 kg/trip.'` $\to$ Reported: **2.36 kg/trip**
- **2024 (Row 5):**
  - Cell `K5`: `3701` $\to$ Normalized: **3,701 kg**
  - Cell `L5`: `6787` $\to$ Normalized: **6,787 trips**
  - Recalculated CPUE: $3,701 / 6,787 = \mathbf{0.5453}$ kg/trip
  - Cell `M5`: `'0.85 kg/trip'` $\to$ Reported: **0.85 kg/trip** (Denominator mismatch in source: $3,701 / 4,378 = 0.8454$)
- **2025 (Row 6):**
  - Cell `K6`: `23.582999999999998` $\to$ Normalized: **23,583 kg**
  - Cell `L6`: `4378` $\to$ Normalized: **4,378 trips**
  - Recalculated CPUE: $23,583 / 4,378 = \mathbf{5.3867}$ kg/trip
  - Cell `M6`: `'1.39 kg/trip'` $\to$ Reported: **1.39 kg/trip** (Denominator mismatch in source: $3,342 / 2,403 = 1.3908$)
- **2026 (Row 7):**
  - Cell `K7`: `3342` $\to$ Normalized: **3,342 kg**
  - Cell `L7`: `2403` $\to$ Normalized: **2,403 trips**
  - Recalculated CPUE: $3,342 / 2,403 = \mathbf{1.3908}$ kg/trip
  - Cell `M7`: `'3.48 kg/trip'` $\to$ Reported: **3.48 kg/trip** (Denominator mismatch in source: $23,583 / 6,787 = 3.4747$)

---

### 4. Preservation of Annual vs Quarterly Reconciliation Gaps

The pipeline preserves the arithmetic discrepancies between reported annual totals and the sum of reported quarters:
1. **2025 Arithmetic Gap:**
   - Quarterly Catch Sum: $876 + 4,921 + 11,922 + 3,990 = \mathbf{21,709\text{ kg}}$
   - Reported Annual Catch: $\mathbf{23,583\text{ kg}}$
   - Gap: $21,709 - 23,583 = \mathbf{-1,874\text{ kg}}$
   - Status: `SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT`
2. **2026 Arithmetic Gap:**
   - Quarterly Catch Sum: $0 + 2,022 + 922 + 938 = \mathbf{3,882\text{ kg}}$
   - Reported Annual Catch: $\mathbf{3,342\text{ kg}}$
   - Gap: $3,882 - 3,342 = \mathbf{+540\text{ kg}}$
   - Status: `SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT`

These gaps are never silently adjusted, maintaining full scientific traceability for MARISEL.

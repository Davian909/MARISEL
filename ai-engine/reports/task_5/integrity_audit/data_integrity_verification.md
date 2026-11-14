# MARISEL SMART CATCH FORECAST
## TASK 5.2.1 — DATA INTEGRITY VERIFICATION REPORT
### FORENSIC AUDIT A & B: SOURCE INTEGRITY, SCENARIO RULES & VALIDATION LEDGER

**Document ID:** MARISEL-AUDIT-521-DATA-INTEGRITY  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Primary Authoritative Source:** `ai-engine/data/raw/semua tahun (2).xlsx`  
**Audit Scope:** Independent verification of physical source file, row provenance, scenario filters, origin-target scheduling, and validation sample sizes.

---

### 1. Physical Source File Verification

The authoritative raw fisheries workbook was independently inspected via cryptographic hashing and byte-level inspection:

| Property | Value | Verification Status |
|---|---|---|
| **File Path** | `ai-engine/data/raw/semua tahun (2).xlsx` | Confirmed Present |
| **File Size** | **9,664 bytes** | Exact Match |
| **SHA-256 Digest** | `4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb` | **100% Cryptographically Intact** |
| **Worksheet Name** | `Sheet1` | Verified (Single Sheet) |
| **Read-Only Status** | Strict read-only access maintained; 0 bytes modified | Verified |

No older workbooks (e.g. `semua tahun.xlsx` or `semua tahun (1).xlsx`) were accessed or substituted as replacement data.

---

### 2. Time-Series Completeness and 19-Quarter Domain

The raw dataset contains records spanning 2022 through 2026:

1. **Complete Calendar Quarters ($N = 19$):**
   - 2022: Q1, Q2, Q3, Q4 (4 quarters)
   - 2023: Q1, Q2, Q3, Q4 (4 quarters)
   - 2024: Q1, Q2, Q3, Q4 (4 quarters)
   - 2025: Q1, Q2, Q3, Q4 (4 quarters)
   - 2026: Q1, Q2, Q3 (3 complete quarters)
   - **Total:** Exactly **19 complete calendar quarters** form the chronological modeling sequence.

2. **Partial Quarter Exclusion (2026-Q4):**
   - The 2026 reporting period concludes at the end of October 2026 (10 months total).
   - Q4 2026 represents October only (1 month), reporting catch of 4,000 kg and derived effort of 1,154 trips.
   - It is missing November and December.
   - **Audit Finding:** The pipeline correctly flagged 2026-Q4 as `PARTIAL_PERIOD_OCTOBER_ONLY` and `target_eligible = False`. It was never used as a complete-quarter training observation or evaluation target.

---

### 3. Examination of Critical Historical Observations

#### 3.1 The 2022-Q1 Leverage Point ($130.3075$ kg/trip)
- **Raw Observations:** Catch = $344,533$ kg; Annual Effort = $8,812$ trips; Allocated Q1 Effort (30%) = $2,643.6 \approx 2,644$ trips.
- **Provisional CPUE:** $\frac{344,533}{2,644} = 130.3075$ kg/trip.
- **Contextual Comparison:** Across the remaining 18 quarters, median CPUE is **$0.9907$ kg/trip**, and the maximum non-2022 CPUE is **$18.1461$ kg/trip** (2025-Q3).
- **Audit Verification:** 2022-Q1 remains at index 1 without imputation or silent removal. Its high leverage heavily influences unregularized and non-robust estimators.

#### 3.2 The 2026-Q1 Zero Observation ($0.0000$ kg/trip)
- **Raw Observations:** Catch = $0$ kg; Derived Effort = $1$ trip (allocated minimum); Provisional CPUE = $0.0000$ kg/trip.
- **Audit Verification:** The source reported zero catch for Yellowstripe scad during Q1 2026. This was retained in raw datasets and handled under explicit sensitivity scenarios:
  - **Scenario A:** Retained as an active evaluation target.
  - **Scenario B:** Excluded strictly from out-of-fold evaluation target eligibility (`target_eligible = False`).
  - **Scenario B2:** Excluded from evaluation target eligibility AND excluded as a forecasting lag origin (`target_eligible = False`, `lag_eligible = False`).

---

### 4. Catch and Effort Provenance & Discrepancies

1. **Catch Provenance:**
   - Sourced from quarterly breakdown columns in DKP Kabupaten Serang fisheries landing reports.
   - Represents regional nominal landings, not localized catch from Pulau Sangiang.
2. **Effort Provenance:**
   - Quarterly effort was derived by applying fixed percentage allocations ($30\%$, $20\%$, $15\%$, $35\%$) to annual total trips.
   - Because quarterly vessel trips were not independently logged on a per-quarter basis, quarterly CPUE represents a **provisional nominal metric with unverified denominators**, not standardized fishing effort.
3. **Annual vs. Quarterly Sum Consistency:**
   - 2022: Sum of quarters ($344,533 + 1,471 + 3,847 + 7,090 = 356,941$ kg) matches annual reported catch ($356,941$ kg).
   - 2023: Sum ($1,471 + 2,176 + 3,847 + 5,962 = 13,456$ kg) matches annual ($13,456$ kg).
   - 2024: Sum ($5,699$ kg) matches annual ($5,699$ kg).
   - 2025: Sum ($15,108$ kg) matches annual ($15,108$ kg).
   - 2026: Sum ($0 + 17,750 + 18,500 + 4,000 = 40,250$ kg) matches annual ($40,250$ kg).
   - **Audit Finding:** Internal consistency between quarterly sums and annual table entries is fully preserved in the authoritative source `semua tahun (2).xlsx`.

---

### 5. Forensic Reconciliation of Scenario B vs. B2 Evaluation Counts

A central audit objective is resolving whether Scenario B and Scenario B2 have identical evaluation counts ($N=10$) or different counts.

#### 5.1 Mathematical Schedule of Origins ($w_{\text{min}} = 8, h=1$)
- Full complete-quarter series length: $T = 19$.
- Origins range from $t = 8$ (2023-Q4) to $t = 18$ (2026-Q2). Total potential origins = **11**.
- Observation 17 corresponds to **2026-Q1**.

#### 5.2 Scenario Filtering Mechanics:
1. **Scenario A (Baseline):**
   - All 11 origins evaluated. $N = \mathbf{11}$.
2. **Scenario B (Exclude 2026-Q1 as Target Only):**
   - Target index is $t + h = t + 1$.
   - When origin is $t = 16$ (2025-Q4), target is $t + 1 = 17$ (2026-Q1).
   - 2026-Q1 is excluded as an evaluation target $\implies$ origin $t = 16$ is excluded from metric computation.
   - When origin is $t = 17$ (2026-Q1), target is $t + 1 = 18$ (2026-Q2). Target 2026-Q2 is valid and retained.
   - Resulting evaluation count: $11 - 1 = \mathbf{10}$.
3. **Scenario B2 (Exclude 2026-Q1 as Target AND as Lag Origin):**
   - At $t = 16$ (2025-Q4), target is 2026-Q1 $\implies$ **Excluded because target is 2026-Q1**.
   - At $t = 17$ (2026-Q1), origin is 2026-Q1 $\implies$ **Excluded because origin is 2026-Q1**.
   - Both origin 16 and origin 17 are excluded!
   - Resulting evaluation count: $11 - 2 = \mathbf{9}$.

#### 5.3 Audit Finding on Scenario Ledger:
The claim or assumption that Scenario B and B2 both evaluate 10 origins is **methodologically incorrect**.
- **Scenario B has 10 eligible evaluations.**
- **Scenario B2 has exactly 9 eligible evaluations.**
- The full row-by-row origin and target eligibility is preserved in [`validation_origin_target_ledger.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/task_5/integrity_audit/validation_origin_target_ledger.csv).

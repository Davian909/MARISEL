# MARISEL SMART CATCH FORECAST
## TASK 4.2.1 — REVISED METHODOLOGY AND DATA STATUS

**Document ID:** MARISEL-METHODOLOGY-421-REVISED  
**Date:** 2026-11-09  
**Authoritative Source:** `D:\02_Programming\Project Asik MARISEL\ai-engine\data\raw\semua tahun (2).xlsx`  
**SHA-256 Checksum:** `4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb`  

---

### 1. Revised Source Hierarchy

1. **Authoritative Source:** `semua tahun (2).xlsx` is the primary and sole source of truth for MARISEL fisheries data moving forward.
2. **Historical Baseline Role:** The older `semua tahun.xlsx` is strictly reserved for historical version-comparison audit trails. It is never used to overwrite, swap, or correct records in the authoritative source.
3. **Non-Destructive Principle:** All raw cells, literal strings, and formatting artifacts are preserved unmodified.

---

### 2. Revised Annual Series & Mathematical Recalculation

Annual CPUE is recalculated from accepted source values:
$$\text{Recalculated Annual CPUE} = \frac{\text{Accepted Annual Catch (kg)}}{\text{Accepted Annual Trips}}$$

| Year | Accepted Catch (kg) | Accepted Trips | Reported CPUE Text | Reported CPUE (num) | Recalculated CPUE (kg/trip) | Delta | CPUE Validation Status | Temporal Completeness |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :--- |
| **2022** | 356,941 | 8,812 | `40,51 kg/trip.` | 40.51 | **40.5062** | −0.0038 | `MATCH_WITHIN_ROUNDING` | `COMPLETE_CALENDAR_YEAR` |
| **2023** | 13,456 | 5,711 | `2.36 kg/trip.` | 2.36 | **2.3562** | −0.0038 | `MATCH_WITHIN_ROUNDING` | `COMPLETE_CALENDAR_YEAR` |
| **2024** | 3,701 | 6,787 | `0.85 kg/trip` | 0.85 | **0.5453** | −0.3047 | `CRITICAL_MATHEMATICAL_DISCREPANCY` | `COMPLETE_CALENDAR_YEAR` |
| **2025** | 23,583 | 4,378 | `1.39 kg/trip` | 1.39 | **5.3867** | +3.9967 | `CRITICAL_MATHEMATICAL_DISCREPANCY` | `COMPLETE_CALENDAR_YEAR` |
| **2026** | 3,342 | 2,403 | `3.48 kg/trip` | 3.48 | **1.3908** | −2.0892 | `CRITICAL_MATHEMATICAL_DISCREPANCY` | `PARTIAL_YEAR_THROUGH_OCTOBER` |

*Transparency Note:* The mathematical discrepancies in 2024–2026 remain fully visible. MARISEL does not pretend that mathematical harmony exists; rather, it tracks both source-reported text and recalculations independently.

---

### 3. Quarterly Catch Reconciliation Status

| Year | Quarterly Catch Sum (kg) | Accepted Annual Catch (kg) | Delta (kg) | Reconciliation Status |
| :---: | :---: | :---: | :---: | :--- |
| **2022** | 356,941 | 356,941 | 0 | `MATCH` |
| **2023** | 13,456 | 13,456 | 0 | `MATCH` |
| **2024** | 3,701 | 3,701 | 0 | `MATCH` |
| **2025** | 21,709 | 23,583 | −1,874 (−7.95%) | `SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT` |
| **2026** | 3,882 | 3,342 | +540 (+16.16%) | `SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT` |

*Rules Enforced:*
- No redistribution of annual differences across quarters.
- No proportional scaling of quarterly figures.
- Catch reconciliation flags are preserved for Task 4.3 sensitivity testing.

---

### 4. Effort Denominator & Quarterly CPUE Construction

1. **Trip Provenance:** All quarterly trip counts are classified as `DERIVED_QUARTERLY_TRIPS`.
2. **Artificial Seasonality:** The invariant 30/20/15/35% split imposes an artificial structure on quarterly effort.
3. **Quarterly CPUE Classification:** `PROVISIONAL_QUARTERLY_CPUE`.
4. **Operational Status:** Provisional quarterly CPUE is suitable for **exploratory modeling benchmarking**, but **NOT validated for operational deployment**.

---

### 5. Temporal Coverage & Observation Cutoff Rules

1. **2026 Status:** `PARTIAL_YEAR_THROUGH_OCTOBER` (10 months).
2. **Q4 2026 Treatment:** `PARTIAL_PERIOD_OCTOBER_ONLY`. It must NOT be treated as a complete 3-month quarter, annualized, or used as a complete-quarter training target.
3. **Chronological Horizon:**
   - Q1 2022 through Q3 2026 = **19 potentially complete quarterly periods**.
   - Q3 2026 = Latest complete forecast origin.
   - 2027 Quarterly Forecast Horizon = 5 sequential steps (Q4 2026 intermediate step -> Q1 2027 -> Q2 2027 -> Q3 2027 -> Q4 2027).

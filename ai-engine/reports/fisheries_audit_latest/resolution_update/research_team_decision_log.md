# MARISEL SMART CATCH FORECAST
## TASK 4.2.1 — RESEARCH TEAM DECISION LOG

**Document ID:** MARISEL-LOG-421-DECISIONS  
**Date:** 2026-11-09  
**Authoritative Source:** `D:\02_Programming\Project Asik MARISEL\ai-engine\data\raw\semua tahun (2).xlsx`  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Research Geographic Scope:** Regional Dinas Kelautan dan Perikanan (DKP) Serang Regency / Banten  

---

### 1. Context & Purpose

This decision log formally records the four explicit methodological choices made by the research team following the Task 4.2 audit findings. These decisions define how MARISEL handles the latest fisheries workbook (`semua tahun (2).xlsx`), establishes the source of truth, governs subsequent data preprocessing, and establishes the conditions under which Task 4.3 exploratory modeling may proceed.

---

### 2. Formally Logged Decisions

#### DECISION 1: Accept Latest Workbook Values As Authoritative
- **Decision Text:** The research team accepts the latest workbook `semua tahun (2).xlsx` as the primary authoritative record for MARISEL. The annual catch and trip figures for 2024, 2025, and 2026 must be used as-is from this workbook. No row swapping, transposition, or substitution from older workbooks is permitted.
- **Accepted Data Table:**
  - 2022: Catch = 356,941 kg, Trips = 8,812
  - 2023: Catch = 13,456 kg, Trips = 5,711
  - 2024: Catch = 3,701 kg, Trips = 6,787
  - 2025: Catch = 23,583 kg, Trips = 4,378
  - 2026: Catch = 3,342 kg, Trips = 2,403
- **Status of Row-Transposition Hypothesis:** Reclassified. While the mathematical match between baseline combinations and reported CPUE text proved that a clerical shift occurred during workbook creation, the research team formally accepts the latest table. MARISEL does not modify the source.
- **CPUE Recalculation:** Recalculated CPUE from accepted values (2024: 0.55 kg/trip, 2025: 5.39 kg/trip, 2026: 1.39 kg/trip) is maintained alongside source-reported CPUE text (`0.85`, `1.39`, `3.48`). Mathematical discrepancies remain documented and transparent.

#### DECISION 2: Use Available Quarterly Trip Allocations Under Derived Classification
- **Decision Text:** The research team confirms that only the existing quarterly allocation figures in the workbook are available and instructs MARISEL to use them for exploratory preprocessing.
- **Fixed Distribution:** Q1 = 30%, Q2 = 20%, Q3 = 15%, Q4 = 35% of annual trips.
- **Classification Mandate:** Classify strictly as `DERIVED_QUARTERLY_TRIPS`. Do not describe or treat these values as empirical vessel observations.
- **Methodological Limitation Documented:** The invariant 30/20/15/35% split imposes an artificial seasonal distribution on the effort denominator. Quarterly CPUE is classified as `PROVISIONAL_QUARTERLY_CPUE`. Operational forecasting claims based on this series remain restricted.

#### DECISION 3: Retain Source-Reported Zero for Q1 2026 With Discrepancy Classification
- **Decision Text:** The research team confirms that Q1 2026 catch remains recorded as 0 kg rather than substituting Q2 values, extrapolating, or interpolating.
- **Classification Mandate:** Classify strictly as `SOURCE_REPORTED_ZERO_TEAM_CONFIRMED_UNDER_DATA_DISCREPANCY`. It is NOT classified as a verified biological absence of catch.
- **Task 4.3 Sensitivity Scenario Mandate:** Two diagnostic scenarios must be evaluated:
  - *Scenario A:* Source zero retained in training target.
  - *Scenario B:* Q1 2026 excluded from training target (preserved in raw dataset).
  - *Constraint:* Q2 2026 must NEVER be substituted into Q1 2026.

#### DECISION 4: Confirm 2026 Cutoff as January–October (Partial Year)
- **Decision Text:** The research team confirms that 2026 data cover January to October 2026 only. November and December are unrecorded.
- **Classification Mandate:**
  - Annual 2026: `PARTIAL_YEAR_THROUGH_OCTOBER`.
  - Q1–Q3 2026: Potentially complete quarterly periods.
  - Q4 2026: `PARTIAL_PERIOD_OCTOBER_ONLY`.
- **Operational Constraint:** Q4 2026 must NOT be treated as a complete three-month quarter, must NOT be annualized, and must NOT be used as a complete-quarter training target. Q3 2026 represents the latest potentially complete quarterly origin (maximum 19 complete quarters across 2022–2026).

---

### 3. Acceptance Status Matrix

| Audit Finding (Task 4.2) | Research Team Action | MARISEL Status |
| :--- | :--- | :--- |
| 2024–2026 Row Transposition | Formally accepted latest workbook values | **ACCEPTED AS AUTHORITATIVE SOURCE; DISCREPANCIES PRESERVED** |
| 2025 Quarterly Catch Deficit (−1,874 kg) | Unresolved; quarterly values retained | **SOURCE ACCEPTED BUT INTERNALLY INCONSISTENT** |
| 2026 Quarterly Catch Surplus (+540 kg) | Unresolved; quarterly values retained | **SOURCE ACCEPTED BUT INTERNALLY INCONSISTENT** |
| Synthetic Quarterly Trips (30/20/15/35%) | Confirmed only allocated figures available | **CLASSIFIED AS DERIVED_QUARTERLY_TRIPS (PROVISIONAL ONLY)** |
| Q1 2026 Zero Catch | Confirmed 0 kg retained; no substitution | **CONFIRMED UNDER DISCREPANCY; SCENARIOS A & B PREPARED** |
| 2026 Partial Period (Jan–Oct) | Confirmed cutoff at October 2026 | **CONFIRMED: Q4 PARTIAL, Q3 LATEST COMPLETE ORIGIN** |

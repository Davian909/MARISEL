# MARISEL SMART CATCH FORECAST
## TASK 4.2.1 — EXECUTIVE SUMMARY: RESEARCH TEAM RESOLUTION & METHODOLOGY UPDATE

**Document ID:** MARISEL-EXEC-421-SUMMARY  
**Date:** 2026-11-09  
**Authoritative Source:** `D:\02_Programming\Project Asik MARISEL\ai-engine\data\raw\semua tahun (2).xlsx`  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Geographic Domain:** Macro-regional DKP Serang Regency landing statistics  

---

### 1. Executive Overview

Task 4.2.1 formally incorporates the research team's official resolutions regarding the MARISEL fisheries dataset. In response to the Task 4.2 audit findings, the research team made four binding decisions:
1. **Accept the latest workbook (`semua tahun (2).xlsx`) as the sole authoritative source**, maintaining the 2024–2026 annual catch and trip figures as recorded without swapping rows or substituting older values.
2. **Utilize the available quarterly trip allocations (30/20/15/35%)** under the explicit classification `DERIVED_QUARTERLY_TRIPS`, acknowledging the artificial seasonal distribution imposed on the effort denominator.
3. **Retain the source-reported zero for Q1 2026 (0 kg)** under the classification `SOURCE_REPORTED_ZERO_TEAM_CONFIRMED_UNDER_DATA_DISCREPANCY`, defining two diagnostic scenarios (A and B) for sensitivity analysis without substituting Q2 values.
4. **Confirm the 2026 cutoff as January–October (10 months)**, classifying 2026 as `PARTIAL_YEAR_THROUGH_OCTOBER` and Q4 2026 as `PARTIAL_PERIOD_OCTOBER_ONLY`. Q3 2026 represents the latest complete quarterly origin, yielding at most 19 complete quarterly periods.

---

### 2. Status of Modeling Readiness

Rather than using a single monolithic readiness flag, MARISEL adopts a **six-tier readiness classification**:

| Tier | Category | Classification | Status |
| :---: | :--- | :--- | :---: |
| 1 | **Source File Integrity** | `LATEST_WORKBOOK_ACCEPTED_AS_PRIMARY_SOURCE` | ✅ PASS |
| 2 | **Arithmetic Consistency** | `SOURCE_ACCEPTED_BUT_INTERNALLY_INCONSISTENT` | ⚠️ DISCREPANCIES PRESERVED |
| 3 | **Trip Effort Provenance** | `DERIVED_QUARTERLY_TRIPS` | ⚠️ SYNTHETIC ALLOCATION |
| 4 | **CPUE Feasibility** | `PROVISIONAL_QUARTERLY_CPUE_CONSTRUCTIBLE` | ✅ PASS (PROVISIONAL) |
| 5 | **Exploratory Modeling** | `EXPLORATORY_MODELING_CONDITIONALLY_ALLOWED` | ✅ **UNBLOCKED FOR TASK 4.3** |
| 6 | **Operational Deployment** | `OPERATIONAL_QUARTERLY_FORECAST_NOT_VALIDATED` | ⛔ **STRICTLY BLOCKED** |

---

### 3. Task 4.3 Sensitivity Analysis Framework

To ensure scientific rigor during Task 4.3 (Exploratory Data Preparation & Modeling), three parallel scenarios are established:
- **Scenario A (Primary Provisional):** Source catch + derived trips + Q1 2026 zero retained (18 eligible training target quarters).
- **Scenario B (Q1 2026 Exclusion):** Same, with Q1 2026 excluded from training targets to isolate the distortion of the zero catch (17 eligible training target quarters).
- **Scenario C (Annual Reference):** Annual nominal CPUE series (4 complete calendar years + 1 partial year).

---

### 4. Recommendation for Task 4.3

**Task 4.3 exploratory preprocessing MAY PROCEED** under strict conditional safeguards:
- Models may be trained and evaluated for **exploratory sensitivity benchmarking only**.
- No operational forecasting claims may be published.
- Prediction to 2027 represents a **5-step forecasting horizon** across partial 2026 data and requires horizon-specific chronological backtesting.

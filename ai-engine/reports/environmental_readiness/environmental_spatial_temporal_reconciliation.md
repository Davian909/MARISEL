# Environmental & Fisheries Spatial-Temporal Reconciliation Report
# MARISEL Smart Catch Forecast — Task 3.1

**Report Generated:** 2026-11-07  
**Task:** Task 3.1 — Environmental Database Statistics Audit, Data Provenance & Integration Readiness  
**Prepared by:** Senior Marine Data Analyst, GIS Specialist & Fisheries Scientist  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. EXECUTIVE OBJECTIVE

A central risk in marine data integration is the uncritical merging of datasets collected across disparate spatial scales or asynchronous temporal windows. This report conducts a rigorous reconciliation between the KKP fisheries dataset (`annual_catch_effort_cpue_normalized.csv`) and the marine environmental dataset (`environmental_annual_statistics` and the 15 ArcGIS maps).

---

## 2. STRUCTURAL PROFILE OF THE TWO DATA STREAMS

```mermaid
flowchart LR
    subgraph Stream_A["Stream A: Fisheries Dataset (KKP)"]
        FA1["Annual Observations: 2022–2026"]
        FA2["2022–2025: Full Year (Jan–Dec)"]
        FA3["2026: Partial (Jan–Oct, 10 Months)"]
        FA4["Spatial Scope: Regional Kabupaten Serang / Banten"]
        FA5["Target: Yellowstripe Scad (Selaroides leptolepis)"]
        FA6["Metrics: Catch (kg), Trips, CPUE (kg/trip)"]
        FA7["Gear: Top-3 Cross-Period Ranking (2022–2026)"]
    end

    subgraph Stream_B["Stream B: Environmental Dataset (ArcGIS/DB)"]
        EB1["Annual Observations: 2022–2026"]
        EB2["2022–2025: Annual Composites"]
        EB3["2026: Partial Spatial Observation (s/d Okt)"]
        EB4["Spatial Scope: Declared 'Perairan Pulau Sangiang'"]
        EB5["Parameters: SPL (°C), Chl-a (mg/m³), TSS (mg/L)"]
        EB6["Available Stats: Mean in DB; Min/Max/Std pending"]
        EB7["Artifacts: 15 ArcGIS Map Layouts (300 DPI)"]
    end

    Stream_A <--->|"Spatial-Temporal Reconciliation Matrix"| Stream_B
```

---

## 3. SPATIAL RECONCILIATION & SCALE MISMATCH

### 3.1 The Spatial Scale Dilemma
- **Fisheries Spatial Resolution:**  
  The raw fisheries records from `ai-engine/data/raw/semua tahun.xlsx` are sourced from the Indonesian Ministry of Marine Affairs and Fisheries (KKP). These records represent administrative aggregates for **Kabupaten Serang / Provinsi Banten** (encompassing multiple landing sites such as Pelabuhan Perikanan Nusantara Karangantu, Labuan, and small coastal fishing bases).
- **Environmental Spatial Resolution:**  
  The 15 ArcGIS map layouts and database records explicitly focus on the **waters immediately surrounding Pulau Sangiang** (approx. coordinates 5°55'S to 5°58'S, 105°51'E to 105°55'E in the Sunda Strait).
- **The Disconnect:**  
  Pulau Sangiang is a localized marine sanctuary and fishing ground of approximately $10 \times 10 \text{ km}$, whereas the KKP fisheries reporting district covers hundreds of kilometers of coastal and archipelagic waters.

```
+-----------------------------------------------------------------------------------------+
|                                SPATIAL EXTENT COMPARISON                                |
|                                                                                         |
|   +---------------------------------------------------------------------------------+   |
|   | KKP Regional Fisheries Zone (Kabupaten Serang / Banten Coastal Waters)         |   |
|   | ~ 1,500 - 3,000 km²                                                             |   |
|   |                                                                                 |   |
|   |            +------------------------------------+                               |   |
|   |            | Pulau Sangiang Study Area Polygon  |                               |   |
|   |            | ~ 50 - 150 km²                     |                               |   |
|   |            | (Environmental Maps & DB Statistics)|                               |   |
|   |            +------------------------------------+                               |   |
|   |                                                                                 |   |
|   +---------------------------------------------------------------------------------+   |
+-----------------------------------------------------------------------------------------+
```

### 3.2 Scientific Methodological Guardrails
1. **No Unsupported Spatial Downscaling:** We cannot assume that regional fish landings were caught exclusively inside the Pulau Sangiang polygon.
2. **No False Local Provenance Claims:** It must not be claimed in user-facing reports that the KKP catch statistics reflect exclusively local Pulau Sangiang reef fish stocks without fleet tracking (VMS) data.
3. **Spatial Compatibility Classification:** **`CONDITIONALLY_COMPATIBLE`**. The environmental parameters at Pulau Sangiang act as an **oceanographic proxy/indicator** of environmental dynamics across the Sunda Strait corridor, but direct local-to-regional causality cannot be proven mathematically with N=5.

---

## 4. TEMPORAL RECONCILIATION & THE 2026 BOUNDARY

### 4.1 Transition Alignment
- **2022, 2023, 2024, 2025:** Both datasets cover the complete calendar year. They are temporally synchronized.
- **2026 Period Alignment:**
  - Fisheries dataset represents **January–October 2026** (10 months, classified as `PARTIAL_YEAR_THROUGH_OCTOBER`).
  - Environmental dataset in `EnvironmentalDatasetSeeder.php` carries the explicit note: *"Observasi spasial parsial s/d Oktober 2026"*.
  - *Evaluation:* Both datasets share the same temporal cutoff (October 2026). However, the environmental annual mean of a 10-month window misses the November–December Northwest monsoon transition, making it temporally non-comparable to the full 12-month means of 2022–2025.

---

## 5. COMPREHENSIVE RECONCILIATION MATRIX

Below is the evaluation of compatibility across all 5 observation years:

| Year | Fisheries Period | Environmental Period | Spatial Overlap | Temporal Overlap | Overall Compatibility Classification | Analytical Applicability |
|---|---|---|---|---|---|---|
| **2022** | Full Year (Jan–Dec) | Full Year (Annual Composite) | Regional vs Local Proxy | 12 mo / 12 mo | **`CONDITIONALLY_COMPATIBLE`** | Historical baseline comparison; Backtesting benchmark. |
| **2023** | Full Year (Jan–Dec) | Full Year (Annual Composite) | Regional vs Local Proxy | 12 mo / 12 mo | **`CONDITIONALLY_COMPATIBLE`** | Comparable annual transition (2022→2023 CPUE collapse analysis). |
| **2024** | Full Year (Jan–Dec) | Full Year (Annual Composite) | Regional vs Local Proxy | 12 mo / 12 mo | **`CONDITIONALLY_COMPATIBLE`** | Comparable annual transition (2023→2024 low-level CPUE stability). |
| **2025** | Full Year (Jan–Dec) | Full Year (Annual Composite) | Regional vs Local Proxy | 12 mo / 12 mo | **`CONDITIONALLY_COMPATIBLE`** | Comparable annual transition (2024→2025 minor CPUE rebound). |
| **2026** | Partial (Jan–Oct) | Partial (s/d Oktober 2026) | Regional vs Local Proxy | 10 mo / 10 mo | **`CONDITIONALLY_COMPATIBLE`** *(PARTIAL_PERIOD)* | Experimental comparison only; MUST be excluded from full-year statistical metrics. |

---

## 6. FISHING GEAR RANKING INTEGRATION CONSIDERATION

As clarified in Task 2.1:
- The top-three fishing gears (**Pancing Bejoran: 1312**, **Jaring Insang Hanyut: 1192**, **Pancing Ulur: 672**) represent an aggregated ranking over the entire 2022–2026 period.
- **Gear-Environmental Interaction:**
  - *Pancing Bejoran & Pancing Ulur (Hook & Line / Handline):* Surface-to-midwater visual predation gear. Highly sensitive to TSS (water turbidity) and SPL thermal stratification.
  - *Jaring Insang Hanyut (Drift Gillnet):* Pelagic filtering gear. Highly dependent on schooling dynamics and Chlorophyll-a aggregation fronts.
- Because fishing gear was not recorded annually or spatially by GPS coordinates, environmental statistics can only be compared to the aggregate CPUE, not disaggregated gear-specific CPUE.

---

## 7. SUMMARY & ACTIONABLE CONCLUSIONS

1. **Spatial Status:** Classified as `CONDITIONALLY_COMPATIBLE`. Pulau Sangiang serves as a valid regional oceanographic sentinel station for Banten waters.
2. **Temporal Status:** Classified as `CONDITIONALLY_COMPATIBLE`. 2022–2025 represent complete comparable annual cycles; 2026 represents a synchronized 10-month partial observation.
3. **Guardrail Enforced:** Full-year forecasting benchmarks must evaluate only 2022–2025 transitions (N=3). The 2026 partial period must remain isolated.

---
*Report end. See `environmental_map_statistics_comparison.md` for image layout vs database validation.*

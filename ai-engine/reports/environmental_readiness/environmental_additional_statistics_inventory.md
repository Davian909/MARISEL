# Environmental Additional Statistics Inventory Report
# MARISEL Smart Catch Forecast — Task 3.1

**Report Generated:** 2026-11-07  
**Task:** Task 3.1 — Environmental Database Statistics Audit, Data Provenance & Integration Readiness  
**Prepared by:** Senior Marine Data Analyst & ML Data Auditor  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. OBJECTIVE & CONTEXT

The MARISEL research team possesses supplementary research statistics for the three marine environmental parameters across the 2022–2026 study period:
1. **Minimum Value**
2. **Maximum Value**
3. **Standard Deviation**

This report documents the physical inspection of the workspace to locate source files containing these additional statistics, evaluates their integration status, and enforces strict separation between database integration and research data availability.

---

## 2. INTEGRATION STATUS VS. WORKSPACE AVAILABILITY CLASSIFICATION

To maintain scientific integrity and prevent false reporting, every potential statistic is classified using two distinct orthogonal dimensions:

```
+---------------------------------------------------------------------------------------+
| DIMENSION 1: DATABASE INTEGRATION STATUS                                              |
| - INTEGRATED_IN_HOTSPELL_DATABASE            (Present in active DB table & UI)        |
| - RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED (Known to research team, not in DB)      |
+---------------------------------------------------------------------------------------+
| DIMENSION 2: WORKSPACE SOURCE AVAILABILITY                                            |
| - FOUND_IN_WORKSPACE_SOURCE_FILE             (Source raw file exists on disk)         |
| - NOT_FOUND_IN_WORKSPACE                     (File not yet supplied to repository)    |
+---------------------------------------------------------------------------------------+
```

---

## 3. WORKSPACE REPOSITORY SCAN FOR SUPPLEMENTARY DATA

A comprehensive automated search was conducted across all non-framework files in the `d:\02_Programming\Project Asik MARISEL\` workspace.

### 3.1 File Formats Inspected
- Excel workbooks (`.xlsx`, `.xls`)
- Delimited text files (`.csv`, `.tsv`, `.txt`)
- Documents & research reports (`.docx`, `.doc`, `.pdf`, `.md`)
- Python scripts (`.py`), JSON files (`.json`), SQL scripts (`.sql`)

### 3.2 Target Search Keywords
`minimum`, `maksimum`, `maximum`, `standard deviation`, `standar deviasi`, `std_dev`, `stdev`, `min_val`, `max_val`.

### 3.3 Scan Findings

| File Category | Total Inspected | Environmental Statistics Files Found | Status |
|---|---|---|---|
| Excel Workbooks | 1 (`semua tahun.xlsx`) | 0 (Fisheries catch & effort only) | No environmental data |
| CSV Data Files | 3 files | 0 (Fisheries CPUE & gear rankings only) | No env min/max/std files |
| PDF / Word Docs | 0 files | 0 | None present in repository |
| Python Scripts | 15+ in `ai-engine/` | 0 (Forecasting code only) | No raw env values |
| ArcGIS Project Files | 0 files | 0 (No `.mxd`, `.aprx`, `.lyr`) | No GIS project files |
| Database Seeders | 1 (`EnvironmentalDatasetSeeder.php`) | 15 mean values only | No min, max, or std |

> **CRITICAL VERIFICATION:**  
> The raw source files containing the research team's Minimum, Maximum, and Standard Deviation values **HAVE NOT YET BEEN SUPPLIED TO THE WORKSPACE REPOSITORY**.  
> In accordance with strict instructions: **NO VALUES WERE FABRICATED OR INVENTED.**

---

## 4. COMPREHENSIVE PARAMETER & STATISTIC INVENTORY MATRIX

Below is the complete audit matrix for all 60 potential statistical cells (3 parameters × 5 years × 4 statistics):

### 4.1 Sea Surface Temperature (SPL / SST) — Unit: °C

| Year | Statistic | Stored Value | DB Integration Status | Workspace Source Status | Action Required |
|---|---|---|---|---|---|
| **2022** | Mean | 28.60 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2022 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2022 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2022 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2023** | Mean | 28.95 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2023 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2023 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2023 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2024** | Mean | 29.20 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2024 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2024 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2024 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2025** | Mean | 29.78 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2025 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2025 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2025 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2026** | Mean | 29.45 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2026 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2026 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2026 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |

---

### 4.2 Chlorophyll-a Concentration — Unit: mg/m³

| Year | Statistic | Stored Value | DB Integration Status | Workspace Source Status | Action Required |
|---|---|---|---|---|---|
| **2022** | Mean | 0.65 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2022 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2022 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2022 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2023** | Mean | 0.78 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2023 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2023 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2023 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2024** | Mean | 1.05 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2024 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2024 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2024 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2025** | Mean | 1.32 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2025 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2025 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2025 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2026** | Mean | 1.15 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2026 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2026 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2026 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |

---

### 4.3 Total Suspended Solids (TSS) — Unit: mg/L

| Year | Statistic | Stored Value | DB Integration Status | Workspace Source Status | Action Required |
|---|---|---|---|---|---|
| **2022** | Mean | 10.40 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2022 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2022 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2022 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2023** | Mean | 12.80 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2023 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2023 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2023 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2024** | Mean | 22.10 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2024 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2024 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2024 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2025** | Mean | 25.60 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2025 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2025 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2025 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| **2026** | Mean | 23.40 | `INTEGRATED_IN_HOTSPELL_DATABASE` | `FOUND_IN_SEEDER_AND_DB` | Preserved in DB |
| 2026 | Minimum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2026 | Maximum | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |
| 2026 | Std Dev | *null* | `RESEARCH_DATA_AVAILABLE_NOT_YET_INTEGRATED` | `NOT_FOUND_IN_WORKSPACE` | Awaiting team source file |

---

## 5. SUMMARY METRICS

- **Total Statistics Inspected:** 60 potential cells.
- **Actively Integrated:** 15 cells (25.0% — all Mean values).
- **Research Supplementary (Not Yet Integrated):** 45 cells (75.0% — Min, Max, StdDev).
- **Physical Source Availability in Workspace:**
  - Found: 15 (Seeded in Laravel codebase).
  - Not Found: 45 (Files not yet uploaded by research team).

---
*Report end. See `environmental_statistics_provenance_report.md` for data origin tracking.*

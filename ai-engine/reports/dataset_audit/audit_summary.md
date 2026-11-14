# MARISEL SMART CATCH FORECAST
## Task 1 Deliverable F: Executive Audit Summary

- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)
- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia
- **Module:** AI Engine — Smart Catch Forecast
- **Audit Date:** November 7, 2026
- **Auditor:** Senior Data Analyst & Machine Learning Data Auditor

---

### 1. Executive Summary

This executive audit summary synthesizes the findings of the comprehensive data audit performed on the primary research dataset (`semua tahun.xlsx`) prepared for the **MARISEL Smart Catch Forecast** module.

The audit was conducted strictly using non-destructive inspection techniques via Python's underlying OpenXML parsers, ensuring zero alteration, renaming, or data modification of the original research asset.

---

### 2. Confirmed Dataset Specifications

| Attribute | Verified Value |
| :--- | :--- |
| **Excel Filename** | `semua tahun.xlsx` |
| **Full File Location** | `D:\02_Programming\Project Asik MARISEL\ai-engine\data\raw\semua tahun.xlsx` |
| **File Size & Format** | 9,119 bytes (8.90 KB) — Microsoft Excel OpenXML (`.xlsx`) |
| **Author / Editor** | `SALWA RAHMADINA` (Created: 2026-11-06T13:44:06Z, Modified: 2026-11-06T14:31:52Z) |
| **Worksheet Count** | Exactly **1 worksheet** named `Sheet1` |
| **Data Range** | Row 2 (Headers) through Row 7 (5 annual observations: 2022, 2023, 2024, 2025, 2026) |
| **Fisheries Variables** | Year (`tahun`), Yellowstripe Scad Catch (`Selar Kuning (kg)`), Fishing Trips (`trip`), CPUE (`cpue`), Dominant Gear (`alat tangkap`), Unlabelled Count (`Column G`) |
| **Environmental Variables** | **None.** No oceanographic or satellite variables exist in the Excel workbook. |

---

### 3. Critical Data Quality Findings & Anomalies

The audit uncovered several critical anomalies that directly impact engineering, data preprocessing, and modeling:

1. **Indonesian Thousand-Separator Float Conversion Bug (Column C):**
   - Figures entered with dots (`356.941`, `13.456`, `23.583`) were parsed by Excel as fractional numbers (`356.94099999999997`, `13.456`, `23.582999999999998`).
   - If read naively by automated scripts, catch values will be underestimated by a factor of $1,000\times$.
2. **CPUE Column Storage & Text Formatting (Column E):**
   - CPUE values are stored as hardcoded text strings, not numeric formulas.
   - Formats are inconsistent: 2022 uses a comma decimal with a trailing period (`40,51 kg/trip.`), 2023 uses a dot decimal with a trailing period (`2.36 kg/trip.`), and 2024–2026 use dot decimals without trailing periods (`0.85 kg/trip`, `1.39 kg/trip`, `3.48 kg/trip`).
3. **2026 CPUE Mathematical Discrepancy:**
   - Independent recalculation: $\frac{23,583 \text{ kg}}{6,787 \text{ trips}} = 3.474731 \dots \text{ kg/trip}$.
   - Under standard mathematical rounding to 2 decimal places, the correct value is **$3.47 \text{ kg/trip}$**, whereas the Excel sheet records **$3.48 \text{ kg/trip}$** ($\Delta = -0.01$).
4. **Unlabelled Column G:**
   - Column G contains values `1312` (2022), `672` (2023), and `1192` (2024), but lacks a column header. Its unit of measurement (vessels, gear units, or gear trips) is undefined.
5. **Missing Gear Data for 2025 and 2026:**
   - Columns F and G are completely empty for 2025 and 2026.
6. **Project Discussion Notes Misattribution:**
   - Preliminary project notes stated: *"Pancing bejoran: 2026, approximately 1,312"*.
   - In reality, the workbook records *pancing bejoran* and count `1312` in **2022**, while 2026 has no gear data at all.
7. **Spatial Metadata Disconnect:**
   - The workbook contains zero spatial identifiers or coordinates.
   - The data is derived from regional KKP aggregates (Kabupaten Serang / Banten) and cannot be claimed as localized catch bounded exclusively to Pulau Sangiang waters without explicit documentation.
8. **Temporal Resolution and 2026 Incompleteness:**
   - Data is strictly annual ($N=5$). There are zero monthly or quarterly observations.
   - As of November 7, 2026, calendar year 2026 is still in progress; the 2026 record represents preliminary or partial-year data.

---

### 4. Forecasting Feasibility Summary

| Algorithm / Scope | Verdict | Rationale |
| :--- | :---: | :--- |
| **Annual CPUE Analysis** | **FEASIBLE** | Historical trajectory plotting and volatility analysis are fully supported. |
| **Exploratory Annual Forecast** | **FEASIBLE (Baseline)** | Supported via simple heuristic models (Naive Persistence / Moving Average) with transparent uncertainty bands. |
| **Reliable Annual ML Forecast** | **NOT FEASIBLE** | $N=5$ provides only 3 degrees of freedom; cannot support multi-parameter fitting or out-of-sample validation. |
| **Four-Quarter CPUE Forecast (Q1–Q4)** | **NOT FEASIBLE** | Zero empirical quarterly observations exist. Generating quarterly forecasts from annual data would violate anti-fabrication guidelines. |
| **SARIMAX Time-Series Model** | **UNSUITABLE** | Requires multiple seasonal cycles ($N \ge 16-50$). Mathematically over-parameterized on $N=5$. |
| **Random Forest & XGBoost** | **UNSUITABLE** | Ensemble decision trees overfit and memorize tabular rows when $N \le 5$. Metrics would be illusory. |

---

### 5. Recommended Next Development Phase

Based on the audit conclusions, the following steps are recommended for Phase 2:

1. **Researcher Clarification:**
   - Submit the clarification questionnaire to Salwa Rahmadina regarding Column G definitions, 2025–2026 gear omissions, and the temporal scope of the 2026 figure.
2. **Robust Data Preprocessing Pipeline (`ai-engine/src/preprocessing/`):**
   - Implement an automated ingestion script that cleans Indonesian thousand separators, normalizes CPUE strings into `float64`, and structures clean working datasets without modifying `semua tahun.xlsx`.
3. **Scientifically Defensible AI Engine Architecture:**
   - Adopt a **Dual-Mode Engine**:
     - **Mode 1 (Operational Baseline):** Transparent Naive / Exponential Smoothing / Drift forecaster for annual CPUE, with explicit confidence intervals.
     - **Mode 2 (Exploratory Correlation):** Bivariate environmental-fisheries correlation module linking annual CPUE with MARISEL environmental datasets (SPL, Chlorophyll-a, TSS).
   - Display a clear advisory in the MARISEL frontend noting that quarterly forecasts require future seasonal logbook integration.

---

### 6. Verification of Created Deliverables

All six required audit deliverables have been compiled, verified, and saved in the project repository:

1. [`dataset_profiling_report.md`](file:///D:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/dataset_audit/dataset_profiling_report.md)
2. [`cpue_verification_report.md`](file:///D:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/dataset_audit/cpue_verification_report.md)
3. [`geographic_temporal_coverage_report.md`](file:///D:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/dataset_audit/geographic_temporal_coverage_report.md)
4. [`fishing_gear_data_report.md`](file:///D:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/dataset_audit/fishing_gear_data_report.md)
5. [`forecasting_feasibility_report.md`](file:///D:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/dataset_audit/forecasting_feasibility_report.md)
6. [`audit_summary.md`](file:///D:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/dataset_audit/audit_summary.md)

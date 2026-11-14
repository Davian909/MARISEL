# MARISEL SMART CATCH FORECAST
## Task 1 Deliverable A: Dataset Profiling Report

- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)
- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia
- **Module:** AI Engine — Smart Catch Forecast
- **Audit Date:** November 7, 2026
- **Auditor:** Senior Data Analyst & Machine Learning Data Auditor

---

### 1. Executive Summary & File Identification

A comprehensive data audit was conducted on the consolidated research dataset provided for the MARISEL Smart Catch Forecast module. The source dataset was located and inspected strictly in a non-destructive manner without altering, overwriting, or converting the original file.

#### File Metadata

| Attribute | Value |
| :--- | :--- |
| **Filename** | `semua tahun.xlsx` |
| **Exact Path** | `D:\02_Programming\Project Asik MARISEL\ai-engine\data\raw\semua tahun.xlsx` |
| **File Size** | 9,119 bytes (8.90 KB) |
| **File Format** | Microsoft Excel OpenXML Spreadsheet (`.xlsx`) |
| **Application** | Microsoft Excel (Version 16.0300) |
| **Document Creator** | `SALWA RAHMADINA` |
| **Last Modified By** | `SALWA RAHMADINA` |
| **Creation Timestamp** | `2026-11-06T13:44:06Z` |
| **Last Modified Timestamp** | `2026-11-06T14:31:52Z` |
| **Integrity Status** | Intact, valid ZIP archive, fully parseable |

---

### 2. Workbook Structure & Worksheet Inventory

Inspection of the workbook package (`xl/workbook.xml` and package relationships) reveals exactly **one** worksheet. There are no hidden, external, or auxiliary worksheets in the workbook.

| Sheet Index | Sheet Name | Sheet ID | Relationship ID | Total Rows | Total Columns | Status |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| 1 | `Sheet1` | `1` | `rId1` | 6 (Rows 2–7) | 6 (Cols B–G) | Active / Visible |

> [!NOTE]
> The spreadsheet starts at **Row 2** and **Column B**. Row 1 and Column A are completely blank and unpopulated.

---

### 3. Column-by-Column Inventory and Specifications

The table below details all columns present in `Sheet1`, including their spreadsheet position, header, storage data type, and semantic interpretation.

| Col Ref | Header Name (Row 2) | Excel Storage Type | Logical Data Type | Populated Rows | Missing / Null Rows | Semantic Interpretation |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **B** | `tahun` | Numeric (`n`) | Integer (`int64`) | 5 (Rows 3–7) | 0 | Observation Year (2022–2026) |
| **C** | `Selar Kuning (kg)` | Numeric (`n`) | Float (`float64`) / Int | 5 (Rows 3–7) | 0 | Catch Production of Yellowstripe Scad (kg) |
| **D** | `trip` | Numeric (`n`) | Integer (`int64`) | 5 (Rows 3–7) | 0 | Fishing Effort (Number of Fishing Trips) |
| **E** | `cpue` | Shared String (`s`) | String (`object`) | 5 (Rows 3–7) | 0 | Catch Per Unit Effort with literal text units |
| **F** | `alat tangkap` | Shared String (`s`) | String (`object`) | 3 (Rows 3–5) | 2 (Rows 6–7) | Dominant Fishing Gear Category |
| **G** | *(No Header)* | Numeric (`n`) | Integer (`int64`) | 3 (Rows 3–5) | 2 (Rows 6–7) | Unlabelled gear count / vessel units / gear trips |

---

### 4. Raw Cell Data Extraction (Exact Sheet Contents)

The following table presents the raw data exactly as extracted from the underlying OpenXML spreadsheet markup:

| Row | Col B (`tahun`) | Col C (`Selar Kuning (kg)`) | Col D (`trip`) | Col E (`cpue`) | Col F (`alat tangkap`) | Col G *(Unlabelled)* |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **2** | `tahun` | `Selar Kuning (kg)` | `trip` | `cpue` | `alat tangkap` | *(Empty)* |
| **3** | `2022` | `356.94099999999997` | `8812` | `40,51 kg/trip.` | `pancing bejoran` | `1312` |
| **4** | `2023` | `13.456` | `5711` | `2.36 kg/trip.` | `Pancing Ulur` | `672` |
| **5** | `2024` | `3701` | `4378` | `0.85 kg/trip` | `Jaring Insang Hanyut` | `1192` |
| **6** | `2025` | `3342` | `2403` | `1.39 kg/trip` | *(Empty)* | *(Empty)* |
| **7** | `2026` | `23.582999999999998` | `6787` | `3.48 kg/trip` | *(Empty)* | *(Empty)* |

---

### 5. Data Quality Findings & Critical Anomalies

#### Anomaly 1: Indonesian Thousand-Separator Float Conversion Bug (Column C)
In Indonesian financial and statistical notation, a dot (`.`) is the thousand separator (e.g., `356.941` = three hundred fifty-six thousand nine hundred forty-one), whereas a comma (`,`) is the decimal separator.
- When entering the figures `356.941`, `13.456`, and `23.583` into Excel on an operating system configured with US English regional settings (where dot is decimal), Excel automatically parsed the values as fractional floating-point numbers:
  - `356.941` $\rightarrow$ stored as `356.94099999999997`
  - `13.456` $\rightarrow$ stored as `13.456`
  - `23.583` $\rightarrow$ stored as `23.582999999999998`
- Conversely, for `2024` (`3701`) and `2025` (`3342`), the numbers were entered without dots and were properly stored as whole integers.
- **Impact:** Any automated code or script performing a naive read (e.g. `pd.read_excel`) without parsing will read the 2022 catch as 356.94 kg rather than 356,941 kg (a 1,000x error).

#### Anomaly 2: Text Storage and Format Inconsistency in CPUE (Column E)
CPUE is not stored as an Excel formula or numeric value:
- All values in Column E are static strings pointing to the Excel Shared Strings table.
- **Inconsistent Decimal Separators:**
  - 2022: Comma separator (`40,51 kg/trip.`)
  - 2023–2026: Dot separator (`2.36`, `0.85`, `1.39`, `3.48`)
- **Inconsistent Trailing Punctuation:**
  - 2022 and 2023 have a trailing dot: `kg/trip.`
  - 2024, 2025, and 2026 have no trailing dot: `kg/trip`
- **Impact:** Column E cannot be treated as a numeric vector without regex cleaning and normalization.

#### Anomaly 3: Completely Unlabelled Column G
- Column G contains numeric integers in Rows 3, 4, and 5 (`1312`, `672`, `1192`), but Cell G2 is completely blank.
- The unit of measurement and metric definition (number of gear units, active vessels, or trips specific to that gear) is undefined in the workbook.

#### Anomaly 4: Missing Fishing Gear Data for 2025 and 2026 (Columns F and G)
- Cells F6, G6, F7, and G7 are completely null.
- Dominant fishing gear is missing for 40% of the observation period.

#### Anomaly 5: Case Inconsistency in Gear Names (Column F)
- Row 3: `pancing bejoran` (all lowercase)
- Row 4: `Pancing Ulur` (Title Case)
- Row 5: `Jaring Insang Hanyut` (Title Case)

#### Anomaly 6: Complete Absence of Environmental and Oceanographic Variables
- The workbook contains **zero** environmental variables (no Sea Surface Temperature / SPL, no Chlorophyll-a, no Total Suspended Solids / TSS, and no Marine Heatwave indicators).

---

### 6. Summary of Dataset Dimensions

- **Total Observations ($N$):** 5 annual records (2022–2026).
- **Temporal Resolution:** Annual only (no monthly or quarterly data).
- **Data Completeness:**
  - `tahun`, `Selar Kuning (kg)`, `trip`, `cpue`: 100% (5/5 rows)
  - `alat tangkap`, `Column G`: 60% (3/5 rows; missing 2025–2026)
- **Spatial Granularity:** Macro/regional KKP fisheries aggregate (no localized Sangiang coordinates or ports specified).

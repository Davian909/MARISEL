# MARISEL SMART CATCH FORECAST
## DELIVERABLE 1: LATEST WORKBOOK PROFILE & STRUCTURAL INSPECTION

**Document ID:** MARISEL-AUDIT-LATEST-PROFILE  
**Audit Date:** 2026-11-09 00:27:18  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

### 1. Source Identification & File Integrity

| Attribute | Audited Source File | Expected Specification | Discrepancy Status |
| :--- | :--- | :--- | :--- |
| **Physical Path** | `D:\02_Programming\Project Asik MARISEL\ai-engine\data\raw\semua tahun (2).xlsx` | `ai-engine/data/raw/semua tahun (1).xlsx` | **VARIANCE IDENTIFIED** |
| **File Name** | `semua tahun (2).xlsx` | `semua tahun (1).xlsx` | User download artifact index variance |
| **File Size** | 9,664 bytes (9.44 KB) | ~9.4 KB | Verified intact |
| **SHA-256 Checksum** | `4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb` | N/A | Cryptographically verified |
| **MD5 Checksum** | `9791e8ef22f46d4e05e937dc818dac83` | N/A | Cryptographically verified |
| **Primary Source Status** | Primary Active Source | Active Primary Source | Read-only audit confirmed |

> [!NOTE]
> **Source Naming Discrepancy:** The audit specification anticipated the file name `semua tahun (1).xlsx`. The actual physical file placed in the repository workspace is `semua tahun (2).xlsx`. Inspection confirms that `semua tahun (2).xlsx` contains 100% of the figures, columns, and preliminary diagnostic leads cited in the task instructions. No other `.xlsx` files exist in the project.

---

### 2. Worksheet Architecture & Dimension Analysis

- **Total Worksheets:** 1
- **Worksheet Names:** `Sheet1`
- **Active Sheet Audited:** `Sheet1` (Sheet ID: `1`, Relationship ID: `rId1`)
- **Reported Dimension:** `B1:O7` (Columns B to O, Rows 1 to 7)
- **Used Rows:** 7 total rows (Row 1: Quarterly Category Header; Row 2: Field Subheaders; Rows 3–7: Observation Records for 2022–2026).
- **Hidden Elements:**
  - Hidden Rows: **0**
  - Hidden Columns: **0**
  - Hidden Worksheets: **0**

---

### 3. Merged Ranges & Header Typographic Audit

The workbook features merged headers in Row 1 denoting quarterly blocks:

| Merged Range | Cell Value | Semantic Meaning | Notes & Source Typo |
| :--- | :--- | :--- | :--- |
| **C1:D1** | `triwulan 1` | Quarter 1 (Jan–Mar) | Standard Indonesian spelling |
| **E1:F1** | `tiwulan 2` | Quarter 2 (Apr–Jun) | **Typographical error in raw source** (`tiwulan` instead of `triwulan`) |
| **G1:H1** | `triwulan 3` | Quarter 3 (Jul–Sep) | Standard Indonesian spelling |
| **I1:J1** | `triwulan 4` | Quarter 4 (Oct–Dec) | Standard Indonesian spelling |

---

### 4. Comprehensive Column Dictionary (B to O)

| Column | Cell Ref (Row 2) | Raw Header String | Standardized Field Name | Storage Data Type | Context & Field Description |
| :---: | :---: | :--- | :--- | :--- | :--- |
| **B** | B2 | `tahun` | `year` | Numeric Integer | Calendar year of record (2022–2026). |
| **C** | C2 | `jumlah kapal` | `q1_vessel_trips` | Numeric Integer | Q1 vessel count / arrivals / fishing trips. |
| **D** | D2 | `jumlah tangkapan/kg` | `q1_catch_kg` | Numeric Float / Int | Q1 Yellowstripe scad catch in kg. |
| **E** | E2 | `jumlah kapal` | `q2_vessel_trips` | Numeric Integer | Q2 vessel count / arrivals / fishing trips. |
| **F** | F2 | `jumlah tangkapan/kg` | `q2_catch_kg` | Numeric Float / Int | Q2 Yellowstripe scad catch in kg. |
| **G** | G2 | `jumlah kapal` | `q3_vessel_trips` | Numeric Integer | Q3 vessel count / arrivals / fishing trips. |
| **H** | H2 | `jumlah tangkapan/kg` | `q3_catch_kg` | Numeric Float / Int | Q3 Yellowstripe scad catch in kg. |
| **I** | I2 | `jumlah kapal` | `q4_vessel_trips` | Numeric Integer | Q4 vessel count / arrivals / fishing trips. |
| **J** | J2 | `jumlah tangkapan/kg` | `q4_catch_kg` | Numeric Float / Int | Q4 Yellowstripe scad catch in kg. |
| **K** | K2 | `Selar Kuning (kg)` | `annual_catch_kg` | Numeric Float / Int | Reported annual Yellowstripe scad catch in kg. |
| **L** | L2 | `trip` | `annual_trips` | Numeric Integer | Reported annual fishing trip count. |
| **M** | M2 | `cpue` | `reported_cpue` | String / Text | Source-reported annual Catch Per Unit Effort. |
| **N** | N2 | `alat tangkap` | `gear_name` | String / Text | Cross-period Top 3 fishing gear type name. |
| **O** | O2 | `jumlah alat tangkap` | `gear_metric_val` | Numeric Integer | Source metric value for Top 3 fishing gear. |

---

### 5. Number Formatting & Locale Interpretation Findings

1. **Zero Formulas Present:**
   - Audit inspection of `xl/worksheets/sheet1.xml` revealed **0 formula tags (`<f>`)**.
   - Every single cell value across all 7 rows and 14 columns was entered as a static literal number or string. No dynamic formulas (`SUM`, `AVERAGE`, division) were used by the source author.

2. **Indonesian Thousands-Separator Floating-Point Artifacts:**
   - In Indonesian computer locales, the period (`.`) functions as a thousands separator, whereas the comma (`,`) serves as the decimal separator.
   - When figures with thousands separators were typed into Excel without explicit text formatting, Excel interpreted them as floating-point numbers:
     - D3: `344.533` represents **344,533 kg** (2022 Q1 catch).
     - H3: `1.025` represents **1,025 kg** (2022 Q3 catch).
     - J3: `10.395` represents **10,395 kg** (2022 Q4 catch).
     - K3: `356.941` represents **356,941 kg** (2022 Annual catch).
     - K4: `13.456` represents **13,456 kg** (2023 Annual catch).
     - F6: `4.921` represents **4,921 kg** (2025 Q2 catch).
     - H6: `11.922` represents **11,922 kg** (2025 Q3 catch).
     - K6: `23.583` represents **23,583 kg** (2025 Annual catch).
     - F7: `2.022` represents **2,022 kg** (2026 Q2 catch).
   - All parser logic strictly handles these as integer kilogram values.

3. **Inconsistent CPUE String Formatting:**
   - Column M stores CPUE as unstructured strings with variable syntax:
     - 2022 (M3): `'40,51 kg/trip.'` (Indonesian comma decimal, trailing period).
     - 2023 (M4): `'2.36 kg/trip.'` (English dot decimal, trailing period).
     - 2024 (M5): `'0.85 kg/trip'` (English dot decimal, no trailing period).
     - 2025 (M6): `'1.39 kg/trip'` (English dot decimal, no trailing period).
     - 2026 (M7): `'3.48 kg/trip'` (English dot decimal, no trailing period).

4. **Gear Data Sparsity in Rows 6 and 7:**
   - Columns N and O contain values only in Rows 3, 4, and 5 (Pancing bejoran = 1,312; Pancing Ulur = 672; Jaring Insang Hanyut = 1,192).
   - Cells N6, O6, N7, and O7 are completely empty (`None`), confirming that gear categories represent a 3-element cross-period ranking rather than annual time-series observations.

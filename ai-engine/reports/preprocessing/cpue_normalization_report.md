# MARISEL SMART CATCH FORECAST
## Task 2 & 2.1: Data Preprocessing & CPUE Normalization Report

- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)
- **Target Species:** Yellowstripe Scad (*Selaroides leptolepis*)
- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia
- **Source Workbook:** `ai-engine/data/raw/semua tahun.xlsx` (Preserved Unmodified)
- **Pipeline:** `ai-engine/src/preprocessing/`
- **Last Revision Date:** November 7, 2026 (Task 2.1 Updates Incorporated)

---

### 1. Preprocessing Summary

A safe, non-destructive data preprocessing pipeline was developed and executed on `semua tahun.xlsx`. The original research file was read directly via standard library OpenXML XML parsers without third-party Excel dependencies. All raw cell representations are retained alongside explicitly audited normalized values.


### 2. Normalized Annual Fisheries Dataset (Decoupled from Fishing Gear Ranking)

| Year | Raw Catch | Normalized Catch (kg) | Trips | Raw CPUE Text | Reported CPUE | Recalculated CPUE | Delta | CPUE Status | Temporal Coverage Status |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **2022** | `356.941` | 356,941 | 8,812 | `40,51 kg/trip.` | 40.51 | **40.51** | +0.00 | `EXACT_MATCH` | `COMPLETE_CALENDAR_YEAR` |
| **2023** | `13.456` | 13,456 | 5,711 | `2.36 kg/trip.` | 2.36 | **2.36** | +0.00 | `EXACT_MATCH` | `COMPLETE_CALENDAR_YEAR` |
| **2024** | `3701` | 3,701 | 4,378 | `0.85 kg/trip` | 0.85 | **0.85** | +0.00 | `EXACT_MATCH` | `COMPLETE_CALENDAR_YEAR` |
| **2025** | `3342` | 3,342 | 2,403 | `1.39 kg/trip` | 1.39 | **1.39** | +0.00 | `EXACT_MATCH` | `COMPLETE_CALENDAR_YEAR` |
| **2026** | `23.583` | 23,583 | 6,787 | `3.48 kg/trip` | 3.48 | **3.47** | -0.01 | `DOCUMENTED_DISCREPANCY_2026_ROUNDING` | `PARTIAL_YEAR_THROUGH_OCTOBER` |

---

### 3. Confirmed Top-Three Fishing Gear Ranking (2022–2026)

As clarified by the research team in Task 2.1, the fishing gear categories listed in Sheet1 do NOT represent annual dominant gear. Instead, they represent the **top three fishing gears based on cumulative catch acquisition across the entire 2022–2026 research period**:

| Rank | Fishing Gear | Source Metric Value | Unit | Period | Selection Basis |
| :---: | :---: | :---: | :---: | :---: | :--- |
| **1** | **Pancing Bejoran** | 1,312 | *Unverified* | 2022–2026 | Top cumulative catch production ranking |
| **2** | **Jaring Insang Hanyut** | 1,192 | *Unverified* | 2022–2026 | Top cumulative catch production ranking |
| **3** | **Pancing Ulur** | 672 | *Unverified* | 2022–2026 | Top cumulative catch production ranking |

> [!IMPORTANT]
> Fishing gear data has been decoupled from individual annual CPUE observations. > Empty gear cells for 2025 and 2026 in the Excel file are not missing annual records; they simply mark the end of the top-three list.

---

### 4. Rule-by-Rule Normalization Decisions

#### Rule 1: Resolution of Indonesian Thousand-Separator Dot Bug (Years 2022, 2023, 2026)
- Raw floats `356.94099999999997`, `13.456`, and `23.582999999999998` were scaled by 1,000 to recover the intended integers ($356,941$ kg, $13,456$ kg, and $23,583$ kg).
- Confirmed by CPUE formula consistency ($356,941 / 8,812 = 40.51$ kg/trip; $13,456 / 5,711 = 2.36$ kg/trip).

#### Rule 2: Native Integer Preservation (Years 2024, 2025)
- Preserved as whole numbers without scaling ($3,701$ kg and $3,342$ kg).

#### Rule 3: 2026 CPUE Rounding Discrepancy
- Recalculated CPUE: $23,583 / 6,787 = 3.4747... \approx 3.47$ kg/trip.
- Reported text: `3.48 kg/trip`.
- Both values preserved; delta $-0.01$ documented.

#### Rule 4: 2026 Temporal Coverage Update (Task 2.1)
- Classified as `PARTIAL_YEAR_THROUGH_OCTOBER` (January–October 2026).
- Not annualized; excluded from standard full-year YoY comparisons.


---

### 5. Exported Processed Datasets

- `ai-engine/data/processed/annual_catch_effort_cpue_normalized.csv`
- `ai-engine/data/processed/annual_catch_effort_cpue_normalized.json`
- `ai-engine/data/processed/top_three_fishing_gear_ranking_2022_2026.csv`
- `ai-engine/data/processed/top_three_fishing_gear_ranking_2022_2026.json`
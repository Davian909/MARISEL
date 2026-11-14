# MARISEL SMART CATCH FORECAST
## Task 1 Deliverable D: Fishing Gear Data Report

- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)
- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia
- **Module:** AI Engine — Smart Catch Forecast
- **Audit Date:** November 7, 2026
- **Auditor:** Senior Data Analyst & Machine Learning Data Auditor

---

### 1. Inventory of Fishing Gear Data in `semua tahun.xlsx`

The research workbook contains two columns dedicated to fishing gear:
- **Column F:** Header `alat tangkap` (Storage: Shared String)
- **Column G:** Header **(BLANK / UNLABELLED)** (Storage: Integer)

#### Extracted Records

| Row | Year (Col B) | Fishing Gear Name (Col F) | Count (Col G - Unlabelled) | Total Annual Trips (Col D) | Gear Count as % of Total Trips |
| :---: | :---: | :---: | :---: | :---: | :---: |
| **3** | **2022** | `pancing bejoran` | `1312` | 8,812 | 14.89% |
| **4** | **2023** | `Pancing Ulur` | `672` | 5,711 | 11.77% |
| **5** | **2024** | `Jaring Insang Hanyut` | `1192` | 4,378 | 27.23% |
| **6** | **2025** | *(BLANK / NULL)* | *(BLANK / NULL)* | 2,403 | N/A |
| **7** | **2026** | *(BLANK / NULL)* | *(BLANK / NULL)* | 6,787 | N/A |

---

### 2. Discrepancy Analysis: Project Notes vs. Actual Spreadsheet

A major discrepancy was uncovered between the preliminary research discussion notes and the actual contents of the Excel workbook:

#### Discrepancy Matrix

| Metric / Variable | Stated in Preliminary Discussion Notes | Actual Record in `semua tahun.xlsx` | Auditor Finding & Assessment |
| :--- | :--- | :--- | :--- |
| **Pancing Bejoran Count** | Stated as: **"Year 2026, approx. 1,312"** | Recorded in: **Year 2022, Cell G3 = 1312** | **CRITICAL MISATTRIBUTION:** The discussion notes erroneously attributed the 1,312 count to 2026. In the source file, it belongs to 2022. In 2026, gear data is completely missing. |
| **Pancing Ulur Count** | Stated as: **"Year 2023, approx. 672"** | Recorded in: **Year 2023, Cell G4 = 672** | **CONFIRMED:** Matches Cell G4. |
| **Jaring Insang Count** | Stated as: **"Year 2024, approx. 1,192"** | Recorded in: **Year 2024, Cell G5 = 1192** (`Jaring Insang Hanyut`) | **CONFIRMED:** Matches Cell G5. |
| **Jaring Liongbung (2024)** | Mentioned in notes: **"1,192"** | **NOT PRESENT** in workbook | Secondary category absent from spreadsheet. |
| **Jaring Insang (2024: 666)** | Mentioned in notes: **"666"** | **NOT PRESENT** in workbook | Alternative figure absent from spreadsheet. |
| **Pancing Ulur (2023: 607)** | Mentioned in notes: **"607"** | **NOT PRESENT** in workbook | Alternative figure absent from spreadsheet. |

> [!CRITICAL]
> **Key Finding:**
> In the actual research file, **2025 and 2026 have NO fishing gear entries whatsoever**.
> The claim that *Pancing bejoran* represents 2026 was an informal note error. In reality, *Pancing bejoran* was recorded in 2022.

---

### 3. Interpretation and Ambiguity of Column G

Column G lacks a header in Cell G2, introducing significant semantic ambiguity:

1. **Hypothesis 1: Active Fleet / Vessel Units (*Jumlah Unit Armada Penangkapan*):**
   - In Indonesian capture fisheries statistics, KKP records the number of operational vessels categorized by gear type (e.g., 1,312 units of *pancing bejoran* boats in 2022).
2. **Hypothesis 2: Specific Fishing Effort (*Trip Alat Tangkap Tersebut*):**
   - Alternatively, it could represent the subset of fishing trips conducted specifically with that dominant gear (e.g., of 8,812 total trips in 2022, 1,312 trips were conducted using *pancing bejoran*).
3. **Hypothesis 3: Total Gear Units (*Jumlah Unit Alat Penangkap Ikan*):**
   - The total number of hooks or nets owned by registered fishers in the regency.

Because Cell G2 is blank and no explanatory notes or metadata sheets exist in the workbook, **Column G cannot be reliably incorporated into quantitative ML feature engineering without written clarification from the data collector (Salwa Rahmadina)**.

---

### 4. Methodological Problem: Inconsistent Dominant Gear Across Years

In classical fisheries dynamics and stock assessment (Gulland, 1983; Maunder & Punt, 2004), CPUE is only proportional to stock abundance if **fishing effort is standardized**:

$$\text{CPUE}_{\text{standardized}} = \frac{\text{Catch}}{\sum_i (E_i \times \text{FPE}_i)}$$

Where $\text{FPE}_i$ is the Fishing Power Effort index of gear type $i$ relative to a standard reference gear.

In `semua tahun.xlsx`:
- **2022:** Dominant gear is *pancing bejoran* (a bamboo pole-and-line variant targeting pelagics near aggregating structures).
- **2023:** Dominant gear shifts to *pancing ulur* (handline, targeting individual fish at specific depths).
- **2024:** Dominant gear shifts to *jaring insang hanyut* (drift gillnet, a passive entangling net covering large surface areas).
- **2025–2026:** Unknown / unrecorded.

#### Scientific Implication
Because the dominant gear type changes annually and total fishing effort (Column D) aggregates all vessel trips without gear standardization:
1. The massive collapse of CPUE from **40.51 kg/trip in 2022** down to **0.85 kg/trip in 2024** (a 98% drop) may reflect changes in gear composition, targeting strategies, or fuel subsidies rather than pure biological fish population collapse.
2. Direct unstandardized CPUE comparisons across these years introduce substantial bias into time series and forecasting models.

---

### 5. Categorization and Naming Inconsistencies

1. **Typographic & Case Inconsistency:**
   - 2022: `pancing bejoran` (all lowercase)
   - 2023: `Pancing Ulur` (Capitalized Words)
   - 2024: `Jaring Insang Hanyut` (Capitalized Words)
2. **Missing Observations:**
   - 2025: Null
   - 2026: Null

---

### 6. Required Confirmation Questions for the Research Team

To resolve these ambiguities before proceeding to model development, the following questions must be submitted to the data collector:

1. **Column G Header & Unit:** What is the exact definition and unit of measurement for Column G (e.g., number of vessels, number of gear units, or trips for that gear)?
2. **2025 and 2026 Gear Data:** Were dominant fishing gears and their counts omitted due to missing KKP records, or was the survey not conducted for these years?
3. **Discrepancy in Discussion Notes:** Can you confirm that 1,312 belongs to 2022 (*pancing bejoran*) and not 2026?
4. **Gear Standardization:** Were the total annual trips in Column D recorded across all fishing gears, or only for yellowstripe scad targeting fleets?

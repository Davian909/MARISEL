# MARISEL SMART CATCH FORECAST
## Task 2.1: Fishing Gear Selection & Ranking Analysis Report

- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)
- **Target Species:** Yellowstripe Scad (*Selaroides leptolepis*)
- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia
- **Ranking Period:** 2022–2026 (Full 5-Year Research Scope)
- **Date:** November 7, 2026 (Revised per Task 2.1 Research Clarification)

---

### 1. Corrected Fishing Gear Interpretation

Following direct clarification from the research team in Task 2.1, the interpretation of the fishing gear data in the research workbook has been corrected:
1. **Cross-Period Top-Three Ranking:** The three gear types listed in `semua tahun.xlsx` represent the **top three fishing gear categories** selected based on overall catch production acquisition across the entire 2022–2026 research period.
2. **Decoupling from Annual Observations:** They are **NOT** annual dominant gear records. The row alignment in Sheet1 (where Pancing Bejoran was beside 2022, Pancing Ulur beside 2023, and Jaring Insang Hanyut beside 2024) was purely a layout artifact of the summary table.
3. **Non-Missing Status for 2025 and 2026:** Rows 6 and 7 (2025 and 2026) have blank gear cells because the ranking consists of exactly three items (Rank 1, Rank 2, Rank 3). They must **NOT** be reported as missing annual observations.


### 2. Confirmed Top-Three Ranking Matrix

| Rank | Fishing Gear Name | Source Metric Value | Unit Status | Evaluation Scope | Selection Basis |
| :---: | :---: | :---: | :---: | :---: | :--- |
| **#1** | **Pancing Bejoran** | 1,312 | `UNKNOWN_OR_UNVERIFIED` | 2022–2026 | Top fishing production / catch acquisition ranking over overall 2022-2026 research period |
| **#2** | **Jaring Insang Hanyut** | 1,192 | `UNKNOWN_OR_UNVERIFIED` | 2022–2026 | Top fishing production / catch acquisition ranking over overall 2022-2026 research period |
| **#3** | **Pancing Ulur** | 672 | `UNKNOWN_OR_UNVERIFIED` | 2022–2026 | Top fishing production / catch acquisition ranking over overall 2022-2026 research period |

---

### 3. Metric Value Integrity & Unit Status

- **Rank 1 — Pancing Bejoran (1,312):** Pole-and-line variant with bamboo rod.
- **Rank 2 — Jaring Insang Hanyut (1,192):** Drift gillnet.
- **Rank 3 — Pancing Ulur (672):** Handline.
- **Preservation of Raw Values:** The source values (`1312`, `1192`, `672`) are preserved without arbitrary scaling or modification. Their unit (active boats, registered gear sets, or total trips over the period) remains unverified and is documented as `UNKNOWN_OR_UNVERIFIED` until formally confirmed by source ledgers.


---

### 4. Ranking Visualization

![Top Three Fishing Gear Ranking](figures/fishing_gear_ranking.png)


---

### 5. Methodological & Machine Learning Implications

1. **Decoupled from Time Series:** Fishing gear is not an annual feature variable for time-series forecasting ($X_t$). It represents categorical fleet profile metadata for the fishery.
2. **Effort Standardization Confirmation:** Because annual trips in Column D encompass all fleet operations, CPUE represents nominal aggregate catch per trip rather than gear-standardized effort.
3. **Absence of Secondary Categories:** Secondary categories mentioned in preliminary discussions (*Jaring liongbung*, *666*, *607*) do not exist in the source workbook and remain excluded from official MARISEL datasets.
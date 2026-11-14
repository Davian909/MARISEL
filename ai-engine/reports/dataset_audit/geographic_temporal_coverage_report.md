# MARISEL SMART CATCH FORECAST
## Task 1 Deliverable C: Geographic and Temporal Coverage Report

- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)
- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia
- **Module:** AI Engine — Smart Catch Forecast
- **Audit Date:** November 7, 2026
- **Auditor:** Senior Data Analyst & Machine Learning Data Auditor

---

### 1. Spatial Coverage and Metadata Audit

#### Intended Study Scope vs. Available Dataset Scope

The MARISEL system is designed specifically for:
- **Intended Target Zone:** Coastal and offshore waters surrounding **Pulau Sangiang** (Sunda Strait, Banten, Indonesia; approximate coordinates: $5^\circ 57' \text{S}, 105^\circ 51' \text{E}$, administratively situated in Kecamatan Anyar, Kabupaten Serang, Banten Province).
- **Actual Spatial Metadata in Workbook:** **Completely Absent.**
  - There are **no coordinate pairs** (latitude/longitude, bounding boxes, or polygons).
  - There are **no administrative identifiers** (no province, regency, district, or village labels).
  - There are **no landing site designations** (e.g., TPI Anyer, PPN Karangantu, PPP Labuan, or TPI Ciwandan).
  - There are **no Fisheries Management Area identifiers** (e.g., WPPNRI 712 or WPPNRI 572).

#### Origin and Scope of KKP Capture Fisheries Data
The dataset was consolidated by the research team from **KKP (Kementerian Kelautan dan Perikanan / Satu Data KP)** sources. In official KKP statistical reporting:
1. Capture fisheries statistics for yellowstripe scad (*Selaroides leptolepis*) are aggregated at the **Regency level** (*Kabupaten/Kota*, e.g., Kabupaten Serang or Kota Cilegon) or the **Provincial level** (*Provinsi Banten*).
2. KKP does not publish open municipal fisheries statistics isolated specifically to an uninhabited or conservation island such as Pulau Sangiang.
3. Fishing vessels operating around Pulau Sangiang may land their catch across multiple landing ports in Banten or Lampung. Conversely, vessels registered in Serang Regency or Cilegon may fish in broader Sunda Strait and Java Sea fishing grounds.

> [!WARNING]
> **Scientific Integrity Mandate:**
> Provincial or regency-level KKP data **cannot be scientifically claimed to represent Pulau Sangiang local fishing extraction exclusively**.
> The dataset represents **regional Sunda Strait / Serang Regency aggregate fisheries trends**. All future dashboards, publications, and model documentation must explicitly clarify this macro-to-micro spatial boundary to avoid misleading stakeholders.

---

### 2. Temporal Coverage and Granularity Audit

#### Available Temporal Range
- **Observations:** 5 continuous years (2022, 2023, 2024, 2025, 2026).
- **Time Step:** Annual ($\Delta t = 1 \text{ year}$).
- **Sample Size ($N$):** $N = 5$ discrete points.

#### Intra-Annual Resolution
- **Monthly Data:** **None.**
- **Quarterly Data:** **None.**
- **Daily / Trip-level Logs:** **None.**

The research workbook does not contain seasonal breakdowns, quarterly catch allocations, or monthly catch schedules.

---

### 3. Critical Assessment: Completeness of 2026 Records

The audit was conducted on **November 7, 2026**. This timestamp creates a critical temporal evaluation issue regarding the 2026 record:

$$\text{Year 2026 Catch: } 23,583 \text{ kg} \quad | \quad \text{Fishing Effort: } 6,787 \text{ trips}$$

#### Key Temporal Observations
1. **Ongoing Year:** On November 7, 2026, the fourth quarter (Q4 2026, covering October–December) is still active.
2. **KKP Official Reporting Timelines:** Official KKP statistical validation (BPS / Satu Data KP reconciliation) for a given calendar year typically concludes 3 to 6 months after year-end. Verified full-year 2026 statistics cannot exist in official records as of November 2026.
3. **Data Provenance Hypotheses for 2026:**
   - **Hypothesis A (Partial-Year Data):** The 2026 record represents cumulative landings from January through September or October 2026 (9–10 months).
   - **Hypothesis B (Interim Projection):** The figure is an annualized forecast or researcher estimate.
   - **Hypothesis C (Alternative Calendar Base):** The data represents an unvalidated preliminary ledger.

#### Risk of Partial-Year Comparison
If 2026 represents partial-year data (e.g., 9 months of operations) compared against full 12-month records for 2022–2025:
- Total catch ($23,583 \text{ kg}$) and effort ($6,787 \text{ trips}$) are artificially truncated.
- While CPUE ($\text{Catch} / \text{Effort}$) is a ratio, seasonal fisheries variability (e.g. peak monsoon runs) means an incomplete seasonal profile distorts the true annual CPUE index.

---

### 4. Compatibility with MARISEL Environmental Datasets

The MARISEL Laravel application contains existing environmental datasets:
- **Parameters:** Sea Surface Temperature (SPL/SST), Chlorophyll-a, Total Suspended Solids (TSS).
- **Spatial Coverage:** Explicit ArcGIS raster maps clipped directly around **Pulau Sangiang waters**.
- **Temporal Alignment:** 5 annual layers (2022, 2023, 2024, 2025, 2026).

#### Spatial & Temporal Mismatch
1. **Spatial Scale Divergence:**
   - Environmental Data: Highly localized (Pulau Sangiang bounding polygon).
   - Fisheries Data: Broad regional aggregate (Kabupaten Serang / Banten KKP).
   - *Result:* Localized SST fluctuations around Sangiang may not directly drive regional aggregate catch landings reported across distant ports.
2. **Temporal Resolution Limitation:**
   - Both datasets possess annual resolution ($N=5$). While synchronized annually, neither supports seasonal or quarterly bio-environmental modeling without monthly satellite compositing.

---

### 5. Summary of Geographic and Temporal Limitations

| Domain | Characteristic | Impact on ML & Forecasting |
| :--- | :--- | :--- |
| **Geographic** | Regional KKP aggregate, no localized coordinates | Models regional stock dynamics; cannot distinguish micro-habitat spatial hotspots around Pulau Sangiang. |
| **Temporal** | 5 annual points (2022–2026) | Insufficient sample size for complex time-series architectures; zero seasonal parameters. |
| **2026 Record** | Recorded mid-Q4 2026 | Potential partial-year distortion; requires formal researcher confirmation. |
| **Resolution** | Strictly annual | Quarterly forecasting cannot be directly trained on empirical data. |

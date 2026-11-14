# Environmental Modeling Data Assessment Report
# MARISEL Smart Catch Forecast — Task 4

**Report Generated:** 2026-11-07  
**Task:** Task 4 — Forecasting Data Preparation & Feasibility Assessment  
**Prepared by:** Senior Remote Sensing Specialist & Environmental Data Scientist  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. EXECUTIVE SUMMARY

This report evaluates the oceanographic and environmental data assets within the MARISEL project to determine their technical suitability as predictive covariates in fisheries forecasting models.

### Core Assessment Finding
The environmental dataset consists of **15 annual Mean statistics** stored in the database and **15 cartographic layout images** (JPG/JPEG at 300 DPI). Supplementary research statistics (Minimum, Maximum, Standard Deviation) are currently **`NOT_FOUND_IN_WORKSPACE`**. While the existing annual means provide valuable qualitative and contextual insights into the marine ecosystem dynamics of the Sunda Strait, their status as `PROVISIONAL_UNVERIFIED` and the absence of forward-looking forecast-period environmental projections prevent them from being used as automated quantitative features in predictive ML models at this stage.

---

## 2. INVENTORY OF COMPILED ENVIRONMENTAL DATASETS

The verified database statistics have been compiled into a clean modeling candidate table:  
`ai-engine/data/processed/environmental_annual_mean_dataset.csv`.

| Year | Parameter | Key | Mean Value | Unit | Temporal Coverage | Geographic Extent | Sensor / Source | Provenance Status |
|---|---|---|---|---|---|---|---|---|
| **2022** | Sea Surface Temperature | `spl` | **28.60** | °C | `COMPLETE_YEAR` | Pulau Sangiang Waters | Copernicus & NOAA AVHRR | `PROVISIONAL_UNVERIFIED` |
| **2023** | Sea Surface Temperature | `spl` | **28.95** | °C | `COMPLETE_YEAR` | Pulau Sangiang Waters | Copernicus & NOAA AVHRR | `PROVISIONAL_UNVERIFIED` |
| **2024** | Sea Surface Temperature | `spl` | **29.20** | °C | `COMPLETE_YEAR` | Pulau Sangiang Waters | Copernicus & NOAA AVHRR | `PROVISIONAL_UNVERIFIED` |
| **2025** | Sea Surface Temperature | `spl` | **29.78** | °C | `COMPLETE_YEAR` | Pulau Sangiang Waters | Copernicus & NOAA AVHRR | `PROVISIONAL_UNVERIFIED` |
| **2026** | Sea Surface Temperature | `spl` | **29.45** | °C | `PARTIAL_YEAR_OCT` | Pulau Sangiang Waters | Copernicus & NOAA AVHRR | `PROVISIONAL_UNVERIFIED` |
| **2022** | Chlorophyll-a | `chlorophyll_a` | **0.65** | mg/m³ | `COMPLETE_YEAR` | Pulau Sangiang Waters | Sentinel-3 OLCI & Oseanografi | `PROVISIONAL_UNVERIFIED` |
| **2023** | Chlorophyll-a | `chlorophyll_a` | **0.78** | mg/m³ | `COMPLETE_YEAR` | Pulau Sangiang Waters | Sentinel-3 OLCI & Oseanografi | `PROVISIONAL_UNVERIFIED` |
| **2024** | Chlorophyll-a | `chlorophyll_a` | **1.05** | mg/m³ | `COMPLETE_YEAR` | Pulau Sangiang Waters | Sentinel-3 OLCI & Oseanografi | `PROVISIONAL_UNVERIFIED` |
| **2025** | Chlorophyll-a | `chlorophyll_a` | **1.32** | mg/m³ | `COMPLETE_YEAR` | Pulau Sangiang Waters | Sentinel-3 OLCI & Oseanografi | `PROVISIONAL_UNVERIFIED` |
| **2026** | Chlorophyll-a | `chlorophyll_a` | **1.15** | mg/m³ | `PARTIAL_YEAR_OCT` | Pulau Sangiang Waters | Sentinel-3 OLCI & Oseanografi | `PROVISIONAL_UNVERIFIED` |
| **2022** | Total Suspended Solids | `tss` | **10.40** | mg/L | `COMPLETE_YEAR` | Pulau Sangiang Waters | Landsat-8/9 OLI & Sentinel-2 | `PROVISIONAL_UNVERIFIED` |
| **2023** | Total Suspended Solids | `tss` | **12.80** | mg/L | `COMPLETE_YEAR` | Pulau Sangiang Waters | Landsat-8/9 OLI & Sentinel-2 | `PROVISIONAL_UNVERIFIED` |
| **2024** | Total Suspended Solids | `tss` | **22.10** | mg/L | `COMPLETE_YEAR` | Pulau Sangiang Waters | Landsat-8/9 OLI & Sentinel-2 | `PROVISIONAL_UNVERIFIED` |
| **2025** | Total Suspended Solids | `tss` | **25.60** | mg/L | `COMPLETE_YEAR` | Pulau Sangiang Waters | Landsat-8/9 OLI & Sentinel-2 | `PROVISIONAL_UNVERIFIED` |
| **2026** | Total Suspended Solids | `tss` | **23.40** | mg/L | `PARTIAL_YEAR_OCT` | Pulau Sangiang Waters | Landsat-8/9 OLI & Sentinel-2 | `PROVISIONAL_UNVERIFIED` |

---

## 3. ASSET PROFILE: CARTOGRAPHIC MAPS VS. NUMERICAL RASTERS

The repository holds 15 cartographic layout images in `public/storage/environmental-analysis/`.

### 3.1 Characteristics of Layout Images
- **Format:** Lossy RGB JPEG (Truecolor 24-bit).
- **Resolution:** 4961 × 3508 pixels at 300 DPI (A3 Landscape cartographic layout).
- **Content:** Cartographic neatline, legend box, title block, scale bar, graticule labels, and shaded bathymetry.
- **Embedded Georeferencing:** None (no GeoTIFF tags, no `.tfw`/`.jgw` world files, no embedded CRS metadata).

### 3.2 Scientific Non-Extraction Rule
Standard JPEG compression quantizes color frequencies via Discrete Cosine Transform (DCT). Converting pixel RGB colors from an exported layout back into physical units (°C or mg/m³) introduces severe artifacts, boundary bleed, and false gradients. **In accordance with strict project rules, no numerical values were synthesized or extracted from map image colors.**

---

## 4. MISSING SUPPLEMENTARY RESEARCH STATISTICS

The research team possesses three additional statistics per parameter per year:
1. **Minimum Value** (15 cells)
2. **Maximum Value** (15 cells)
3. **Standard Deviation** (15 cells)

An exhaustive search across the entire project repository (scanned 191 candidate files) confirmed:
- **Status:** **`NOT_FOUND_IN_WORKSPACE`**.
- None of these 45 supplementary values have been uploaded or integrated.
- Sesuai dengan instruksi, tidak ada nilai yang direkayasa atau difabrikasi.

### Methodological Rule on Statistical Independence
Even when supplied, **Mean, Minimum, Maximum, and Standard Deviation must NOT be treated as four independent temporal observations.** Doing so would constitute pseudo-replication. If an annual period has 4 metrics, they represent 4 descriptive features of a single annual time point, not 4 separate years.

---

## 5. PROVENANCE & GEOSPATIAL EXTRACTION RESTRICTIONS

1. **Current Classification:** **`PROVISIONAL_UNVERIFIED`**  
   The values originate from `EnvironmentalDatasetSeeder.php`. While realistic and consistent with regional Sunda Strait oceanography, the underlying Python or ArcGIS scripts that performed the zonal pixel extraction are not in the repository.
2. **Missing Extraction Boundaries:**  
   The exact ESRI Shapefile or GeoJSON bounding box used to clip the satellite scenes around Pulau Sangiang is not documented in the codebase.
3. **Temporal Cutoff for 2026:**  
   The 2026 entries carry the seeder note: *"Observasi spasial parsial s/d Oktober 2026"*. This matches the fisheries cutoff, but the exact composition method (average of monthly composites vs. daily scenes) is unverified.

---

## 6. THE EXPLANATORY COVARIATE DILEMMA FOR FORECASTING

In supervised forecasting of CPUE at time $t+1$:

$$\widehat{\text{CPUE}}_{t+1} = f(\text{CPUE}_t, \text{SST}_{t+1}, \text{Chl-a}_{t+1}, \text{TSS}_{t+1})$$

A fundamental requirement is that **future environmental predictors ($X_{t+1}$) must be known or accurately forecasted at forecast generation time $t$**.
- If we want to forecast CPUE for 2027, we **do not possess observed environmental values for 2027**.
- Using observed contemporaneous environmental variables during training creates a model that cannot be deployed in production unless a coupled oceanographic circulation model (e.g., HYCOM or NOAA CFSv2) provides forecasted environmental scenarios.
- Alternatively, lagged environmental covariates must be used:
  $$\widehat{\text{CPUE}}_{t+1} = f(\text{CPUE}_t, \text{SST}_t, \text{Chl-a}_t, \text{TSS}_t)$$
  However, with only $N=3$ complete transitions, fitting a multi-variable lagged model leads to catastrophic overfitting.

---

## 7. SUITABILITY SUMMARY FOR MODELING

| Task | Suitability | Status | Key Constraint |
|---|---|---|---|
| User Web Map Explorer | **High** | `READY` | 15 high-res A3 layouts render cleanly on `/hotspell` |
| Annual Environmental Trend Context | **High** | `READY (Provisional)` | Documented monotonic warming, Chl-a, and TSS trends |
| Quantitative Feature for ML Regressors | **Zero** | `STRICTLY_BLOCKED` | Small sample size, unverified raster provenance, and no future scenario forecasts |

---
*Report end. See `fisheries_environmental_dataset_compatibility.md` for joint dataset reconciliation.*

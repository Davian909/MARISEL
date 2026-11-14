# Environmental Parameter Coverage Report
# MARISEL Smart Catch Forecast — Task 3

**Report Generated:** 2026-11-07  
**Task:** Task 3 — Environmental Data Readiness & Integration Assessment  
**Prepared by:** Senior Marine Data Analyst / Remote Sensing Data Engineer  
**Project:** MARISEL — Marine Intelligence for Selar Fisheries

---

## 1. OVERVIEW

This report documents the availability, format, and temporal coverage of all three environmental parameters across the five-year research period (2022–2026).

---

## 2. PARAMETER DEFINITIONS

| Parameter Key | Full Name | Unit | Satellite/Sensor Source |
|---------------|-----------|------|------------------------|
| `spl` | Sea Surface Temperature (Suhu Permukaan Laut) | °C | Copernicus Marine Service & NOAA AVHRR |
| `chlorophyll_a` | Chlorophyll-a Concentration (Konsentrasi Klorofil-a) | mg/m³ | Sentinel-3 OLCI & Citra Satelit Oseanografi |
| `tss` | Total Suspended Solids (Total Padatan Tersuspensi) | mg/L | Landsat-8/9 OLI & Sentinel-2 MSI |

---

## 3. AVAILABILITY MATRIX

The following matrix shows the availability status of each environmental parameter for each observation year.

| Year | SPL (SST) | Chlorophyll-a | TSS | Coverage Type |
|------|-----------|---------------|-----|---------------|
| 2022 | ✅ JPG LAYOUT | ✅ JPG LAYOUT | ✅ JPG LAYOUT | COMPLETE YEAR |
| 2023 | ✅ JPEG LAYOUT | ✅ JPEG LAYOUT | ✅ JPEG LAYOUT | COMPLETE YEAR |
| 2024 | ✅ JPEG LAYOUT | ✅ JPEG LAYOUT | ✅ JPEG LAYOUT | COMPLETE YEAR |
| 2025 | ✅ JPEG LAYOUT | ✅ JPEG LAYOUT | ✅ JPEG LAYOUT | COMPLETE YEAR |
| 2026 | ✅ JPEG LAYOUT | ✅ JPEG LAYOUT | ✅ JPEG LAYOUT | PARTIAL (JAN–OCT, UNVERIFIED) |

**Legend:** ✅ = File Present | ❌ = Missing | Format = data type available

> **ALL 15 CELLS ARE POPULATED WITH JPG/JPEG CARTOGRAPHIC LAYOUT IMAGES ONLY.**  
> **NO numerical raster or tabular data is available for any parameter or year.**

---

## 4. FORMAT CLASSIFICATION PER CELL

Each cell in the 3×5 matrix contains a single ArcGIS layout export with the following classification:

| Classification | Value |
|----------------|-------|
| File format | JPEG / JPG (lossy compressed RGB bitmap) |
| Data type | Cartographic visualization layout |
| Origin | ArcGIS spatial analysis result export |
| Is numerical? | **NO** |
| Is georeferenced? | **NO** (no embedded spatial reference) |
| Machine-readable values? | **NO** |
| Suitable for ML feature extraction? | **NO** |
| Suitable for visual display? | **YES** |

---

## 5. DATABASE-REGISTERED ANNUAL MEAN VALUES

The `EnvironmentalDatasetSeeder` registers annual mean statistics in the `environmental_annual_statistics` table. These values are **database-generated references** (not extracted from the raster data), presented as research team-provided estimates for display purposes in the MARISEL web application.

### SPL Annual Mean Values (°C)

| Year | Annual Mean | Notes |
|------|-------------|-------|
| 2022 | 28.60 | Rata-rata tahunan baseline acuan SPL |
| 2023 | 28.95 | Observasi harian in-situ dan citra satelit |
| 2024 | 29.20 | Observasi rata-rata tahunan perairan Sangiang |
| 2025 | 29.78 | Fase anomali suhu hangat teramati |
| 2026 | 29.45 | Observasi spasial parsial s/d Oktober 2026 |

**Trend:** Consistent warming trend 2022–2025 (+1.18°C), partial cooling observed Jan–Oct 2026.

### Chlorophyll-a Annual Mean Values (mg/m³)

| Year | Annual Mean | Notes |
|------|-------------|-------|
| 2022 | 0.65 | Baseline acuan konsentrasi klorofil-a |
| 2023 | 0.78 | Konsentrasi klorofil-a rata-rata tahunan |
| 2024 | 1.05 | Peningkatan produktivitas primer teramati |
| 2025 | 1.32 | Puncak sebaran fitoplankton musiman |
| 2026 | 1.15 | Observasi parsial s/d Oktober 2026 |

**Trend:** Consistent increase in phytoplankton productivity 2022–2025 (+0.67 mg/m³), partial decline observed Jan–Oct 2026.

### TSS Annual Mean Values (mg/L)

| Year | Annual Mean | Notes |
|------|-------------|-------|
| 2022 | 10.40 | Baseline acuan padatan tersuspensi |
| 2023 | 12.80 | Distribusi material padatan tersuspensi rata-rata |
| 2024 | 22.10 | Dinamika arus dan sedimentasi perairan |
| 2025 | 25.60 | Akumulasi material tersuspensi tertinggi |
| 2026 | 23.40 | Observasi parsial s/d Oktober 2026 |

**Trend:** Dramatic increase in suspended sediment load 2022–2025 (+15.20 mg/L), partial reduction observed Jan–Oct 2026.

> **⚠️ IMPORTANT CAVEAT:** These annual mean values originate from the `EnvironmentalDatasetSeeder.php` as database seed data. They are suitable for display in the MARISEL web application but their derivation method (satellite pixel extraction vs. in-situ measurement vs. literature-derived estimate) is not documented within the codebase. **These values MUST NOT be used as independently verified ground truth for statistical correlation analysis without verification by the research team.**

---

## 6. TEMPORAL AGGREGATION METHOD

| Year | Declared Aggregation | Verification Status |
|------|---------------------|---------------------|
| 2022 | Annual average | UNVERIFIED (database seed only) |
| 2023 | Annual average | UNVERIFIED (database seed only) |
| 2024 | Annual average | UNVERIFIED (database seed only) |
| 2025 | Annual average | UNVERIFIED (database seed only) |
| 2026 | Partial Jan–Oct 2026 | UNVERIFIED — matches fisheries partial period classification |

No monthly or seasonal breakdowns are available. All environmental data is at annual resolution only.

---

## 7. COVERAGE ADEQUACY ASSESSMENT

### For Visual Display (MARISEL Web App)
- **Status:** COMPLETE — 15/15 cells populated with display-quality images
- **Recommendation:** No action needed; all parameter × year combinations are covered

### For Statistical Correlation Analysis
- **Status:** BLOCKED — Annual mean values from seeder are not independently verified raster extracts
- **Required:** Original MODIS, AVHRR, Sentinel-3, or Landsat raster files, or verified extracted statistics with documented methodology

### For Machine Learning Feature Engineering
- **Status:** BLOCKED — No numerical spatiotemporal environmental time series available
- **Required:** Monthly or seasonal numerical composites at minimum; gridded data preferred

---

## 8. RESEARCH ECOLOGICAL CONTEXT

The three parameters are well-established indicators of yellowstripe scad (*Selaroides leptolepis*) habitat suitability:

| Parameter | Ecological Role for Selaroides leptolepis |
|-----------|-------------------------------------------|
| **SPL (SST)** | Direct thermal habitat preference; optimal range approximately 27–30°C for tropical scads |
| **Chlorophyll-a** | Proxy for primary productivity and zooplankton prey availability; high Chl-a areas indicate potential feeding grounds |
| **TSS** | Indicator of water clarity and turbidity; high TSS may reduce prey visibility and affect schooling behavior |

The 2022–2025 increasing trend in both Chl-a and TSS, coinciding with increasing SST, presents a potentially informative environmental backdrop for the sharp CPUE decline observed in the fisheries data (40.51 → 2.36 → 0.85 kg/trip).

---

*Report end. See `environmental_geospatial_metadata.md` for geospatial metadata assessment.*

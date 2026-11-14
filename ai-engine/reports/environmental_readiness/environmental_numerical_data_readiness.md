# Environmental Numerical Data Readiness Report
# MARISEL Smart Catch Forecast — Task 3

**Report Generated:** 2026-11-07  
**Task:** Task 3 — Environmental Data Readiness & Integration Assessment  
**Prepared by:** Remote Sensing Data Engineer / Environmental Data Integration Specialist  
**Project:** MARISEL — Marine Intelligence for Selar Fisheries

---

## 1. OVERVIEW

This report assesses whether numerical environmental data is available and ready for use in statistical analysis, feature engineering, and machine learning within the MARISEL Smart Catch Forecast module. This is the most critical report for determining whether environmental variables can be integrated into forecasting models.

---

## 2. NUMERICAL DATA AVAILABILITY SCAN

A systematic search was conducted across all project directories for numerical environmental datasets.

### Search Locations

| Directory | Searched | Environmental Numerical Data Found |
|-----------|----------|------------------------------------|
| `ai-engine/data/raw/` | ✅ | ❌ NONE |
| `ai-engine/data/processed/` | ✅ | ❌ NONE (fisheries data only) |
| `ai-engine/data/environmental/` | ✅ Created | ❌ NONE (created by this task) |
| `public/storage/environmental-analysis/` | ✅ | ❌ NONE (JPG images only) |
| `storage/app/public/environmental-analysis/` | ✅ | ❌ NONE (JPG images only, symlink) |
| `resources/` | ✅ | ❌ NONE |
| Project root | ✅ | ❌ NONE |

### Numerical Data Formats Searched

| Format | Extension | Found |
|--------|-----------|-------|
| GeoTIFF raster | `.tif`, `.tiff` | ❌ NOT FOUND |
| NetCDF oceanographic data | `.nc`, `.nc4` | ❌ NOT FOUND |
| HDF5 satellite data | `.h5`, `.hdf5` | ❌ NOT FOUND |
| ENVI raster | `.img` | ❌ NOT FOUND |
| Tabular environmental CSV | `.csv` | ❌ NOT FOUND |
| Tabular environmental Excel | `.xlsx`, `.xls` | ❌ NOT FOUND (fisheries workbook only) |
| JSON environmental data | `.json` | ❌ NOT FOUND (AI reports only) |
| Binary raster formats | `.bil`, `.bsq` | ❌ NOT FOUND |

**Result: ZERO numerical environmental raster or tabular files found anywhere in the project.**

---

## 3. AVAILABLE ENVIRONMENTAL DATA TYPES

| Data Type | Available | Description |
|-----------|-----------|-------------|
| JPG/JPEG cartographic layout images | ✅ 15 files | ArcGIS map layout exports; RGB pixels only |
| Database annual mean statistics | ✅ Seeder-registered | 15 annual mean values (5 years × 3 parameters) |
| Original satellite raster data | ❌ NONE | Not available in repository |
| Extracted pixel statistics | ❌ NONE | Not computed; would require original rasters |
| In-situ measurement data | ❌ NONE | Not available |
| Reanalysis gridded products | ❌ NONE | Not available |

---

## 4. DATABASE ANNUAL MEAN STATISTICS — READINESS ASSESSMENT

The only numerical environmental data available is the annual mean statistics registered in the `environmental_annual_statistics` database table via the seeder. These 15 values are the **sole candidates** for any numerical environmental analysis.

### Available Annual Means Summary

| Parameter | Unit | 2022 | 2023 | 2024 | 2025 | 2026 |
|-----------|------|------|------|------|------|------|
| SPL (SST) | °C | 28.60 | 28.95 | 29.20 | 29.78 | 29.45 |
| Chlorophyll-a | mg/m³ | 0.65 | 0.78 | 1.05 | 1.32 | 1.15 |
| TSS | mg/L | 10.40 | 12.80 | 22.10 | 25.60 | 23.40 |

### Data Quality Assessment

| Quality Dimension | Assessment | Detail |
|-------------------|------------|--------|
| Completeness | ✅ COMPLETE | All 15 cells populated |
| Format | ✅ NUMERIC | Float values, correct units |
| Temporal coverage | ✅ COMPLETE | 2022–2026 (5 years) |
| Provenance | ⚠️ UNVERIFIED | Source: PHP seeder file; derivation method unknown |
| Independent verification | ❌ NOT VERIFIED | No independent data source cross-check available |
| Spatial representativeness | ⚠️ UNVERIFIED | Declared as Pulau Sangiang area; not confirmed from raster |
| Temporal aggregation method | ⚠️ UNVERIFIED | "Annual mean" declared; computation method not documented |
| Statistical reliability | ⚠️ LIMITED | 5 annual observations per parameter |

### Provenance Risk Classification

```
PROVENANCE STATUS: DATABASE-SEEDER ESTIMATES — USE WITH CAUTION

The annual mean values in EnvironmentalDatasetSeeder.php appear to be:
  - Research team-provided reference values
  - Registered in the database for web application display
  - NOT independently extracted from original satellite rasters
  - NOT accompanied by confidence intervals or standard deviations
  - NOT cross-validated against published datasets (MODIS Aqua, Copernicus, etc.)

Risk Level for ML Features: MODERATE-HIGH
  Using these values as ML features without independent verification
  may introduce systematic bias into the forecast model.
```

---

## 5. WHAT WOULD BE NEEDED FOR NUMERICAL READINESS

### Minimum Viable Numerical Dataset (MVND)

To enable basic environmental correlation analysis and use as ML features:

| Required Item | Priority | Description |
|--------------|----------|-------------|
| Verified annual means with documentation | HIGH | Research team confirmation of derivation method |
| Confidence intervals or standard deviations | MEDIUM | For uncertainty quantification |
| Independent replication from published source | MEDIUM | Cross-check against MODIS/Copernicus/NOAA |

### Ideal Numerical Dataset for Full ML Integration

| Required Item | Priority | Description |
|--------------|----------|-------------|
| Original GeoTIFF composites (annual or monthly) | HIGH | Enables pixel extraction for the specific Pulau Sangiang waters polygon |
| Monthly environmental composites | HIGH | Enables seasonal feature engineering |
| Multi-year climatological baselines | MEDIUM | Enables anomaly detection (e.g. SSTA, Chl-a anomaly) |
| Point-based in-situ validation data | LOW | To validate satellite-derived values |

---

## 6. WHAT CAN AND CANNOT BE DONE WITH CURRENT DATA

### WHAT CAN BE DONE ✅

| Task | Feasibility | Notes |
|------|-------------|-------|
| Display environmental maps in MARISEL web app | ✅ READY | 15 JPG images are web-ready |
| Show annual mean trend charts using DB values | ✅ FEASIBLE | Annual means available from seeder |
| Descriptive trend analysis (direction of change) | ✅ FEASIBLE | Monotonic trends visible in SPL, Chl-a, TSS |
| Preliminary Pearson correlation (annual env vs. CPUE) | ⚠️ PROVISIONAL | N=5; unverified provenance; results are exploratory only |
| Use DB annual means as proxy ML features (with caveats) | ⚠️ PROVISIONAL | Acceptable for academic prototype; not for production without verification |

### WHAT CANNOT BE DONE ❌

| Task | Blocking Reason |
|------|-----------------|
| Spatial correlation analysis | No raster data; cannot compute gridded spatial statistics |
| Pixel extraction for study area polygon | No GeoTIFF files; no shapefile boundary |
| Monthly/seasonal feature engineering | No monthly data available |
| Sub-annual environmental forecasting | No temporal resolution finer than annual |
| Independent verification of annual means | No original raster files or independent data source |
| Cross-parameter spatial correlation maps | No gridded data |
| SARIMAX with verified environmental covariates | No verified numerical time series |

---

## 7. EXPLORATORY TREND OBSERVATIONS

The following trends are observable from the database annual mean values. These observations are **exploratory and unverified** — presented for context only.

### SPL Trend (2022–2026)

```
2022: 28.60°C → 2023: 28.95°C → 2024: 29.20°C → 2025: 29.78°C → 2026*: 29.45°C
Δ(2022→2025): +1.18°C over 3 complete years
Trend: Consistent warming in Pulau Sangiang waters
*2026 is partial Jan–Oct observation
```

### Chlorophyll-a Trend (2022–2026)

```
2022: 0.65 → 2023: 0.78 → 2024: 1.05 → 2025: 1.32 → 2026*: 1.15 mg/m³
Δ(2022→2025): +0.67 mg/m³ (+103% increase over 3 complete years)
Trend: Significant increase in primary productivity
*2026 is partial Jan–Oct observation
```

### TSS Trend (2022–2026)

```
2022: 10.40 → 2023: 12.80 → 2024: 22.10 → 2025: 25.60 → 2026*: 23.40 mg/L
Δ(2022→2025): +15.20 mg/L (+146% increase over 3 complete years)
Trend: Dramatic increase in water turbidity/suspended sediment
*2026 is partial Jan–Oct observation
```

### Preliminary Environmental–CPUE Trend Juxtaposition

| Year | CPUE (kg/trip) | SPL (°C) | Chl-a (mg/m³) | TSS (mg/L) |
|------|----------------|----------|--------------|------------|
| 2022 | 40.51 | 28.60 | 0.65 | 10.40 |
| 2023 | 2.36 | 28.95 | 0.78 | 12.80 |
| 2024 | 0.85 | 29.20 | 1.05 | 22.10 |
| 2025 | 1.39 | 29.78 | 1.32 | 25.60 |

> **OBSERVATION (Exploratory):** The dramatic CPUE collapse (40.51 → 2.36 kg/trip between 2022 and 2023) coincides with simultaneous increases in all three environmental parameters. Whether these changes are causally linked, spatially correlated, or coincidental **cannot be determined from these 5 data points alone**. The N=5 sample is insufficient for reliable statistical inference.

---

## 8. NUMERICAL READINESS SCORECARD

| Category | Score | Status |
|----------|-------|--------|
| Numerical data availability | 1/5 | Only DB seeder values; no original rasters |
| Data provenance verification | 0/5 | Unverified seeder estimates |
| Temporal resolution | 1/5 | Annual only; no monthly breakdown |
| Spatial resolution | 0/5 | No raster data; no spatial coverage info |
| Statistical reliability | 1/5 | N=5 per parameter; insufficient for modeling |
| **Overall Numerical Readiness** | **3/25** | **BLOCKED — Prototype-only feasibility** |

---

## 9. RECOMMENDATIONS

1. **Priority 1:** Research team to confirm and document the derivation methodology of the 15 annual mean values in the database seeder.
2. **Priority 2:** Request original raster files from the team member who processed the ArcGIS maps.
3. **Priority 3:** If raster files cannot be obtained, extract annual statistics from MODIS Aqua L3 (SST/Chl-a) and Landsat-8/9 (TSS) for the study area polygon as a free alternative.
4. **Priority 4:** For the academic MARISEL prototype, the database annual means MAY be used as proxy features with explicit uncertainty disclaimers, subject to research team approval.

---

*Report end. See `fisheries_environmental_compatibility.md` for integration compatibility assessment.*

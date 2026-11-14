# Environmental Statistics Provenance Report
# MARISEL Smart Catch Forecast — Task 3.1

**Report Generated:** 2026-11-07  
**Task:** Task 3.1 — Environmental Database Statistics Audit, Data Provenance & Integration Readiness  
**Prepared by:** Senior Marine Data Analyst, Remote Sensing Engineer & Scientific Data Auditor  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. PURPOSE OF AUDIT

In empirical marine science and operational AI forecasting, data provenance establishes the lineage, transformation pipeline, and mathematical validity of every input feature. This report investigates the origin, calculation methodology, and scientific reproducibility of the environmental statistics present in the MARISEL project.

---

## 2. PROVENANCE CLASSIFICATION TAXONOMY

Every statistic inspected is assigned one of five standardized scientific provenance tiers:

| Tier | Code | Criteria |
|---|---|---|
| Tier 1 | `VERIFIED_RESEARCH_MEASUREMENT` | Direct raw measurement with documented sensor logs, calibration, and timestamps. |
| Tier 2 | `VERIFIED_DERIVED_STATISTIC` | Mathematically derived from raw rasters or verified samples via reproducible, executable code. |
| Tier 3 | `PROVISIONAL_UNVERIFIED` | Documented by research team in seeders/reports, but without automated reproducible code in repository. |
| Tier 4 | `DEMONSTRATION_OR_PLACEHOLDER` | Synthetic or dummy values created purely for UI design or testing. |
| Tier 5 | `UNKNOWN_ORIGIN` | Values present without any source notes, context, or author attribution. |

---

## 3. PROVENANCE AUDIT OF INTEGRATED MEAN VALUES

### 3.1 Immediate Source Location
All 15 Mean values originate in the file:  
`database/seeders/EnvironmentalDatasetSeeder.php` (lines 57–79).

When `php artisan db:seed` was executed during system initialization, these hardcoded PHP array literals were inserted into the `environmental_annual_statistics` table as decimal values.

### 3.2 Evaluation Against Provenance Criteria

1. **Are they raw sensor measurements?**  
   *No.* Satellite remote sensing data (AVHRR, OLCI, Landsat, Sentinel-2) consists of gridded radiances or geophysical surface parameters across hundreds of thousands of pixels, not single scalar numbers.
2. **Are they derived raster statistics from reproducible code in the repo?**  
   *No.* There are no Python scripts (using `rasterio`, `gdal`, `xarray`, or `netCDF4`) nor R scripts nor ArcGIS Python Toolbox (`arcpy`) scripts in the workspace that execute spatial zonal statistics over a Pulau Sangiang polygon.
3. **Are they in-situ CTD or oceanographic buoy measurements?**  
   *Partial.* The seeder note for SPL 2023 states: *"Observasi harian in-situ dan citra satelit"*, suggesting hybrid ground-truth calibration. However, no raw cruise logs, station coordinates, CTD cast files, or instrument calibration sheets are in the repository.
4. **Are they pure demonstration/placeholder values?**  
   *No.* The numbers reflect realistic oceanographic conditions for the Sunda Strait (temperatures between 28.6°C and 29.8°C; Chlorophyll-a between 0.65 and 1.32 mg/m³; TSS between 10.4 and 25.6 mg/L). Furthermore, the 2026 value explicitly notes *"Observasi spasial parsial s/d Oktober 2026"*, matching the exact temporal cutoff of the research team's fisheries dataset.
5. **Conclusion:**  
   The numbers represent genuine research summaries provided by the academic research team, but because the underlying raster extraction pipeline cannot be executed or mathematically verified inside this codebase, their formal status is:  
   **`PROVISIONAL_UNVERIFIED`**.

---

## 4. DETAILED PARAMETER PROVENANCE BREAKDOWN

### 4.1 Sea Surface Temperature (SPL / SST)

| Year | Seeded Value | Declared Source | Declared Processing Method | Audit Findings | Provenance Status |
|---|---|---|---|---|---|
| 2022 | 28.60 °C | Copernicus & NOAA AVHRR | ArcGIS Raster & In-situ | Baseline reference value; no raster file in repo | `PROVISIONAL_UNVERIFIED` |
| 2023 | 28.95 °C | Copernicus & NOAA AVHRR | ArcGIS Raster & In-situ | In-situ log referenced but not attached | `PROVISIONAL_UNVERIFIED` |
| 2024 | 29.20 °C | Copernicus & NOAA AVHRR | ArcGIS Raster & In-situ | Annual spatial mean; no bounding box geometry | `PROVISIONAL_UNVERIFIED` |
| 2025 | 29.78 °C | Copernicus & NOAA AVHRR | ArcGIS Raster & In-situ | Thermal warm anomaly phase; credible trend | `PROVISIONAL_UNVERIFIED` |
| 2026 | 29.45 °C | Copernicus & NOAA AVHRR | ArcGIS Raster & In-situ | Partial period to Oct 2026; matching fisheries | `PROVISIONAL_UNVERIFIED` |

---

### 4.2 Chlorophyll-a Concentration

| Year | Seeded Value | Declared Source | Declared Processing Method | Audit Findings | Provenance Status |
|---|---|---|---|---|---|
| 2022 | 0.65 mg/m³ | Sentinel-3 OLCI & Oseanografi | OC4 Spectral Algorithm & ArcGIS | Standard OC4 band ratio; no algorithm code | `PROVISIONAL_UNVERIFIED` |
| 2023 | 0.78 mg/m³ | Sentinel-3 OLCI & Oseanografi | OC4 Spectral Algorithm & ArcGIS | Annual mean; consistent oligotrophic-mesotrophic | `PROVISIONAL_UNVERIFIED` |
| 2024 | 1.05 mg/m³ | Sentinel-3 OLCI & Oseanografi | OC4 Spectral Algorithm & ArcGIS | Primary productivity uptick; plausible value | `PROVISIONAL_UNVERIFIED` |
| 2025 | 1.32 mg/m³ | Sentinel-3 OLCI & Oseanografi | OC4 Spectral Algorithm & ArcGIS | Seasonal phytoplankton peak; plausible value | `PROVISIONAL_UNVERIFIED` |
| 2026 | 1.15 mg/m³ | Sentinel-3 OLCI & Oseanografi | OC4 Spectral Algorithm & ArcGIS | Partial period to Oct 2026; plausible value | `PROVISIONAL_UNVERIFIED` |

---

### 4.3 Total Suspended Solids (TSS)

| Year | Seeded Value | Declared Source | Declared Processing Method | Audit Findings | Provenance Status |
|---|---|---|---|---|---|
| 2022 | 10.40 mg/L | Landsat-8/9 OLI & Sentinel-2 | Spectral Reflectance & ArcGIS | Baseline clear water for strait; plausible | `PROVISIONAL_UNVERIFIED` |
| 2023 | 12.80 mg/L | Landsat-8/9 OLI & Sentinel-2 | Spectral Reflectance & ArcGIS | Sediment distribution average; plausible | `PROVISIONAL_UNVERIFIED` |
| 2024 | 22.10 mg/L | Landsat-8/9 OLI & Sentinel-2 | Spectral Reflectance & ArcGIS | Turbidity increase; strong jump (+72.6%) | `PROVISIONAL_UNVERIFIED` |
| 2025 | 25.60 mg/L | Landsat-8/9 OLI & Sentinel-2 | Spectral Reflectance & ArcGIS | Peak suspended matter; high sedimentation | `PROVISIONAL_UNVERIFIED` |
| 2026 | 23.40 mg/L | Landsat-8/9 OLI & Sentinel-2 | Spectral Reflectance & ArcGIS | Partial period to Oct 2026; plausible | `PROVISIONAL_UNVERIFIED` |

---

## 5. PROVENANCE OF SUPPLEMENTARY STATISTICS (MIN, MAX, STD DEV)

For the supplementary research statistics owned by the research team:
- **Minimum Values (15 cells):** `UNVERIFIED_NOT_YET_SUPPLIED`. No files in workspace.
- **Maximum Values (15 cells):** `UNVERIFIED_NOT_YET_SUPPLIED`. No files in workspace.
- **Standard Deviation Values (15 cells):** `UNVERIFIED_NOT_YET_SUPPLIED`. No files in workspace.

Once the team supplies the raw files (e.g. `ArcGIS_Zonal_Statistics_Sangiang.xlsx`), each supplementary statistic must undergo:
1. File checksum and format validation.
2. Unit consistency check against the base parameters (°C, mg/m³, mg/L).
3. Statistical boundary validation ($Min \le Mean \le Max$).
4. Mathematical standard deviation sanity check ($\sigma \ge 0$).

---

## 6. RECOMMENDATIONS FOR RESEARCH TEAM

To elevate the environmental dataset from `PROVISIONAL_UNVERIFIED` to `VERIFIED_DERIVED_STATISTIC`:
1. **Supply Study Area Polygon:** Provide the exact ESRI Shapefile or GeoJSON defining the marine boundary used for Pulau Sangiang.
2. **Provide ArcGIS Zonal Statistics Table:** Supply the direct table export (DBF/Excel/CSV) output by ArcGIS Spatial Analyst when computing spatial statistics.
3. **Document Calculation Steps:** Provide a brief metadata note specifying whether cloud-masking (e.g., Fmask or QA band masking) was applied prior to calculating spatial means.

---
*Report end. See `environmental_statistical_definition_report.md` for mathematical definitions.*

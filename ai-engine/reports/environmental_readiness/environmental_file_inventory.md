# Environmental File Inventory Report
# MARISEL Smart Catch Forecast — Task 3

**Report Generated:** 2026-11-07  
**Task:** Task 3 — Environmental Data Readiness & Integration Assessment  
**Prepared by:** Senior Marine Data Analyst / GIS Specialist  
**Project:** MARISEL — Marine Intelligence for Selar Fisheries

---

## 1. OVERVIEW

This report documents the complete inventory of all environmental data files found within the MARISEL project workspace. The search covered all relevant storage directories, excluding framework cache directories (`vendor/`, `node_modules/`, Laravel bootstrap cache).

### Discovery Summary

| Item | Value |
|------|-------|
| Total unique environmental files | **15** |
| File formats found | JPG / JPEG only |
| Primary storage path | `public/storage/environmental-analysis/` |
| Symlink duplicate path | `storage/app/public/environmental-analysis/` |
| GeoTIFF files found | **0** |
| NetCDF files found | **0** |
| CSV numerical environmental data | **0** |
| Shapefile / vector GIS data | **0** |
| Original ArcGIS project files (.mxd / .aprx) | **0** |
| Numerical raster files of any kind | **0** |

> **CRITICAL FINDING:** The ONLY available environmental data format is cartographic layout exports (JPG/JPEG). No original numerical raster or tabular environmental data exists in the repository.

---

## 2. COMPLETE FILE INVENTORY

### 2.1 SPL — Sea Surface Temperature (5 files)

| # | Filename | Year | Extension | File Size (bytes) | File Size (MB) | Year Coverage |
|---|----------|------|-----------|-------------------|----------------|---------------|
| 1 | `spl_2022_19044f40-a51d-4249-ac5e-58a041aa87d6.jpg` | 2022 | JPG | 1,454,244 | 1.387 | COMPLETE YEAR |
| 2 | `spl_2023_dd4a173e-dd0c-4507-a1a1-869aa8ef5eaa.jpeg` | 2023 | JPEG | 1,145,694 | 1.093 | COMPLETE YEAR |
| 3 | `spl_2024_eb33f31c-4c44-4856-b691-7cc4c84e8397.jpeg` | 2024 | JPEG | 1,736,001 | 1.656 | COMPLETE YEAR |
| 4 | `spl_2025_d142ab03-321b-4b05-a993-c0a46a49d5cb.jpeg` | 2025 | JPEG | 1,595,284 | 1.521 | COMPLETE YEAR |
| 5 | `spl_2026_9475714b-cd68-4b4d-9800-380d40887b2c.jpeg` | 2026 | JPEG | 1,466,154 | 1.398 | PARTIAL (JAN–OCT, UNVERIFIED) |

**SPL Total Size:** 7,397,377 bytes (~7.06 MB)

### 2.2 Chlorophyll-a — Concentration (5 files)

| # | Filename | Year | Extension | File Size (bytes) | File Size (MB) | Year Coverage |
|---|----------|------|-----------|-------------------|----------------|---------------|
| 6 | `chlorophyll_a_2022_02a9438f-bbec-446e-85c0-727f3ed51817.jpg` | 2022 | JPG | 1,398,937 | 1.334 | COMPLETE YEAR |
| 7 | `chlorophyll_a_2023_dd23c317-8a2d-4431-8741-41c73756cbef.jpeg` | 2023 | JPEG | 1,427,627 | 1.361 | COMPLETE YEAR |
| 8 | `chlorophyll_a_2024_a575df48-f2c4-418c-acf3-4de72fb05760.jpeg` | 2024 | JPEG | 1,516,986 | 1.447 | COMPLETE YEAR |
| 9 | `chlorophyll_a_2025_f883f1d2-e1a4-42b3-ac7b-840f92801493.jpeg` | 2025 | JPEG | 1,478,830 | 1.410 | COMPLETE YEAR |
| 10 | `chlorophyll_a_2026_84e42de8-dc6f-400d-aecb-8daa52d17926.jpeg` | 2026 | JPEG | 1,392,116 | 1.328 | PARTIAL (JAN–OCT, UNVERIFIED) |

**Chlorophyll-a Total Size:** 7,214,496 bytes (~6.88 MB)

### 2.3 TSS — Total Suspended Solids (5 files)

| # | Filename | Year | Extension | File Size (bytes) | File Size (MB) | Year Coverage |
|---|----------|------|-----------|-------------------|----------------|---------------|
| 11 | `tss_2022_728eb9e4-9c60-48f5-bdf5-921a21fa1d68.jpg` | 2022 | JPG | 1,325,979 | 1.264 | COMPLETE YEAR |
| 12 | `tss_2023_62f3a98e-47d6-4c23-9d3f-8dfdf0e3c70c.jpeg` | 2023 | JPEG | 1,360,690 | 1.298 | COMPLETE YEAR |
| 13 | `tss_2024_7cbd3aaf-eedc-4aca-846a-7e5155ad33f7.jpeg` | 2024 | JPEG | 1,519,301 | 1.449 | COMPLETE YEAR |
| 14 | `tss_2025_cca4c9fd-46d6-40e6-8070-c6965727c48b.jpeg` | 2025 | JPEG | 1,397,252 | 1.333 | COMPLETE YEAR |
| 15 | `tss_2026_1898f64b-df33-4e8f-a8be-07ac3a685ef7.jpeg` | 2026 | JPEG | 1,723,111 | 1.643 | PARTIAL (JAN–OCT, UNVERIFIED) |

**TSS Total Size:** 7,326,333 bytes (~6.99 MB)

---

## 3. AGGREGATE STATISTICS

| Parameter | Files | Total Size (bytes) | Total Size (MB) |
|-----------|-------|--------------------|-----------------|
| SPL (SST) | 5 | 7,397,377 | 7.06 |
| Chlorophyll-a | 5 | 7,214,496 | 6.88 |
| TSS | 5 | 7,326,333 | 6.99 |
| **TOTAL** | **15** | **21,938,206** | **20.92** |

---

## 4. FILE NAMING CONVENTION

The UUID-based filename pattern is:

```
{parameter}_{year}_{uuid}.{ext}
```

Examples:
- `spl_2022_19044f40-a51d-4249-ac5e-58a041aa87d6.jpg`
- `chlorophyll_a_2023_dd23c317-8a2d-4431-8741-41c73756cbef.jpeg`
- `tss_2024_7cbd3aaf-eedc-4aca-846a-7e5155ad33f7.jpeg`

The UUID suffix is assigned by the Laravel storage system upon upload. Files for 2022 use `.jpg` extension; files for 2023–2026 use `.jpeg`. This is a minor inconsistency in extension naming only — both are JPEG/JFIF format.

---

## 5. STORAGE ARCHITECTURE

The Laravel application stores environmental images using a symlinked public storage pattern:

```
Primary storage (actual files):
  public/storage/environmental-analysis/

Laravel symlink target (identical files via filesystem link):
  storage/app/public/environmental-analysis/
```

The two paths refer to the **same 15 files** via filesystem symlink. No duplication of data on disk. The `public/storage/` path is the web-accessible URL root.

---

## 6. DATABASE INTEGRATION

The seeder (`EnvironmentalDatasetSeeder.php`) establishes the following metadata in the `environmental_datasets` table for all 15 datasets:

| Field | Description |
|-------|-------------|
| `title` | Human-readable title e.g. "Peta Suhu Permukaan Laut (SPL) · 2022" |
| `parameter` | Parameter key: `spl`, `chlorophyll_a`, `tss` |
| `year` | Integer year: 2022–2026 |
| `period_type` | Always `'annual'` |
| `study_area` | `'Perairan sekitar Pulau Sangiang, Banten'` |
| `description` | Descriptive text of spatial results |
| `source` | Satellite/sensor data source |
| `processing_method` | ArcGIS spatial modelling description |
| `unit` | `°C`, `mg/m³`, or `mg/L` |
| `legend_description` | Color gradient legend description |
| `image_path` | URL path to the stored image file |
| `status` | `'published'` for all 15 datasets |

---

## 7. WHAT WAS NOT FOUND

The following data types were searched for but **not found** anywhere in the project workspace:

| Data Type | Search Locations | Result |
|-----------|-----------------|--------|
| GeoTIFF raster files (`.tif`, `.tiff`) | All project directories | **NOT FOUND** |
| NetCDF files (`.nc`, `.nc4`) | All project directories | **NOT FOUND** |
| HDF5 files (`.h5`, `.hdf5`) | All project directories | **NOT FOUND** |
| Environmental CSV / tabular data | `ai-engine/data/`, project root | **NOT FOUND** |
| ArcGIS project files (`.mxd`, `.aprx`) | All project directories | **NOT FOUND** |
| Shapefile vectors (`.shp`, `.dbf`) | All project directories | **NOT FOUND** |
| ENVI raster files (`.img`, `.hdr`) | All project directories | **NOT FOUND** |
| Point cloud data (`.las`, `.laz`) | All project directories | **NOT FOUND** |
| JSON/GeoJSON environmental data | All project directories | **NOT FOUND** |

---

## 8. MACHINE-READABLE INVENTORY

The complete inventory is also available in machine-readable format:

- **CSV:** `ai-engine/data/environmental/environmental_file_inventory.csv`
- **JSON:** `ai-engine/data/environmental/environmental_file_inventory.json`

---

## 9. INTEGRITY VERIFICATION

All 15 original environmental image files are confirmed **unmodified** by this assessment. This report is read-only. No files were altered, extracted from, or processed beyond filesystem metadata inspection.

---

*Report end. See `environmental_parameter_coverage.md` for parameter availability matrix.*

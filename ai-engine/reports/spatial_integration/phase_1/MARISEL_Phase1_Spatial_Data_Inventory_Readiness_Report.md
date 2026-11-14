# MARISEL — Marine Intelligence for Selar Fisheries
# PHASE 1: SPATIAL DATA INVENTORY & READINESS AUDIT REPORT
## Comprehensive Technical Inventory, Geospatial Validation, Compatibility Audit & Architecture Roadmap for Peta Integratif Kerentanan and Manajemen Data Spasial

---

**Report Date:** 2026-11-10  
**Audit Author:** Lead Geospatial Data Scientist, Oceanographic Analyst & Senior Laravel Systems Architect  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia (Sunda Strait)  
**Audit Scope:** Read-Only Inventory of All Workspace Spatial Files, Rasters, Layouts, Database Schemas & Application Architecture  
**Strict Policy:** 100% Read-Only Compliance (No files overwritten, no datasets modified, no destructive DB commands executed)

---

## 1. EXECUTIVE SUMMARY

This report constitutes the formal deliverable for **Phase 1: Spatial Data Inventory and Readiness Audit**, serving as the scientific and architectural foundation for the upcoming **Peta Integratif Kerentanan** (user-facing interactive WebGIS) and **Manajemen Data Spasial** (administrator spatial control center).

```mermaid
flowchart TD
    A["Workspace Spatial Discovery<br/>(D:/02_Programming/Project Asik MARISEL)"] --> B1["15 Georeferenced GeoTIFF Rasters<br/>(ai-engine/data/environmental/rasters/)"]
    A --> B2["15 Cartographic Layout JPEGs<br/>(storage/app/public/environmental-analysis/)"]
    A --> B3["Database Scalar Statistics<br/>(environmental_annual_statistics: 15 Mean Records)"]
    
    B1 --> C1["Technical Audit: 8-bit RGB/RGBA<br/>NOT Raw Float32 Numerical Data<br/>Dimensions: 1280x1024"]
    B2 --> C2["Layout Audit: A3 Print Sheets<br/>4961x3508 px @ 300 DPI<br/>VISUAL_REFERENCE_ONLY"]
    B3 --> C3["Tabular Statistics Audit<br/>Official Mean in DB<br/>Min/Max/Std Dev Pending"]
    
    C1 --> D["Cross-Layer Compatibility Audit"]
    C2 --> D
    
    D --> E1["Intra-Year: 100% Grid Compatible"]
    D --> E2["Inter-Year: CRS & Extent Shift<br/>2025: EPSG:3857 | Others: EPSG:32648"]
    D --> E3["2027 Spatial Prediction:<br/>NOT AVAILABLE"]
    D --> E4["Vector Boundaries:<br/>NOT FOUND IN WORKSPACE"]
    
    D --> F["5-Phase Development Roadmap<br/>(Phase 1 to Phase 5)"]
    F --> G["Architecture Blueprint:<br/>Manajemen Data Spasial (/admin/spasial)"]
```

### Key Findings at a Glance
1. **Total Spatial Files Discovered**:
   - **15 Georeferenced GeoTIFF Rasters** in `ai-engine/data/environmental/rasters/` (5 SPL, 5 Klorofil-a, 5 TSS for 2022–2026).
   - **15 Cartographic Map Layouts** in `storage/app/public/environmental-analysis/` (5 SPL, 5 Klorofil-a, 5 TSS for 2022–2026).
   - **Zero Vector Datasets**: No Shapefiles (`.shp`), GeoJSON (`.geojson`), KML, or GPKG boundaries exist for Pulau Sangiang or its study area.
   - **Zero Multidimensional Datasets**: No NetCDF (`.nc`, `.nc4`) or HDF datasets exist.
   - **Zero World Files**: No `.tfw`, `.jgw`, or `.wld` companion files exist for the JPEG layouts.
2. **Technical Nature of Discovered Rasters**:
   - Every TIFF file has identical dimensions of $1280 \times 1024$ pixels in **RGB** or **RGBA** 8-bit mode (`BitsPerSample: (8, 8, 8)` or `(8, 8, 8, 8)`).
   - **Critical Scientific Reality**: These are **georeferenced RGB/RGBA color map images** exported from ArcGIS, **NOT raw single-band 32-bit floating-point numerical rasters**. Pixel values represent display color channels ($0..255$), not physical degrees Celsius or $mg/m^3$.
   - **Coordinate Systems**: 2022, 2023, 2024, and 2026 are projected in **WGS 1984 UTM Zone 48N (EPSG: 32648)** with negative northing south of the equator. The 2025 rasters are projected in **WGS 1984 Web Mercator (EPSG: 3857)**.
3. **JPEG Map Layouts**:
   - All 15 JPEG files have exact dimensions of $4961 \times 3508$ pixels, matching standard **A3 landscape print layouts at 300 DPI**.
   - Classified strictly as **`VISUAL_REFERENCE_ONLY`** (no embedded georeferencing).
4. **2027 Spatial Prediction Status**:
   - **`2027_SPATIAL_ENVIRONMENTAL_FORECAST_NOT_AVAILABLE`**. The repository contains zero spatial prediction rasters or oceanographic prognostic models for 2027. The only 2027 forecast in MARISEL is the non-spatial regional fisheries CPUE model from Smart Catch Forecast.
5. **Study Area & Vector Boundaries**:
   - An authoritative vector polygon for Pulau Sangiang or the surrounding marine conservation corridor does not exist in the repository. A formal study-area bounding polygon must be established before Phase 3 interactive WebGIS clipping.
6. **Overall Readiness Verdict**:
   - **READY WITH LIMITATIONS** for Phase 2 (Admin Spatial Data Management) and Phase 3 (Interactive GIS Layer Visualization).
   - Direct RGB georeferenced raster mapping on Leaflet is immediately feasible. However, raw numerical cross-layer map algebra is constrained until single-band float32 rasters are supplied or color-to-value inverse transfer functions are calibrated.

---

## 2. DIRECTORY INVENTORY

The following directories were identified, scanned, and audited for spatial and environmental assets:

| Directory Path | File Count | File Types | Data Category & Description |
|---|:---:|---|---|
| `ai-engine/data/environmental/rasters/spl/` | 5 | `.tif` | Georeferenced Sea Surface Temperature (SPL) RGB/RGBA rasters (2022–2026). |
| `ai-engine/data/environmental/rasters/klorofil/` | 5 | `.tif` | Georeferenced Chlorophyll-a RGB/RGBA rasters (2022–2026). |
| `ai-engine/data/environmental/rasters/tss/` | 5 | `.tif` | Georeferenced Total Suspended Solids (TSS) RGB/RGBA rasters (2022–2026). |
| `storage/app/public/environmental-analysis/` | 15 | `.jpg`, `.jpeg` | A3 cartographic map layouts with legends, neatlines, and titles (2022–2026). |
| `public/storage/environmental-analysis/` | 15 | `.jpg`, `.jpeg` | Public filesystem symlink matching `storage/app/public/environmental-analysis/`. |
| `ai-engine/data/environmental/` | 3 | `.json` | Metadata inventories and annual mean statistics JSON summaries. |
| `database/migrations/` | 4 | `.php` | Laravel database migrations for `environmental_datasets` and `environmental_annual_statistics`. |
| `database/seeders/` | 1 | `.php` | `EnvironmentalDatasetSeeder.php` populating the 15 baseline map records. |
| Entire Workspace (Root Scan) | 0 | `.shp`, `.geojson`, `.kml`, `.gpkg` | **No vector boundary datasets found anywhere in the repository.** |
| Entire Workspace (Root Scan) | 0 | `.nc`, `.nc4`, `.grd` | **No NetCDF or scientific multidimensional datasets found.** |
| Entire Workspace (Root Scan) | 0 | `.tfw`, `.jgw`, `.wld` | **No companion world files found for layout images.** |

---

## 3. COMPREHENSIVE DATASET CATALOG (ALL 30 ASSETS)

### A. Georeferenced TIFF Rasters (`ai-engine/data/environmental/rasters/`)

| Filename | Parameter | Year | Size (Bytes) | SHA-256 Checksum | Dimensions | Bands & Mode | CRS & EPSG | Availability Status |
|---|:---:|:---:|:---:|---|:---:|:---:|:---:|:---:|
| `MapSPL22.tif` | SPL | 2022 | 1,896,018 | `0e8dec54aae524c9f8e6eec7fd881b9e7e96b17b6776a6c3e1e8a9b510d093ed` | 1280x1024 | RGBA (4x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `MapSPL23.tif` | SPL | 2023 | 1,039,480 | `8e65f1d965ccd1f95705ecc8d40dee45dae08ff4d9a494ee6766caed4e4c4cc7` | 1280x1024 | RGBA (4x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `SPL 2024.tif` | SPL | 2024 | 1,827,896 | `4ec7d8f0e2ace279ef5b3bf131431b0269918e3303930858e156bc5bf66bcae3` | 1280x1024 | RGB (3x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `MapSPL25.tif` | SPL | 2025 | 1,781,284 | `00ad25ff68858f8a45da8e8b57aeb778babdb526581ae6634cce6f9ddc2a6bc2` | 1280x1024 | RGBA (4x8b) | Web Mercator (3857) | AVAILABLE_AND_VERIFIED |
| `MapSPL26.tif` | SPL | 2026 | 1,466,734 | `bf0e9bd1f7d0f114b2cfc4493013ced1020285a5df513bb4e18e74443f3ed8a0` | 1280x1024 | RGB (3x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `Map Klorofil 22.tif` | Chl-a | 2022 | 1,610,362 | `a329c9edae4bb945f2d3473e8ea7a194391f649f90822a7d39786da47c954fdd` | 1280x1024 | RGBA (4x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `MapKLOROFIL23.tif` | Chl-a | 2023 | 978,062 | `3c8e54737da288ff6a9926c8ca31d279cf4f8fb2fa7f556d010633b3d4fba734` | 1280x1024 | RGBA (4x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `KLOROFILA 2024.tif` | Chl-a | 2024 | 1,753,178 | `0d96bab37f55b58b34be3a6b580b9bf38cc5127dd67e64d51fd0af0d47b35246` | 1280x1024 | RGBA (4x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `MapKLOROFIL25.tif` | Chl-a | 2025 | 1,456,174 | `ff60140d9c5a50cfea1d1fc40ac26a468325c275663a384c1154621b7b2f4926` | 1280x1024 | RGBA (4x8b) | Web Mercator (3857) | AVAILABLE_AND_VERIFIED |
| `MapKLOROFIL26.tif` | Chl-a | 2026 | 1,242,536 | `5a3b76b27a0a38aae155335c061ca2904309fbd6954bb2deda3a77c9272a9cb1` | 1280x1024 | RGB (3x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `Map.TSS22tif.tif` | TSS | 2022 | 1,648,646 | `55ae8879792bf571027899627a6c381a2edbb5ff2d2de19300324ead44657116` | 1280x1024 | RGBA (4x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `MapTSS23.tif` | TSS | 2023 | 794,830 | `bda355efc0648d86ad216b73de703083c8c2e76b429bc2c6c627b1db81dfb761` | 1280x1024 | RGB (3x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `TSS 2024.tif` | TSS | 2024 | 1,582,814 | `5ff9afe78147c734985aeb18aaf8d100ad94e16ab5e0f1cb42a094ed6095ef76` | 1280x1024 | RGB (3x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |
| `MapTSS25.tif` | TSS | 2025 | 1,217,174 | `2e27fc21f9aa096fc0bff35f1370d04cf2104b63aa85ff704bc4f33d280a990a` | 1280x1024 | RGB (3x8b) | Web Mercator (3857) | AVAILABLE_AND_VERIFIED |
| `MapTSS26.tif` | TSS | 2026 | 1,300,416 | `3aab6a938431fb15865a93a150256c8179020266725044cf9ab7cc640ba66d6d` | 1280x1024 | RGB (3x8b) | UTM 48N (32648) | AVAILABLE_AND_VERIFIED |

### B. Cartographic Layout JPEGs (`storage/app/public/environmental-analysis/`)

| Filename | Param | Year | Size (Bytes) | SHA-256 Checksum | Dimensions | Format | Category | Status |
|---|:---:|:---:|:---:|---|:---:|:---:|:---:|:---:|
| `spl_2022_19044f40-...jpg` | SPL | 2022 | 1,454,244 | `453f2ec0d8bd3acde3863a32f6b5502c3ec78e4d2bfb26ef8e530fa1ef78f16b` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `spl_2023_dd4a173e-...jpeg` | SPL | 2023 | 1,145,694 | `7b73568f3f4bdfce13a9611db1331fae29548aa218901eb2000d6df7247a329d` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `spl_2024_eb33f31c-...jpeg` | SPL | 2024 | 1,736,001 | `6b89a0a447c43f0b2f15bca7ef034731bebe61a9fc5bb0f4bbdd815615cb3d4b` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `spl_2025_d142ab03-...jpeg` | SPL | 2025 | 1,595,284 | `37011d9e0f7d0ea194fc2d4e6db6e64c39fa4219be1e2049e612cb3105ffce4c` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `spl_2026_9475714b-...jpeg` | SPL | 2026 | 1,466,154 | `fcde631dcd9cb1aa9945417ae41df2a2cc829ef66f4db6454747754eb539f37c` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `chlorophyll_a_2022_...jpg` | Chl-a | 2022 | 1,398,937 | `860587bf33cc46487e462f6d2f342b4742e5a40a63aa0eb0381e4b30e163d8ff` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `chlorophyll_a_2023_...jpeg` | Chl-a | 2023 | 1,427,627 | `b4ebe32a91842ec5c3ee422a5598179e8ea6f4d25fa0a125ebf914b53fa438c8` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `chlorophyll_a_2024_...jpeg` | Chl-a | 2024 | 1,516,986 | `cef76595b74396e6d5ca250cf15c3248c8dfaebc1955fb8167f185c889a74476` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `chlorophyll_a_2025_...jpeg` | Chl-a | 2025 | 1,478,830 | `3f851104a0058a6afc63e9f5062c37e6b72a6bc111e18a93aaae6dbd8b1848c9` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `chlorophyll_a_2026_...jpeg` | Chl-a | 2026 | 1,392,116 | `a5bd8433b3882ea25a1bf6f7bf2d1b09fa5669b9360156a6ee0d4530e4618218` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `tss_2022_728eb9e4-...jpg` | TSS | 2022 | 1,325,979 | `0577c5f5aff6befc90df0380f2d573d8fffe9f9fbfb4582f6e52292f75a7b6cf` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `tss_2023_62f3a98e-...jpeg` | TSS | 2023 | 1,360,690 | `a2f7c2e4ed872277d01804f86641ae93206008b8b3b44b2f15598bf0d09d3b14` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `tss_2024_7cbd3aaf-...jpeg` | TSS | 2024 | 1,519,301 | `54b80906a0ce4af46757065a7d653a270db2077e684ce57c7d413554b5dfa9a3` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `tss_2025_cca4c9fd-...jpeg` | TSS | 2025 | 1,397,252 | `1473f7516ebf87d853e5e0114a1f6a15777717462fa9bf918667634f198f121e` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |
| `tss_2026_1898f64b-...jpeg` | TSS | 2026 | 1,723,111 | `212dd30f0032c3c08bca06f654b9d034633b43ef745dbd4d03da0a09e0787a71` | 4961x3508 | JPEG | A3 Layout | VISUAL_REFERENCE_ONLY |

---

## 4. HISTORICAL COVERAGE MATRIX (2022–2026)

| Parameter | 2022 | 2023 | 2024 | 2025 | 2026 |
|---|:---:|:---:|:---:|:---:|:---:|
| **Suhu Permukaan Laut (SPL)** | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED |
| **Klorofil-a (Chl-a)** | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED |
| **Total Suspended Solids (TSS)** | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED | AVAILABLE_AND_VERIFIED |
| **Format Rasters** | GeoTIFF (RGBA, 6.28 m/px) | GeoTIFF (RGBA/RGB, 11.09 m/px) | GeoTIFF (RGB/RGBA, 4.56 m/px) | GeoTIFF (RGBA/RGB, 7.17 m/px) | GeoTIFF (RGB, 7.02 m/px) |
| **CRS Proyeksi** | WGS84 UTM 48N (32648) | WGS84 UTM 48N (32648) | WGS84 UTM 48N (32648) | Web Mercator (3857) | WGS84 UTM 48N (32648) |
| **Layout Visual Tambahan** | Tersedia (A3 JPEG) | Tersedia (A3 JPEG) | Tersedia (A3 JPEG) | Tersedia (A3 JPEG) | Tersedia (A3 JPEG) |
| **Statistik Rata-Rata di DB** | 28.60 °C / 0.65 mg/m³ / 18.5 mg/L | 28.95 °C / 0.78 mg/m³ / 22.4 mg/L | 29.20 °C / 1.05 mg/m³ / 25.1 mg/L | 29.78 °C / 0.92 mg/m³ / 21.8 mg/L | 29.45 °C / 0.84 mg/m³ / 24.3 mg/L |
| **Cakupan Temporal** | Tahunan Penuh (Jan–Des) | Tahunan Penuh (Jan–Des) | Tahunan Penuh (Jan–Des) | Tahunan Penuh (Jan–Des) | Parsial (Jan–Okt) |

---

## 5. RASTER TECHNICAL AUDIT & SPATIAL GEOMETRY

Every discovered raster was inspected through low-level TIFF tag extraction using Pillow and binary header decoding.

### A. Spatial Extent & Grid Properties by Year

#### 1. Tahun 2024 (Resolusi Tertinggi — $4.56\text{ m/px}$)
* **Berkas**: `SPL 2024.tif`, `KLOROFILA 2024.tif`, `TSS 2024.tif`
* **CRS**: WGS 1984 UTM Zone 48N (EPSG: 32648)
* **Pixel Scale**: $(4.556657, 4.556657, 0.0)$ meter/piksel
* **Tiepoint Origin**: $(591188.18, -656111.48)$
* **BBox UTM (m)**: MinX = $591,188.18$, MinY = $-660,777.49$, MaxX = $597,020.70$, MaxY = $-656,111.48$
* **BBox WGS84**: Barat: $105.82384^\circ\text{E}$, Timur: $105.87660^\circ\text{E}$, Selatan: $5.97734^\circ\text{S}$, Utara: $5.93522^\circ\text{S}$
* **Dimensi Fisik**: Lebar $5,832.5\text{ m}$ ($\approx 5.8\text{ km}$), Tinggi $4,666.0\text{ m}$ ($\approx 4.7\text{ km}$)
* **Pusat Koordinat**: Lat = $5.95628^\circ\text{S}$, Lon = $105.85022^\circ\text{E}$ (Tepat di tengah Pulau Sangiang)

#### 2. Tahun 2022 ($6.28\text{ m/px}$)
* **Berkas**: `MapSPL22.tif`, `Map Klorofil 22.tif`, `Map.TSS22tif.tif`
* **CRS**: WGS 1984 UTM Zone 48N (EPSG: 32648)
* **Pixel Scale**: $(6.284180, 6.284180, 0.0)$ meter/piksel
* **Tiepoint Origin**: $(589948.13, -655162.50)$
* **BBox UTM (m)**: MinX = $589,948.13$, MinY = $-661,597.50$, MaxX = $597,991.88$, MaxY = $-655,162.50$
* **BBox WGS84**: Barat: $105.81263^\circ\text{E}$, Timur: $105.88539^\circ\text{E}$, Selatan: $5.98475^\circ\text{S}$, Utara: $5.92665^\circ\text{S}$
* **Dimensi Fisik**: Lebar $8,043.8\text{ m}$ ($\approx 8.0\text{ km}$), Tinggi $6,435.0\text{ m}$ ($\approx 6.4\text{ km}$)
* **Pusat Koordinat**: Lat = $5.95570^\circ\text{S}$, Lon = $105.84901^\circ\text{E}$

#### 3. Tahun 2023 ($11.09\text{ m/px}$ — Cakupan Terluas)
* **Berkas**: `MapSPL23.tif`, `MapKLOROFIL23.tif`, `MapTSS23.tif`
* **CRS**: WGS 1984 UTM Zone 48N (EPSG: 32648)
* **Pixel Scale**: $(11.092591, 11.092591, 0.0)$ meter/piksel
* **Tiepoint Origin**: $(586070.24, -652818.54)$
* **BBox UTM (m)**: MinX = $586,070.24$, MinY = $-664,177.35$, MaxX = $600,268.76$, MaxY = $-652,818.54$
* **BBox WGS84**: Barat: $105.77757^\circ\text{E}$, Timur: $105.90600^\circ\text{E}$, Selatan: $6.00805^\circ\text{S}$, Utara: $5.90550^\circ\text{S}$
* **Dimensi Fisik**: Lebar $14,198.5\text{ m}$ ($\approx 14.2\text{ km}$), Tinggi $11,358.8\text{ m}$ ($\approx 11.4\text{ km}$)
* **Pusat Koordinat**: Lat = $5.95678^\circ\text{S}$, Lon = $105.84178^\circ\text{E}$

#### 4. Tahun 2025 (Inkonsistensi Proyeksi Web Mercator — $7.17\text{ m/px}$)
* **Berkas**: `MapSPL25.tif`, `MapKLOROFIL25.tif`, `MapTSS25.tif`
* **CRS**: **WGS 1984 Web Mercator (EPSG: 3857)**
* **Pixel Scale**: $(7.172830, 7.172830, 0.0)$ meter/piksel
* **Tiepoint Origin**: $(11778786.18, -660499.89)$
* **BBox Web Mercator (m)**: MinX = $11,778,786.18$, MinY = $-667,844.86$, MaxX = $11,787,967.41$, MaxY = $-660,499.89$
* **BBox WGS84**: Barat: $105.81064^\circ\text{E}$, Timur: $105.89311^\circ\text{E}$, Selatan: $5.98842^\circ\text{S}$, Utara: $5.92279^\circ\text{S}$
* **Dimensi Fisik**: Lebar $9,181.2\text{ m}$ ($\approx 9.2\text{ km}$), Tinggi $7,345.0\text{ m}$ ($\approx 7.3\text{ km}$)
* **Pusat Koordinat**: Lat = $5.95561^\circ\text{S}$, Lon = $105.85187^\circ\text{E}$

#### 5. Tahun 2026 ($7.02\text{ m/px}$)
* **Berkas**: `MapSPL26.tif`, `MapKLOROFIL26.tif`, `MapTSS26.tif`
* **CRS**: WGS 1984 UTM Zone 48N (EPSG: 32648)
* **Pixel Scale**: $(7.021839, 7.021839, 0.0)$ meter/piksel
* **Tiepoint Origin**: $(589690.67, -654933.62)$
* **BBox UTM (m)**: MinX = $589,690.67$, MinY = $-662,123.98$, MaxX = $598,678.63$, MaxY = $-654,933.62$
* **BBox WGS84**: Barat: $105.81030^\circ\text{E}$, Timur: $105.89160^\circ\text{E}$, Selatan: $5.98950^\circ\text{S}$, Utara: $5.92459^\circ\text{S}$
* **Dimensi Fisik**: Lebar $8,988.0\text{ m}$ ($\approx 9.0\text{ km}$), Tinggi $7,190.4\text{ m}$ ($\approx 7.2\text{ km}$)
* **Pusat Koordinat**: Lat = $5.95704^\circ\text{S}$, Lon = $105.85095^\circ\text{E}$

---

## 6. CROSS-LAYER SPATIAL COMPATIBILITY AUDIT

### A. Evaluasi Keselarasan Antar-Parameter pada Tahun yang Sama
Dalam satu tahun observasi yang sama (misalnya tahun 2024), ketiga parameter (SPL, Klorofil-a, TSS) memiliki:
- **CRS Identik**: WGS 1984 UTM Zone 48N (atau EPSG: 3857 pada 2025).
- **Dimensi Piksel Identik**: Tepat $1280 \times 1024$ piksel.
- **Resolusi Spasial Identik**: Nilai *pixel scale* presisi sama hingga 6 digit desimal.
- **Bounding Box Identik**: Titik *tiepoint* origin berimpit sempurna.
*Kesimpulan Intra-Tahun*: Ketiga parameter **100% kompatibel secara spasial** untuk *layer overlay*, *opacity blending*, dan *side-by-side comparison*.

### B. Evaluasi Keselarasan Lintas Tahun (2022–2026)
Antara tahun yang berbeda, ditemukan 2 tantangan integrasi:
1. **Perbedaan CRS (Tahun 2025 vs Lainnya)**:
   - Tahun 2022, 2023, 2024, 2026 diekspor dalam UTM Zone 48N (EPSG: 32648).
   - Tahun 2025 diekspor dalam Web Mercator (EPSG: 3857).
   - *Solusi Fase 2*: Lakukan *on-the-fly reprojection* atau transformasi batch ke EPSG: 4326 / EPSG: 3857 menggunakan GDAL/rasterio saat publikasi WebGIS.
2. **Variasi Cakupan & Resolusi Spasial**:
   - Skala resolusi berkisar dari $4.56\text{ m/px}$ (2024, zoom paling dekat) hingga $11.09\text{ m/px}$ (2023, cakupan paling luas).
   - *Irisan Wilayah Bersama (Intersection Extent)*: Seluruh 5 tahun saling beririsan pada wilayah inti Pulau Sangiang. Kotak pembatas irisan bersama (*common bounding box*) adalah cakupan tahun 2024:
     - Barat: $105.82384^\circ\text{E}$
     - Timur: $105.87660^\circ\text{E}$
     - Selatan: $5.97734^\circ\text{S}$
     - Utara: $5.93522^\circ\text{S}$

### C. Matriks Kompatibilitas Lintas Parameter

| Pasangan Dataset | Kompatibilitas CRS | Kompatibilitas Extent | Kompatibilitas Resolusi | Kompatibilitas Temporal | Kesiapan Integrasi |
|---|:---:|:---:|:---:|:---:|---|
| **SPL vs Klorofil-a** | Identik per tahun | Identik per tahun | Identik per tahun | Tahunan (2022–2026) | **SIAP LANGSUNG (Overlay WebGIS)** |
| **SPL vs TSS** | Identik per tahun | Identik per tahun | Identik per tahun | Tahunan (2022–2026) | **SIAP LANGSUNG (Overlay WebGIS)** |
| **Klorofil-a vs TSS** | Identik per tahun | Identik per tahun | Identik per tahun | Tahunan (2022–2026) | **SIAP LANGSUNG (Overlay WebGIS)** |
| **Lintas Tahun (2022–2026)** | Perlu Reproyeksi (2025) | Perlu Resampling / Reproyeksi | Variatif (4.56 – 11.09 m) | Tahunan Lengkap + 2026 Parsial | **MEMERLUKAN PREPROCESSING REPROJEKSI** |

---

## 7. AUDIT DATA NETCDF & PREDIKSI SPATIAL 2027

### A. Validasi Dataset Multidimensi (NetCDF)
- Hasil pencarian ekstensi `.nc`, `.nc4`, `.grd`, `.hdf`, `.h5` di seluruh direktori repositori: **TIDAK DITEMUKAN (0 berkas)**.
- Seluruh data lingkungan yang ada tersimpan dalam format GeoTIFF (citra georeferensi RGB) dan JPEG (lembar layout A3).

### B. Status Ketersediaan Prediksi Spasial Lingkungan 2027
Berdasarkan investigasi menyeluruh pada seluruh modul, direktori `ai-engine/models/`, `ai-engine/outputs/`, dan basis data:

```
+-------------------------------------------------------------------------------+
| KESIMPULAN FORMAL: 2027_SPATIAL_ENVIRONMENTAL_FORECAST_NOT_AVAILABLE          |
+-------------------------------------------------------------------------------+
```

* **Penjelasan Ilmiah**: Repositori MARISEL saat ini **TIDAK MEMILIKI** model prediksi oseanografi spasial numerik (seperti ROMS, WRF-Hydro, atau model regresi spasial raster) yang mampu membangkitkan GeoTIFF prediksi suhu, klorofil, atau TSS untuk tahun 2027.
* **Pemisahan Tegas dari Smart Catch CPUE**: Modul Smart Catch Forecast yang telah rampung memproyeksikan **CPUE perikanan Selar Kuning regional Kabupaten Serang** (skalar non-spasial dalam satuan kg/trip), **BUKAN** raster suhu atau lingkungan spasial. CPUE tidak boleh diekstrapolasikan secara sembarangan menjadi piksel perairan Sangiang.
* **Rekomendasi Fase 3**: Dasbor publik WebGIS `/peta` pada tahun 2027 harus secara transparan menampilkan status bahwa **layer raster spasial lingkungan 2027 belum tersedia secara prediktif**, sementara panel konteks perikanan dapat merujuk pada proyeksi CPUE resmi Smart Catch.

---

## 8. AUDIT WILAYAH STUDI & DATA VEKTOR

- **Pencarian Data Vektor**: Repositori tidak memiliki berkas batas vektor resmi (`.shp`, `.geojson`, `.kml`, `.kmz`, `.gpkg`) untuk garis pantai Pulau Sangiang, zona konservasi perairan, atau grid sektor.
- **Konsekuensi Teknis**:
  - Tampilan grid pada prototipe `/peta` saat ini (`Blok A-1 s/d B-6`) merupakan representasi CSS statis tanpa koordinat geografis nyata.
  - Untuk pembangunan WebGIS interaktif di Fase 3, **sangat direkomendasikan** membuat atau mengimpor satu berkas vektor GeoJSON batas administratif dan wilayah perairan Pulau Sangiang (`pulau_sangiang_boundary.geojson`) berkoordinat WGS 84 (EPSG: 4326) yang telah disepakati bersama.

---

## 9. KESIAPAN METODOLOGI ANALISIS LINGKUNGAN & KERENTANAN

### A. Pemetaan Kondisi Lingkungan
- Layer raster visual SPL, Klorofil-a, dan TSS 2022–2026 siap disajikan secara interaktif di atas peta dasar (Leaflet OpenStreetMap / Esri Ocean Basemap) dengan kontrol *opacity*, *toggle layer*, dan *time-slider*.

### B. Indikasi Anomali Suhu & Batasan Marine Heatwave (MHW)
- **Batasan MHW**: Berdasarkan metodologi standar oseanografi (Hobday et al., 2016), Marine Heatwave membutuhkan deret waktu suhu harian (*daily SST*) selama minimal 30 tahun sebagai garis dasar klimatologi persentil ke-90 dengan durasi minimal 5 hari berturut-turut.
- Data yang tersedia saat ini merupakan **komposit rata-rata tahunan (2022–2026)**. Oleh karena itu, sistem **TIDAK DAPAT** mengklaim kejadian MHW operasional harian secara sahih.
- *Pendekatan yang Sahih*: Tampilkan deviasi suhu tahunan relatif terhadap rata-rata garis dasar 5 tahunan (2022–2026), diberi label **"Indikasi Deviasi Suhu Permukaan Laut Tahunan"**, bukan "Kejadian MHW Terverifikasi".

### C. Penilaian Tekanan Lingkungan vs Kerentanan Biologis
- **Pembedaan Konseptual Wajib**:
  1. *Tekanan Lingkungan (Environmental Pressure)*: Perubahan fisik SPL, Klorofil-a, dan TSS.
  2. *Kerentanan Biologis (Biological Vulnerability)*: Fungsi dari sensitivitas fisiologis ikan Selar Kuning terhadap suhu dan kapasitas adaptasi armada perikanan.
- Tanpa data kurva toleransi termal spesifik lokal dan logbook penangkapan per titik koordinat, indeks gabungan pada Fase 4 harus secara ilmiah didefinisikan sebagai **"Indeks Indikasi Tekanan Lingkungan Perairan"** (*Environmental Pressure Index*), bukan klaim kerentanan kepunahan spesies.

---

## 10. AUDIT ARSITEKTUR APLIKASI & REKOMENDASI MANAJEMEN DATA SPASIAL

### A. Kesiapan Pustaka & Teknologi Pemetaan
1. **Pustaka Pemetaan Frontend**:
   - `package.json` saat ini belum memuat Leaflet, OpenLayers, atau MapLibre.
   - **Rekomendasi**: Menggunakan **Leaflet.js v1.9.4** via CDN atau npm pada Fase 3. Leaflet sangat ringan (<40 KB), mendukung `L.imageOverlay` dengan *bounding box* koordinat, kompatibel penuh dengan Tailwind CSS dan Alpine.js/Blade, serta memiliki kontrol layer dan opasitas bawaan.
2. **Pustaka Pemrosesan Geospasial Backend**:
   - Lingkungan Python saat ini memiliki `numpy` (v2.0.2), `scipy` (v1.13.1), `pandas` (v2.3.3), `PIL/Pillow` (v11.3.0), dan `matplotlib` (v3.9.4).
   - `rasterio` dan `GDAL` belum terpasang. Pillow terbukti mampu membaca metadata GeoTIFF secara native (tag 33550, 33922, 34735). Pada Fase 2, skrip verifikasi spasial dapat dibangun menggunakan Pillow dan NumPy tanpa ketergantungan binary eksternal yang rumit.

### B. Rekomendasi Menu Administrator: **Manajemen Data Spasial**

Sesuai arahan arsitektur, modul pengelolaan data geospasial harus dipisahkan menjadi menu mandiri pada sidebar admin:

```
Route: /admin/spasial
Controller: App\Http\Controllers\Admin\SpatialDataManagementController
Sidebar Label: Manajemen Data Spasial
Icon: map / layers
```

#### Rencana Struktur Tab Internal (6 Seksi)
1. **Tab 1: Ringkasan Data Spasial (Overview)**: KPI cakupan raster, status georeferensi, kesehatan layer lingkungan, dan peta pratinjau cepat.
2. **Tab 2: Katalog Dataset Lingkungan**: Manajemen berkas GeoTIFF per parameter (SPL, Klorofil-a, TSS) dan tahun (2022–2026), termasuk fitur unggah berkas geospasial baru.
3. **Tab 3: Wilayah Studi & Vektor**: Pengelolaan batas wilayah perairan Pulau Sangiang, unggah berkas GeoJSON, dan definisi koordinat pembatas (*bounding box*).
4. **Tab 4: Audit & Validasi Spasial**: Pemeriksaan otomatis validitas GeoTIFF (CRS, resolusi piksel, *tiepoint*, deteksi anomali proyeksi seperti inkonsistensi EPSG 3857 vs 32648).
5. **Tab 5: Konfigurasi Layer WebGIS**: Pengaturan palet warna (*symbology*), kelas legenda, rentang nilai minimum-maksimum, dan opasitas default.
6. **Tab 6: Versi & Kontrol Publikasi**: Penetapan versi layer spasial resmi yang akan ditampilkan secara publik pada halaman `/peta`.

---

## 11. USULAN SKEMA SPATIAL DATA CATALOG (DATABASE DESIGN)

Untuk mempersiapkan Fase 2, berikut rancangan skema tabel data spasial yang disarankan (tanpa mengeksekusi migrasi saat ini):

```sql
-- 1. Tabel Utama: spatial_datasets
CREATE TABLE spatial_datasets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    dataset_name VARCHAR(255) NOT NULL,
    parameter VARCHAR(50) NOT NULL, -- spl, chlorophyll_a, tss, composite_pressure
    observation_year SMALLINT UNSIGNED NOT NULL, -- 2022-2026
    temporal_coverage VARCHAR(50) DEFAULT 'annual', -- annual, seasonal, monthly
    file_path VARCHAR(500) NOT NULL, -- storage path
    original_filename VARCHAR(255) NOT NULL,
    file_size_bytes BIGINT UNSIGNED NOT NULL,
    sha256_checksum CHAR(64) NOT NULL,
    crs_name VARCHAR(100) NOT NULL, -- WGS 1984 UTM Zone 48N, etc.
    epsg_code INT UNSIGNED NULL, -- 32648, 3857, 4326
    raster_width INT UNSIGNED NOT NULL, -- 1280
    raster_height INT UNSIGNED NOT NULL, -- 1024
    num_bands TINYINT UNSIGNED NOT NULL, -- 3 (RGB) or 4 (RGBA)
    data_type VARCHAR(50) NOT NULL, -- uint8_rgb, float32
    pixel_scale_x DOUBLE NOT NULL,
    pixel_scale_y DOUBLE NOT NULL,
    tiepoint_x DOUBLE NOT NULL,
    tiepoint_y DOUBLE NOT NULL,
    bbox_west DOUBLE NOT NULL,
    bbox_east DOUBLE NOT NULL,
    bbox_south DOUBLE NOT NULL,
    bbox_north DOUBLE NOT NULL,
    parameter_unit VARCHAR(50) NULL, -- °C, mg/m³, mg/L
    min_value DOUBLE NULL,
    max_value DOUBLE NULL,
    mean_value DOUBLE NULL,
    is_georeferenced BOOLEAN DEFAULT TRUE,
    validation_status VARCHAR(50) DEFAULT 'unverified', -- verified, needs_reprojection, invalid
    publication_status VARCHAR(50) DEFAULT 'draft', -- draft, review, published, archived
    uploaded_by BIGINT UNSIGNED NOT NULL,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_spatial_datasets_uploader FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE RESTRICT
);

-- 2. Tabel Konfigurasi Layer WebGIS: spatial_layer_configurations
CREATE TABLE spatial_layer_configurations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    spatial_dataset_id BIGINT UNSIGNED NOT NULL,
    layer_name VARCHAR(255) NOT NULL,
    display_title VARCHAR(255) NOT NULL,
    color_palette_json JSON NULL,
    legend_labels_json JSON NULL,
    default_opacity DECIMAL(3, 2) DEFAULT 0.80,
    is_active_layer BOOLEAN DEFAULT FALSE,
    display_order INT UNSIGNED DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_layer_dataset FOREIGN KEY (spatial_dataset_id) REFERENCES spatial_datasets(id) ON DELETE CASCADE
);
```

---

## 12. MATRIKS PENILAIAN AKHIR KESIAPAN (READINESS SCORECARD)

| Dimensi Audit | Status Kesiapan | Rincian Temuan & Pertimbangan Teknis |
|---|:---:|---|
| **Data SPL (2022–2026)** | **READY WITH LIMITATIONS** | 5 berkas GeoTIFF tersedia dan tergeoreferensi, namun bertipe RGB 8-bit (bukan float32 numerik). |
| **Data Klorofil-a (2022–2026)** | **READY WITH LIMITATIONS** | 5 berkas GeoTIFF tersedia dan tergeoreferensi, namun bertipe RGB 8-bit (bukan float32 numerik). |
| **Data TSS (2022–2026)** | **READY WITH LIMITATIONS** | 5 berkas GeoTIFF tersedia dan tergeoreferensi, namun bertipe RGB 8-bit (bukan float32 numerik). |
| **Kelengkapan Historis** | **READY** | 2022–2025 lengkap tahunan, 2026 parsial (s/d Oktober) terakomodasi di seluruh parameter. |
| **Prediksi Spasial 2027** | **BLOCKED (NOT AVAILABLE)** | Tidak ada data raster lingkungan 2027. Hanya ada prediksi skalar CPUE perikanan dari Smart Catch. |
| **Batas Wilayah Studi (Vektor)** | **NEEDS PREPARATION** | Belum ada shapefile/GeoJSON batas Pulau Sangiang di repositori; perlu disepakati sebelum Fase 3. |
| **Kompatibilitas Spasial** | **READY WITH LIMITATIONS** | Resolusi dan cakupan intra-tahun identik; tahun 2025 memerlukan reproyeksi dari EPSG 3857 ke 32648/4326. |
| **Layout Visual (JPEG A3)** | **READY (VISUAL ONLY)** | 15 lembar layout A3 300 DPI tersedia sebagai acuan visual, legenda, dan penjelas konteks. |
| **Pustaka Pemetaan Frontend** | **READY (REQUIRES LEAFLET)** | Antarmuka `/peta` masih berupa mockup CSS; Leaflet.js siap diintegrasikan pada Fase 3. |
| **Pustaka Geospasial Backend** | **READY (VIA PILLOW/NUMPY)** | Pillow dan NumPy tersedia untuk parsing tag GeoTIFF dan perhitungan koordinat pembatas. |
| **Arsitektur Menu Admin** | **READY** | Rekomendasi mandiri `/admin/spasial` terdefinisi jelas tanpa mengganggu modul yang sudah ada. |
| **Metodologi Kerentanan** | **READY WITH LIMITATIONS** | Harus didefinisikan sebagai "Indeks Indikasi Tekanan Lingkungan", bukan MHW atau kepunahan spesies. |

---

## 13. ROADMAP PENGEMBANGAN LIMA FASE (FIVE-PHASE ROADMAP)

```mermaid
flowchart LR
    P1["FASE 1 (Selesai)<br/>Audit Inventarisasi & Kesiapan Spasial"] --> P2["FASE 2 (Berikutnya)<br/>Manajemen Data Spasial Admin (/admin/spasial)"]
    P2 --> P3["FASE 3<br/>WebGIS Interaktif Peta Integratif (/peta)"]
    P3 --> P4["FASE 4<br/>Integrasi Tekanan Lingkungan & Analisis Multi-Kriteria"]
    P4 --> P5["FASE 5<br/>Dukungan Keputusan, Konteks Smart Catch & Uji Terima"]
```

### Rincian Fase
1. **FASE 1 — Spatial Data Inventory & Readiness Audit (FASE INI — SELESAI)**:
   - Inventarisasi berkas lengkap, audit tag GeoTIFF, matriks cakupan, audit kompatibilitas, dan penetapan status 2027.
2. **FASE 2 — Admin Spatial Data Management (`/admin/spasial`)**:
   - Pembuatan menu admin baru *Manajemen Data Spasial*, migrasi database skema data spasial, antarmuka manajemen GeoTIFF, audit otomatis CRS dan bounding box, serta kontrol publikasi layer.
3. **FASE 3 — Interactive GIS Mapping (`/peta`)**:
   - Integrasi Leaflet.js pada halaman publik `/peta`, visualisasi layer GeoTIFF menggunakan `L.imageOverlay` dengan koordinat pembatas terverifikasi, kontrol opasitas, pemilihan tahun 2022–2026, dan legenda dinamis.
4. **FASE 4 — Environmental Integration & Pressure Indication Analysis**:
   - Standardisasi parameter lingkungan, analisis deviasi relatif SPL, klasifikasi 4-tingkat indikasi tekanan lingkungan (Rendah, Sedang, Tinggi, Sangat Tinggi), dan formulasi penjelasan ilmiah pendukung.
5. **FASE 5 — Spatial Decision Support Integration & Final Module Acceptance**:
   - Integrasi panel konteks perikanan Selar Kuning (Smart Catch Forecast), rekomendasi berbasis bukti, pengujian end-to-end, dan penutupan teknis akhir modul geospasial.

---

## 14. REKOMENDASI TINDAK LANJUT

Proyek MARISEL dinyatakan **SIAP** untuk melangkah ke **FASE 2: Admin Spatial Data Management (`/admin/spasial`)**.

Seluruh temuan faktual pada audit ini telah diverifikasi langsung dari berkas asli di lingkungan kerja tanpa asumsi spekulatif.

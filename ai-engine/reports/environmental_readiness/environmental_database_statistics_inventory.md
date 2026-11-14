# Environmental Database Statistics Inventory Report
# MARISEL Smart Catch Forecast — Task 3.1

**Report Generated:** 2026-11-07  
**Task:** Task 3.1 — Environmental Database Statistics Audit, Data Provenance & Integration Readiness  
**Prepared by:** Senior Marine Data Analyst, Database Auditor & Remote Sensing Data Engineer  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. EXECUTIVE OVERVIEW

This report provides a comprehensive, read-only audit of the environmental database tables, columns, Laravel Eloquent models, migrations, seeders, and currently stored numerical statistics in the MARISEL application.

### Key Finding

Only **MEAN** statistics are currently stored in the database and utilized by the user-facing Hotspell & Lingkungan module. 
- Total integrated mean records: **15 records** (3 parameters × 5 annual periods).
- All 15 records have status: `INTEGRATED_IN_HOTSPELL_DATABASE`.
- Provenance classification: `PROVISIONAL_UNVERIFIED` (seeded reference values; underlying spatial extraction scripts are not present in the repository).

---

## 2. DATABASE SCHEMA & ARCHITECTURAL AUDIT

The MARISEL application implements a 3-table normalized relational schema for environmental data management:

```mermaid
erDiagram
    users ||--o{ environmental_datasets : "uploaded_by / updated_by"
    users ||--o{ environmental_annual_statistics : "verified_by"
    environmental_datasets ||--o{ environmental_annual_statistics : "source_dataset_id"
    environmental_datasets ||--o{ environmental_dataset_activity_logs : "dataset_id"
    users ||--o{ environmental_dataset_activity_logs : "user_id"

    environmental_datasets {
        bigint id PK
        string title
        string parameter "spl, tss, chlorophyll_a"
        unsigned_smallint year "2022-2026"
        string period_type "annual"
        string study_area
        text description
        string source
        text processing_method
        string unit
        text legend_description
        text image_path
        string original_filename
        string status "draft, published"
        bigint uploaded_by FK
        bigint updated_by FK
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    environmental_annual_statistics {
        bigint id PK
        string parameter "spl, tss, chlorophyll_a"
        unsigned_smallint year "2022-2026"
        string statistic_type "mean, min, max, std_dev"
        decimal value "precision 18, scale 6"
        string unit
        bigint source_dataset_id FK
        text notes
        bigint verified_by FK
        timestamp verified_at
        timestamp created_at
        timestamp updated_at
    }

    environmental_dataset_activity_logs {
        bigint id PK
        bigint dataset_id FK
        bigint user_id FK
        string action
        text description
        json old_values
        json new_values
        timestamp created_at
        timestamp updated_at
    }
```

### 2.1 Table Inspection: `environmental_datasets`
- **Migration:** `2026_11_06_000001_create_environmental_datasets_table.php` (modified by `2026_11_06_000004_modify_image_path_in_environmental_datasets_table.php`).
- **Model:** `App\Models\EnvironmentalDataset`.
- **Purpose:** Stores metadata and storage paths for the 15 ArcGIS cartographic layout images.
- **Constraints:** Foreign key `uploaded_by` has `onDelete('restrict')` to prevent cascade deletion; soft delete enabled (`deleted_at`). Indexes on `['parameter', 'year']`, `status`, and `['parameter', 'status']`.

### 2.2 Table Inspection: `environmental_annual_statistics`
- **Migration:** `2026_11_06_000002_create_environmental_annual_statistics_table.php`.
- **Model:** `App\Models\EnvironmentalAnnualStatistic`.
- **Purpose:** Stores numerical summary statistics for environmental parameters.
- **Column Analysis:**
  - `parameter`: `string(50)` ('spl', 'tss', 'chlorophyll_a').
  - `year`: `unsignedSmallInteger` (2022–2026).
  - `statistic_type`: `string(50)` (default: `'mean'`).
  - `value`: `decimal(18, 6)`.
  - `unit`: `string(50)`.
  - `source_dataset_id`: `foreignId` nullable, constrained to `environmental_datasets` with `nullOnDelete()`.
  - `notes`: `text` nullable.
  - `verified_by`: `foreignId` nullable, constrained to `users` with `nullOnDelete()`.
  - `verified_at`: `timestamp` nullable.
- **Critical Schema Constraint:**  
  `$table->unique(['parameter', 'year', 'statistic_type'], 'env_stats_param_year_type_unique');`  
  *Finding:* The database schema was architecturally designed to support multiple statistics (`mean`, `min`, `max`, `std_dev`) per parameter and year via composite unique key, but currently **only 'mean' rows are seeded and populated**.

---

## 3. INVENTORY OF CURRENTLY INTEGRATED MEAN RECORDS

The following 15 records represent the complete inventory of numerical environmental data currently present in the MARISEL database:

| # | Parameter | DB Key | Year | Statistic Type | Stored Value | Unit | Coverage Scope | Verified Status | Provenance Classification |
|---|---|---|---|---|---|---|---|---|---|
| 1 | Sea Surface Temperature | `spl` | 2022 | `mean` | **28.600000** | °C | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 2 | Sea Surface Temperature | `spl` | 2023 | `mean` | **28.950000** | °C | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 3 | Sea Surface Temperature | `spl` | 2024 | `mean` | **29.200000** | °C | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 4 | Sea Surface Temperature | `spl` | 2025 | `mean` | **29.780000** | °C | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 5 | Sea Surface Temperature | `spl` | 2026 | `mean` | **29.450000** | °C | Partial (Jan–Oct) | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 6 | Chlorophyll-a Concentration | `chlorophyll_a` | 2022 | `mean` | **0.650000** | mg/m³ | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 7 | Chlorophyll-a Concentration | `chlorophyll_a` | 2023 | `mean` | **0.780000** | mg/m³ | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 8 | Chlorophyll-a Concentration | `chlorophyll_a` | 2024 | `mean` | **1.050000** | mg/m³ | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 9 | Chlorophyll-a Concentration | `chlorophyll_a` | 2025 | `mean` | **1.320000** | mg/m³ | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 10 | Chlorophyll-a Concentration | `chlorophyll_a` | 2026 | `mean` | **1.150000** | mg/m³ | Partial (Jan–Oct) | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 11 | Total Suspended Solids | `tss` | 2022 | `mean` | **10.400000** | mg/L | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 12 | Total Suspended Solids | `tss` | 2023 | `mean` | **12.800000** | mg/L | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 13 | Total Suspended Solids | `tss` | 2024 | `mean` | **22.100000** | mg/L | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 14 | Total Suspended Solids | `tss` | 2025 | `mean` | **25.600000** | mg/L | Full Calendar Year | Verified by Admin | `PROVISIONAL_UNVERIFIED` |
| 15 | Total Suspended Solids | `tss` | 2026 | `mean` | **23.400000** | mg/L | Partial (Jan–Oct) | Verified by Admin | `PROVISIONAL_UNVERIFIED` |

---

## 4. METADATA TRACEABILITY IN DATABASE SEEDER

All 15 values originate directly from hardcoded definitions in `database/seeders/EnvironmentalDatasetSeeder.php`:

### 4.1 Recorded Notes for Mean Values
- **SPL:**
  - 2022: *"Rata-rata tahunan baseline acuan SPL."*
  - 2023: *"Observasi harian in-situ dan citra satelit."*
  - 2024: *"Observasi rata-rata tahunan perairan Sangiang."*
  - 2025: *"Fase anomali suhu hangat teramati."*
  - 2026: *"Observasi spasial parsial s/d Oktober 2026."*
- **Chlorophyll-a:**
  - 2022: *"Baseline acuan konsentrasi klorofil-a."*
  - 2023: *"Konsentrasi klorofil-a rata-rata tahunan."*
  - 2024: *"Peningkatan produktivitas primer teramati."*
  - 2025: *"Puncak sebaran fitoplankton musiman."*
  - 2026: *"Observasi parsial s/d Oktober 2026."*
- **TSS:**
  - 2022: *"Baseline acuan padatan tersuspensi."*
  - 2023: *"Distribusi material padatan tersuspensi rata-rata."*
  - 2024: *"Dinamika arus dan sedimentasi perairan."*
  - 2025: *"Akumulasi material tersuspensi tertinggi."*
  - 2026: *"Observasi parsial s/d Oktober 2026."*

### 4.2 Satellite Source Declarations (from `environmental_datasets`)
- **SPL:** Copernicus Marine Service & NOAA AVHRR; Method: *Pemodelan Spasial ArcGIS Raster & Validasi In-situ*.
- **Chlorophyll-a:** Sentinel-3 OLCI & Citra Satelit Oseanografi; Method: *Ekstraksi Algoritma Spektral OC4 & Pemodelan ArcGIS*.
- **TSS:** Citra Satelit Landsat-8/9 OLI & Sentinel-2 MSI; Method: *Pemodelan Reflektansi Spektral Spasial ArcGIS*.

---

## 5. APPLICATION-LEVEL CONSUMPTION AUDIT

The following Laravel backend services consume the integrated mean statistics:

1. **`App\Services\EnvironmentalAnnualStatisticsService::getChartData()`**
   - Filters strictly: `where('statistic_type', 'mean')`.
   - Feeds the Line and Bar chart visualizations on the user Hotspell page (`/hotspell`).
2. **`App\Services\EnvironmentalDatasetSummaryService::getSummaryCards()`**
   - Filters strictly: `where('statistic_type', 'mean')`.
   - Computes year-over-year percentage shifts (e.g. 2022→2023, 2023→2024, etc.).
3. **`App\Models\EnvironmentalAnnualStatistic::scopeOfficial()`**
   - Explicitly defines: `return $query->where('statistic_type', 'mean');`.

---

## 6. AUDIT CONCLUSION

- The database actively contains **15 Mean statistics**.
- There are **ZERO Minimum**, **ZERO Maximum**, and **ZERO Standard Deviation** records in the database.
- Although the schema supports additional statistics, none have been inserted or integrated yet.
- The values are currently marked as `PROVISIONAL_UNVERIFIED` because no automated reproducible Python or GIS script in the repository demonstrates their mathematical calculation from raw pixels.

---
*Report end. See `environmental_additional_statistics_inventory.md` for supplementary statistics inspection.*

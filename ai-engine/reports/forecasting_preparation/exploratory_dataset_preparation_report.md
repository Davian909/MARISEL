# Exploratory Dataset Preparation Report
# MARISEL Smart Catch Forecast — Task 4

**Report Generated:** 2026-11-07  
**Task:** Task 4 — Forecasting Data Preparation & Feasibility Assessment  
**Prepared by:** Senior Data Scientist & ML Data Engineer  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. PURPOSE & ARCHITECTURAL APPROACH

In production data science pipelines, combining disparate data streams into a single unvalidated monolithic table creates technical debt and hidden data leakage. To ensure clean separation of concerns, Task 4 has constructed **three distinct candidate datasets** under `ai-engine/data/processed/`.

This report provides the full technical specification for each dataset and explains why each is or is not suitable for model training.

```mermaid
flowchart TD
    subgraph Sources["Raw Data Sources"]
        Excel["semua tahun.xlsx (KKP Raw Workbook)"]
        MariaDB["environmental_annual_statistics (Database Table)"]
    end

    subgraph Datasets["Processed Candidate Datasets"]
        DS1["Dataset 1: fisheries_historical_dataset.csv<br/>[STATUS: BASELINE_MODEL_ELIGIBLE]"]
        DS2["Dataset 2: environmental_annual_mean_dataset.csv<br/>[STATUS: CONTEXTUAL_PROVISIONAL]"]
        DS3["Dataset 3: exploratory_fisheries_environmental_dataset.csv<br/>[STATUS: EXPLORATORY_ONLY_NOT_TRAINING_READY]"]
    end

    Excel --> DS1
    MariaDB --> DS2
    DS1 & DS2 --> DS3
```

---

## 2. DATASET 1: FISHERIES HISTORICAL DATASET

- **File Path:** `ai-engine/data/processed/fisheries_historical_dataset.csv`
- **Total Records:** 5 annual rows (2022–2026).
- **Primary Key:** `year`.
- **Purpose:** Historical CPUE baseline modeling, auditing, and trend evaluation.

### 2.1 Schema Definition
| Column Name | Data Type | Nullable | Example | Description |
|---|---|---|---|---|
| `year` | Integer | No | 2024 | Calendar observation year. |
| `catch_kg` | Integer | No | 3701 | Audited total yellowstripe scad catch in kilograms. |
| `fishing_trips` | Integer | No | 4378 | Total reported fishing trips (effort). |
| `reported_cpue` | Float | No | 0.85 | Original CPUE value reported in KKP workbook. |
| `recalculated_cpue` | Float | No | 0.85 | Mathematically verified catch/effort ratio (2 decimals). |
| `temporal_status` | String | No | `COMPLETE_YEAR` | `COMPLETE_YEAR` or `PARTIAL_YEAR_THROUGH_OCTOBER`. |
| `geographic_coverage` | String | No | `REGIONAL_KABUPATEN_SERANG_BANTEN` | Regional administrative scope. |
| `source` | String | No | `KKP_STATISTIK_PERIKANAN` | Primary data authority. |
| `verification_status` | String | No | `AUDITED_AND_NORMALIZED` | Processing pipeline verification tier. |

### 2.2 Training Suitability Assessment
- **Suitability:** **`BASELINE_MODEL_ELIGIBLE`** (Restricted to univariate Naive Persistence).
- **Justification:** Can support the simple historical baseline ($y_{t+1} = y_t$). However, because only 3 comparable complete transitions exist (2022→2023, 2023→2024, 2024→2025), it cannot support autoregressive or multi-step time series models.

---

## 3. DATASET 2: ENVIRONMENTAL ANNUAL MEAN DATASET

- **File Path:** `ai-engine/data/processed/environmental_annual_mean_dataset.csv`
- **Total Records:** 15 records (3 parameters × 5 years).
- **Primary Key:** `(year, parameter)`.
- **Purpose:** Descriptive environmental trends and web summary cards.

### 3.1 Schema Definition
| Column Name | Data Type | Nullable | Example | Description |
|---|---|---|---|---|
| `year` | Integer | No | 2025 | Observation year (2022–2026). |
| `parameter` | String | No | `spl` | Parameter key: `spl`, `chlorophyll_a`, `tss`. |
| `mean_value` | Float | No | 29.78 | Verified annual mean value from database. |
| `measurement_unit` | String | No | `°C` | Scientific unit (°C, mg/m³, mg/L). |
| `temporal_coverage` | String | No | `COMPLETE_YEAR` | `COMPLETE_YEAR` or `PARTIAL_YEAR_THROUGH_OCTOBER`. |
| `geographic_coverage` | String | No | `PERAIRAN_PULAU_SANGIANG_BANTEN` | Intended marine study area. |
| `source` | String | No | `Copernicus & NOAA AVHRR` | Satellite sensor platform. |
| `provenance_status` | String | No | `PROVISIONAL_UNVERIFIED` | Provenance classification tier. |
| `verification_status` | String | No | `VERIFIED_IN_MARISEL_DATABASE` | Database inspection status. |

### 3.2 Training Suitability Assessment
- **Suitability:** **`NOT_TRAINING_READY`** (Descriptive Context Only).
- **Justification:** Without the underlying raster extraction code, raw gridded data, or monthly breakdowns, these 15 values cannot serve as validated independent variables in an automated ML pipeline.

---

## 4. DATASET 3: EXPLORATORY MATCHED DATASET

- **File Path:** `ai-engine/data/processed/exploratory_fisheries_environmental_dataset.csv`
- **Total Records:** 5 annual rows (2022–2026).
- **Primary Key:** `year`.
- **Purpose:** Qualitative research juxtaposition, ecosystem reporting, and thesis documentation.

### 4.1 Complete Data View
```csv
year,catch_kg,fishing_trips,recalculated_cpue,mean_sst,mean_chlorophyll_a,mean_tss,fisheries_temporal_status,environmental_temporal_status,geographic_compatibility,temporal_compatibility,provenance_status,overall_modeling_eligibility
2022,356941,8812,40.51,28.6,0.65,10.4,COMPLETE_YEAR,COMPLETE_YEAR,CONDITIONALLY_COMPATIBLE_REGIONAL_VS_LOCAL,DIRECTLY_COMPATIBLE,PROVISIONAL_UNVERIFIED,EXPLORATORY_ONLY_NOT_TRAINING_READY
2023,13456,5711,2.36,28.95,0.78,12.8,COMPLETE_YEAR,COMPLETE_YEAR,CONDITIONALLY_COMPATIBLE_REGIONAL_VS_LOCAL,DIRECTLY_COMPATIBLE,PROVISIONAL_UNVERIFIED,EXPLORATORY_ONLY_NOT_TRAINING_READY
2024,3701,4378,0.85,29.2,1.05,22.1,COMPLETE_YEAR,COMPLETE_YEAR,CONDITIONALLY_COMPATIBLE_REGIONAL_VS_LOCAL,DIRECTLY_COMPATIBLE,PROVISIONAL_UNVERIFIED,EXPLORATORY_ONLY_NOT_TRAINING_READY
2025,3342,2403,1.39,29.78,1.32,25.6,COMPLETE_YEAR,COMPLETE_YEAR,CONDITIONALLY_COMPATIBLE_REGIONAL_VS_LOCAL,DIRECTLY_COMPATIBLE,PROVISIONAL_UNVERIFIED,EXPLORATORY_ONLY_NOT_TRAINING_READY
2026,23583,6787,3.47,29.45,1.15,23.4,PARTIAL_YEAR_THROUGH_OCTOBER,PARTIAL_YEAR_THROUGH_OCTOBER,CONDITIONALLY_COMPATIBLE_REGIONAL_VS_LOCAL,CONDITIONALLY_COMPATIBLE_PARTIAL_PERIOD,PROVISIONAL_UNVERIFIED,EXPLORATORY_ONLY_NOT_TRAINING_READY
```

### 4.2 Why Dataset 3 is NOT Training-Ready
1. **Curse of Dimensionality:** Fitting 3 environmental covariates on 4 complete training points leaves zero degrees of freedom. Any machine learning model (e.g. Scikit-learn `RandomForestRegressor` or `LinearRegression`) will achieve an illusory $R^2 = 1.0$ by fitting noise.
2. **Spatial Scale Disconnect:** The CPUE reflects regional Banten waters; the environmental means reflect the immediate vicinity of Pulau Sangiang.
3. **No Forward Environmental Predictors:** Observed environmental data for future years ($t+1$) does not exist at forecast time.
4. **Conclusion:** Dataset 3 is strictly marked:  
   **`overall_modeling_eligibility = EXPLORATORY_ONLY_NOT_TRAINING_READY`**.

---

## 5. NON-INTERPOLATION & DATA INTEGRITY GUARANTEE

- **Zero Artificial Imputation:** No missing values were filled using splines, linear interpolation, or synthetic sampling.
- **2026 Isolation:** The 2026 row maintains explicit flags (`PARTIAL_YEAR_THROUGH_OCTOBER` and `CONDITIONALLY_COMPATIBLE_PARTIAL_PERIOD`) ensuring automated pipelines will never aggregate it into full-year statistical metrics.

---
*Report end. See `forecasting_data_requirements.md` for data acquisition specifications.*

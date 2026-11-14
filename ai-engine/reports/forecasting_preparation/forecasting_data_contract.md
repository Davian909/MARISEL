# Forecasting Data Contract Specification
# MARISEL Smart Catch Forecast — Task 4 & 4.1

**Report Generated:** 2026-11-07  
**Task:** Task 4.1 — Final Forecasting Methodology and Feasibility Correction  
**Prepared by:** Senior API Architect, Data Contract Engineer & AI Systems Lead  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. PURPOSE & ARCHITECTURAL ROLE

A data contract establishes an unambiguous, machine-readable boundary between the **Python AI Engine** and the **Laravel 13 Web Application**. It guarantees that data types, status enums, validation metrics, and nullability rules are strictly enforced before any future API endpoints (e.g. FastAPI in Task 5) are built.

This document defines the formal JSON Schema specification for the Smart Catch Forecast engine, incorporating the **Task 4.1 methodological corrections**.

---

## 2. STANDARDIZED SYSTEM STATUS ENUMERATIONS

To prevent deceptive presentation of unvalidated algorithms, every forecast response must include explicit status enums drawn from the following taxonomy:

| Status Code | Description | Permitted Action |
|---|---|---|
| `DATA_READY_FOR_EXPLORATION` | Clean historical data available for visual/qualitative analysis. | Display historical graphs & summary cards. |
| `PROVISIONAL_DATA` | Data present but unverified provenance (e.g. seeded means). | Render with explicit warning disclaimer. |
| `EXPLORATORY_BASELINE_REFERENCE` | Historical persistence reference (e.g. 2025 CPUE = 1.39 kg/trip). | Display strictly as an exploratory historical reference, NOT a validated forecast. |
| `BLOCKED_INCOMPLETE_FORECAST_ORIGIN` | Prior period is partial/incomplete (e.g. 10-month 2026), preventing full-year projection origin. | **Block operational forecast; return null predicted_value.** |
| `BLOCKED_INSUFFICIENT_TEMPORAL_DATA` | Insufficient sample size or missing quarterly records. | **Block model execution; return null predicted_value.** |
| `BLOCKED_GEOGRAPHIC_MISMATCH` | Spatial boundaries incompatible for direct extrapolation. | Block local claims; restrict to regional scope. |
| `BLOCKED_UNVERIFIED_PROVENANCE` | Input features lack verified mathematical derivation. | Block automated feature ingestion. |
| `READY_FOR_MODEL_EXPERIMENT` | Data meets minimum criteria for lab prototyping. | Research benchmarking only; do not publish. |
| `READY_FOR_VALIDATED_FORECAST` | Multi-year empirical validation passed out-of-sample tests. | Authorized for public dashboard publishing. |

---

## 3. MACHINE-READABLE FORECAST OUTPUT SCHEMA

```json
{
  "$schema": "http://json-schema.org/draft-07/schema#",
  "title": "MariselSmartCatchForecastResponse",
  "type": "object",
  "required": [
    "forecast_run_id",
    "target_variable",
    "target_species",
    "study_area",
    "geographic_coverage",
    "forecast_year",
    "forecast_frequency",
    "forecast_period",
    "predicted_value",
    "prediction_unit",
    "model_name",
    "model_version",
    "training_data_start",
    "training_data_end",
    "validation_metrics",
    "validation_status",
    "data_provenance_status",
    "forecast_generation_date",
    "publication_status"
  ],
  "properties": {
    "forecast_run_id": {
      "type": "string",
      "format": "uuid",
      "description": "Unique execution identifier."
    },
    "target_variable": {
      "type": "string",
      "enum": ["CPUE"],
      "description": "Target metric symbol (Regional Nominal Catch Per Unit Effort)."
    },
    "target_species": {
      "type": "string",
      "enum": ["Selaroides leptolepis"],
      "description": "Scientific species name."
    },
    "study_area": {
      "type": "string",
      "description": "Intended research focus area."
    },
    "geographic_coverage": {
      "type": "string",
      "enum": ["REGIONAL_KABUPATEN_SERANG_BANTEN", "LOCAL_PULAU_SANGIANG_WATERS"],
      "description": "Actual spatial scope of input training data."
    },
    "forecast_year": {
      "type": "integer",
      "minimum": 2022,
      "maximum": 2030,
      "description": "Target year of forecast."
    },
    "forecast_frequency": {
      "type": "string",
      "enum": ["annual", "quarterly"],
      "description": "Temporal frequency of forecast horizon."
    },
    "forecast_period": {
      "type": "string",
      "enum": ["FULL_YEAR", "Q1", "Q2", "Q3", "Q4"],
      "description": "Specific period. Q1=month 3, Q2=month 6, Q3=month 9, Q4=month 12."
    },
    "predicted_value": {
      "type": ["number", "null"],
      "description": "Forecasted numerical value in kg/trip. MUST BE NULL if operational forecast is BLOCKED."
    },
    "prediction_unit": {
      "type": "string",
      "enum": ["kg/trip"],
      "description": "Standard measurement unit."
    },
    "model_name": {
      "type": "string",
      "enum": [
        "NAIVE_PERSISTENCE_BASELINE",
        "SEASONAL_NAIVE_BENCHMARK",
        "SARIMAX_UNIVARIATE",
        "SARIMAX_MULTIVARIATE",
        "RANDOM_FOREST_REGRESSOR",
        "XGBOOST_REGRESSOR"
      ]
    },
    "model_version": {
      "type": "string",
      "description": "Semantic model version (e.g. 1.0.0-baseline)."
    },
    "training_data_start": {
      "type": "integer",
      "description": "Starting year of training series."
    },
    "training_data_end": {
      "type": "integer",
      "description": "Ending year of complete training series."
    },
    "validation_metrics": {
      "type": "object",
      "properties": {
        "standard_mape": { "type": ["number", "null"] },
        "mae": { "type": ["number", "null"] },
        "rmse": { "type": ["number", "null"] },
        "n_comparable_evaluations": { "type": "integer" }
      },
      "required": ["standard_mape", "mae", "rmse", "n_comparable_evaluations"]
    },
    "validation_status": {
      "type": "string",
      "enum": [
        "EXPLORATORY_BASELINE_REFERENCE",
        "BLOCKED_INCOMPLETE_FORECAST_ORIGIN",
        "BLOCKED_INSUFFICIENT_SAMPLE",
        "PROVISIONAL_UNVALIDATED",
        "VALIDATED_OUT_OF_SAMPLE"
      ]
    },
    "data_provenance_status": {
      "type": "string",
      "enum": [
        "AUDITED_AND_NORMALIZED",
        "PROVISIONAL_UNVERIFIED",
        "VERIFIED_RESEARCH_MEASUREMENT"
      ]
    },
    "forecast_generation_date": {
      "type": "string",
      "format": "date-time"
    },
    "publication_status": {
      "type": "string",
      "enum": ["DRAFT_INTERNAL", "EXPLORATORY_PREVIEW", "PUBLISHED_OFFICIAL"]
    }
  }
}
```

---

## 4. CONCRETE PAYLOAD EXAMPLES

### 4.1 Example A: Exploratory Persistence Reference (Annual)
When querying for historical persistence reference data:
```json
{
  "forecast_run_id": "9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d",
  "target_variable": "CPUE",
  "target_species": "Selaroides leptolepis",
  "study_area": "Perairan sekitar Pulau Sangiang, Banten",
  "geographic_coverage": "REGIONAL_KABUPATEN_SERANG_BANTEN",
  "forecast_year": 2027,
  "forecast_frequency": "annual",
  "forecast_period": "FULL_YEAR",
  "predicted_value": 1.39,
  "prediction_unit": "kg/trip",
  "model_name": "NAIVE_PERSISTENCE_BASELINE",
  "model_version": "1.0.0-exploratory",
  "training_data_start": 2022,
  "training_data_end": 2025,
  "validation_metrics": {
    "standard_mape": 611.01,
    "mae": 13.40,
    "rmse": 22.05,
    "n_comparable_evaluations": 3
  },
  "validation_status": "EXPLORATORY_BASELINE_REFERENCE",
  "data_provenance_status": "AUDITED_AND_NORMALIZED",
  "forecast_generation_date": "2026-11-07T23:00:00Z",
  "publication_status": "EXPLORATORY_PREVIEW"
}
```

### 4.2 Example B: Operational Annual 2027 Forecast (Blocked)
When requesting an operational prediction for calendar-year 2027:
```json
{
  "forecast_run_id": "c1f2e3d4-5678-90ab-cdef-1234567890ab",
  "target_variable": "CPUE",
  "target_species": "Selaroides leptolepis",
  "study_area": "Perairan sekitar Pulau Sangiang, Banten",
  "geographic_coverage": "REGIONAL_KABUPATEN_SERANG_BANTEN",
  "forecast_year": 2027,
  "forecast_frequency": "annual",
  "forecast_period": "FULL_YEAR",
  "predicted_value": null,
  "prediction_unit": "kg/trip",
  "model_name": "NAIVE_PERSISTENCE_BASELINE",
  "model_version": "1.0.0-blocked",
  "training_data_start": 2022,
  "training_data_end": 2025,
  "validation_metrics": {
    "standard_mape": null,
    "mae": null,
    "rmse": null,
    "n_comparable_evaluations": 0
  },
  "validation_status": "BLOCKED_INCOMPLETE_FORECAST_ORIGIN",
  "data_provenance_status": "AUDITED_AND_NORMALIZED",
  "forecast_generation_date": "2026-11-07T23:00:00Z",
  "publication_status": "DRAFT_INTERNAL"
}
```

### 4.3 Example C: Operational Quarterly Forecast (Blocked)
When requesting quarterly forecasts without empirical quarterly data:
```json
{
  "forecast_run_id": "a3b8c9d0-1234-5678-9abc-def012345678",
  "target_variable": "CPUE",
  "target_species": "Selaroides leptolepis",
  "study_area": "Perairan sekitar Pulau Sangiang, Banten",
  "geographic_coverage": "REGIONAL_KABUPATEN_SERANG_BANTEN",
  "forecast_year": 2027,
  "forecast_frequency": "quarterly",
  "forecast_period": "Q1",
  "predicted_value": null,
  "prediction_unit": "kg/trip",
  "model_name": "SEASONAL_NAIVE_BENCHMARK",
  "model_version": "1.0.0-blocked",
  "training_data_start": 2022,
  "training_data_end": 2025,
  "validation_metrics": {
    "standard_mape": null,
    "mae": null,
    "rmse": null,
    "n_comparable_evaluations": 0
  },
  "validation_status": "BLOCKED_INSUFFICIENT_SAMPLE",
  "data_provenance_status": "PROVISIONAL_UNVERIFIED",
  "forecast_generation_date": "2026-11-07T23:00:00Z",
  "publication_status": "DRAFT_INTERNAL"
}
```

---

## 5. ARCHITECTURAL BOUNDARY COMPLIANCE

- ✅ **No FastAPI routes or endpoints were coded in Task 4 or 4.1.**
- ✅ **No placeholder or synthetic numbers populate `predicted_value`** when operational forecast is blocked.
- ✅ Explicit separation between exploratory baseline references and validated operational forecasts is mathematically enforced.

---
*Report end. See `task4_executive_summary.md` for overall task synthesis.*

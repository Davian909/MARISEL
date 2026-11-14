# Task 5.6 - 01: Dataset Audit Framework

## 1. Overview
The Task 5.6 Dataset Quality Audit framework inspects uploaded CSV and XLSX datasets across 10 structured forensic stages:
- **Stage A — File Integrity**: File presence, size constraints (≤25MB), supported formats (.csv, .xlsx, .xls), SHA-256 calculation, and XML/ZIP structure validation.
- **Stage B — Schema / Column Mapping**: Validation of mandatory fields (`year`, `quarter`, `catch_kg`, `effort_trips`) and fuzzy matching for aliased columns.
- **Stage C — Data Types**: Detection of non-numeric representations, scientific notation, comma-decimals.
- **Stage D — Missing Values**: Explicit distinction between true missingness (`null`, empty string) and observed zero values.
- **Stage E — Duplicate Records**: Identification of colliding `(year, quarter)` periods.
- **Stage F — Chronological Completeness**: Identification of time-series discontinuities. Exemption for partial latest quarter.
- **Stage G — Numerical Validity**: Detection of negative catch/effort, year bounds [1990-current], quarter bounds [1-4].
- **Stage H — CPUE / Effort Consistency**: Detection of catch > 0 with effort = 0, CPUE cross-derivation discrepancies (>5%).
- **Stage I — Source / Provenance**: Check for origin metadata and single-year anomalies.
- **Stage J — Modeling Eligibility**: Enforcement of minimum viable observations (≥8 complete quarters).

## 2. Readiness Status Hierarchy
- **BLOCKED**: Fatal schema or parsing defects that halt execution.
- **NEEDS_REMEDIATION**: Data defects that can be resolved via the remediation workbench.
- **READY_WITH_WARNINGS**: Minor observations that allow modeling to proceed.
- **READY**: Clean data ready for automated processing.

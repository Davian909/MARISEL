# Task 5.6 - 03: Dynamic Pipeline Architecture

## 1. Pipeline Execution Flow
The dynamic pipeline executes the following stages sequentially:
`Upload -> File Audit -> Data Profiling -> Quality Validation -> Remediation -> Preprocessing -> EDA -> Model Refitting -> Chronological Backtesting -> Model Comparison -> Challenger Evaluation -> Forecasting -> Result Review -> Publication`

## 2. Dynamic Dataset Coupling
- No hardcoded paths to old datasets for new runs.
- Execution directory created per run code: `outputs/forecast_runs/{run_code}/`.
- Canonical intermediate: `canonical_quarterly_cpue.csv`.

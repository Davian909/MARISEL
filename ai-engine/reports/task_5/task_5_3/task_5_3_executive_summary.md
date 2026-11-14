# MARISEL SMART CATCH FORECAST
## TASK 5.3 — EXPLORATORY QUARTERLY CPUE FORECASTING FOR 2027
### EXECUTIVE SUMMARY & TECHNICAL FORECAST EXPERIMENT REPORT

**Document ID:** MARISEL-53-EXEC-SUMMARY  
**Date:** 2026-11-09  
**Role:** Senior Data Scientist, Fisheries Data Analyst, and Time-Series Forecasting Specialist  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Geographic Domain:** DKP Kabupaten Serang/Banten regional landing statistics (provisional nominal CPUE)  
**Authoritative Raw Source:** `ai-engine/data/raw/semua tahun (2).xlsx` (SHA-256: `4332f786...`)  
**Forecast Origin:** `2026-Q3` (Provisional CPUE = **`2.5611` kg/trip**)  
**Status:** ✅ **EXPLORATORY 2027 FORECASTS SUCCESSFULLY GENERATED — ALL EXPERIMENTS REPRODUCIBLE**

---

### 1. Executive Synthesis

Task 5.3 successfully executed an exploratory forecasting experiment projecting provisional quarterly CPUE for Yellowstripe scad across the four calendar quarters of **2027** (Q1, Q2, Q3, Q4 2027):

```mermaid
flowchart TD
    Origin["Forecast Origin: 2026-Q3<br/>19 Complete Quarters<br/>CPUE = 2.5611 kg/trip"] --> Bridge["Recursive Bridge: 2026-Q4 (h=1)<br/>Huber: 1.69 kg/trip<br/>Median: 1.20 kg/trip<br/>Naive: 2.56 kg/trip"]
    Bridge --> H2["2027-Q1 (h=2)<br/>Huber: 1.70 kg/trip<br/>Median: 1.20 kg/trip<br/>Naive: 2.56 kg/trip"]
    H2 --> H3["2027-Q2 (h=3)<br/>Huber: 1.70 kg/trip<br/>Median: 1.20 kg/trip<br/>Naive: 2.56 kg/trip"]
    H3 --> H4["2027-Q3 (h=4)<br/>Huber: 1.70 kg/trip<br/>Median: 1.20 kg/trip<br/>Naive: 2.56 kg/trip"]
    H4 --> H5["2027-Q4 (h=5)<br/>Huber: 1.70 kg/trip<br/>Median: 1.20 kg/trip<br/>Naive: 2.56 kg/trip"]
    H5 --> Ref["Reference Comparison vs 2025<br/>Seasonal Baseline Shifts Evaluated"]
    Ref --> Gate["Operational Gating<br/>OPERATIONAL_FORECAST_NOT_VALIDATED: True<br/>Production Deployment Strictly Blocked"]
```

#### Key Experimental Findings:
1. **Narrow Convergence Range:** Across all three candidate models and three sensitivity scenarios, 2027 forecasts converge within a narrow, plausible physical interval of **`1.20` to `2.56` kg/trip**.
2. **Model Projections (Scenario A Baseline):**
   - **`Huber_Robust_AR1`:** Projects **`1.7015` kg/trip** (Q1) and **`1.7014` kg/trip** (Q2–Q4). It functions as an adaptive robust location proxy due to near-zero autoregressive slope ($\phi \approx -0.007$).
   - **`Historical_Median`:** Projects a constant **`1.2034` kg/trip** across all four quarters (based on the sample median of 19 complete historical quarters).
   - **`Naive_Persistence`:** Projects a constant **`2.5611` kg/trip** across all four quarters (anchored to the latest observed complete quarter, 2026-Q3).
3. **Recursive Bridge Safeguard:** An intermediate $h=1$ full-quarter-equivalent projection for 2026-Q4 ($1.69$ kg/trip for Huber; $1.20$ for Median; $2.56$ for Naive) was used exclusively as a recursive bridge. The actual partial October-only CPUE ($1.11$ kg/trip) was **never substituted** into the recursive path.
4. **2025 Same-Quarter Reference Analysis:**
   - Q1 2027 shows an apparent $+80\%$ to $+284\%$ increase because 2025-Q1 was a low seasonal trough ($0.67$ kg/trip).
   - Q3 2027 shows an apparent $-86\%$ to $-93\%$ drop because 2025-Q3 was an extreme historical anomaly ($18.15$ kg/trip).
   - Q4 2027 shows high parity ($-1.7\%$ change under Naive Persistence) compared to 2025-Q4 ($2.60$ kg/trip).
5. **Scenario Sensitivity:**
   - Naive Persistence is **completely invariant** across scenarios (spread = $0.0000$ kg/trip).
   - Huber AR(1) exhibits **low sensitivity** across scenarios (maximum spread = $0.1924$ kg/trip).
   - Historical Median exhibits **moderate sensitivity** (spread = $0.6788$ kg/trip) when 2026-Q1 zero is omitted from the sample median in Scenario B2 ($1.2034 \to 1.8822$ kg/trip).
6. **Operational Boundary:** Operational 2027 forecasting remains strictly blocked (`OPERATIONAL_FORECAST_NOT_VALIDATED = True`).

---

### 2. Primary 2027 Quarterly Forecast Summary

| Forecast Quarter | Calendar Target | Huber Robust AR(1) (Scenario A) | Historical Median (Scenario A) | Naive Persistence (All Scenarios) | Reference CPUE (Same Quarter 2025) | Huber % Change vs 2025 | Median % Change vs 2025 | Persistence % Change vs 2025 |
|:---:|:---:|---:|---:|---:|---:|---:|---:|---:|
| **Q1 2027** | March 2027 | **1.7015 kg/trip** | **1.2034 kg/trip** | **2.5611 kg/trip** | 0.6672 kg/trip | **+155.02%** | +80.37% | +283.86% |
| **Q2 2027** | June 2027 | **1.7014 kg/trip** | **1.2034 kg/trip** | **2.5611 kg/trip** | 5.6176 kg/trip | **-69.71%** | -78.58% | -54.41% |
| **Q3 2027** | Sept 2027 | **1.7014 kg/trip** | **1.2034 kg/trip** | **2.5611 kg/trip** | 18.1461 kg/trip | **-90.62%** | -93.37% | -85.89% |
| **Q4 2027** | Dec 2027 | **1.7014 kg/trip** | **1.2034 kg/trip** | **2.5611 kg/trip** | 2.6044 kg/trip | **-34.67%** | -53.79% | **-1.66%** |

*(Note: Prediction intervals are withheld due to small historical error sample size: `PREDICTION_INTERVAL_NOT_RELIABLY_CALIBRATED`).*

---

### 3. Readiness Classifications

```json
{
  "TASK_5_3_EXPLORATORY_FORECASTS_GENERATED": true,
  "FORECAST_ORIGIN_VERIFIED": true,
  "RECURSIVE_BRIDGE_HANDLED_CORRECTLY": true,
  "SCENARIO_SENSITIVITY_COMPLETED": true,
  "MODEL_COMPARISON_COMPLETED": true,
  "PERCENTAGE_REFERENCE_VERIFIED": true,
  "PREDICTION_INTERVAL_NOT_RELIABLY_CALIBRATED": true,
  "FIVE_STEP_FORECAST_EVIDENCE_INSUFFICIENT": true,
  "ROBUST_SUPERIOR_MODEL_ESTABLISHED": false,
  "OPERATIONAL_FORECAST_NOT_VALIDATED": true
}
```

---

### 4. Generated Artifact Directory

All Task 5.3 data and reports are saved under:
- Processed Data: `ai-engine/data/processed/task_5_3/`
- Analytical Reports: `ai-engine/reports/task_5/task_5_3/`

| Output File | Path | Scope |
|---|---|---|
| **Executive Summary** | [`task_5_3_executive_summary.md`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/task_5/task_5_3/task_5_3_executive_summary.md) | High-level experimental synthesis |
| **Exploratory Forecasts** | [`exploratory_2027_forecasts.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/data/processed/task_5_3/exploratory_2027_forecasts.csv) | Primary 36-row table across 3 models, 4 quarters, 3 scenarios |
| **Recursive Bridge** | [`forecast_recursive_bridge_2026_q4.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/data/processed/task_5_3/forecast_recursive_bridge_2026_q4.csv) | Intermediate 2026-Q4 bridge projections |
| **Scenario Comparison** | [`forecast_scenario_comparison.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/data/processed/task_5_3/forecast_scenario_comparison.csv) | Side-by-side scenario projections and spreads |
| **Reference Comparison** | [`forecast_reference_comparison_2025.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/data/processed/task_5_3/forecast_reference_comparison_2025.csv) | Absolute and percentage changes vs. same quarter 2025 |
| **Model Parameters** | [`forecast_model_parameters.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/data/processed/task_5_3/forecast_model_parameters.csv) | Fitted intercepts, slopes, optimization convergence logs |
| **Observation Ledger** | [`forecast_training_observation_ledger.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/data/processed/task_5_3/forecast_training_observation_ledger.csv) | Exact observations and pairs included per scenario |
| **Sensitivity Analysis** | [`forecast_sensitivity_analysis.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/data/processed/task_5_3/forecast_sensitivity_analysis.csv) | Sensitivity delta and classifications |
| **Methodology Report** | [`forecast_methodology.md`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/task_5/task_5_3/forecast_methodology.md) | Recursive bridge mechanism and mathematical rules |
| **Parameter Fit Report** | [`model_parameter_and_fit_report.md`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/task_5/task_5_3/model_parameter_and_fit_report.md) | Forensic fit analysis of Huber AR(1) and Median |
| **Forecast Results Report** | [`exploratory_2027_forecast_results.md`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/task_5/task_5_3/exploratory_2027_forecast_results.md) | Complete quarterly results and user-facing design |
| **Sensitivity Report** | [`scenario_sensitivity_report.md`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/task_5/task_5_3/scenario_sensitivity_report.md) | Comparative scenario stability across models |
| **Limitations Report** | [`forecast_limitations_and_interpretation.md`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/task_5/task_5_3/forecast_limitations_and_interpretation.md) | Statistical boundaries and operational gating policy |
| **Readiness JSON** | [`task_5_3_readiness.json`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/reports/task_5/task_5_3/task_5_3_readiness.json) | Machine-readable status and flags |

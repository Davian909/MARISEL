# MARISEL AI Engine — Smart Catch Forecast

**Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Architecture:** Python 3.9+ Data Engineering & Statistical Modeling Engine  
**Task Status:** Tasks 2, 2.1, & 2.3 Completed (27/27 Unit Tests Passing)

---

## 1. Directory Structure

```text
ai-engine/
├── README.md                                         # Operational documentation & usage guide
├── data/
│   ├── raw/
│   │   └── semua tahun.xlsx                          # Original research Excel workbook (PRESERVED UNMODIFIED)
│   └── processed/
│       ├── annual_catch_effort_cpue_normalized.csv   # Normalized annual time series (2022-2026)
│       ├── annual_catch_effort_cpue_normalized.json  # Normalized JSON records
│       ├── top_three_fishing_gear_ranking_2022_2026.csv   # Cross-period Top 3 Gear Ranking (Decoupled)
│       └── top_three_fishing_gear_ranking_2022_2026.json  # JSON representation of gear ranking
├── src/
│   ├── preprocessing/
│   │   ├── excel_loader.py                           # OpenXML zipfile/xml parser (zero third-party deps)
│   │   ├── catch_normalization.py                    # Indonesian dot thousand-separator resolution
│   │   └── cpue_validation.py                        # CPUE parsing, recalculation, & export
│   ├── analysis/
│   │   ├── historical_analysis.py                    # YoY statistics & partial-year guarded visualizer
│   │   └── fishing_gear_analysis.py                  # Cross-period gear ranking analyzer & plotter
│   └── forecasting/
│       ├── naive_forecast.py                         # Guarded persistence forecaster (y_hat_(t+1) = y_t)
│       └── feasibility_check.py                      # Multi-method ML feasibility auditor
├── reports/
│   ├── dataset_audit/                                # Task 1 Audit Deliverables (6 reports)
│   ├── preprocessing/                                # Normalization Report
│   │   └── cpue_normalization_report.md
│   ├── historical_analysis/                          # Historical & Gear Reports + Visuals
│   │   ├── historical_analysis_report.md
│   │   ├── fishing_gear_analysis_report.md
│   │   └── figures/
│   │       ├── catch_trend.png                       # Annual catch production chart (2026 marked partial)
│   │       ├── effort_trend.png                      # Annual fishing effort chart (2026 marked partial)
│   │       ├── cpue_trend.png                        # CPUE trajectory (dashed/marker for 10-mo. 2026)
│   │       ├── combined_dashboard.png                # Synchronized 3-panel historical dashboard
│   │       └── fishing_gear_ranking.png              # Standalone Top 3 Fishing Gear Ranking chart
│   └── forecasting/                                  # Feasibility Status
│       ├── forecasting_feasibility_status.md
│       └── feasibility_status.json
└── tests/
    ├── test_excel_loader.py                          # Tests for raw XML loading
    ├── test_normalization.py                          # Tests for thousand-separator corrections
    ├── test_cpue_validation.py                       # Tests for CPUE parsing & deltas
    ├── test_fishing_gear_ranking.py                  # Tests for gear decoupling & 3-item ranking
    ├── test_historical_analysis.py                   # Tests for 2026 YoY exclusion & non-annualization
    ├── test_naive_forecast.py                        # Tests for guarded persistence, backtesting, & MAPE
    └── run_all_tests.py                              # Master test discovery & runner (27 tests)
```

---

## 2. Key Methodological Standards & Clarifications

1. **Standard MAPE Formulation (Task 2.3):**
   - Standard MAPE uses **actual observed values** as denominators:
     $$\text{MAPE} = \frac{1}{n} \sum_{i=1}^n \left| \frac{\text{actual}_i - \text{forecast}_i}{\text{actual}_i} \right| \times 100\%$$
   - Over the three comparable complete-year transitions ($N=3$: 2023, 2024, 2025):
     - **MAE:** $13.40 \text{ kg/trip}$
     - **RMSE:** $22.05 \text{ kg/trip}$
     - **Standard MAPE:** $\mathbf{611.01\%}$ (driven by the 2023 collapse where actual CPUE of 2.36 divides residual 38.15)
     - **Mean Absolute Forecast-Relative Deviation (Non-standard):** $73.90\%$ (using forecast denominators)
   - $N=3$ sample size is strictly documented as insufficient to claim predictive reliability. Error metrics must **never** be inverted into a model accuracy percentage.
2. **Top-Three Fishing Gear Ranking (Decoupled from Annual Series):**
   - The three gear types in Sheet1 represent the **Top 3 fishing gears by cumulative catch acquisition across the entire 5-year period (2022–2026)**:
     - Rank 1: **Pancing Bejoran** (Metric value: 1,312)
     - Rank 2: **Jaring Insang Hanyut** (Metric value: 1,192)
     - Rank 3: **Pancing Ulur** (Metric value: 672)
   - They are NOT annual dominant records. Metric units are cataloged as `UNKNOWN_OR_UNVERIFIED`.
3. **2026 Temporal Coverage:**
   - 2026 covers **January through October 2026 only (10 months)**.
   - Status: `PARTIAL_YEAR_THROUGH_OCTOBER`. Not annualized. Excluded from full-year YoY rate comparisons and full-year backtesting aggregates.
   - Recalculated CPUE of $3.47 \text{ kg/trip}$ is the cumulative 10-month ratio (preserving reported text $3.48$).
4. **Operational Forecasting Guard:**
   - Because 2026 is an incomplete 10-month period, generating a full-year operational forecast for 2027 is **STRICTLY BLOCKED** in `naive_forecast.py`.

---

## 3. Quickstart & Execution

### Run Unit Test Suite (27 Tests)
```bash
python ai-engine/tests/run_all_tests.py
```

### Run Full Preprocessing & Export
```python
from src.preprocessing.cpue_validation import CPUEValidationPipeline

pipeline = CPUEValidationPipeline()
records = pipeline.process_workbook("ai-engine/data/raw/semua tahun.xlsx")
pipeline.export_processed_datasets(records, "ai-engine/data/processed")
pipeline.generate_normalization_report(records, "ai-engine/reports/preprocessing/cpue_normalization_report.md")
```

### Run Analytics & Visualizations
```python
from src.analysis.historical_analysis import HistoricalFisheriesAnalyzer
from src.analysis.fishing_gear_analysis import FishingGearAnalyzer

# 1. Gear Ranking
ga = FishingGearAnalyzer("ai-engine/data/processed/top_three_fishing_gear_ranking_2022_2026.csv")
ga.generate_ranking_chart("ai-engine/reports/historical_analysis/figures")
ga.generate_report("ai-engine/reports/historical_analysis/fishing_gear_analysis_report.md")

# 2. Historical Charts & YoY Table
ha = HistoricalFisheriesAnalyzer("ai-engine/data/processed/annual_catch_effort_cpue_normalized.csv")
ha.generate_charts("ai-engine/reports/historical_analysis/figures")
ha.generate_report("ai-engine/reports/historical_analysis/historical_analysis_report.md")
```

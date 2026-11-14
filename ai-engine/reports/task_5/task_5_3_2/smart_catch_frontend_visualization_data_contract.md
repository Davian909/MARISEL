# MARISEL SMART CATCH FORECAST
## TASK 5.3.2 — SMART CATCH FRONTEND VISUALIZATION DATA CONTRACT
### APPROVED 4-CARD / 4-CHART / 2-ANALYSIS ARCHITECTURE & JSON PAYLOAD SPECIFICATION

**Document ID:** MARISEL-532-DATA-CONTRACT  
**Date:** 2026-11-09  
**Role:** Senior Data Scientist, Frontend Data Contract Architect, and System Integrator  
**Target Platform:** MARISEL Web Application — Smart Catch Forecast Module  
**Approved Layout Structure:** Section A (Filters) $\to$ Section B (4 Prediction Cards) $\to$ Section C (4 Charts in $2 \times 2$ Grid) $\to$ Section D (2 Analysis Cards)

---

### 1. Approved Frontend Architecture Overview

```mermaid
flowchart TD
    subgraph SecA["SECTION A: Global Forecast Filters"]
        Filters["Year: 2027 | Scenario: Scenario_A (Default) / Scenario_B / Scenario_B2"]
    end

    subgraph SecB["SECTION B: Four Main Prediction Cards (One Consistent Model)"]
        direction LR
        C1["Q1 2027 (Maret)<br/>1.09 kg/trip (+63.8%)"]
        C2["Q2 2027 (Juni)<br/>1.08 kg/trip (-80.7%)"]
        C3["Q3 2027 (Sept)<br/>1.08 kg/trip (-94.1%)"]
        C4["Q4 2027 (Des)<br/>1.07 kg/trip (-58.8%)"]
    end

    subgraph SecC["SECTION C: Four Charts in Two-Column, Two-Row Layout"]
        direction TB
        subgraph Row1["Row 1 (Upper Grid)"]
            direction LR
            G1["Graph 1: Perbandingan Prediksi Model<br/>(Line Chart: 4 Models across 2027)"]
            G2["Graph 2: Tren Historis dan Prediksi CPUE<br/>(Historical + Bridge + 2027 Forecast)"]
        end
        subgraph Row2["Row 2 (Lower Grid)"]
            direction LR
            G3["Graph 3: Sensitivitas Berdasarkan Skenario<br/>(Grouped Bar: Scenarios A, B, B2)"]
            G4["Graph 4: Evaluasi Performa Model<br/>(Grouped Bar: MAE & RMSE, N=11 Fair Cohort)"]
        end
    end

    subgraph SecD["SECTION D: Two Analysis Cards Arranged Below Charts"]
        direction LR
        A1["Card 1: Analisis Hasil Prediksi<br/>(Fokus Analisis Numerik)"]
        A2["Card 2: Interpretasi Hasil Prediksi<br/>(Batasan Ilmiah & Kualifikasi Regional)"]
    end

    SecA --> SecB
    SecB --> SecC
    SecC --> SecD
```

---

### 2. Concrete JSON Payloads & Schema Contract

All payloads have been generated from verified CSV outputs and saved in `ai-engine/data/processed/task_5_3_2/`:

#### 2.1 Section B — Four Prediction Cards (`smart_catch_2027_card_payload.json`)
- **Cardinality:** Exactly 4 cards for the active model (`Robust_Damped_Trend`).
- **Key Fields:**
  - `card_id`: e.g. `card_2027_q1`
  - `quarter`: `2027-Q1`
  - `month_label`: `Maret 2027`
  - `predicted_cpue`: `1.0926` kg/trip
  - `unit`: `kg/trip`
  - `selected_model`: `Robust_Damped_Trend`
  - `reference_period`: `2025-Q1` (CPUE = `0.6672` kg/trip)
  - `absolute_change`: `+0.4254` kg/trip
  - `percentage_change`: `+63.76%`
  - `forecast_status`: `EKSPLORATORI_AWAL`

#### 2.2 Section C, Graph 1 — Model Comparison (`model_comparison_chart_payload.json`)
- **Chart Type:** Multi-series line chart.
- **X-Axis:** `["2027-Q1", "2027-Q2", "2027-Q3", "2027-Q4"]`.
- **Y-Axis:** CPUE Nominal (`0.0` to `3.0` kg/trip).
- **Series:**
  1. `Robust_Damped_Trend`: `[1.0926, 1.0851, 1.0783, 1.0722]` (`#8B5CF6`)
  2. `Huber_Robust_AR1`: `[1.7015, 1.7014, 1.7014, 1.7014]` (`#2563EB`)
  3. `Historical_Median`: `[1.2034, 1.2034, 1.2034, 1.2034]` (`#10B981`)
  4. `Naive_Persistence`: `[2.5611, 2.5611, 2.5611, 2.5611]` (`#F59E0B`)

#### 2.3 Section C, Graph 2 — Historical and Forecast CPUE (`historical_forecast_chart_payload.json`)
- **Full View:**
  - Historical Actual (2022-Q1 to 2026-Q3): 19 observations.
  - Recursive Bridge: `2026-Q4` (`1.1010` kg/trip, styled dashed/scatter, labeled `Prediksi Bridge`).
  - Forecast Path: 2027-Q1 to Q4 (`1.0926` to `1.0722` kg/trip, styled dashed).
- **Focused View (Post 2022-Q1 Outlier):**
  - Excludes the extreme $130.31$ kg/trip point to scale the y-axis to $0.0 - 20.0$ kg/trip for optimal visual resolution of the remaining years.
- **Data Quality Annotation:**
  - October 2026 actual ($1.1140$ kg/trip) is labeled as an annotated marker, **never connected** into the complete-quarter historical series.

#### 2.4 Section C, Graph 3 — Scenario Sensitivity (`scenario_sensitivity_chart_payload.json`)
- **Chart Type:** Grouped bar chart for `Robust_Damped_Trend`.
- **Categories:** `["2027-Q1", "2027-Q2", "2027-Q3", "2027-Q4"]`.
- **Bars:**
  - Scenario A: `[1.0926, 1.0851, 1.0783, 1.0722]`
  - Scenario B: `[1.0926, 1.0851, 1.0783, 1.0722]`
  - Scenario B2: `[2.1243, 2.1527, 2.1783, 2.2013]`
- **Spread Annotation:** Peak sensitivity at 2027-Q4 (spread = $1.1291$ kg/trip).

#### 2.5 Section C, Graph 4 — Model Performance Evaluation (`model_evaluation_chart_payload.json`)
- **Chart Type:** Grouped bar chart on identical common origins ($N=11$ for Scenario A, $w=8, h=1$).
- **Metrics Plotted:**
  - `Huber_Robust_AR1`: MAE = `2.9773`, RMSE = `5.4276` kg/trip
  - `Historical_Median`: MAE = `3.0183`, RMSE = `5.6160` kg/trip
  - `Robust_Damped_Trend`: MAE = `3.1590`, RMSE = `5.7567` kg/trip
  - `Naive_Persistence`: MAE = `3.9868`, RMSE = `6.4074` kg/trip
- **Fairness Guarantee:** Communicates physical error (kg/trip); strictly forbids artificial AI accuracy percentages.

#### 2.6 Section D — Two Separate Analysis Cards (`smart_catch_narrative_payload.json`)
- **Card 1 (`analisis_hasil_prediksi`):** Rigorous numerical outcome analysis explaining trend slope $b = -0.0103$ kg/quarter, fixed point mechanics of Huber, and 2025 baseline comparisons.
- **Card 2 (`interpretasi_hasil_prediksi`):** Formal scientific caveats regarding DKP Kabupaten Serang regional scope, derived effort denominators, lack of seasonal terms, and non-operational exploratory status.

---

### 3. Presentation Safeguards & Implementation Verification

1. **No Code Modification Rule:** All payloads are formatted as standalone JSON artifacts in `ai-engine/data/processed/task_5_3_2/`. No Laravel controllers, blade views, or MariaDB schemas were altered.
2. **Contract Readiness:** `FRONTEND_DATA_CONTRACT_READY = True`. All payloads are validated, parseable, and strictly cross-checked against underlying CSV tables.

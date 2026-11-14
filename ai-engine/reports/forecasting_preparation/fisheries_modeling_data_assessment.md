# Fisheries Modeling Data Assessment Report
# MARISEL Smart Catch Forecast — Task 4 & 4.1

**Report Generated:** 2026-11-07  
**Task:** Task 4.1 — Final Forecasting Methodology and Feasibility Correction  
**Prepared by:** Senior Fisheries Data Analyst, Marine Modeler & ML Data Auditor  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. EXECUTIVE SUMMARY

This report assesses the existing normalized fisheries dataset to determine its statistical properties, limitations, representativeness, and suitability as a training target for the MARISEL Smart Catch Forecast module.

### Core Assessment Finding
The existing fisheries dataset contains **five annual records (2022–2026)**, where 2022–2025 represent complete calendar years and 2026 represents a partial-year observation (January–October). The dataset reflects **macro-regional administrative landings from Kabupaten Serang / Provinsi Banten**, not localized spatial extractions from Pulau Sangiang. 

**Task 4.1 Methodological Correction:**
- The target metric is **regional nominal CPUE**, which does **not** directly measure absolute or standardized stock abundance.
- The 2025 value ($1.39\text{ kg/trip}$) represents the **last complete-year persistence reference**, labeled strictly as an **`EXPLORATORY_BASELINE_REFERENCE`**. It is **not** a validated one-year-ahead 2027 forecast, as predicting 2027 from 2025 constitutes a two-year horizon across an incomplete 2026 reporting period.
- The operational 2027 annual forecast is **strictly blocked** until defensible comparable observations and origins are established.

---

## 2. INVENTORY OF AVAILABLE FISHERIES OBSERVATIONS

The audited and normalized historical fisheries dataset is located at:
`ai-engine/data/processed/fisheries_historical_dataset.csv` (derived from `annual_catch_effort_cpue_normalized.csv`).

| Year | Total Catch (kg) | Fishing Effort (Trips) | Reported CPUE | Recalculated CPUE (kg/trip) | Temporal Status | Geographic Scope | Data Source |
|---|---|---|---|---|---|---|---|
| **2022** | 356,941 | 8,812 | 40.51 | **40.51** | `COMPLETE_YEAR` | Regional (Serang / Banten) | KKP Satker Banten |
| **2023** | 13,456 | 5,711 | 2.36 | **2.36** | `COMPLETE_YEAR` | Regional (Serang / Banten) | KKP Satker Banten |
| **2024** | 3,701 | 4,378 | 0.85 | **0.85** | `COMPLETE_YEAR` | Regional (Serang / Banten) | KKP Satker Banten |
| **2025** | 3,342 | 2,403 | 1.39 | **1.39** | `COMPLETE_YEAR` | Regional (Serang / Banten) | KKP Satker Banten |
| **2026** | 23,583 | 6,787 | 3.48 | **3.47** | `PARTIAL_YEAR_THROUGH_OCTOBER` | Regional (Serang / Banten) | KKP Satker Banten |

```
+-----------------------------------------------------------------------------------------+
|                              HISTORICAL CPUE TRAJECTORY                                 |
|                                                                                         |
|   Nominal CPUE (kg/trip)                                                                |
|    50 +   * (40.51)                                                                     |
|    40 |                                                                                 |
|    30 |                                                                                 |
|    20 |                                                                                 |
|    10 |                                                                                 |
|       |         * (2.36)       * (0.85)       * (1.39)       [ * (3.47) ]               |
|     0 +---------+--------------+--------------+--------------+-------------+--> Year    |
|                2022           2023           2024           2025           2026*        |
|                                                                    *Partial (Jan-Oct)   |
+-----------------------------------------------------------------------------------------+
```

---

## 3. TARGET VARIABLE SPECIFICATION & SCIENTIFIC INTERPRETATION

### 3.1 Primary Target Definition: Regional Nominal CPUE
The designated target variable for MARISEL is **Regional Nominal Catch Per Unit Effort**:

$$\text{Nominal CPUE} = \frac{\text{Annual Catch (kg)}}{\text{Annual Fishing Trips}} \quad [\text{kg/trip}]$$

- **Physical Meaning:** A macro-scale empirical catch rate indicator reflecting landed biomass per vessel departure across artisanal fleets in Kabupaten Serang.
- **Reporting vs. Recalculation Discrepancy (2026):**
  - Raw ratio: $\frac{23,583}{6,787} \approx 3.47473...$
  - Recalculated standard 2-decimal value: **$3.47\text{ kg/trip}$**.
  - Reported raw workbook text: **$3.48\text{ kg/trip}$** (rounding discrepancy of $+0.01$).
  - *Data Contract Rule:* Both fields (`reported_cpue` and `recalculated_cpue`) are strictly preserved.

### 3.2 Crucial Distinction: Nominal CPUE vs. Standardized Stock Abundance
Nominal CPUE must **never be claimed to measure absolute or standardized fish stock abundance**. In fisheries science, nominal catch rates are subject to numerous non-biological confounding factors:
1. **Gear Diversity & Efficiency:** Different gear types (Pancing Bejoran vs. Jaring Insang Hanyut) possess drastically different catchabilities ($q$).
2. **Vessel Power & Technology:** Engine horsepower, vessel size, use of lights or fish aggregating devices (FADs/rumpon) vary widely across trips.
3. **Spatial Distribution & Fleet Dynamics:** Landings shift as fleets target different fishing grounds across Teluk Banten, northern Sunda Strait, or offshore shoals.
4. **Seasonal Fishing Patterns:** Trip durations and target species switching occur across monsoon transitions.
5. **Reporting & Administrative Coverage:** Variations in port monitoring diligence and survey sampling across years.

Standardized CPUE requires Generalized Linear Modeling (GLM) disaggregated by vessel, trip, gear, and location. Because such micro-data is absent, the target remains strictly **regional nominal CPUE**.

---

## 4. TEMPORAL COMPLETENESS & THE 2026 BOUNDARY

1. **Complete Calendar Years (2022–2025):**  
   Represent four full 12-month periods capturing all four Indonesian monsoon cycles.
2. **Partial Observation Year (2026):**  
   Covers only 10 months (January–October 2026). It omits November and December, months historically associated with shifting wind patterns and high pelagic schooling in the Sunda Strait.
3. **Strict Non-Annualization Rule:**  
   The 2026 catch ($23,583\text{ kg}$) and effort ($6,787\text{ trips}$) **must not be annualized** (e.g. multiplied by $12/10$) because fisheries landings in Banten exhibit strong nonlinear seasonality. Multiplying by $1.2$ would introduce severe positive bias.

---

## 5. GEOGRAPHIC PROVENANCE & SPATIAL LIMITATIONS

- **Administrative Reporting Domain:**  
  Data was compiled by the Banten fisheries office of the Ministry of Marine Affairs and Fisheries (KKP). Administrative landing data aggregates vessels landing at Karangantu (Teluk Banten), Labuan (Selat Sunda), and minor artisanal beach landing sites across Kabupaten Serang.
- **Pulau Sangiang Representativeness:**  
  Pulau Sangiang is a designated marine natural tourism park (*Taman Wisata Alam Laut*) with surrounding traditional fishing grounds. However, the KKP records **do not contain vessel tracking (VMS), GPS coordinates, or logbook landing site breakdowns**.
- **Scientific Determination:**  
  The CPUE figures reflect **regional fisheries trends of the Banten coastal waters**, not the isolated local waters of Pulau Sangiang. Claiming that these values represent local Pulau Sangiang fish stocks without spatial proof is unsupportable.

---

## 6. FISHING GEAR RANKING DATA RECONCILIATION

The research team documented three primary gears across the 2022–2026 study period:
- Rank 1: **Pancing Bejoran** (Metric: 1312)
- Rank 2: **Jaring Insang Hanyut** (Metric: 1192)
- Rank 3: **Pancing Ulur** (Metric: 672)

### Methodological Guardrails
- **Cross-Period Aggregate:** The values (1312, 1192, 672) represent aggregate performance over the entire 5-year window.
- **No Temporal Attachment:** Pancing Bejoran must NOT be modeled as a 2022 predictor; Jaring Insang Hanyut must NOT be modeled as a 2024 predictor.
- **Unstandardized Effort:** The metric values do not provide gear-specific annual effort and **cannot be used to standardize CPUE**.
- **Unknown Unit:** The source metric unit remains unverified (could represent cumulative tons, trip counts, or respondent survey scores). It cannot be used as an independent numerical predictor in regression models.

---

## 7. SUFFICIENCY FOR STATISTICAL AND MACHINE LEARNING MODELING

Instead of relying on arbitrary universal minimum sample-size rules, candidate models are evaluated against structural data properties:

| Modeling Approach | Structural Requirements | Reality of Current Dataset | Methodological Assessment |
|---|---|---|---|
| **Naive / Persistence** | Requires only previous observation ($y_t$). | $N=5$ annual points; 2025 is last complete year. | **FEASIBLE AS EXPLORATORY BASELINE**; operational 2027 forecast blocked. |
| **Seasonal Naive** | Requires repeated seasonal cycles across genuine quarterly observations. | Exactly 0 quarterly observations available. | **BLOCKED (NO QUARTERLY OBSERVATIONS)**. |
| **SARIMAX** | Requires estimating multiple AR/MA/seasonal parameters, differencing, and verifying residual diagnostics. | $N=5$ leaves negative/zero degrees of freedom; parameter estimation fails to converge. | **NOT JUSTIFIED BY CURRENT DATA**. |
| **Random Forest / XGBoost** | Requires sufficient chronological observations to partition feature space without isolating single rows. | $N=3$ complete transitions against multiple collinear features yields severe overfitting. | **NOT JUSTIFIED BY CURRENT DATA**. |

---

## 8. SUMMARY CONCLUSION & REVISED BASELINE STATUS

1. The historical fisheries dataset is cleanly normalized, audited, and preserved in `fisheries_historical_dataset.csv`.
2. The CPUE metric is formally classified as **regional nominal CPUE**, not standardized stock abundance.
3. The 2025 CPUE ($1.39\text{ kg/trip}$) is the **last complete-year persistence reference**, classified as an **`EXPLORATORY_BASELINE_REFERENCE`**.
4. The operational 2027 forecast is **strictly blocked** because predicting 2027 from 2025 represents an unvalidated two-year horizon across the partial 2026 period, while 2026 cannot serve as a full-calendar-year origin.

---
*Report end. See `environmental_modeling_data_assessment.md` for environmental covariates audit.*

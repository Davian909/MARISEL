# MARISEL SMART CATCH FORECAST
## TASK 4.3.1 — SCENARIO B & B2 SENSITIVITY REVIEW & METHODOLOGICAL SPECIFICATION

**Document ID:** MARISEL-431-SCENARIO-B-REVIEW  
**Task:** Task 4.3.1 Data Output Integrity Audit & Methodological Correction  
**Evaluated Datasets:** `scenario_A_quarterly_cpue.csv`, `scenario_B_quarterly_cpue.csv`, `scenario_B2_quarterly_cpue.csv`  

---

### 1. Conceptual Framework & Motivation

A central question in the MARISEL fisheries series is the treatment of the source-reported zero catch in 2026-Q1 ($0$ kg catch, $721$ derived trips, CPUE = $0.0$ kg/trip). 

The research team confirmed this value as source-reported under data discrepancy. Because a complete zero catch across an entire quarter in Serang district is improbable for an active commercial fishery, sensitivity experiments are required to ensure models do not over-index on this single observation.

---

### 2. Formal Scenario Definitions

To maintain transparent scientific integrity, three distinct analytical scenarios are specified:

#### Scenario A — Primary Provisional Series
- **Formal ID:** `SCENARIO_A_PRIMARY_PROVISIONAL`
- **Specification:** Retains all 19 calendar-complete quarters (2022-Q1 to 2026-Q3). Q1 2026 zero catch is fully included as both a historical lag origin and an evaluation target.
- **Evaluation Count ($N$):** 18 one-step target transitions (2022-Q2 through 2026-Q3).

#### Scenario B — Target Exclusion (Zero Retained in History)
- **Formal ID:** `SCENARIO_B_TARGET_EXCLUSION_ZERO_RETAINED_AS_HISTORY`
- **Specification:** Excludes 2026-Q1 from the set of evaluated forecast targets ($t=16 \to 17$ is skipped). However, 2026-Q1 remains at index 17 in the time sequence and is used as a lag-1 origin when predicting 2026-Q2 ($t=17 \to 18$).
- **Evaluation Count ($N$):** 17 one-step target transitions ($18 - 1 = 17$).

#### Scenario B2 — Target and Lag-Origin Exclusion (Diagnostic Isolation)
- **Formal ID:** `SCENARIO_B2_ZERO_EXCLUDED_FROM_TARGET_AND_LAG_ORIGIN`
- **Specification:** 
  1. 2026-Q1 is retained in the physical dataset without deletion, shifting, or synthetic imputation.
  2. 2026-Q1 is excluded from being evaluated as a forecast target ($t=16 \to 17$ excluded).
  3. 2026-Q1 is excluded from serving as an immediate lag origin for subsequent one-step predictions ($t=17 \to 18$ excluded).
  4. Subsequent chronological transitions resuming from 2026-Q2 ($t=18 \to 19$, predicting 2026-Q3 from 2026-Q2) are evaluated normally.
- **Evaluation Count ($N$):** 16 one-step target transitions ($18 - 2 = 16$).

---

### 3. Quantitative Comparison Across Baselines

Chronological rolling-origin evaluation across all three baselines and scenarios yields:

| Baseline Model | Scenario | Transitions ($N$) | MAE (kg/trip) | RMSE (kg/trip) | WAPE (%) | MAPE (actual > 0) |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: |
| **Naive Persistence** | **Scenario A** | **18** | **10.7961** | **31.0753** | **359.86%** | **1627.90%** |
| | **Scenario B** | **17** | **11.2780** | **31.9700** | **355.04%** | **1627.90%** |
| | **Scenario B2** | **16** | **11.7196** | **32.9371** | **376.61%** | **1723.40%** |
| **Historical Mean** | **Scenario A** | 18 | 24.8292 | 38.3152 | 827.61% | 4332.27% |
| | **Scenario B** | 17 | 25.6370 | 39.3341 | 807.07% | 4332.27% |
| | **Scenario B2** | 16 | 26.8870 | 40.5219 | 864.03% | 4595.25% |
| **Seasonal Naive** | **Scenario A** | 15 | 13.1456 | 34.3089 | 400.01% | 6131.95% |
| | **Scenario B** | 14 | 14.0369 | 35.5126 | 398.65% | 6131.95% |
| | **Scenario B2** | 14 | 14.0369 | 35.5126 | 398.65% | 6131.95% |

*Note on Seasonal Naive in B2:* Seasonal Naive uses lag 4 ($y_{t-3}$). The lag-4 origin for 2026-Q2 is 2025-Q2 ($5.62$ kg/trip), and for 2026-Q3 is 2025-Q3 ($18.15$ kg/trip). Neither prediction relies on 2026-Q1 as an origin. Hence, Seasonal Naive evaluates 14 transitions in both Scenario B and B2.

---

### 4. Mathematical Breakdown of the MAE Trajectory

A prominent finding across Scenarios A, B, and B2 is that **excluding Q1-related transitions progressively increases MAE**:
- Scenario A MAE: **10.7961 kg/trip**
- Scenario B MAE: **11.2780 kg/trip** (+0.4819 kg/trip)
- Scenario B2 MAE: **11.7196 kg/trip** (+0.4416 kg/trip)

#### Why Does MAE Increase?
1. In transition $t=16 \to 17$ (Origin: 2025-Q4, Target: 2026-Q1):
   - $\text{Actual} = 0.00$, $\text{Predicted} = 2.6044$
   - $\text{Absolute Error} = \mathbf{2.6044\text{ kg/trip}}$
2. In transition $t=17 \to 18$ (Origin: 2026-Q1, Target: 2026-Q2):
   - $\text{Actual} = 4.2125$, $\text{Predicted} = 0.00$
   - $\text{Absolute Error} = \mathbf{4.2125\text{ kg/trip}}$
3. Both errors ($2.60$ and $4.21$) are **substantially lower** than the dataset-wide mean absolute error ($10.80$ kg/trip), which is inflated by large errors in 2022–2023. Removing lower-than-average errors mathematically drives the remaining sample mean upward.

---

### 5. Methodological Guardrails

1. **Diagnostic Only:** Neither Scenario B nor Scenario B2 represents a "corrected biological truth." They serve solely to test model sensitivity to an anomalous reporting event.
2. **Benchmark Consistency:** In all three scenarios, **Naive Persistence remains the uncontested benchmark champion**, outperforming Historical Mean and Seasonal Naive by a wide margin.
3. **Carryover to Task 5:** All future AI models evaluated in Task 5 must report performance across Scenario A, Scenario B, and Scenario B2 to verify that proposed algorithms do not artificially capitalize on or collapse under the Q1 2026 zero.

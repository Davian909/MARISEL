# MARISEL SMART CATCH FORECAST
## Task 1 Deliverable B: CPUE Verification Report

- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)
- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia
- **Module:** AI Engine — Smart Catch Forecast
- **Audit Date:** November 7, 2026
- **Auditor:** Senior Data Analyst & Machine Learning Data Auditor

---

### 1. Overview of CPUE Formulation

In capture fisheries stock assessment and bioeconomics (FAO Guidelines; Sparre & Venema, 1998), **Catch Per Unit Effort (CPUE)** serves as the primary relative abundance index of fish biomass:

$$\text{CPUE}_t = \frac{\text{Catch}_t}{\text{Effort}_t}$$

Where:
- $\text{Catch}_t$ = Total production of yellowstripe scad (*Selaroides leptolepis*) in kilograms (kg) during time period $t$.
- $\text{Effort}_t$ = Total fishing effort, measured in standard fishing trips during time period $t$.
- $\text{CPUE}_t$ = Relative abundance index in kilograms per fishing trip ($\text{kg/trip}$).

---

### 2. Side-by-Side Comparison: Reported vs. Recalculated CPUE

The table below contrasts the raw values stored in `semua tahun.xlsx`, the intended research figures, the reported CPUE strings, and the independent recalculation with exact precision:

| Year | Raw Excel Cell C Value | Intended Catch (kg) | Trips (D) | Reported CPUE in Excel (E) | Recalculated CPUE (Exact) | Recalculated (Round 2 Dec) | Delta ($\Delta = \text{Exact} - \text{Reported}$) | Match Status |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **2022** | `356.94099999999997` | 356,941 | 8,812 | `40,51 kg/trip.` | `40.506241` | **40.51** | $-0.003759$ | **Exact Match (Rounded)** |
| **2023** | `13.456` | 13,456 | 5,711 | `2.36 kg/trip.` | `2.356155` | **2.36** | $-0.003845$ | **Exact Match (Rounded)** |
| **2024** | `3701.0` | 3,701 | 4,378 | `0.85 kg/trip` | `0.845363` | **0.85** | $-0.004637$ | **Exact Match (Rounded)** |
| **2025** | `3342.0` | 3,342 | 2,403 | `1.39 kg/trip` | `1.390762` | **1.39** | $+0.000762$ | **Exact Match (Rounded)** |
| **2026** | `23.582999999999998` | 23,583 | 6,787 | `3.48 kg/trip` | `3.474731` | **3.47** | $-0.005269$ | **DISCREPANCY (3.47 vs 3.48)** |

---

### 3. Detailed Year-by-Year Verification Analysis

#### Year 2022
- **Intended Catch:** $356,941 \text{ kg}$
- **Effort:** $8,812 \text{ trips}$
- **Recalculation:**
  $$\frac{356,941}{8,812} = 40.5062414888788 \approx 40.51 \text{ kg/trip}$$
- **Reported String:** `40,51 kg/trip.`
- **Audit Assessment:** Validated. The reported value $40.51$ is the correct mathematical rounding of $40.5062$. Note the use of an Indonesian decimal comma (`,`) and a trailing period (`.`).

#### Year 2023
- **Intended Catch:** $13,456 \text{ kg}$
- **Effort:** $5,711 \text{ trips}$
- **Recalculation:**
  $$\frac{13,456}{5,711} = 2.356154789003677 \approx 2.36 \text{ kg/trip}$$
- **Reported String:** `2.36 kg/trip.`
- **Audit Assessment:** Validated. Mathematical rounding of $2.3561$ gives $2.36$. Switched to a decimal dot (`.`) with a trailing period (`.`).

#### Year 2024
- **Intended Catch:** $3,701 \text{ kg}$
- **Effort:** $4,378 \text{ trips}$
- **Recalculation:**
  $$\frac{3,701}{4,378} = 0.8453631795340338 \approx 0.85 \text{ kg/trip}$$
- **Reported String:** `0.85 kg/trip`
- **Audit Assessment:** Validated. Mathematical rounding of $0.8453$ gives $0.85$. No trailing period.

#### Year 2025
- **Intended Catch:** $3,342 \text{ kg}$
- **Effort:** $2,403 \text{ trips}$
- **Recalculation:**
  $$\frac{3,342}{2,403} = 1.3907615480649188 \approx 1.39 \text{ kg/trip}$$
- **Reported String:** `1.39 kg/trip`
- **Audit Assessment:** Validated. Mathematical rounding of $1.3907$ gives $1.39$. No trailing period.

#### Year 2026: Mathematical Discrepancy Found
- **Intended Catch:** $23,583 \text{ kg}$
- **Effort:** $6,787 \text{ trips}$
- **Recalculation:**
  $$\frac{23,583}{6,787} = 3.4747311035803742 \dots$$
- **Standard Rounding (Half Up) to 2 Decimal Places:**
  The third decimal place is **4** ($3.47\mathbf{4}7\dots$), which is strictly less than 5.
  Standard rounding yields: **$3.47 \text{ kg/trip}$**.
- **Reported Value in Excel:** **$3.48 \text{ kg/trip}$**.
- **Discrepancy Analysis:**
  - $\Delta = 3.474731 - 3.48 = -0.005269 \text{ kg/trip}$ (an absolute error of $+0.01 \text{ kg/trip}$ in the reported string).
  - **Root Cause Hypothesis:**
    1. **Double Rounding:** The researcher may have rounded $3.47473$ to 3 decimal places ($3.475$), and subsequently rounded $3.475$ up to $3.48$.
    2. **Ceiling Bias:** An explicit round-up / ceiling operation was used instead of standard rounding.
    3. **Underlying Data Drift:** Catch was slightly higher (e.g. $\ge 23,586 \text{ kg}$) or trips slightly lower ($\le 6,785$) in the unrounded source ledger.
- **Audit Recommendation:** For transparency in MARISEL ML pipelines, retain the exact quotient ($3.474731$) during mathematical modeling and document the $+0.01$ variance against the manual Excel label.

---

### 4. Literal Cell Value Calculation (Failure Mode Simulation)

To illustrate the danger of processing `semua tahun.xlsx` without correcting for the Indonesian dot thousand separator bug, the table below shows the "Literal" calculation if the raw cell floats are taken as face value:

| Year | Raw Cell C (Excel Float) | Trips | Naive Calculation ($\text{Float} / \text{Trips}$) | Intended CPUE | Relative Error Factor |
| :---: | :---: | :---: | :---: | :---: | :---: |
| 2022 | $356.941$ | $8,812$ | **$0.0405 \text{ kg/trip}$** | $40.51$ | **$-99.9\%$ (Off by $1,000\times$)** |
| 2023 | $13.456$ | $5,711$ | **$0.0024 \text{ kg/trip}$** | $2.36$ | **$-99.9\%$ (Off by $1,000\times$)** |
| 2024 | $3,701.0$ | $4,378$ | **$0.8454 \text{ kg/trip}$** | $0.85$ | $0\%$ (Correct) |
| 2025 | $3,342.0$ | $2,403$ | **$1.3908 \text{ kg/trip}$** | $1.39$ | $0\%$ (Correct) |
| 2026 | $23.583$ | $6,787$ | **$0.0035 \text{ kg/trip}$** | $3.48$ | **$-99.9\%$ (Off by $1,000\times$)** |

> [!CAUTION]
> If a developer directly runs `df['Selar Kuning (kg)'] / df['trip']` without data cleaning, 2022 CPUE would be calculated as 0.04 kg/trip, producing completely corrupted models and visual charts.

---

### 5. Formatting Inconsistencies Summary

1. **Formula Absence:** None of the CPUE cells contain Excel formulas (`=C3/D3`). All are hardcoded static strings.
2. **Unit Notation Inconsistency:**
   - Row 3: `kg/trip.` (comma decimal, trailing period)
   - Row 4: `kg/trip.` (dot decimal, trailing period)
   - Rows 5–7: `kg/trip` (dot decimal, no trailing period)
3. **Storage Type:** Column E must be transformed into a sanitized numeric float column (`float64`) in all future Python pipelines.

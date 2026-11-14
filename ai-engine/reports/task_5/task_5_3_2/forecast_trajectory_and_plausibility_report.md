# MARISEL SMART CATCH FORECAST
## TASK 5.3.2 — FORECAST TRAJECTORY & PLAUSIBILITY REPORT
### EVALUATION OF TREND PLAUSIBILITY, QUARTERLY STEP DELTAS & BOUNDARY BEHAVIOR

**Document ID:** MARISEL-532-PLAUSIBILITY-REPORT  
**Date:** 2026-11-09  
**Role:** Senior Data Scientist, Forecasting Validator, and Theoretical Methodologist  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Model Under Focus:** `Robust_Damped_Trend` (Primary $\phi = 0.90$)

---

### 1. Forecast Trajectory Mechanics for 2027

Under Scenario A, the `Robust_Damped_Trend` model generates the following sequence from origin 2026-Q3 ($T=19, y_{19} = 2.5611$ kg/trip):
- Estimated Origin Level: $\text{level}_T = \mathbf{1.110300}$ kg/trip
- Estimated Theil-Sen Slope: $b = \mathbf{-0.010344}$ kg/trip per quarter
- Damping Parameter: $\phi = \mathbf{0.90}$

$$\hat{y}_{T+h} = \text{level}_T + b \cdot \frac{\phi(1 - \phi^h)}{1 - \phi}$$

| Horizon Step ($h$) | Target Period | Cumulative Damping $\sum_{k=1}^h \phi^k$ | Damped Trend Component ($b \times \text{Damp}$) | Raw Unconstrained Forecast | Final Clamped Forecast ($\ge 0$) | Step Delta ($\Delta \hat{y}$) |
|:---:|:---:|---:|---:|---:|---:|---:|
| **$h=1$** | **2026-Q4 (Bridge)** | 0.9000 | -0.009310 | 1.100990 | **1.1010 kg/trip** | $-0.0093$ vs Level |
| **$h=2$** | **2027-Q1** | 1.7100 | -0.017688 | 1.092612 | **1.0926 kg/trip** | **-0.0084 kg/trip** |
| **$h=3$** | **2027-Q2** | 2.4390 | -0.025229 | 1.085071 | **1.0851 kg/trip** | **-0.0075 kg/trip** |
| **$h=4$** | **2027-Q3** | 3.0951 | -0.032016 | 1.078284 | **1.0783 kg/trip** | **-0.0068 kg/trip** |
| **$h=5$** | **2027-Q4** | 3.6856 | -0.038124 | 1.072176 | **1.0722 kg/trip** | **-0.0061 kg/trip** |

---

### 2. Physical and Historical Plausibility Audit

```mermaid
flowchart LR
    MinHist["Historical Min<br/>0.00 kg/trip (2026-Q1)"] --- Range["Historical Non-Outlier Zone<br/>0.15 to 18.15 kg/trip"]
    Range --- PredZone["Robust Damped Trend 2027<br/>1.0722 to 1.0926 kg/trip"]
    PredZone --- MedianHist["Historical Median<br/>1.2034 kg/trip"]
    MedianHist --- MaxHist["Historical Peak<br/>130.31 kg/trip (2022-Q1)"]
```

#### Diagnostic Metrics:
1. **Forecast Range in 2027:**
   - Minimum: **`1.0722` kg/trip** (Q4 2027)
   - Maximum: **`1.0926` kg/trip** (Q1 2027)
   - Annual Span: **`0.0204` kg/trip**
2. **Quarter-to-Quarter Transition Rates:**
   - Q1 to Q2: $-0.0075$ kg/trip
   - Q2 to Q3: $-0.0068$ kg/trip
   - Q3 to Q4: $-0.0061$ kg/trip
   - **Largest Absolute Consecutive Delta:** **`0.0075` kg/trip** (Smooth, gradual, and stable).
3. **Historical Distribution Boundary Check:**
   - Full Historical CPUE Min: $0.0000$ kg/trip
   - Full Historical CPUE Max: $130.3075$ kg/trip
   - Historical Non-Outlier Range ($t \ge 2$): $0.1582$ to $18.1461$ kg/trip
   - **Result:** The 2027 projections ($1.07$ to $1.09$ kg/trip) lie directly in the interquartile range of the historical series ($Q_1 \approx 0.51, \text{Median} \approx 1.20, Q_3 \approx 3.79$ kg/trip). Zero extrapolation beyond historical limits occurs.
4. **Asymptotic Convergence (No Runaway Divergence):**
   - The infinite horizon asymptote is:
     $$\lim_{h \to \infty} \hat{y}_{T+h} = \text{level}_T + b \cdot \frac{\phi}{1 - \phi} = 1.110300 + (-0.010344 \times 9.0) = \mathbf{1.0172} \text{ kg/trip}$$
   - Even if projected 100 quarters into the future, the prediction remains strictly positive and bounded above $1.01$ kg/trip.
   - Non-negative boundary clamping ($\max(0, \hat{y})$) was never triggered (`is_non_negative_clamped = False`).

---

### 3. Core Scientific Conclusion on Plausibility

`Robust_Damped_Trend` achieves the core objective of Task 5.3.2:
- It produces **modest, empirically grounded, defensible variation** ($1.0926 \to 1.0722$ kg/trip).
- It breaks the artificial stagnation of flat lines without inventing spurious seasonal oscillations.
- Its mathematical formulation is transparent, non-parametric, and immune to catastrophic drift.
- **Classification:** `ROBUST_DAMPED_TREND_PLAUSIBILITY_ACCEPTABLE = True`.

# MARISEL SMART CATCH FORECAST
## TASK 5.3.2 — SCENARIO & OUTLIER SENSITIVITY REPORT
### DAMPING PARAMETER SENSITIVITY, LEVERAGE POINT IMPACT & TEMPORAL WINDOW EXPERIMENTS

**Document ID:** MARISEL-532-SENSITIVITY-REPORT  
**Date:** 2026-11-09  
**Role:** Senior Data Scientist, Sensitivity Analyst, and Robust Statistics Specialist  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Primary Datasets:**
- `damped_trend_parameter_sensitivity.csv`
- `damped_trend_outlier_sensitivity.csv`
- `damped_trend_scenario_comparison.csv`

---

### 1. Damping Parameter Sensitivity ($\phi \in \{0.85, 0.90, 0.95\}$)

To evaluate the stability of `Robust_Damped_Trend` to the pre-registered damping parameter $\phi = 0.90$, experiments were conducted across $\phi = 0.85, 0.90, 0.95$ under Scenario A:

| Forecast Target | Horizon ($h$) | $\phi = 0.85$ (Stronger Damping) | **$\phi = 0.90$ (Primary Registered)** | $\phi = 0.95$ (Milder Damping) | Parameter Spread ($\max - \min$) |
|:---:|:---:|---:|---:|---:|---:|
| **2026-Q4 (Bridge)** | $h=1$ | 1.1015 | **1.1010** | 1.1005 | $0.0010$ kg/trip |
| **2027-Q1** | $h=2$ | 1.0940 | **1.0926** | 1.0911 | $0.0029$ kg/trip |
| **2027-Q2** | $h=3$ | 1.0877 | **1.0851** | 1.0823 | $0.0054$ kg/trip |
| **2027-Q3** | $h=4$ | 1.0823 | **1.0783** | 1.0738 | $0.0085$ kg/trip |
| **2027-Q4** | $h=5$ | 1.0777 | **1.0722** | 1.0658 | **$0.0119$ kg/trip** |

#### Findings:
- Over a 5-step horizon, varying $\phi$ by $\pm 0.05$ creates a maximum forecast spread of only **`0.0119` kg/trip** at $h=5$ (less than $1.2\%$ relative to baseline).
- The model exhibits **high structural parameter stability**.

---

### 2. Outlier and Historical Window Sensitivity

The impact of the extreme 2022-Q1 leverage point ($130.31$ kg/trip) and training window length was evaluated using four distinct configurations:

```mermaid
flowchart TD
    Config1["1. Full History (N=19)<br/>Includes 2022-Q1 Outlier<br/>b = -0.0103 | Level = 1.1103<br/>Forecast 2027: 1.09 -> 1.07 kg/trip"]
    Config2["2. Exclude 2022-Q1 Outlier (N=18)<br/>t = 2..19 Complete<br/>b = +0.0601 | Level = 1.7410<br/>Forecast 2027: 1.84 -> 1.96 kg/trip"]
    Config3["3. Recent 12 Quarters (N=12)<br/>t = 8..19 (2023-Q4 to 2026-Q3)<br/>b = +0.2205 | Level = 2.9524<br/>Forecast 2027: 3.33 -> 3.77 kg/trip"]
    Config4["4. Recent 8 Quarters (N=8)<br/>t = 12..19 (2024-Q4 to 2026-Q3)<br/>b = +0.3242 | Level = 3.0947<br/>Forecast 2027: 3.65 -> 4.29 kg/trip"]
```

| Configuration | Sample Size ($N$) | Theil-Sen Slope ($b$) | Origin Level ($\text{level}_T$) | Q1 2027 Forecast | Q4 2027 Forecast | Extrapolates Historical Peak? |
|---|:---:|---:|---:|---:|---:|:---:|
| **Full History (Primary)** | **19** | **-0.010344** | **1.110300** | **1.0926** | **1.0722** | No ($<18.15$) |
| **Without 2022-Q1 Outlier** | 18 | $+0.060136$ | 1.741046 | 1.8439 | 1.9626 | No ($<18.15$) |
| **Recent 12 Quarters** | 12 | $+0.220531$ | 2.952397 | 3.3295 | 3.7656 | No ($<18.15$) |
| **Recent 8 Quarters** | 8 | $+0.324196$ | 3.094684 | 3.6491 | 4.2895 | No ($<18.15$) |

#### Critical Methodological Ruling:
- **Influence of 2022-Q1:** When the 2022-Q1 outlier is present, the negative slopes between $t=1$ ($130.31$) and all subsequent points pull the median slope slightly downward ($b = -0.0103$). Removing $t=1$ flips the slope to $+0.0601$ kg/quarter.
- **Why Recent Windows Must Not Be Selected:**
  Truncating the series to the recent 8 or 12 quarters artificially fits the strong catch surge of 2025 (e.g. 2025-Q3 = $18.15$ kg/trip), inflating the slope to $+0.22$ and $+0.32$ kg/quarter and pushing 2027 predictions up to $4.29$ kg/trip. This would represent overfitting to a single seasonal cycle.
- **Preservation Policy:** Following strict scientific standards, the **Full History ($N=19$)** model is maintained as the primary authoritative formulation. Recent window variants are classified strictly as exploratory sensitivity diagnostics.

---

### 3. Scenario Sensitivity: Impact of 2026-Q1 Zero Catch

| Forecast Target | Horizon ($h$) | Scenario A (Zero Included) | Scenario B (Target Excluded) | Scenario B2 (Zero Excluded from Fit) | Absolute Scenario Spread | Sensitivity Rank |
|:---:|:---:|---:|---:|---:|---:|:---:|
| **2027-Q1** | $h=2$ | 1.0926 | 1.0926 | 2.1243 | **1.0317 kg/trip** | Rank 4 |
| **2027-Q2** | $h=3$ | 1.0851 | 1.0851 | 2.1527 | **1.0676 kg/trip** | Rank 3 |
| **2027-Q3** | $h=4$ | 1.0783 | 1.0783 | 2.1783 | **1.1000 kg/trip** | Rank 2 |
| **2027-Q4** | $h=5$ | 1.0722 | 1.0722 | 2.2013 | **1.1291 kg/trip** | **Rank 1 (Peak)** |

#### Sensitivity Insights:
- In `Robust_Damped_Trend`, Scenario A and Scenario B produce identical projections ($1.0926 \to 1.0722$) because all historical training observations remain available.
- In Scenario B2, omitting the zero observation ($t=17$) from the Theil-Sen pairwise comparisons removes 17 pairs with zero catch, shifting the median slope from $-0.0103$ to $+0.0390$ kg/quarter and the origin level from $1.1103$ to $2.0576$ kg/trip.
- This creates an average spread of **`1.0821` kg/trip** across 2027, with maximum divergence at **2027-Q4 (`1.1291` kg/trip)**.
- This confirms that the Q1 2026 zero is a high-leverage data point, fully justifying MARISEL's established multi-scenario reporting architecture.

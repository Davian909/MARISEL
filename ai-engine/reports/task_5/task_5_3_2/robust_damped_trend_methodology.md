# MARISEL SMART CATCH FORECAST
## TASK 5.3.2 — ROBUST DAMPED TREND MODELING METHODOLOGY REPORT
### MATHEMATICAL FORMULATION, THEIL-SEN ESTIMATION & EXPONENTIAL DAMPING MECHANICS

**Document ID:** MARISEL-532-METHODOLOGY  
**Date:** 2026-11-09  
**Role:** Senior Data Scientist, Robust Statistical Forecaster, and Time-Series Specialist  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Geographic Domain:** DKP Kabupaten Serang / Banten regional landing statistics  
**Authoritative Raw Source:** `ai-engine/data/raw/semua tahun (2).xlsx` (SHA-256: `4332f786...`)  
**Forecast Origin:** `2026-Q3` (Index $T=19$, CPUE = **2.5611 kg/trip**)

---

### 1. Motivation and Problem Context

In Tasks 5.3 and 5.3.1, three candidate models were developed and independently audited:
1. `Huber_Robust_AR1`: Fixed point convergence at $\approx 1.7015$ kg/trip due to near-zero autoregressive slope ($\phi \approx -0.0077$).
2. `Historical_Median`: Constant sample median at $1.2034$ kg/trip across all horizons.
3. `Naive_Persistence`: Constant last observed CPUE at $2.5611$ kg/trip across all horizons.

All three existing models produce virtually flat trajectories across the four quarters of 2027. While scientifically defensible as central location estimators, they fail to reflect any historical rate of change over time.

Task 5.3.2 introduces **`Robust_Damped_Trend`**, an experimental model designed to:
- Capture genuine historical directional tendencies using non-parametric Theil-Sen regression.
- Progressively dampen the trend contribution over longer multi-step forecast horizons.
- Produce modest, empirically grounded quarterly variation without generating artificial or exaggerated oscillations.

---

### 2. Mathematical Formulation

```mermaid
flowchart TD
    Data["Eligible Historical Series<br/>(t_i, y_i) for i = 1..T"] --> TheilSen["Theil-Sen Pairwise Slopes<br/>s_ij = (y_j - y_i) / (t_j - t_i)<br/>b = Median({s_ij})"]
    TheilSen --> Intercept["Robust Intercept<br/>a = Median({y_i - b * t_i})"]
    TheilSen --> OriginLevel["Forecast-Origin Level<br/>level_T = Median({y_i - b * (t_i - T)})"]
    OriginLevel --> DampedFormula["Damped Multi-Step Projection<br/>forecast(T+h) = level_T + b * sum(phi^k, k=1..h)"]
    DampedFormula --> Clamp["Non-Negative Bounding<br/>y_hat = max(0, forecast)"]
```

#### 2.1 Theil-Sen Robust Slope Estimation
Let $t_i \in \{1, 2, \dots, T\}$ be the original chronological quarter index, and $y_i$ be the eligible provisional nominal CPUE (kg/trip).
For all pairs $1 \le i < j \le T$, the pairwise slope is:
$$s_{ij} = \frac{y_j - y_i}{t_j - t_i}$$
The robust slope estimator $b$ is the sample median of all valid pairwise slopes:
$$b = \text{Median}\left(\left\{ s_{ij} \mid 1 \le i < j \le T \right\}\right)$$

**Statistical Properties:**
- **High Breakdown Point:** Theil-Sen slope has a finite-sample breakdown point of approximately $29.3\%$, making it highly resistant to extreme outliers such as the 2022-Q1 leverage point ($130.31$ kg/trip).
- **Non-Parametric:** It does not assume Gaussian distributed errors.

#### 2.2 Robust Intercept and Origin Level
Using the estimated slope $b$:
1. **Global Robust Intercept:**
   $$a = \text{Median}\left(\left\{ y_i - b \cdot t_i \mid i = 1, \dots, T \right\}\right)$$
2. **Robust Forecast-Origin Level ($\text{level}_T$):**
   To anchor the forecast at the latest observation window $T$, the origin level is estimated as the median detrended value aligned to $T$:
   $$\text{level}_T = \text{Median}\left(\left\{ y_i - b \cdot (t_i - T) \mid i = 1, \dots, T \right\}\right)$$

#### 2.3 Damped Multi-Step Forecast
Rather than projecting an infinite linear trend ($b \cdot h$), the trend component is exponentially damped by a factor $\phi \in (0, 1)$:
$$\hat{y}_{T+h} = \text{level}_T + b \sum_{k=1}^h \phi^k = \text{level}_T + b \cdot \frac{\phi(1 - \phi^h)}{1 - \phi}$$

Cumulative damping factors for primary parameter $\phi = 0.90$:
- $h=1$ (Bridge 2026-Q4): $\phi = 0.9000$
- $h=2$ (Q1 2027): $\phi + \phi^2 = 0.90 + 0.81 = \mathbf{1.7100}$
- $h=3$ (Q2 2027): $\phi + \phi^2 + \phi^3 = 1.71 + 0.729 = \mathbf{2.4390}$
- $h=4$ (Q3 2027): $\phi + \dots + \phi^4 = 2.439 + 0.6561 = \mathbf{3.0951}$
- $h=5$ (Q4 2027): $\phi + \dots + \phi^5 = 3.0951 + 0.59049 = \mathbf{3.6856}$
- Limit as $h \to \infty$: $\frac{\phi}{1 - \phi} = \frac{0.90}{0.10} = 9.0000$

#### 2.4 Physical Non-Negativity Enforcement
To prevent physically impossible negative catch predictions:
$$\text{predicted\_cpue} = \max(0, \hat{y}_{T+h})$$
The unconstrained value is strictly logged to detect any boundary truncation.

---

### 3. Scenario Parameterization for 2027 Forecasts ($T=19$)

| Parameter / Statistic | Scenario A (Full Series) | Scenario B (Target Excl) | Scenario B2 (Zero Excluded) | Unit / Definition |
|---|---:|---:|---:|---|
| **Eligible Sample Size ($N$)** | 19 | 19 | 18 | Quarters |
| **Valid Pairwise Slopes ($n_{\text{pairs}}$)** | 171 | 171 | 153 | Pairs |
| **Theil-Sen Slope ($b$)** | **-0.010344** | **-0.010344** | **+0.038975** | kg/trip per quarter |
| **Robust Intercept ($a$)** | 1.306844 | 1.306844 | 1.317112 | kg/trip |
| **Origin Level ($\text{level}_T$)** | **1.110300** | **1.110300** | **2.057638** | kg/trip at $T=19$ |
| **Primary Damping ($\phi$)** | 0.90 | 0.90 | 0.90 | Dimensionless |
| **Non-Negative Clamping Applied?** | No ($>0$) | No ($>0$) | No ($>0$) | Physical validity |

#### Key Insights:
- Under **Scenario A**, the historical trend exhibits a very gentle downward drift of $-0.0103$ kg/trip per quarter, yielding a smooth damped decline across 2027 ($1.0926 \to 1.0722$ kg/trip).
- Under **Scenario B2**, omitting the Q1 2026 zero increases the origin level to $2.0576$ kg/trip and shifts the slope to $+0.0390$ kg/quarter, yielding a smooth damped increase ($2.1243 \to 2.2013$ kg/trip).
- In both scenarios, the trend contribution is modest and physically plausible, avoiding erratic fluctuations.

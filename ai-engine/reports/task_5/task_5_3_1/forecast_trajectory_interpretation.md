# MARISEL SMART CATCH FORECAST
## TASK 5.3.1 — AUDIT D: FLAT FORECAST TRAJECTORY INTERPRETATION REPORT
### MATHEMATICAL CONVERGENCE, FIXED-POINT MECHANICS & SEASONAL LIMITATIONS

**Document ID:** MARISEL-531-TRAJECTORY-INTERP  
**Date:** 2026-11-09  
**Role:** Senior Data Scientist, Statistical Forecasting Reviewer, and Theoretical Model Evaluator  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Evaluation Scope:** 2027 Quarterly Forecast Projections across Horizons $h=2, 3, 4, 5$

---

### 1. The Phenomenon: Nearly Constant Forecast Trajectories

In Task 5.3, all three candidate models produced virtually flat forecasts across the four calendar quarters of 2027 under Scenario A:

| Forecast Target | Horizon ($h$) | Huber Robust AR(1) | Historical Median | Naive Persistence |
|:---:|:---:|---:|---:|---:|
| **2026-Q4 (Bridge)** | $h=1$ | *1.6948 kg/trip* | *1.2034 kg/trip* | *2.5611 kg/trip* |
| **2027-Q1** | $h=2$ | **1.7015 kg/trip** | **1.2034 kg/trip** | **2.5611 kg/trip** |
| **2027-Q2** | $h=3$ | **1.7014 kg/trip** | **1.2034 kg/trip** | **2.5611 kg/trip** |
| **2027-Q3** | $h=4$ | **1.7014 kg/trip** | **1.2034 kg/trip** | **2.5611 kg/trip** |
| **2027-Q4** | $h=5$ | **1.7014 kg/trip** | **1.2034 kg/trip** | **2.5611 kg/trip** |

This audit independently investigated the mathematical causes of this behavior for each model formulation to provide a rigorous, non-misleading interpretation for users and researchers.

---

### 2. Mathematical Mechanics by Model

```mermaid
flowchart TD
    subgraph Huber["Huber Robust AR(1) Fixed Point Convergence"]
        H_Init["Origin: y_19 = 2.5611<br/>Fitted c = 1.7146, phi = -0.0077"] --> H_Step1["h=1 Bridge: c + phi * 2.5611<br/>= 1.6948 kg/trip"]
        H_Step1 --> H_Step2["h=2 (Q1): c + phi * 1.6948<br/>= 1.7015 kg/trip"]
        H_Step2 --> H_Fixed["h=3..5 (Q2-Q4): Fixed Point<br/>y* = c / (1 - phi) = 1.7014 kg/trip"]
    end

    subgraph Median["Historical Median Sample Statistic"]
        M_Init["19 Complete Historical Quarters<br/>Order Statistics Sorted"] --> M_Stat["Sample Median = 10th Value<br/>= 1.2034 kg/trip"]
        M_Stat --> M_Flat["h=1..5 Constant Horizon Projection<br/>y_hat = 1.2034 kg/trip"]
    end

    subgraph Naive["Naive Persistence Random Walk"]
        N_Init["Origin: y_19 (2026-Q3) = 2.5611"] --> N_Flat["Zero Drift Model: y_hat_t+h = y_t<br/>h=1..5 = 2.5611 kg/trip"]
    end
```

#### A. Huber Robust AR(1) Fixed-Point Mechanics
The autoregressive model equation is:
$$\hat{y}_{t+h} = c + \phi \hat{y}_{t+h-1}$$
For Scenario A, the Huber loss optimization ($\delta = 1.35$) converged to:
- Intercept: $c = 1.714603$
- Slope: $\phi = -0.007740$

Because $|\phi| = 0.00774 \ll 1$, the process is strongly stationary and contracts exponentially towards its unconditional mean (fixed point):
$$y^* = \lim_{h \to \infty} \hat{y}_{t+h} = \frac{c}{1 - \phi} = \frac{1.714603}{1 - (-0.007740)} = \frac{1.714603}{1.007740} = 1.701454... \approx \mathbf{1.7015} \text{ kg/trip}$$

At each recursive step:
- $h=1$ (Bridge): $\hat{y}_{20} = 1.714603 + (-0.007740 \times 2.5611) = 1.69478 \approx \mathbf{1.6948}$
- $h=2$ (Q1 2027): $\hat{y}_{21} = 1.714603 + (-0.007740 \times 1.69478) = 1.70148 \approx \mathbf{1.7015}$
- $h=3$ (Q2 2027): $\hat{y}_{22} = 1.714603 + (-0.007740 \times 1.70148) = 1.70143 \approx \mathbf{1.7014}$
- $h=4$ (Q3 2027): $\hat{y}_{23} = 1.714603 + (-0.007740 \times 1.70143) = 1.70143 \approx \mathbf{1.7014}$
- $h=5$ (Q4 2027): $\hat{y}_{24} = 1.714603 + (-0.007740 \times 1.70143) = 1.70143 \approx \mathbf{1.7014}$

**Why is $\phi \approx 0$?**
In the training pairs, the initial observation (2022-Q1) has an extreme CPUE of $130.31$ kg/trip, immediately followed by $1.43$ kg/trip in 2022-Q2. In robust Huber estimation, the massive leverage of this outlier pair is clipped by the linear loss zone ($|e| > \delta$), preventing it from inducing an artificial negative slope, but also shrinking the effective linear correlation between consecutive quarters across the remaining 17 pairs to near zero. Consequently, Huber AR(1) naturally defaults to a robust location estimator ($~1.70$ kg/trip).

#### B. Historical Median
The Historical Median estimator is a time-invariant sample location parameter:
$$\hat{y}_{t+h} = \text{Median}(\{y_1, y_2, \dots, y_T\})$$
For Scenario A, the sorted series of 19 complete historical quarters places the 10th observation at exactly **`1.2034` kg/trip**. It produces a constant forecast across all future horizons by mathematical definition.

#### C. Naive Persistence
The Naive Persistence model assumes a martingale/random walk without drift:
$$\hat{y}_{t+h} = y_t = y_{19} = \mathbf{2.5611} \text{ kg/trip}$$
It projects the last known state indefinitely across all future horizons by mathematical definition.

---

### 3. Critical Assessment: Seasonality vs. Stationarity

> [!WARNING]
> **Definitive Determination on Seasonality:**
> The flat forecast trajectories across 2027 **DO NOT capture quarterly seasonality**.
> 
> None of the candidate models contain seasonal mechanisms:
> - No seasonal autoregressive lags ($y_{t-4}$).
> - No quarterly dummy indicator variables ($\sum_{j=1}^3 \beta_j D_{j,t}$).
> - No trigonometric harmonic terms ($\sin(2\pi t / 4), \cos(2\pi t / 4)$).
> - No seasonal decomposition (STL / Census X-13).
> 
> Therefore, presenting the 2027 quarterly projections as evidence of "consistent year-round catch rates" or "four quarters of stable seasonal performance" would be scientifically false and deceptive.

---

### 4. Presentation Guidance for Frontend Interface

When communicating these forecasts to fishermen, managers, or researchers:
1. **Explain the Numbers as Location Baselines:**
   Clearly describe $1.70$ kg/trip (Huber), $1.20$ kg/trip (Median), and $2.56$ kg/trip (Persistence) as **central reference tendencies**, not dynamic seasonal predictions.
2. **Contextualize 2025 Percentage Swings:**
   The large apparent percentage changes vs. 2025 ($+155\%$ in Q1, $-91\%$ in Q3) arise entirely because the 2025 empirical reference exhibited extreme quarterly swings ($0.67$ to $18.15$ kg/trip) against which flat models are being compared.
3. **Formal Classification in Readiness Ledger:**
   `QUARTERLY_SEASONALITY_CAPTURED = False`.

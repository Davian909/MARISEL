# MARISEL SMART CATCH FORECAST
## TASK 5.2.2 — HUBER FORMULATION ASSESSMENT REPORT
### AUDIT E: STATISTICAL APPROPRIATENESS, SCALE INVARIANCE, AND AUTOREGRESSIVE MECHANICS

**Document ID:** MARISEL-RECON-522-HUBER-ASSESSMENT  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Primary Source:** `ai-engine/src/forecasting/task_5/candidate_models.py` (lines 390–440)  
**Audit Scope:** Code implementation verification, loss scale calibration, autoregressive validity, and future modeling recommendations.

---

### 1. Verification of Declared Implementation

The model `HuberRobustRegressionModel` in `candidate_models.py` was inspected:

```python
def huber_loss(beta: np.ndarray) -> float:
    res = Y - X @ beta
    abs_res = np.abs(res)
    quad = np.minimum(abs_res, self.delta)
    lin = abs_res - quad
    return float(np.sum(0.5 * quad ** 2 + self.delta * lin))
```

1. **Code Execution Integrity:**
   - The code correctly optimizes the declared piecewise Huber loss function.
   - The optimization uses L-BFGS-B via `scipy.optimize.minimize`, starts from `[median(Y), 0.0]`, and converges reliably across all training folds.
   - Non-negativity is enforced on step outputs via `max(0.0, pred)`.
   - **Classification 1 (Implementation Correctness):** **`True`** — The code faithfully implements its declared mathematical formulation.

---

### 2. Statistical Appropriateness of Unstandardized $\delta = 1.345$

In classical robust M-estimation (Huber, 1964; Venables & Ripley, 2002; Hampel et al., 1986), the Huber tuning constant $c = 1.345$ is derived to achieve $95\%$ asymptotic efficiency at the standard normal distribution $\mathcal{N}(0, 1)$.

To achieve scale invariance, the loss must operate on **standardized residuals**:

$$\rho\left(\frac{r_i}{\hat{\sigma}}\right)$$

where $\hat{\sigma}$ is an auxiliary robust estimate of dispersion, typically the median absolute deviation (MAD):

$$\hat{\sigma} = \frac{\text{median}(|r_i - \text{median}(r)|)}{0.6745}$$

#### Forensic Analysis of the MARISEL Formulation:
1. In the MARISEL Task 5 engine, $\delta = 1.345$ was applied directly to **unstandardized raw CPUE residuals** ($r_i = y_{i+1} - [c + \phi y_i]$) measured in **kg/trip**.
2. Historical validation residuals have a standard deviation of $\hat{\sigma} \approx 5.4$ kg/trip, with individual residuals reaching $17.4$ kg/trip (2025-Q3) and the 2022-Q1 leverage pair exceeding $120$ kg/trip.
3. Because the threshold $\delta = 1.345$ is far smaller than the natural scale of the residuals ($\delta \ll \hat{\sigma}$), **almost all non-trivial residuals fall into the linear penalty zone ($|r_i| > 1.345$)**.
4. **Statistical Consequence:**
   The estimator loses its hybrid quadratic-linear character and behaves almost indistinguishably from an **$L_1$ Least Absolute Deviations (LAD) median regression**.
5. **Classification 2 (Scale Appropriateness):** **`False`** — Applying an unstandardized $\delta = 1.345$ to data in kg/trip violates scale invariance and is statistically uncalibrated.

---

### 3. Autoregressive Validity: Why the Slope Collapsed

An autoregressive model of order 1 ($AR(1)$) is theoretically designed to capture temporal serial autocorrelation:
$$y_{t} = c + \phi y_{t-1} + \varepsilon_t$$

When fitted to the MARISEL quarterly data across all 11 rolling training folds, the estimated parameters exhibited extreme degeneracy:
- **Slope:** $\phi \in [-0.0128, -0.0042]$ (mean $\phi = -0.0069$)
- **Intercept:** $c \in [1.11, 2.16]$ (mean $c = 1.48$)

#### Why did $\phi$ collapse to zero?
1. The 2022-Q1 observation ($130.31$ kg/trip) is followed immediately by 2022-Q2 ($0.56$ kg/trip).
2. In the regression design matrix, the first row is $[1, 130.3075]$ targeting $0.5607$.
3. Any non-zero slope $\phi$ creates an immense residual $|0.5607 - (c + \phi \cdot 130.3075)| \approx 130 |\phi|$.
4. Under the linear penalty, the optimizer rapidly suppresses $\phi \to 0$ to minimize loss on this single extreme leverage point.
5. With $\phi \approx 0$, the forecast equation reduces to:
   $$\hat{y}_{t+1} = c + \phi y_t \approx c \approx \text{median}(y)$$
6. **Classification 3 (Meaningful Autoregressive Dependency):** **`False`** — The model does not capture meaningful lag-1 autoregressive dynamics; it is mathematically and functionally equivalent to a robust location estimator.

---

### 4. Classification and Future Modeling Recommendation

| Evaluation Dimension | Determination | Justification |
|---|:---:|---|
| **Code Correctness** | **Verified (`True`)** | L-BFGS-B optimization converges; parameters match training log. |
| **Statistical Scale Appropriateness** | **Flawed (`False`)** | Fixed $\delta = 1.345$ applied to unstandardized residuals in kg/trip. |
| **Autoregressive Dynamics** | **Degenerate (`False`)** | $\phi \approx 0$ driven by 2022-Q1 leverage; acts as robust location estimator. |
| **Exploratory Candidate Status** | **Retained (`True`)** | Retained strictly as an empirical robust baseline alongside Historical Median. |

#### Future Recommendation for Post-Task 5 Modeling:
If an autoregressive robust estimator is pursued in future tasks, it must be formulated with **scale-standardized residuals**:
$$\mathcal{L}(\beta) = \sum \rho\left(\frac{r_i}{\hat{\sigma}_{\text{MAD}}}\right)$$
This should be tested as a separate future candidate (`Scale_Standardized_Huber_AR1`), without overwriting or invalidating historical benchmarks.

# MARISEL SMART CATCH FORECAST
## TASK 5.2.1 — MODEL IMPLEMENTATION AUDIT REPORT
### FORENSIC AUDIT C & E: MATHEMATICAL VERIFICATION OF 10 CANDIDATE FORMULATIONS & HUBER MECHANICS

**Document ID:** MARISEL-AUDIT-521-MODEL-IMPL  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Audit Scope:** Code review, algebraic verification, numerical optimization stability, and paired error analysis across candidate models.

---

### 1. Verification of the 10 Candidate Formulations

All 10 models in [`ai-engine/src/forecasting/task_5/candidate_models.py`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/src/forecasting/task_5/candidate_models.py) were audited:

| # | Model Name | Category | Params | Formulation | Optimization / Fitting | Non-Negativity Handling |
|---|---|---|:---:|---|---|---|
| 1 | `Naive_Persistence` | Baseline | 0 | $\hat{y}_{t+h} = y_t$ | None (carries forward last known value) | Inherits non-negative history |
| 2 | `Historical_Median` | Baseline | 1 | $\hat{y}_{t+h} = \text{median}(y_{1:t})$ | Order statistic on historical fold | Strictly non-negative ($y_i \ge 0$) |
| 3 | `Historical_Mean` | Baseline | 1 | $\hat{y}_{t+h} = \bar{y}_{1:t}$ | Sample mean on historical fold | Strictly non-negative ($y_i \ge 0$) |
| 4 | `Drift_Baseline` | Baseline | 1 | $\hat{y}_{t+h} = y_t + h \cdot \frac{y_t - y_1}{t - 1}$ | Closed-form slope from fold endpoints | Bounded by $\max(0, \hat{y})$ |
| 5 | `Simple_Exponential_Smoothing` | Baseline | 2 | $\hat{y}_{t+h} = \ell_t$, $\ell_k = \alpha y_k + (1-\alpha)\ell_{k-1}$ | 19-point grid search $\alpha \in [0.05, 0.95]$ | Convex combination $\implies \ge 0$ |
| 6 | `Seasonal_Naive_Lag4` | Baseline | 0 | $\hat{y}_{t+h} = y_{t+h-4}$ (recursive fallback) | Direct lag index from fold history | Inherits non-negative history |
| 7 | `AR1_Linear` | Statistical | 2 | $\hat{y}_{t+1} = c + \phi y_t$ | Closed-form OLS via `np.linalg.lstsq` | Bounded by $\max(0, \hat{y})$; $|\phi| \le 0.99$ |
| 8 | `AR1_Log1p` | Statistical | 2 | $\hat{z}_{t+1} = c + \phi z_t$, $z = \log(1+y)$ | Fold-isolated OLS in log space | Inverted via $\max(0, \exp(\hat{z}) - 1)$ |
| 9 | `Ridge_Linear` | ML | 3 | $\hat{y}_{t+1} = \beta_0 + \beta_1 y_t + \beta_2 t$ | Closed-form Ridge: $(X^TX + \lambda I)^{-1} X^TY$ ($\lambda=1.0$) | Intercept unpenalized; bounded by $\max(0, \hat{y})$ |
| 10 | `Huber_Robust_AR1` | Statistical | 2 | $\hat{y}_{t+1} = c + \phi y_t$ | L-BFGS-B minimizing Huber loss ($\delta=1.345$) | Bounded by $\max(0, \hat{y})$; $|\phi| \le 0.99$ |

---

### 2. Forensic Deep-Dive: Huber_Robust_AR1 Mechanics

`Huber_Robust_AR1` was selected in Task 5 as the exploratory champion. An independent mathematical audit revealed the following fundamental mechanics:

#### 2.1 Huber Loss Implementation and Scale Parameterization
The optimization minimizes the loss function:
$$\mathcal{L}(\beta) = \sum_{i=1}^{t-1} \rho_\delta(y_{i+1} - [c + \phi y_i])$$
where:
$$\rho_\delta(r) = \begin{cases} \frac{1}{2} r^2 & \text{if } |r| \le \delta \\ \delta |r| - \frac{1}{2} \delta^2 & \text{if } |r| > \delta \end{cases}$$

**Forensic Observation on Scale:**
- In standard robust statistics (e.g. Huber 1964; Venables & Ripley), the tuning parameter $\delta = 1.345$ is meant to scale standardized residuals $\frac{r_i}{\hat{\sigma}}$, where $\hat{\sigma}$ is a robust estimate of residual scale (e.g. $\text{MAD} / 0.6745$).
- In the implementation, $\delta = 1.345$ is applied directly to **unstandardized raw CPUE residuals** in $\text{kg/trip}$.
- Because the standard deviation of CPUE errors is $\approx 5.4$ kg/trip, and the 2022-Q1 leverage residual exceeds $120$ kg/trip, any error greater than $1.345$ kg/trip enters the linear penalty regime.
- **Consequence:** The estimator operates essentially as an **$L_1$ Least Absolute Deviations (LAD) autoregression** with a narrow quadratic region $[-1.345, +1.345]$.

#### 2.2 Numerical Parameter Estimates across Training Folds
Inspecting [`ai-engine/models/experimental/task_5/model_training_log.csv`](file:///d:/02_Programming/Project%20Asik%20MARISEL/ai-engine/models/experimental/task_5/model_training_log.csv) across all rolling training folds for Scenario A ($w_{\text{min}}=8$):

| Origin Period | Training Size ($t$) | Fitted Intercept ($c$) | Fitted AR Slope ($\phi$) | Optimization Status |
|---|:---:|:---:|:---:|:---:|
| 2023-Q4 | 8 | 2.1613 | -0.0128 | Converged (L-BFGS-B) |
| 2024-Q1 | 9 | 1.6231 | -0.0084 | Converged |
| 2024-Q2 | 10 | 1.5183 | -0.0076 | Converged |
| 2024-Q3 | 11 | 1.3398 | -0.0062 | Converged |
| 2024-Q4 | 12 | 1.1772 | -0.0048 | Converged |
| 2025-Q1 | 13 | 1.1117 | -0.0042 | Converged |
| 2025-Q2 | 14 | 1.2840 | -0.0057 | Converged |
| 2025-Q3 | 15 | 1.4490 | -0.0066 | Converged |
| 2025-Q4 | 16 | 1.5804 | -0.0065 | Converged |
| 2026-Q1 | 17 | 1.4190 | -0.0052 | Converged |
| 2026-Q2 | 18 | 1.5853 | -0.0068 | Converged |

**Critical Insight:**
1. Across all 11 evaluation folds, the slope coefficient $\phi$ is **virtually zero** ($-0.013 \le \phi \le -0.004$).
2. Why is $\phi \approx 0$? Because the first training observation (2022-Q1) has $y_0 = 130.31$ kg/trip while the next observation is $y_1 = 0.56$ kg/trip. In the lag design matrix, $X = [1, 130.31]$ and $Y = 0.56$. Any non-trivial slope $\phi$ creates an immense linear penalty $\delta |\phi \cdot 130.31|$.
3. To minimize total linear loss, the optimization drives $\phi \to 0$ and places the intercept $c$ near the median of $Y$ ($\approx 1.1 - 2.1$ kg/trip).
4. **Conclusion:** `Huber_Robust_AR1` is **not learning dynamic autoregressive serial dependency**; rather, it is functionally operating as a **regularized robust location estimator**, generating predictions almost identical to `Historical_Median`.

---

### 3. Paired Error Analysis: Huber vs. Historical Median

Because the aggregate difference between `Huber_Robust_AR1` ($\text{MAE} = 2.9773$) and `Historical_Median` ($\text{MAE} = 3.0183$) is only **$0.0410$ kg/trip**, an origin-by-origin paired error analysis was conducted on Scenario A ($w=8, h=1$):

| Target Period | Actual CPUE | Huber Pred | Huber \|Error\| | Median Pred | Median \|Error\| | Difference (Huber - Median) | Origin Winner |
|---|---:|---:|---:|---:|---:|---:|:---:|
| **2024-Q1** | 0.5113 | 2.1513 | 1.6400 | 2.0743 | 1.5630 | +0.0770 | **Median** |
| **2024-Q2** | 1.2034 | 1.6188 | 0.4154 | 0.7779 | 0.4255 | -0.0101 | **Huber** |
| **2024-Q3** | 0.4676 | 1.5092 | 1.0416 | 0.9907 | 0.5231 | +0.5185 | **Median** |
| **2024-Q4** | 0.2319 | 1.3369 | 1.1050 | 0.7779 | 0.5460 | +0.5590 | **Median** |
| **2025-Q1** | 0.6672 | 1.1760 | 0.5088 | 0.7766 | 0.1094 | +0.3994 | **Median** |
| **2025-Q2** | 5.6176 | 1.1089 | 4.5087 | 0.7753 | 4.8423 | -0.3336 | **Huber** |
| **2025-Q3** | 18.1461 | 1.2522 | 16.8939 | 0.7766 | 17.3695 | -0.4756 | **Huber** |
| **2025-Q4** | 2.6044 | 1.3288 | 1.2756 | 0.7779 | 1.8265 | -0.5509 | **Huber** |
| **2026-Q1** | 0.0000 | 1.5634 | 1.5634 | 0.9907 | 0.9907 | +0.5727 | **Median** |
| **2026-Q2** | 4.2125 | 1.4190 | 2.7935 | 0.7779 | 3.4346 | -0.6411 | **Huber** |
| **2026-Q3** | 2.5611 | 1.5568 | 1.0043 | 0.9907 | 1.5705 | -0.5662 | **Huber** |

#### Statistical Evaluation of the Paired Differences:
1. **Head-to-Head Tally:**
   - Huber achieves lower error on **6 origins** (2024-Q2, 2025-Q2, 2025-Q3, 2025-Q4, 2026-Q2, 2026-Q3).
   - Historical Median achieves lower error on **5 origins** (2024-Q1, 2024-Q3, 2024-Q4, 2025-Q1, 2026-Q1).
2. **Median Paired Difference:** Only **$-0.0101$ kg/trip**.
3. **Statistical Significance Test:**
   - A two-sided non-parametric sign test on 6 wins vs 5 losses yields a $p$-value of:
     $$p = 2 \times \sum_{k=6}^{11} \binom{11}{k} (0.5)^{11} = 1.0000$$
   - A Wilcoxon signed-rank test yields $W = 31.0$, $p \approx 0.898$.
4. **Audit Finding:** There is **no statistically significant difference** between `Huber_Robust_AR1` and `Historical_Median`. Calling Huber a definitive champion over Median was an analytical overstatement. The two models are **practically competitive sibling baselines**.

# MARISEL SMART CATCH FORECAST
## TASK 5.2.1 — MULTI-HORIZON RECURSIVE FORECASTING AUDIT REPORT
### FORENSIC AUDIT F: RECURSIVE STEP ALIGNMENT, SAMPLE ATTRITION & COHORT BALANCING

**Document ID:** MARISEL-AUDIT-521-MULTI-HORIZON  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Audit Scope:** Multi-step recursive forecast logic, validation sample size attrition across horizons, and comparative analysis of unbalanced vs. balanced multi-horizon cohorts.

---

### 1. Step-by-Step Recursive Forecast Verification

The recursive multi-step forecasting engine was verified across all 10 candidate models:

$$\hat{y}_{t+h|t} = f(\hat{y}_{t+h-1|t})$$

1. **Intermediate Value Integrity:**
   - At no point during multi-step forecasting were intermediate actual values substituted into lag inputs.
   - For example, when evaluating at origin 2024-Q4 ($t=12$) for horizon $h=3$ (target 2025-Q3), the lag inputs used model projections $\hat{y}_{t+1|t}$ (for 2025-Q1) and $\hat{y}_{t+2|t}$ (for 2025-Q2).
   - The recursive path is strictly self-contained and free of lookahead contamination.
2. **Domain Non-Negativity:**
   - Every intermediate recursive step passed through `max(0.0, pred_val)` before being fed to subsequent horizons, ensuring no negative intermediate artifacts propagated into longer horizons.

---

### 2. Validation Sample Size Attrition ($N_h$)

Because the series contains $T=19$ complete quarters, projecting $h$ steps ahead requires $t + h \le 19$. As horizon $h$ increases, the number of eligible chronological evaluation origins rapidly shrinks:

| Initial Training Window ($w_{\text{min}}$) | $h=1$ ($N_1$) | $h=2$ ($N_2$) | $h=3$ ($N_3$) | $h=4$ ($N_4$) | $h=5$ ($N_5$) | Sample Size Attrition |
|---|:---:|:---:|:---:|:---:|:---:|:---:|
| **$w_{\text{min}} = 8$** (Scenario A) | 11 | 10 | 9 | 8 | **7** | $-36.4\%$ |
| **$w_{\text{min}} = 8$** (Scenario B) | 10 | 9 | 8 | 7 | **6** | $-40.0\%$ |
| **$w_{\text{min}} = 8$** (Scenario B2) | 9 | 8 | 8 | 7 | **6** | $-33.3\%$ |
| **$w_{\text{min}} = 10$** (Scenario A) | 9 | 8 | 7 | 6 | **5** | $-44.4\%$ |
| **$w_{\text{min}} = 12$** (Scenario A) | 7 | 6 | 5 | 4 | **3** | $-57.1\%$ |
| **$w_{\text{min}} = 12$** (Scenario B/B2) | 6/5 | 5/4 | 4/4 | 3/3 | **2** | **$-66.7\%$** |

#### Forensic Implication:
At horizon $h=5$, evaluating predictive performance across only **3 to 7 observations** (and as few as **2 observations** under $w=12$) provides virtually zero statistical power. A single outlier in that tiny cohort drastically shifts error metrics.

---

### 3. The Multi-Horizon Cohort Distortion: Unbalanced vs. Balanced Analysis

In Task 5, an "average multi-horizon MAE ($h=1..5$)" was reported:
- `Huber_Robust_AR1`: $3.5269$ kg/trip
- `Historical_Median`: $3.6453$ kg/trip
- `Naive_Persistence`: $4.7701$ kg/trip

This reported metric was computed by taking an **unweighted arithmetic mean of horizon-specific MAEs**, where each horizon was evaluated on a **different set of origins**:
- $h=1$ averaged 11 origins (2023-Q4 through 2026-Q2)
- $h=2$ averaged 10 origins
- $h=3$ averaged 9 origins
- $h=4$ averaged 8 origins
- $h=5$ averaged 7 origins (2023-Q4 through 2025-Q2)

#### 3.1 Why the Unbalanced Average Distorts Model Superiority
1. The later origins (2025-Q3, 2025-Q4, 2026-Q1, 2026-Q2) contained severe quarterly volatility:
   - 2025-Q3 actual jumped to **$18.1461$ kg/trip**.
   - 2025-Q4 actual plunged back to **$2.6044$ kg/trip**.
   - 2026-Q1 dropped to **$0.0000$ kg/trip**.
2. `Naive_Persistence` carries the immediate last observation forward. At origin 2025-Q3, it projected $18.1461$ into 2025-Q4 (actual $2.6044$), making an absolute error of **$15.5417$ kg/trip**!
3. Because this late-period spike was present in $h=1$ ($N=11$) but **could not physically be evaluated in $h=5$ ($N=7$)**, the unbalanced average severely penalizes Naive Persistence at short horizons while giving longer horizons a calmer evaluation cohort.

#### 3.2 Controlled Audit: The Balanced Cohort Benchmark
To perform a methodologically sound comparison, we isolated the **balanced cohort of 7 common origins** (2023-Q4 through 2025-Q2) where all 5 horizons ($h=1, 2, 3, 4, 5$) are simultaneously observable:

| Candidate Model | Horizon 1 MAE ($N=7$) | Horizon 5 MAE ($N=7$) | **Balanced Cohort Avg MAE ($h=1..5$)** | Unbalanced Reported Avg |
|---|---:|---:|---:|---:|
| **`Naive_Persistence`** | **2.8349** | 4.4472 | **3.9279** | 4.7701 |
| **`Simple_Exponential_Smoothing`** | 2.9164 | 4.4609 | **3.9318** | 4.7235 |
| **`AR1_Log1p`** | 3.8852 | 4.0443 | **3.9632** | 3.4788 |
| **`Huber_Robust_AR1`** | 3.7305 | 4.1354 | **3.9729** | 3.5269 |
| **`Historical_Median`** | 3.6255 | 4.4610 | **3.9993** | 3.6453 |
| `AR1_Linear` | 4.1039 | 3.7527 | 4.0012 | 3.4288 |
| `Drift_Baseline` | 3.8350 | 4.8298 | 4.2516 | 4.0887 |
| `Seasonal_Naive_Lag4` | 4.8018 | **2.7967** | 4.2643 | 4.7861 |
| `Ridge_Linear` | 4.2621 | 4.4946 | 4.6620 | 4.5602 |
| `Historical_Mean` | 12.2972 | 10.2221 | 11.4226 | 10.7466 |

#### 3.3 Critical Audit Findings:
1. **Naive Persistence Outperforms at $h=1$ on Common Cohort:**
   On the balanced cohort, `Naive_Persistence` achieves an $h=1$ MAE of **$2.8349$ kg/trip**, outperforming both `Huber_Robust_AR1` ($3.7305$ kg/trip) and `Historical_Median` ($3.6255$ kg/trip).
2. **Equivalence Across Top 5 Models on Multi-Horizon Average:**
   On the balanced cohort, the multi-horizon average MAEs for the top five models fall within a razor-thin band of **$3.928$ to $3.999$ kg/trip** (a spread of less than $0.07$ kg/trip).
3. **Methodological Conclusion:**
   The apparent decisive multi-horizon superiority of Huber AR(1) over Naive Persistence in Task 5 was an **artifact of cohort composition differences across horizons**, rather than consistent multi-step predictive superiority.

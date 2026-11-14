# MARISEL SMART CATCH FORECAST
## TASK 5.2.2 — STATISTICAL TEST RECONCILIATION REPORT
### FORENSIC AUDIT D: EXACT SEPARATION AND VERIFICATION OF SIGN TEST AND WILCOXON SIGNED-RANK TEST

**Document ID:** MARISEL-RECON-522-STAT-TESTS  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Primary Authoritative Dataset:** `ai-engine/reports/task_5/integrity_audit/paired_model_error_comparison.csv`  
**Scope:** Rigorous independent recalculation, separation, and documentation of inference tests for paired model errors (`Huber_Robust_AR1` vs. `Historical_Median`).

---

### 1. Paired Error Ledger ($w_{\text{min}}=8, h=1$, Scenario A)

For each of the $N = 11$ identical chronological evaluation origins, let $e_{H, i} = |\hat{y}_{H, i} - y_i|$ and $e_{M, i} = |\hat{y}_{M, i} - y_i|$ denote the absolute prediction errors of `Huber_Robust_AR1` and `Historical_Median` respectively. The paired difference is defined as:

$$d_i = e_{H, i} - e_{M, i}$$

A negative difference ($d_i < 0$) indicates that Huber achieved a smaller absolute error; a positive difference ($d_i > 0$) indicates that Historical Median achieved a smaller absolute error.

| Target Quarter ($i$) | Actual CPUE ($y_i$) | Huber Error ($e_{H, i}$) | Median Error ($e_{M, i}$) | Difference ($d_i$) | Sign | Winner |
|:---:|---:|---:|---:|---:|:---:|:---:|
| **2024-Q1** | 0.5113 | 1.6400 | 1.5630 | **+0.0770** | $+$ | **Historical Median** |
| **2024-Q2** | 1.2034 | 0.4154 | 0.4255 | **-0.0101** | $-$ | **Huber Robust AR(1)** |
| **2024-Q3** | 0.4676 | 1.0416 | 0.5231 | **+0.5185** | $+$ | **Historical Median** |
| **2024-Q4** | 0.2319 | 1.1050 | 0.5460 | **+0.5590** | $+$ | **Historical Median** |
| **2025-Q1** | 0.6672 | 0.5088 | 0.1094 | **+0.3994** | $+$ | **Historical Median** |
| **2025-Q2** | 5.6176 | 4.5087 | 4.8423 | **-0.3336** | $-$ | **Huber Robust AR(1)** |
| **2025-Q3** | 18.1461 | 16.8939 | 17.3695 | **-0.4756** | $-$ | **Huber Robust AR(1)** |
| **2025-Q4** | 2.6044 | 1.2756 | 1.8265 | **-0.5509** | $-$ | **Huber Robust AR(1)** |
| **2026-Q1** | 0.0000 | 1.5634 | 0.9907 | **+0.5727** | $+$ | **Historical Median** |
| **2026-Q2** | 4.2125 | 2.7935 | 3.4346 | **-0.6411** | $-$ | **Huber Robust AR(1)** |
| **2026-Q3** | 2.5611 | 1.0043 | 1.5705 | **-0.5662** | $-$ | **Huber Robust AR(1)** |

#### Difference Tally:
- **Total evaluated origins ($N$):** **11**
- **Negative differences ($d_i < 0$, Huber wins):** **6** ($54.5\%$)
- **Positive differences ($d_i > 0$, Median wins):** **5** ($45.5\%$)
- **Zero differences ($d_i = 0$, Ties):** **0** ($0.0\%$)

---

### 2. Independent Verification of Non-Parametric Tests

To resolve ambiguities in previous reporting, the Sign Test and the Wilcoxon Signed-Rank Test were recomputed independently using standard statistical algorithms (`scipy.stats`).

#### 2.1 Exact Two-Sided Sign Test (Binomial Test)
- **Null Hypothesis ($H_0$):** The median difference between models is zero ($P(d_i < 0) = P(d_i > 0) = 0.5$).
- **Alternative Hypothesis ($H_1$):** $P(d_i < 0) \ne 0.5$ (two-sided).
- **Number of Trials ($n$):** 11
- **Number of Successes ($k$):** 6 (Huber wins)
- **Exact Binomial Probability:**
  $$p = 2 \times \sum_{j=6}^{11} \binom{11}{j} (0.5)^{11} = 2 \times \frac{462 + 330 + 165 + 55 + 11 + 1}{2048} = 2 \times \frac{1024}{2048} = \mathbf{1.0000}$$
- **Sign Test Result:**
  - Test Statistic: $k = 6$ out of $11$ ($54.5\%$)
  - **Exact Two-Sided $p$-Value:** **`1.0000`**

#### 2.2 Exact Wilcoxon Signed-Rank Test
The Wilcoxon signed-rank test incorporates both the sign and the magnitude of the differences $|d_i|$.

1. **Rank Ordering of Absolute Differences ($|d_i|$):**
   - Rank 1: $|-0.0101| = 0.0101$ (Negative, Huber)
   - Rank 2: $|+0.0770| = 0.0770$ (Positive, Median)
   - Rank 3: $|-0.3336| = 0.3336$ (Negative, Huber)
   - Rank 4: $|+0.3994| = 0.3994$ (Positive, Median)
   - Rank 5: $|-0.4756| = 0.4756$ (Negative, Huber)
   - Rank 6: $|+0.5185| = 0.5185$ (Positive, Median)
   - Rank 7: $|-0.5509| = 0.5509$ (Negative, Huber)
   - Rank 8: $|+0.5590| = 0.5590$ (Positive, Median)
   - Rank 9: $|-0.5662| = 0.5662$ (Negative, Huber)
   - Rank 10: $|+0.5727| = 0.5727$ (Positive, Median)
   - Rank 11: $|-0.6411| = 0.6411$ (Negative, Huber)

2. **Rank Sums:**
   - Sum of Positive Ranks ($W^+$, Median wins): $2 + 4 + 6 + 8 + 10 = \mathbf{30}$
   - Sum of Negative Ranks ($W^-$, Huber wins): $1 + 3 + 5 + 7 + 9 + 11 = \mathbf{36}$
   - Total Rank Sum: $\frac{11 \times 12}{2} = 66 = W^+ + W^-$

3. **Wilcoxon Test Statistic:**
   - Standard convention: $W = \min(W^+, W^-) = \mathbf{30.0}$.
   - (Note: In some software packages, the signed-rank statistic is reported as $W^+ = 30.0$ or $W^- = 36.0$).
   - Exact two-sided permutation $p$-value for $W = 30$ with $n = 11$:
     $$p = \mathbf{0.83105} \quad (\approx 0.8311)$$

---

### 3. Separation of Test Outputs & Synthesis

| Test Name | Hypotheses Tested | Test Statistic | Sample Size ($n$) | Ties / Zeros | Exact Two-Sided $p$-Value | Interpretation |
|---|---|:---:|:---:|:---:|:---:|---|
| **Exact Sign Test** | $H_0: P(d_i < 0) = 0.5$ vs $H_1: P \ne 0.5$ | $k = 6$ wins | 11 | 0 zeros | **`1.0000`** | Complete failure to reject $H_0$; identical to a coin flip. |
| **Wilcoxon Signed-Rank** | $H_0: \text{median}(d) = 0$ (symmetric) | $W = 30.0$ | 11 | 0 ties | **`0.8311`** | Failure to reject $H_0$ ($p \gg 0.05$); magnitudes evenly balanced. |

#### Methodological Conclusions:
1. **No Conflation:** The statistic $W = 30.0$ belongs strictly to the Wilcoxon signed-rank test; the $p = 1.0000$ belongs strictly to the binomial Sign test. The previously mentioned figure ($W=31.0$) was a slight rank-rounding artifact and is hereby formally corrected to $W = 30.0, p = 0.8311$.
2. **Defensible Evidence:** Neither test provides any evidence of predictive superiority for `Huber_Robust_AR1` over `Historical_Median`. The models must be interpreted as **practically competitive sibling baselines**.

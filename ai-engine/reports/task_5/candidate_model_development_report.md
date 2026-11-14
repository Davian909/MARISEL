# MARISEL SMART CATCH FORECAST
## TASK 5.1 — CANDIDATE CPUE MODEL DEVELOPMENT REPORT

**Document ID:** MARISEL-51-MODEL-DEV-REPORT  
**Date:** 2026-11-09  
**Target Variable:** Provisional Quarterly CPUE (*Selaroides leptolepis*)  
**Policy Standard:** Parsimony First; Chronological Expanding-Window Validation  

---

### 1. Conceptual Framework & Parsimonious Modeling Strategy

The MARISEL fisheries dataset possesses 19 calendar-complete quarterly observations (2022-Q1 to 2026-Q3). Modeling a 19-point time series requires extreme mathematical parsimony.

Candidate models are restricted to low-parameter formulations that avoid overfitting, respect non-negativity ($	ext{CPUE} \ge 0$), and can be evaluated chronologically without data leakage.

```mermaid
flowchart TD
    Dataset["Quarterly CPUE Time Series
(19 complete quarters: 2022-Q1 to 2026-Q3)"] --> Baselines["Mandatory Baselines (0-2 params)"]
    Dataset --> ParsimoniousML["Parsimonious Statistical/ML (2-3 params)"]
    
    Baselines --> M1["Naive Persistence (y_t)"]
    Baselines --> M2["Historical Median"]
    Baselines --> M3["Historical Mean"]
    Baselines --> M4["Drift Baseline"]
    Baselines --> M5["Simple Exponential Smoothing"]
    Baselines --> M6["Seasonal Naive (Lag 4)"]
    
    ParsimoniousML --> M7["AR(1) Linear / Log1p"]
    ParsimoniousML --> M8["Ridge Regression (Lag 1 + Trend)"]
    ParsimoniousML --> M9["Huber Robust AR(1)"]
```

---

### 2. Candidate Model Specifications

| Model Name | Category | Parameters | Required Observations | Mathematical Formulation | Recursive Multi-Step Strategy |
| :--- | :--- | :---: | :---: | :--- | :--- |
| **Naive Persistence** | Baseline | 0 | $\ge 1$ | $\hat{y}_{t+h} = y_t$ | Freezes last known observation across all $h$. |
| **Historical Median** | Baseline | 1 | $\ge 1$ | $\hat{y}_{t+h} = 	ext{median}(y_1 \dots y_t)$ | Constant forecast at historical sample median. Highly robust to outliers. |
| **Historical Mean** | Baseline | 1 | $\ge 1$ | $\hat{y}_{t+h} = rac{1}{t}\sum_{i=1}^t y_i$ | Constant forecast at historical sample mean. Severely distorted by 2022-Q1 spike. |
| **Drift Baseline** | Baseline | 1 | $\ge 2$ | $\hat{y}_{t+h} = \max(0, y_t + h rac{y_t - y_1}{t-1})$ | Linear slope extrapolation bounded at zero. |
| **Simple Exponential Smoothing** | Baseline | 2 | $\ge 3$ | $l_t = lpha y_t + (1-lpha) l_{t-1}$ | Flat forecast at final level $l_t$ ($lpha$ fitted via training grid search). |
| **Seasonal Naive (Lag 4)** | Baseline | 0 | $\ge 4$ | $\hat{y}_{t+h} = y_{t+h-4}$ | Repeats same quarter of prior year; recursive if $h > 4$. |
| **AR(1) Linear** | Statistical | 2 | $\ge 4$ | $y_k = c + \phi y_{k-1}$ | $\hat{y}_{t+h} = \max(0, c + \phi \hat{y}_{t+h-1})$ fitted via OLS. |
| **AR(1) Log1p** | Statistical | 2 | $\ge 4$ | $	ilde{y}_k = c + \phi 	ilde{y}_{k-1}$ | Fits on $\log(1+y)$, predicts $\hat{	ilde{y}}$, inverts via $\exp(\hat{	ilde{y}})-1$. |
| **Ridge Linear** | Machine Learning | 3 | $\ge 5$ | $y_k = eta_0 + eta_1 y_{k-1} + eta_2 k$ | Recursive autoregression with linear time trend and L2 penalty ($\lambda=1.0$). |
| **Huber Robust AR(1)** | Statistical | 2 | $\ge 4$ | $\min_{c,\phi} \sum ho_\delta(y_k - (c + \phi y_{k-1}))$ | AR(1) fitted via Huber loss ($\delta=1.345$) to resist 2022-Q1 leverage. |

---

### 3. Justification for Model Exclusions

The following complex architectures were evaluated for inclusion and formally **excluded**:

1. **Random Forest & Ensemble Trees:**
   - *Reason for Exclusion:* Tree bagging requires substantial sample diversity. With $N \le 19$, bootstrap samples duplicate identical points, resulting in arbitrary step functions and extreme variance.
2. **Gradient Boosted Trees (XGBoost / LightGBM):**
   - *Reason for Exclusion:* Requires gradient and hessian estimation with extensive hyperparameter tuning (learning rate, depth, min child weight) that cannot be validated on 19 points without severe data leakage.
3. **Deep Learning (LSTM / GRU / RNN):**
   - *Reason for Exclusion:* Recurrent neural networks contain hundreds to thousands of weights. Parameter identification on a 19-step time series is impossible and represents severe methodology malpractice.
4. **SARIMAX with Environmental Exogenous Features:**
   - *Reason for Exclusion:* User architectural boundary strictly defers environmental AI and raster processing to the Hotspell phase. No unverified environmental predictors may enter Task 5 models.

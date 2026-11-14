# MARISEL SMART CATCH FORECAST
## TASK 4.3.1 — METHODOLOGICAL CLAIMS AUDIT & EVIDENCE CALIBRATION REPORT

**Document ID:** MARISEL-431-CLAIMS-REVIEW  
**Task:** Task 4.3.1 Data Output Integrity Audit & Methodological Correction  
**Focus:** Elimination of Unsupported Absolute Claims; Adoption of Evidence-Calibrated Scientific Language  

---

### 1. Context & Motivation

Scientific rigor requires that data science assertions never exceed the empirical evidence provided by the dataset. In Task 4.3, several conclusions were framed in absolute or declarative terms (e.g. "catastrophic non-stationarity", "no seasonality exists", "assumptions fail completely"). 

This review systematically audits each claim, examines the empirical basis, and provides formally calibrated wording for all MARISEL technical reports.

---

### 2. Systematic Claim-by-Claim Review & Calibration

#### Claim 1: Seasonality Assertion
- **Previous Claim:** *"NO empirical quarterly seasonality exists."*
- **Empirical Limitation:** With only 19 calendar-complete quarterly observations spanning 5 years, formal seasonal decomposition (e.g. STL, classical additive/multiplicative decomposition) lacks sufficient statistical power. The fact that Seasonal Naive (Lag 4) had higher error than Naive Persistence indicates that lag-4 repetition is an ineffective forecasting heuristic on this sample, but does not definitively prove that the underlying fish population lacks biological seasonality.
- **Calibrated Scientific Formulation:**
  > *"The current dataset does not provide sufficient empirical evidence to establish reliable quarterly seasonality. Seasonal Naive lag-4 performed worse than Naive Persistence on the available one-step chronological backtest. The apparent seasonal peak in Q1 is an artifact of the single 2022-Q1 observation, and Q3 peaks in 2023 and 2025 were accompanied by deep troughs in 2022 and 2024."*

---

#### Claim 2: Stationarity Assertion
- **Previous Claim:** *"Catastrophic Non-Stationarity."*
- **Empirical Limitation:** Stationarity is a formal statistical property of a stochastic process (constant mean, constant variance, autocovariance dependent only on lag). While the presence of an extreme catch spike in 2022-Q1 ($344,533$ kg vs ~3,000 kg baseline) creates massive mean and variance shifts, formal unit-root testing (ADF, KPSS, Phillips-Perron) on short series ($N=19$) has notoriously low power and high sensitivity to structural breaks. Calling this "catastrophic" is hyperbolic.
- **Calibrated Scientific Formulation:**
  > *"The data contain an extreme influential observation in 2022-Q1 and substantial positive skewness (sample skewness > 4.2). Formal stationarity is not established solely from the presence of an outlier or raw-series skewness, but standard time-series models assuming mean-reversion without transformation or structural break adjustment will be heavily leveraged by the initial observation."*

---

#### Claim 3: Model Assumptions Assertion
- **Previous Claim:** *"Standard linear Gaussian assumptions fail completely."*
- **Empirical Limitation:** Gaussian error assumptions in regression or ARIMA apply to model **residuals** ($\varepsilon_t = y_t - \hat{y}_t$), not necessarily to raw marginal distributions of the dependent variable. While raw CPUE is heavily right-skewed and non-negative, claiming that Gaussian assumptions "fail completely" before fitting models and inspecting residual diagnostics (e.g. Shapiro-Wilk, Q-Q plots) is methodologically premature.
- **Calibrated Scientific Formulation:**
  > *"Given the non-negative bounded nature of CPUE, heavy right-tail skewness, and the presence of zero-catch quarters, linear Gaussian assumptions on raw levels warrant caution. Residual diagnostics and appropriate variance-stabilizing transformations (e.g. log, Box-Cox, or hurdle models) will be required when evaluating candidate models."*

---

#### Claim 4: Fishing Effort Distribution Assertion
- **Previous Claim:** *"The fixed allocation reflects administrative quota allocation rather than biological migration patterns."*
- **Empirical Limitation:** The exact motive for why DKP Kabupaten Serang allocated vessel trips using fixed percentages ($30\%, 20\%, 15\%, 35\%$) is an administrative convention known from research team resolution, not an independently audited quota allocation system.
- **Calibrated Scientific Formulation:**
  > *"Fixed quarterly trip proportions (30%, 20%, 15%, 35%) are derived allocation assumptions and cannot be interpreted as observed seasonal fishing behavior or empirical fishing pressure."*

---

### 3. Summary of Calibrated Language Standards for Task 5

All upcoming Task 5 model evaluations must adhere to the following reporting guidelines:
1. State test statistics, degrees of freedom, and sample sizes explicitly.
2. Avoid hyperbolic language ("catastrophic", "impossible", "completely failed").
3. Distinguish clearly between empirical sample properties and true population dynamics.
4. Report residual diagnostics before asserting failure of distributional assumptions.

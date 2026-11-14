# MARISEL SMART CATCH FORECAST
## Task 1 Deliverable E: Forecasting Feasibility Report

- **Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)
- **Study Area:** Waters around Pulau Sangiang, Banten, Indonesia
- **Module:** AI Engine — Smart Catch Forecast
- **Audit Date:** November 7, 2026
- **Auditor:** Senior Data Analyst & Machine Learning Data Auditor

---

### 1. Executive Summary on Feasibility

The core objective of the MARISEL Smart Catch Forecast module is to project yellowstripe scad (*Selaroides leptolepis*) CPUE one year ahead, with an intended feature to provide quarterly forecasts (Q1, Q2, Q3, Q4).

Based on the audit of the consolidated dataset (`semua tahun.xlsx`), the available research data comprises exactly **five annual observations ($N = 5$)** from 2022 to 2026, with **zero quarterly or monthly records**.

#### Feasibility Matrix

| Forecasting Scope | Feasibility Level | Statistical Justification & Risk Rating |
| :--- | :---: | :--- |
| **A. Historical Annual CPUE Analysis** | **FEASIBLE** | Descriptive statistical profiling, historical trajectory plotting, and relative volatility analysis are fully supported. |
| **B. Exploratory Annual Forecasting** | **CONDITIONALLY FEASIBLE** | Feasible only via simple, non-parametric heuristic baselines (e.g., Naive / Drift model) with wide confidence intervals. |
| **C. Reliable Annual Forecasting** | **NOT FEASIBLE** | $N=5$ yields only 3 statistical degrees of freedom; incapable of supporting statistically robust parameter estimation or out-of-sample testing. |
| **D. Reliable Quarterly Forecasting** | **STRICTLY NOT FEASIBLE** | No empirical quarterly data exists. Any division or interpolation of annual data into quarters constitutes scientific fabrication. |
| **E. Naive Baseline Forecasting** | **FEASIBLE & RECOMMENDED** | Persistence model ($\hat{y}_{t+1} = y_t$) or Moving Average provides an honest, transparent benchmark without false precision. |
| **F. SARIMAX Modeling** | **UNSUITABLE / NOT FEASIBLE** | Requires seasonal cycles ($s$) and $N \ge 30-50$ steps. With $N=5$, estimating even 2 parameters causes mathematical over-parameterization. |
| **G. Random Forest Regressor** | **UNSUITABLE / NOT FEASIBLE** | Decision tree ensembles collapse on tabular data with $N=5$ (or $N=4$ after 1 lag). Pure memorization / extreme overfitting. |
| **H. XGBoost Regressor** | **UNSUITABLE / NOT FEASIBLE** | Gradient boosting requires iterative residual optimization across validation splits. Fails completely with $N \le 5$. |

---

### 2. Statistical Limitations of Sample Size $N = 5$

In statistical learning theory and econometrics (Hastie, Tibshirani, & Friedman, 2009; Hyndman & Athanasopoulos, 2021), sample size dictates model capacity:

1. **Degrees of Freedom ($df$):**
   - A dataset with $N = 5$ points possesses total degrees of freedom $df = 4$.
   - Fitting a standard linear trend line ($y = \beta_0 + \beta_1 t$) consumes 2 degrees of freedom, leaving $df = 3$ for residual variance estimation.
   - Adding a single environmental predictor (e.g. Sea Surface Temperature) reduces residual degrees of freedom to $df = 2$.
   - Adding a second environmental predictor (e.g. Chlorophyll-a) leaves $df = 1$.
   - Under $df \le 2$, $t$-statistics and $p$-values are statistically meaningless, and standard errors diverge.

2. **Validation Impossibility:**
   - Standard train/test splits (e.g. 80/20) allocate **4 points to training and 1 point to testing**.
   - Evaluating a model on $N_{\text{test}} = 1$ point produces degenerate metrics:
     - Root Mean Squared Error (RMSE) and Mean Absolute Error (MAE) reduce to a single absolute residual.
     - Coefficient of Determination ($R^2$) is undefined or meaningless on a single point.
   - K-fold cross-validation ($k=5$) or time-series rolling cross-validation cannot converge meaningfully.

3. **High Volatility in Target Series:**
   - 2022: $40.51 \text{ kg/trip}$
   - 2023: $2.36 \text{ kg/trip}$
   - 2024: $0.85 \text{ kg/trip}$
   - 2025: $1.39 \text{ kg/trip}$
   - 2026: $3.47 \text{ kg/trip}$
   - The series exhibits a massive 98% collapse between 2022 and 2024, followed by a slight rebound in 2026. The coefficient of variation ($\text{CV} = \sigma / \mu$) exceeds $177\%$. With $N=5$, this non-stationary shock cannot be decomposed into trend, cycle, or noise.

---

### 3. Evaluation of Candidate Algorithms

#### 1. Naive Forecast / Persistence Model
- **Mechanism:** $\hat{y}_{t+1} = y_t$ (or Drift Naive: $\hat{y}_{t+1} = y_t + \frac{y_t - y_1}{t-1}$).
- **Suitability:** **HIGH (as Baseline).**
- **Pros:** Does not overfit, requires zero parameter tuning, transparent to stakeholders, mathematically defensible.
- **Cons:** Does not incorporate environmental predictors or structural shifts.

#### 2. SARIMAX (Seasonal AutoRegressive Integrated Moving Average with eXogenous regressors)
- **Mechanism:** $\text{ARIMA}(p, d, q) \times (P, D, Q)_s + \beta X_t$.
- **Suitability:** **COMPLETELY UNSUITABLE.**
- **Why:**
  - Seasonality parameter $s$: Quarterly data requires $s=4$, needing at least 3–4 full annual cycles ($N \ge 12-16$ quarterly points). With zero quarterly points, seasonal modeling is mathematically impossible.
  - Box-Jenkins parameter estimation requires $N \ge 30-50$ observations for Autocorrelation (ACF) and Partial Autocorrelation (PACF) stationarity checks.
  - Estimating an $\text{ARIMA}(1,1,1)$ requires 3 parameters. Fitting 3 parameters on $N=5$ consumes all available degrees of freedom, creating an exact algebraic interpolation rather than a predictive model.

#### 3. Random Forest & XGBoost Regressors
- **Mechanism:** Ensembles of bootstrapped decision trees and gradient-boosted trees.
- **Suitability:** **COMPLETELY UNSUITABLE.**
- **Why:**
  - Tree algorithms require a tabular feature matrix $X \in \mathbb{R}^{n \times p}$.
  - To predict CPUE using 1-year lag ($y_{t-1}$), the effective sample size shrinks from $N=5$ to $N=4$.
  - With 4 training samples, a single decision tree with depth $\ge 2$ will isolate each training row into its own leaf node, producing 100% training accuracy ($R^2 = 1.0$) through pure memorization.
  - Gradient boosting cannot compute meaningful second-order gradients (Hessian) or calculate validation loss for early stopping with 4 samples.
  - Any reported accuracy metric (e.g. "95% accuracy") derived from Random Forest or XGBoost on this dataset would be a false artifact of severe overfitting.

---

### 4. Feasibility of Four-Quarter Forecasting (Q1–Q4)

The project prompt specifies:
- *Q1: January–March*
- *Q2: April–June*
- *Q3: July–September*
- *Q4: October–December*

> [!CAUTION]
> **Scientific Integrity & Anti-Fabrication Rule:**
> There are **ZERO quarterly records** in the research dataset.
> Dividing the annual forecast by 4 (or applying arbitrary synthetic percentage splits such as 25%/25%/25%/25% or arbitrary seasonal curves) would constitute **unsupported data fabrication**.
> Fisheries seasonality in the Sunda Strait is heavily driven by the West Monsoon (December–February) and East Monsoon (June–August). Without empirical seasonal landing distributions from KKP logbooks, quarterly predictions cannot be generated with scientific integrity.

---

### 5. Environmental Predictors Compatibility Assessment

The MARISEL Laravel application stores annual environmental datasets (SPL/SST, Chlorophyll-a, TSS) for 2022–2026:

1. **Temporal Compatibility:**
   - Both datasets exist on an annual time step (2022–2026).
   - However, sample size remains constrained to $N=5$ paired observations.
2. **Spatial Compatibility:**
   - Environmental rasters are clipped to the micro-extent around Pulau Sangiang.
   - Fisheries catch data is a macro-regional aggregate from KKP. Localized Sangiang SST anomalies may have weak or spurious correlations with regional landings.
3. **The "Future Predictor" Problem:**
   - To forecast CPUE for **2027** ($\hat{y}_{2027}$) using concurrent environmental features ($X_{2027}$), the values of Sea Surface Temperature, Chlorophyll-a, and TSS for 2027 **must be known in advance**.
   - Because 2027 environmental measurements do not yet exist, an ex-ante forecast requires either:
     - Using **lagged environmental features** ($X_t = \text{SST}_{t-1}, \text{Chl}_{t-1}$), which shrinks the dataset further to $N=4$.
     - Using external climate forecasts (e.g., Copernicus ECMWF seasonal ocean reanalysis).

---

### 6. Recommended Machine Learning Strategy for Next Phase

To maintain academic rigor and deliver a functional AI Engine within MARISEL:

1. **Deploy a Transparent Heuristic Baseline:**
   - Implement a **Naive Persistence Model** and a **Bounded Moving-Average / Exponential Smoothing Model** as the primary forecasting engine for annual CPUE.
   - Accompany projections with historical volatility bands and explicit confidence boundaries.
2. **Feature Exploratory Correlation Module:**
   - Conduct Pearson/Spearman correlation and bivariate scatter analysis between annual CPUE and annual environmental means (SPL, Chlorophyll-a, TSS) to test exploratory ecological hypotheses without over-parameterized multi-variable fitting.
3. **Data Requirements for True ML / Quarterly Upgrades:**
   - To enable quarterly SARIMAX or Machine Learning (Random Forest / XGBoost), the research team must collect:
     - Monthly landing records from PPN Karangantu / TPI Anyer ($N \ge 36 \text{ months}$).
     - Fishing effort broken down by standardized gear units.
     - Monthly MODIS/Sentinel-3 oceanographic rasters.

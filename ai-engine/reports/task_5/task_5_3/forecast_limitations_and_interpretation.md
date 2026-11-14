# MARISEL SMART CATCH FORECAST
## TASK 5.3 — FORECAST LIMITATIONS AND INTERPRETATION REPORT
### SCIENTIFIC CAVEATS, STATISTICAL BOUNDARIES & OPERATIONAL GATING

**Document ID:** MARISEL-53-LIMITATIONS  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Geographic Domain:** Regional landing statistics from DKP Kabupaten Serang/Banten (not localized Pulau Sangiang CPUE)  
**Task Classification:** Explicitly Exploratory Research Experiment Only

---

### 1. Mandatory Scientific and Data Limitations

The exploratory forecasts for 2027 must be interpreted within the following strict empirical constraints:

1. **Short Time-Series Domain ($N = 19$ Quarters):**
   - The historical foundation comprises only 19 complete calendar quarters (2022-Q1 through 2026-Q3).
   - This provides very limited statistical power to validate multi-step seasonal or cyclical forecasting models.
2. **Derived Effort Denominators:**
   - Quarterly vessel trips were derived by applying fixed percentage rules ($30\%$, $20\%$, $15\%$, $35\%$) to annual total trips.
   - Because quarterly trips were not independently logged, CPUE reflects a **provisional nominal rate with unverified denominators**, not standardized fishing effort.
3. **Regional Landings vs. Site-Specific CPUE:**
   - The data represent regional landing totals compiled by DKP Kabupaten Serang across multiple fishing ports.
   - These figures **cannot be interpreted as localized catch rates or biomass densities specifically around Pulau Sangiang**.
4. **2022-Q1 Outlier Leverage ($130.31$ kg/trip):**
   - The first quarterly observation exerts immense leverage on regression slopes, suppressing the autoregressive coefficient $\phi \to 0$ in robust estimation and forcing models into location-estimator behavior.
5. **2026-Q1 Zero-Catch Discrepancy:**
   - Q1 2026 reports zero catch for Yellowstripe scad. While confirmed by the research team as a source-reported value, it represents an unverified reporting anomaly that depresses sample medians.
6. **Decoupled from Environmental Covariates:**
   - No sea surface temperature (SPL), chlorophyll-a, total suspended solids (TSS), or spatial rasters are integrated into these forecasts. They represent strictly univariate statistical projections.
7. **Incomplete Partial Quarter 2026-Q4:**
   - The 2026-Q4 record in the raw workbook represents October only (1 month) and was strictly excluded. The recursive bridge generated for 2026-Q4 is a model construct, not an observed baseline.

---

### 2. Uncertainty Quantification & Prediction Interval Withholding

Formal Classification:
$$\mathbf{PREDICTION\_INTERVAL\_NOT\_RELIABLY\_CALIBRATED}$$

- **Non-Parametric Quantile Coverage:** Calibrating empirical $95\%$ prediction intervals requires at least $N = \frac{2}{1 - 0.95} - 1 = 39$ validation errors. With only $N \in [7, 11]$ historical validation errors per horizon, distribution-free quantile bounds cannot be mathematically constructed.
- **Parametric Violations:** Assuming Gaussian errors ($\hat{y} \pm 1.96 \hat{\sigma}$) produces symmetric bounds that fall well below zero ($\hat{y} - 1.96 \hat{\sigma} < 0$), yielding physically impossible negative catch rates.
- **Operational Action:** Prediction intervals and AI accuracy percentages are **strictly withheld** to prevent deceptive representations of predictive precision.

---

### 3. Five-Step Forecasting Validation Assessment

Formal Classification:
$$\mathbf{FIVE\_STEP\_FORECAST\_EVIDENCE\_INSUFFICIENT = True}$$

- At horizon $h=5$ (target 2027-Q4), historical rolling-origin backtesting had access to only **7 evaluation origins** for $w_{\text{min}}=8$, and only **2 to 3 origins** for $w_{\text{min}}=12$.
- Sample sizes of $2$ to $7$ observations provide zero statistical confidence for bounding out-of-sample generalization error across a 5-step recursive projection.

---

### 4. Operational Gating & Deployment Policy

> [!CAUTION]
> **OPERATIONAL DEPLOYMENT STRICTLY BLOCKED (`OPERATIONAL_FORECAST_NOT_VALIDATED = True`):**
> 1. These 2027 projections are explicitly exploratory research benchmarks.
> 2. They must **never be deployed to the production MariaDB database**, exposed via live API endpoints, or displayed on the public MARISEL web application as operational catch guidance.
> 3. No commercial fishing decisions, resource quotas, or fisheries management interventions may be based upon these exploratory numbers without verified shipboard logbook validation.

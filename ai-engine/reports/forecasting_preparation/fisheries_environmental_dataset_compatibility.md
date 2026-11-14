# Fisheries & Environmental Dataset Compatibility Report
# MARISEL Smart Catch Forecast — Task 4

**Report Generated:** 2026-11-07  
**Task:** Task 4 — Forecasting Data Preparation & Feasibility Assessment  
**Prepared by:** Senior Marine Data Analyst, GIS Specialist & Statistical Modeler  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. PURPOSE & PRINCIPLES

Combining biological fisheries statistics with physical oceanographic parameters is essential for marine intelligence systems. However, invalid assumptions of spatial co-location or temporal synchronization can create spurious relationships. This report rigorously evaluates the compatibility between the KKP fisheries dataset and the marine environmental dataset across three dimensions: **Temporal**, **Geographic**, and **Statistical**.

---

## 2. DIMENSION A: TEMPORAL COMPATIBILITY

### 2.1 The Complete-Year Horizon (2022–2025)
- **Fisheries Window:** 12 full calendar months (January 1 – December 31) for 2022, 2023, 2024, and 2025.
- **Environmental Window:** Annual composite spatial means for 2022, 2023, 2024, and 2025.
- **Evaluation:** Temporally synchronized across 4 full-year cycles ($N=4$). Subject to provenance verification, these four periods represent comparable annual macro-trends.

### 2.2 The Partial-Year Horizon (2026)
- **Fisheries Window:** January 1 – October 31, 2026 (10 months, classified as `PARTIAL_YEAR_THROUGH_OCTOBER`).
- **Environmental Window:** Stated in seeder notes as *"Observasi spasial parsial s/d Oktober 2026"*.
- **Evaluation:** Both data streams reflect an identical 10-month cutoff. However:
  1. The 10-month observation misses the peak of the Second Inter-monsoon (November) and the onset of the Northwest Monsoon (December).
  2. The environmental mean across 10 months is mathematically non-comparable to the 12-month annual composites of 2022–2025.
- **Classification:** **`CONDITIONALLY_COMPATIBLE_PARTIAL_PERIOD`**. The 2026 record can be juxtaposed experimentally, but **must be strictly excluded from full-year model evaluation metrics**.

---

## 3. DIMENSION B: GEOGRAPHIC & SPATIAL COMPATIBILITY

```
+-----------------------------------------------------------------------------------------+
|                               GEOGRAPHIC SCALE MISMATCH                                 |
|                                                                                         |
|   +---------------------------------------------------------------------------------+   |
|   | REGIONAL FISHERIES REPORTING BOUNDARY:                                          |   |
|   | Kabupaten Serang / Provinsi Banten Coastal Waters                               |   |
|   | ~1,500 – 3,000 km² Marine Area                                                  |   |
|   | Landings from Teluk Banten (Karangantu), Selat Sunda (Labuan), artisanal beaches |   |
|   |                                                                                 |   |
|   |             +-----------------------------------------+                         |   |
|   |             | LOCAL ENVIRONMENTAL EXTRACTION BOUNDARY |                         |   |
|   |             | Waters immediately around Pulau Sangiang|                         |   |
|   |             | ~50 – 150 km² Marine Area               |                         |   |
|   |             +-----------------------------------------+                         |   |
|   |                                                                                 |   |
|   +---------------------------------------------------------------------------------+   |
+-----------------------------------------------------------------------------------------+
```

### 3.1 Geographic Evaluation
- **Fisheries Provenance:** KKP landing office administrative figures. The catch was landed in Banten, but vessels may have operated in Teluk Banten, northern Sunda Strait, or southern Lampung waters.
- **Environmental Provenance:** Centered specifically on Pulau Sangiang in the central Sunda Strait narrow corridor.
- **Scientific Reconciliation:**
  - Classification: **`CONDITIONALLY_COMPATIBLE`**.
  - Pulau Sangiang represents an **oceanographic sentinel corridor** through which major Indonesian Throughflow (ITF) water masses and tidal currents flow between the Java Sea and Indian Ocean.
  - Environmental shifts at Pulau Sangiang (warming, upwelling, sediment plumes) reflect regional hydrodynamic changes in Banten waters.
  - *Strict Guardrail:* We **must NOT claim** that the KKP CPUE is locally representative of Pulau Sangiang waters specifically without GPS/logbook data.

---

## 4. DIMENSION C: STATISTICAL COMPATIBILITY & DEGREES OF FREEDOM

Evaluating the statistical feasibility of combining the two datasets:

| Analytical Technique | Mathematical Feasibility | Scientific Validity | Reason / Constraint |
|---|---|---|---|
| **Visual Juxtaposition** | Feasible | **Valid** | Plotting normalized trajectories to observe directional alignment. |
| **Qualitative Trend Narratives** | Feasible | **Valid** | Stating that CPUE collapse coincided with rising SST and turbidity. |
| **Exploratory Correlation ($r$)** | Mathematically computable | **INVALID / UNRELIABLE** | With $N=4$ complete years, any two trending series yield $|r| > 0.90$ spuriously. Confidence interval spans $[-0.99, +0.99]$. |
| **Linear / Multiple Regression** | Computable ($df = 0-1$) | **STRICTLY INVALID** | Fitting 3 parameters on 4 points leaves $df \le 1$. Perfect overfitting guaranteed ($R^2 = 1.0$). |
| **Multivariate Time Series (SARIMAX)** | Algorithm fails to converge | **STRICTLY INVALID** | Matrix inversion fails; sample size far below asymptotic requirements ($N \ge 30-50$). |
| **Machine Learning (RF/XGBoost)** | Runs technically | **FATALLY FLAWED** | Tree algorithms memorize noise; complete generalization failure. |

> **MANDATORY SCIENTIFIC DIRECTIVE:**  
> In accordance with strict auditing standards, **no correlation coefficients, p-values, or regression equations were calculated as proof of a causal or predictive relationship.** Any joint table created is strictly for exploratory research documentation.

---

## 5. COMPREHENSIVE COMPATIBILITY SCORECARD

| Dimension | Scope Comparison | Compatibility Tier | Operational Directive |
|---|---|---|---|
| **Temporal (2022–2025)** | Full Calendar Year vs. Annual Composite | `DIRECTLY_COMPATIBLE` | Usable for annual historical baseline. |
| **Temporal (2026)** | 10-month Partial vs. Partial Spatial Obs. | `CONDITIONALLY_COMPATIBLE` | Experimental only; isolate from metrics. |
| **Spatial / Geographic** | Banten Regional vs. Pulau Sangiang Local | `CONDITIONALLY_COMPATIBLE` | Contextual proxy only; no downscaling. |
| **Target Relevance** | CPUE (kg/trip) vs. Pelagic Habitat Envelope | `CONCEPTUALLY_COMPATIBLE` | Biologically relevant parameters. |
| **Sample Size ($N$)** | 5 annual points vs. 3 parameters | `STATISTICALLY_INCOMPATIBLE` | Insufficient for quantitative modeling. |

---

## 6. CONCLUSION

The fisheries and environmental datasets can be conceptually matched by year into an exploratory table (`exploratory_fisheries_environmental_dataset.csv`). However, their relationship is **strictly exploratory and qualitative**. Labeling this merged data as "model-ready" or "training-ready" for machine learning algorithms would violate core statistical principles.

---
*Report end. See `exploratory_dataset_preparation_report.md` for dataset candidate specifications.*

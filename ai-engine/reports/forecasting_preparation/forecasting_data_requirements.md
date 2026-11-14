# Forecasting Data Requirements Specification
# MARISEL Smart Catch Forecast — Task 4 & 4.1

**Report Generated:** 2026-11-07  
**Task:** Task 4.1 — Final Forecasting Methodology and Feasibility Correction  
**Prepared by:** Senior Marine Data Scientist & Systems Architect  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. PURPOSE & VISION

The intended user-facing vision for the MARISEL Smart Catch Forecast module is to provide **four quarterly CPUE forecasts** for yellowstripe scad (*Selaroides leptolepis*) in Banten waters:
- **Q1 Forecast:** Covering January–March, issued in March.
- **Q2 Forecast:** Covering April–June, issued in June.
- **Q3 Forecast:** Covering July–September, issued in September.
- **Q4 Forecast:** Covering October–December, issued in December.

This document provides a comprehensive, actionable specification of the exact empirical data required from the research team and data providers (KKP) to transform this architectural vision into a mathematically sound, operational forecasting system.

---

## 2. INVENTORY OF DATA DEFICITS (WHAT IS MISSING)

```
+-----------------------------------------------------------------------------------------+
|                                    DATA DEFICIT AUDIT                                   |
|                                                                                         |
|   CURRENT DATA ASSETS:                          REQUIRED FORECASTING ASSETS:            |
|   - 5 annual fisheries points                   - 58 monthly catch & effort points      |
|   - 15 annual environmental means               - 58 monthly numerical environmental grids|
|   - 15 presentation JPG map layouts             - GeoTIFF floating-point rasters        |
|   - Cross-period top-3 gear ranking             - Gear-specific monthly trip logs       |
|   - Regional Banten administrative data         - Georeferenced fishing ground locations|
|                                                                                         |
|                         [ STATUS: CURRENTLY INSUFFICIENT ]                               |
+-----------------------------------------------------------------------------------------+
```

---

## 3. PRIMARY TARGET: MONTHLY DISAGGREGATED FISHERIES DATA

To support quarterly forecasting, the primary acquisition target is **monthly fisheries records from January 2022 through October 2026** ($\approx 58\text{ monthly observations}$).

### 3.1 Target Variable Definition: Regional Nominal CPUE
- The target metric is **Regional Nominal CPUE** ($\text{Catch in kg} / \text{Effort in trips}$).
- **Scientific Limitation:** Nominal CPUE is an empirical catch rate indicator. It does **not** directly measure absolute or standardized fish stock abundance. It is influenced by fleet dynamics, unstandardized gear efficiency, seasonal target switching, and spatial aggregation.
- The existing top-three gear ranking (Pancing Bejoran: 1312, Jaring Insang Hanyut: 1192, Pancing Ulur: 672) is a cross-period aggregate that does not provide gear-specific annual effort and cannot be used to calculate standardized CPUE.

### 3.2 Required Fisheries Data Schema
The research team is requested to supply an Excel or CSV file containing:

| Field Name | Type | Unit | Description | Mandatory? |
|---|---|---|---|---|
| `year` | Integer | YYYY | Calendar year (2022–2026). | **Yes** |
| `month` | Integer | 1–12 | Calendar month. | **Yes** |
| `catch_kg` | Float | kg | Total yellowstripe scad landed weight. | **Yes** |
| `fishing_trips` | Integer | Trips | Total vessel trips departing/landing. | **Yes** |
| `gear_type` | String | Text | Primary gear used (Pancing Bejoran, Jaring Insang, etc.). | Strongly Recommended |
| `landing_site` | String | Text | Port / TPI name (Karangantu, Labuan, etc.). | Strongly Recommended |
| `fishing_ground`| String | Text | Sub-zone (Pulau Sangiang, Teluk Banten, etc.). | Highly Desirable |

### 3.3 Proper Quarterly Aggregation Formula
When monthly records are acquired, quarterly CPUE **must be calculated as a ratio of totals, NOT a simple arithmetic mean of monthly CPUEs**:

$$\text{Quarterly CPUE}_Q = \frac{\sum_{m \in Q} \text{Catch}_m}{\sum_{m \in Q} \text{Trips}_m} \quad \ne \quad \frac{1}{3} \sum_{m \in Q} \left(\frac{\text{Catch}_m}{\text{Trips}_m}\right)$$

*Mathematical Rationale:* A simple average of monthly CPUE values assigns equal weight to low-effort months and peak-effort months, introducing severe distortion when fishing activity is seasonal.

---

## 4. ENVIRONMENTAL DATA ACQUISITION & COVARIATE AVAILABILITY

To transition environmental data from `PROVISIONAL_UNVERIFIED` to verified predictive features:

### 4.1 Gridded Numerical Satellite Data (Monthly)
1. **Format:** Floating-point **GeoTIFF (`.tif`)** or CF-compliant **NetCDF-4 (`.nc`)**.
2. **Temporal Resolution:** Monthly composites (January 2022 – October 2026).
3. **Parameters Required:**
   - **SST:** Daily/Monthly nighttime or diurnal-corrected sea surface temperature (°C).
   - **Chlorophyll-a:** Surface concentration extracted via standard OC4/OCI algorithms (mg/m³).
   - **TSS:** Total suspended sediment concentration derived from calibrated band ratios (mg/L).
4. **Spatial Polygon:** ESRI Shapefile (`.shp`) defining the exact spatial polygon for Pulau Sangiang waters.

### 4.2 The Forward-Predictor Requirement (No Future Data Leakage)
In time-series forecasting, an exogenous variable $X_{t+h}$ can only be used to predict $Y_{t+h}$ if:
1. $X_{t+h}$ is known in advance (e.g., calendar month, astronomical tide).
2. $X_{t+h}$ is independently forecasted by a coupled oceanographic scenario model (e.g., Copernicus Marine Service 10-day physical forecast).
3. Alternatively, the model uses strictly **lagged predictors** ($X_t$ or $X_{t-1}$ predicting $Y_{t+h}$).

**Strict Rule:** Future observed environmental measurements must **never** be fed into historical model evaluation as if they were available at prediction time.

---

## 5. REALISTIC VALUE ASSESSMENT FOR N=19 QUARTERS

If complete monthly data (Jan 2022 – Oct 2026) is acquired, it produces:
- 16 complete quarters (2022–2025) + 3 complete quarters (Q1–Q3 2026) = **19 complete quarterly observations**. (October 2026 alone does not complete Q4).

### 5.1 Rolling-Origin Validation Analysis
Evaluating a 4-quarter-ahead forecasting model requires rolling evaluation origins:
- With a training window of 12 quarters (3 years), the number of non-overlapping 4-quarter test sets is extremely limited:
  $$\text{Usable Rolling Origins} = 19 - 12 - 4 + 1 = 4\text{ origins}$$
- **Scientific Impact:** 4 rolling evaluation origins allow **preliminary experimentation and initial chronological validation**, but are **insufficient to claim statistically robust predictive accuracy**.
- Accuracy must not be guaranteed from the observation count alone.

---

## 6. RESEARCH TEAM ACTION CHECKLIST

- [ ] **Action 1:** Request monthly catch and trip breakdown for yellowstripe scad (2022–2026) from KKP Banten / DKP Serang database.
- [ ] **Action 2:** Deliver the 45 supplementary statistical values (Min, Max, StdDev) in Excel format.
- [ ] **Action 3:** Provide the `.shp` shapefile boundary used for the Pulau Sangiang ArcGIS maps.
- [ ] **Action 4:** Clarify whether Standar Deviasi was calculated across raster space or across temporal scenes.

---
*Report end. See `quarterly_forecasting_feasibility_report.md` for quarterly feasibility analysis.*

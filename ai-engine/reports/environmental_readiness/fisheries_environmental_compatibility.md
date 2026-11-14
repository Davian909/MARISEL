# Fisheries–Environmental Compatibility Report
# MARISEL Smart Catch Forecast — Task 3

**Report Generated:** 2026-11-07  
**Task:** Task 3 — Environmental Data Readiness & Integration Assessment  
**Prepared by:** Senior Marine Data Analyst / Environmental Data Integration Specialist  
**Project:** MARISEL — Marine Intelligence for Selar Fisheries

---

## 1. OVERVIEW

This report assesses the compatibility between the fisheries dataset and the available environmental datasets across three dimensions: **geographic**, **temporal**, and **methodological**. The goal is to determine whether the two data streams can be meaningfully integrated for MARISEL Smart Catch Forecast development.

---

## 2. FISHERIES DATASET PROFILE

**Source:** `ai-engine/data/processed/annual_catch_effort_cpue_normalized.csv`  
**Original workbook:** `ai-engine/data/raw/semua tahun.xlsx`  
**Data provider:** KKP (Kementerian Kelautan dan Perikanan) — Indonesian Ministry of Marine Affairs and Fisheries

| Attribute | Value |
|-----------|-------|
| Coverage years | 2022–2026 |
| Observation count | 5 annual records |
| Geographic scope | Declared: Waters around Pulau Sangiang, Banten |
| Geographic reporting unit | Regional KKP administrative aggregate |
| CPUE unit | kg/trip |
| 2026 period | January–October 2026 (partial year) |
| Data type | Aggregated annual catch and effort statistics |

**CPUE Time Series:**

| Year | Total Catch (kg) | Total Trips | CPUE (kg/trip) | Period |
|------|-----------------|-------------|----------------|--------|
| 2022 | — | — | 40.51 | Complete |
| 2023 | — | — | 2.36 | Complete |
| 2024 | — | — | 0.85 | Complete |
| 2025 | — | — | 1.39 | Complete |
| 2026 | — | — | 0.59* | Partial (Jan–Oct) |

*Estimated from partial-year data; not comparable to full-year values.

---

## 3. ENVIRONMENTAL DATASET PROFILE

**Source:** `public/storage/environmental-analysis/` (15 JPG files)  
**Database metadata:** `environmental_datasets` table (via seeder)  
**Annual statistics:** `environmental_annual_statistics` table (via seeder)

| Attribute | Value |
|-----------|-------|
| Coverage years | 2022–2026 |
| Parameters | SPL (°C), Chlorophyll-a (mg/m³), TSS (mg/L) |
| Geographic scope declared | "Perairan sekitar Pulau Sangiang, Banten" |
| Data format | 15 JPG cartographic layout images + 15 database annual mean values |
| Spatial data type | Visual layout only; no machine-readable spatial data |
| Satellite sensors | NOAA AVHRR, Sentinel-3 OLCI, Landsat-8/9, Sentinel-2 |
| Processing tool | ArcGIS (spatial modelling and raster analysis) |

---

## 4. GEOGRAPHIC COMPATIBILITY ASSESSMENT

### 4.1 Geographic Scope Declared

| Dataset | Declared Study Area |
|---------|-------------------|
| Fisheries (KKP) | "Perairan sekitar Pulau Sangiang, Banten" |
| Environmental (ArcGIS) | "Perairan sekitar Pulau Sangiang, Banten" |

Both datasets declare the same study area name. However, the **fisheries data is sourced from KKP administrative records**, which are typically aggregated at the regency or port-level administrative unit — not necessarily matching the precise oceanographic extent of the environmental maps.

### 4.2 Geographic Compatibility Determination

| Factor | Status | Detail |
|--------|--------|--------|
| Declared area match | ✅ YES | Both state Pulau Sangiang, Banten |
| Actual spatial footprint verified | ❌ NO | Environmental raster bounding box unknown |
| Fisheries data administrative boundary | ❌ UNVERIFIED | KKP records may cover a broader administrative zone |
| Point-to-polygon match | ❌ NOT TESTABLE | No shapefile or spatial extent available |

**Geographic Compatibility Classification: CONDITIONALLY COMPATIBLE**

> The two datasets share the same declared study area. However, the actual geographic footprints cannot be compared without: (a) the environmental raster extent or shapefile, and (b) the KKP administrative reporting zone boundary. Geographic compatibility is **assumed but not verified**.

---

## 5. TEMPORAL COMPATIBILITY ASSESSMENT

### 5.1 Year-by-Year Match

| Year | Fisheries Coverage | Environmental Coverage | Temporal Match |
|------|-------------------|----------------------|----------------|
| 2022 | Full year | Full year | ✅ MATCH |
| 2023 | Full year | Full year | ✅ MATCH |
| 2024 | Full year | Full year | ✅ MATCH |
| 2025 | Full year | Full year | ✅ MATCH |
| 2026 | Jan–Oct (partial) | Jan–Oct (partial, per DB notes) | ⚠️ CONDITIONAL |

**Temporal Compatibility Classification: COMPATIBLE (4/5 definite; 1/5 conditional)**

### 5.2 Temporal Resolution Match

| Resolution Level | Fisheries | Environmental | Compatible? |
|-----------------|-----------|---------------|------------|
| Annual | ✅ Available | ✅ Available | ✅ YES |
| Monthly | ❌ Not available | ❌ Not available | N/A |
| Seasonal | ❌ Not available | ❌ Not available | N/A |

Both datasets share the same annual-only temporal resolution — which both enables simple annual correlation and prevents sub-annual analysis.

---

## 6. METHODOLOGICAL COMPATIBILITY ASSESSMENT

### 6.1 Data Type Comparison

| Dimension | Fisheries | Environmental | Compatible? |
|-----------|-----------|---------------|------------|
| Data format | Tabular (CSV from Excel) | JPG images + DB values | ⚠️ PARTIAL |
| Numerical values | ✅ Available (CPUE) | ⚠️ DB seeds only (unverified) | ⚠️ CONDITIONAL |
| Spatial resolution | None (aggregated) | Unknown (raster-derived) | ❌ UNVERIFIABLE |
| Units | kg/trip | °C, mg/m³, mg/L | ✅ DISTINCT (correct) |
| Aggregation method | Sum/ratio (catch/trips) | Annual spatial mean (declared) | ⚠️ INCOMPLETELY DOCUMENTED |

### 6.2 Integration Feasibility by Analysis Type

| Analysis Type | Feasible? | Blocking Issues |
|--------------|-----------|-----------------|
| Annual-scale Pearson correlation (env vs. CPUE) | ⚠️ PROVISIONAL | N=5; unverified env means; spurious correlation risk |
| Spearman rank correlation | ⚠️ PROVISIONAL | Same caveats as Pearson; small N |
| Environmental ML features (annual) | ⚠️ PROVISIONAL | Unverified provenance of DB values |
| Spatial overlay analysis | ❌ BLOCKED | No raster; no fisheries spatial coordinates |
| Habitat suitability modeling | ❌ BLOCKED | No gridded environmental data |
| SARIMAX with verified env covariates | ❌ BLOCKED | Insufficient N; unverified data |

---

## 7. EXPLORATORY ANNUAL CORRELATION

Using the 4 comparable complete-year pairs (2022–2025), a preliminary exploratory correlation can be computed between CPUE and environmental annual means. **This is exploratory only — with N=4 complete years, results cannot be interpreted as statistically reliable.**

| Year | CPUE | SPL (°C) | Chl-a (mg/m³) | TSS (mg/L) |
|------|------|----------|--------------|------------|
| 2022 | 40.51 | 28.60 | 0.65 | 10.40 |
| 2023 | 2.36 | 28.95 | 0.78 | 12.80 |
| 2024 | 0.85 | 29.20 | 1.05 | 22.10 |
| 2025 | 1.39 | 29.78 | 1.32 | 25.60 |

**Direction of apparent correlation:**

| Environmental Variable | Direction vs. CPUE | Interpretation |
|-----------------------|-------------------|----------------|
| SPL (SST) | Strongly negative | Higher temperatures associated with lower CPUE |
| Chlorophyll-a | Strongly negative | Higher Chl-a associated with lower CPUE |
| TSS | Strongly negative | Higher turbidity associated with lower CPUE |

> **⚠️ CAUTION:** All three environmental variables show near-monotonic upward trends while CPUE shows a near-monotonic downward trend (excluding 2025 partial recovery). This creates near-perfect spurious Pearson correlations with N=4. These apparent relationships should NOT be interpreted as causal or even reliably correlational without substantially more data points and spatial confirmation. The 2022→2023 CPUE collapse of -94.2% is the dominant signal, and any environmental variable with an increasing trend will appear correlated.

---

## 8. COMPATIBILITY SCORECARD

| Dimension | Score | Classification |
|-----------|-------|----------------|
| Geographic scope match (declared) | 4/5 | Conditionally Compatible |
| Geographic scope match (verified) | 0/5 | Not Verifiable |
| Temporal year coverage match | 5/5 | Fully Compatible |
| Temporal resolution match | 3/5 | Annual-only |
| Numerical data availability | 2/5 | DB seeds only |
| Spatial integration feasibility | 0/5 | Blocked |
| Statistical integration feasibility | 2/5 | Provisional/Exploratory |
| **Overall Compatibility** | **16/35** | **CONDITIONALLY COMPATIBLE — PROVISIONAL** |

---

## 9. INTEGRATION PATHWAY

### Pathway A — Immediate (Using Available Data)

```
Fisheries Annual CPUE (5 years)
        ↕ (exploratory annual correlation only)
Environmental Annual DB Means (5 years × 3 parameters)
        ↓
Provisional Environmental–CPUE Relationship Summary
        (clearly labeled as EXPLORATORY/UNVERIFIED)
```

**Acceptable for:** Academic thesis discussion section; qualitative hypothesis generation.  
**Not acceptable for:** Production ML model features without research team verification.

### Pathway B — Recommended (With Additional Data)

```
Request original raster files OR verified extracted statistics
        ↓
Extract mean environmental values for Pulau Sangiang area polygon
        ↓
Verify temporal aggregation method (annual mean, weighted, etc.)
        ↓
Integrate verified environmental features with CPUE data
        ↓
Full environmental–fisheries ML feature pipeline
```

**Timeline:** Dependent on research team data availability.

---

## 10. CONCLUSIONS

| Assessment | Finding |
|------------|---------|
| Geographic compatibility | CONDITIONALLY COMPATIBLE — same declared area; spatial extent unverified |
| Temporal compatibility | COMPATIBLE — both annual, 2022–2026, with 2026 partial match |
| Methodological compatibility | PROVISIONAL — DB annual means available but provenance unverified |
| Statistical integration readiness | BLOCKED for production use; PROVISIONAL for exploratory/academic use |
| Recommended next step | Research team verification of annual mean derivation methodology |

---

*Report end. See `environmental_readiness_summary.md` for the executive summary.*

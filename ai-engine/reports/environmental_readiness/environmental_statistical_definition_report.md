# Environmental Statistical Definition Report
# MARISEL Smart Catch Forecast — Task 3.1

**Report Generated:** 2026-11-07  
**Task:** Task 3.1 — Environmental Database Statistics Audit, Data Provenance & Integration Readiness  
**Prepared by:** Senior Marine Data Analyst, Oceanographer & Statistical Modeler  
**Project:** MARISEL (Marine Intelligence for Selar Fisheries)  
**Study Area:** Waters around Pulau Sangiang, Banten, Indonesia  

---

## 1. SCIENTIFIC MOTIVATION

In oceanographic data science, aggregating spatial and temporal continuous fields into scalar metrics introduces fundamental methodological distinctions. A failure to rigorously define what a "Mean" or "Standard Deviation" represents can lead to severe misinterpretation during feature engineering and fisheries habitat modeling.

This report establishes the formal mathematical definitions and oceanographic interpretations of the four environmental statistics across the MARISEL project.

---

## 2. MATHEMATICAL & SPATIAL DOMAIN DEFINITIONS

Satellite observations over a marine study area exist in a 3D spatiotemporal volume:

$$\Psi(x, y, t)$$

where:
- $(x, y) \in \Omega$ represents spatial geographic coordinates inside the Pulau Sangiang marine polygon $\Omega$.
- $t \in [t_{start}, t_{end}]$ represents time within an annual observation period (e.g., Jan 1 to Dec 31, or Jan 1 to Oct 31 for 2026).
- $N_{pixels}$ is the total number of valid (cloud-free, land-masked) marine pixels in $\Omega$.
- $T_{obs}$ is the number of temporal satellite passes.

```
+-----------------------------------------------------------------------------------------+
|                                SPATIOTEMPORAL DOMAIN                                    |
|                                                                                         |
|       Time (t)                                                                          |
|          ^                                                                              |
|          |    [Scene t_k]  . . . . . . . . (Raster layer at day k)                      |
|          |    [Scene t_2]  . . . . . . . . (Raster layer at day 2)                      |
|          |    [Scene t_1]  . . . . . . . . (Raster layer at day 1)                      |
|          +----------------------------------------------------> Space (x, y)            |
|                                     \                                                   |
|                                      v                                                  |
|                        Pulau Sangiang Marine Polygon \Omega                              |
+-----------------------------------------------------------------------------------------+
```

---

## 3. STATISTICAL METRIC SPECIFICATIONS

### 3.1 Mean Value ($\mu$)

#### Mathematical Formulation
The Annual Mean can be formulated in two distinct ways:

1. **Space-First (Zonal Mean of Temporal Composite):**
   $$\mu_{spatial} = \frac{1}{|\Omega|} \iint_{\Omega} \bar{\Psi}(x,y) \, dx \, dy \approx \frac{1}{N_{pixels}} \sum_{i=1}^{N_{pixels}} \bar{\Psi}_i$$
   where $\bar{\Psi}_i$ is the annual temporal average pixel value at location $i$.
2. **Time-First (Temporal Mean of Zonal Averages):**
   $$\mu_{temporal} = \frac{1}{T_{obs}} \sum_{k=1}^{T_{obs}} \mu_{spatial}(t_k)$$

*In MARISEL:* The currently integrated Mean values (e.g. SPL 28.60°C) represent the **spatial zonal mean of the annual composite raster** within the Pulau Sangiang waters.

---

### 3.2 Minimum Value ($Min$)

#### Definition Ambiguity & Critical Distinction
In environmental datasets, Minimum can represent:
- **Spatial Minimum ($Min_{spatial}$):** The lowest pixel value observed within the polygon $\Omega$ on the annual composite raster (e.g., the coolest upwelling patch near Pulau Sangiang).
- **Temporal Minimum ($Min_{temporal}$):** The lowest regional mean value observed across the 12 months (e.g., the coldest month, typically July/August during the Southeast Monsoon).
- **Extreme Spatiotemporal Pixel ($Min_{global}$):** The single coldest valid pixel observed across all satellite passes throughout the year.

*Audit Classification:* **`UNVERIFIED_METHODOLOGY`**  
The research team must clarify whether the pending Minimum represents the lowest pixel on the annual ArcGIS map layout or the lowest monthly average.

---

### 3.3 Maximum Value ($Max$)

#### Definition Ambiguity & Critical Distinction
Similarly, Maximum can represent:
- **Spatial Maximum ($Max_{spatial}$):** The highest pixel value observed within $\Omega$ on the annual composite (e.g., sheltered coastal hot pocket).
- **Temporal Maximum ($Max_{temporal}$):** The highest monthly average (e.g., warmest month during the Northwest Monsoon or transitional period).
- **Extreme Spatiotemporal Pixel ($Max_{global}$):** The single absolute highest pixel recorded.

*Audit Classification:* **`UNVERIFIED_METHODOLOGY`**  
Pending confirmation upon delivery of raw research data tables.

---

### 3.4 Standard Deviation ($\sigma$)

#### Crucial Oceanographic Distinction
Standard Deviation is the most ambiguous and sensitive statistic in remote sensing:

1. **Spatial Standard Deviation ($\sigma_{spatial}$):**
   $$\sigma_{spatial} = \sqrt{\frac{1}{N-1} \sum_{i=1}^{N} (\bar{\Psi}_i - \mu)^2}$$
   *Interpretation:* Quantifies **spatial environmental heterogeneity** or thermal/turbidity gradients within Pulau Sangiang waters. A higher spatial $\sigma_{SPL}$ indicates strong thermal fronts or localized upwelling.
2. **Temporal Standard Deviation ($\sigma_{temporal}$):**
   $$\sigma_{temporal} = \sqrt{\frac{1}{M-1} \sum_{m=1}^{M} (\mu_m - \bar{\mu})^2}$$
   *Interpretation:* Quantifies **seasonal variability** over the year (e.g., differences between monsoon seasons).
3. **Sample Standard Deviation of Field Stations ($\sigma_{sample}$):**
   *Interpretation:* Variance across discrete in-situ water sampling stations.

*Audit Classification:* **`UNVERIFIED_METHODOLOGY`**  
The research team must explicitly state whether $\sigma$ was computed using ArcGIS Zonal Statistics (`STD` tool over raster pixels) or from a temporal monthly time series.

---

## 4. ECOLOGICAL RELEVANCE FOR YELLOWSTRIPE SCAD (*Selaroides leptolepis*)

The yellowstripe scad (*Selaroides leptolepis*) is a small, pelagic, schooling carangid species inhabiting coastal waters, reefs, and straits. Understanding how each statistic relates to fish behavior is vital for future AI modeling:

```mermaid
flowchart TD
    subgraph Environmental_Metrics["Environmental Statistical Indicators"]
        Mean["Mean Value (\mu)"]
        MinMax["Min - Max Range (\Delta)"]
        StdDev["Standard Deviation (\sigma)"]
    end

    subgraph Ecological_Mechanisms["Ecological Mechanisms (Selaroides leptolepis)"]
        HabOpt["Baseline Habitat Suitability Window"]
        Stress["Thermal / Turbidity Physiological Stress"]
        Fronts["Thermal Fronts & Foraging Aggregations"]
    end

    subgraph Fisheries_Outcomes["Fisheries Dynamics (CPUE)"]
        Abundance["Schooling Density & Local Abundance"]
        Catchability["Fishing Gear Accessibility (Trips & Catch)"]
    end

    Mean --> HabOpt
    MinMax --> Stress
    StdDev --> Fronts

    HabOpt --> Abundance
    Stress --> Catchability
    Fronts --> Abundance
```

| Parameter | Statistic Type | Ecological Meaning for *Selaroides leptolepis* | Oceanographic Thresholds (Sunda Strait) |
|---|---|---|---|
| **SPL (SST)** | **Mean** | Baseline thermal envelope for metabolic efficiency. | Optimal range: 28.0°C – 30.0°C. Values >30.5°C cause thermal avoidance. |
| SPL | **Min / Max** | Thermal boundary limits. High Max indicates surface thermal stress; low Min indicates potential coastal upwelling. | Extreme threshold: <26.0°C (sub-optimal) or >31.5°C (heat stress). |
| SPL | **Std Dev** | Oceanographic front indicator. High spatial $\sigma$ signifies thermal boundaries where plankton and baitfish concentrate. | $\sigma_{spatial} > 0.8^\circ\text{C}$ indicates strong oceanographic fronts. |
| **Chlorophyll-a** | **Mean** | Primary productivity baseline; proxy for zooplankton and food web abundance. | Oligotrophic: <0.5 mg/m³; Mesotrophic: 0.5–1.5 mg/m³ (preferred); Eutrophic: >2.0 mg/m³. |
| Chlorophyll-a | **Min / Max** | Productivity spread. Max indicates phytoplankton bloom patches where pelagic schools aggregate. | Blooms >3.0 mg/m³ may cause nocturnal hypoxia near reef shoals. |
| Chlorophyll-a | **Std Dev** | Patchiness of food distribution. High $\sigma$ indicates heterogeneous, patchy feeding grounds. | High patchiness requires fish schools to travel further to forage. |
| **TSS** | **Mean** | Water clarity and light attenuation in water column. | Clear water: <10 mg/L; Moderate: 10–25 mg/L; Highly turbid: >30 mg/L. |
| TSS | **Min / Max** | Sediment plume boundaries. High Max indicates river runoff plumes or heavy dredging sedimentation. | Selar are visual predators; TSS >35 mg/L severely reduces prey capture efficiency. |
| TSS | **Std Dev** | Edge of sediment plumes where turbidity gradients form natural barriers or cover. | Plume boundaries often attract pelagic predators. |

---

## 5. VALIDATION BOUNDARIES FOR INTEGRATION

When supplementary statistics are supplied, the following invariant relationships must be mathematically enforced before acceptance:

$$\text{Minimum} \le \text{Mean} \le \text{Maximum}$$

$$\text{Standard Deviation} \ge 0$$

$$\text{Range} = \text{Maximum} - \text{Minimum} \ge 0$$

If any supplied record violates these conditions (e.g. $Min > Mean$), it must be rejected with a data integrity exception.

---
*Report end. See `environmental_spatial_temporal_reconciliation.md` for spatial and temporal reconciliation.*

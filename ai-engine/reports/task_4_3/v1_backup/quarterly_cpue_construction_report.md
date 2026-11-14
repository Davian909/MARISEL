# MARISEL SMART CATCH FORECAST
## TASK 4.3 — PROVISIONAL QUARTERLY CPUE CONSTRUCTION REPORT

**Document ID:** MARISEL-43-CPUE-REPORT  
**Date:** 2026-11-09  
**Target Metric:** Provisional Quarterly Catch Per Unit Effort (kg/trip)  

---

### 1. Construction Formula & Denominator Limitation

Provisional quarterly CPUE is constructed via:
$$\text{Provisional Quarterly CPUE} = \frac{\text{Source-Reported Quarterly Catch (kg)}}{\text{Derived Quarterly Trips}}$$

> [!WARNING]
> **Methodological Artifact Warning:** The denominator is derived from a fixed percentage allocation (30% Q1, 20% Q2, 15% Q3, 35% Q4). Consequently:
> - Denominator fluctuations reflect only annual scaling, not real seasonal trip dynamics.
> - High catches in Q1 (e.g. 2022) produce exaggerated CPUE spikes because the denominator is artificially constrained to 30% of annual effort.
> - In Q4 2026, dividing 1 month of catch (938 kg) by 35% of annual trips (842 trips) yields an artificially deflated CPUE ($1.11$ kg/trip).

---

### 2. Time-Series Trajectory of Provisional CPUE (2022–2026)

```
Provisional CPUE (kg/trip) by Quarter
130.31 | * (2022-Q1 catch spike: 344,533 kg)
       |
 20.00 |
 18.15 |                               * (2025-Q3)
 10.00 |
  7.82 |                   * (2023-Q3)
  5.62 |                             * (2025-Q2)
  4.31 |             * (2023-Q2)       * (2026-Q2)
  2.56 |                                 * (2026-Q3)
  1.20 |               * (2024-Q2)
  0.51 |                 * (2024-Q1)
  0.00 | _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ _ * (2026-Q1 zero catch)
       +---------------------------------------------------
       2022-Q1  2023-Q1  2024-Q1  2025-Q1  2026-Q1  2026-Q3
```

---

### 3. Summary Statistics of Constructed Series

- **Full Series (All 20 Quarters):** Mean = 9.2712 kg/trip, Min = 0.0000, Max = 130.3075 kg/trip.
- **Complete Quarters (Scenario A, 19 Quarters):** Mean = 9.7005 kg/trip, Median = 1.2034 kg/trip, Min = 0.0000, Max = 130.3075 kg/trip.
- **Target-Eligible (Scenario B, 18 Quarters):** Mean = 10.2394 kg/trip, Median = 2.5611 kg/trip, Min = 0.1582, Max = 130.3075 kg/trip.
- **Skewness:** Extreme positive skew driven by 2022-Q1 ($130.31$ kg/trip), which is 108× greater than the median!

# MARISEL SMART CATCH FORECAST
## DELIVERABLE 8: OUTSTANDING DATA REQUIREMENTS & RESEARCH TEAM ACTION ITEMS

**Document ID:** MARISEL-AUDIT-OUTSTANDING-REQS  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Study Scope:** Pulau Sangiang Waters & Serang Regency Regional Data  

---

### 1. Priority 1 — Resolution of 2024–2026 Row Transposition

**Issue:**
In `semua tahun (2).xlsx`, the annual catch and trip figures across rows 5 (2024), 6 (2025), and 7 (2026) appear transposed relative to the previously audited baseline and reported CPUEs:
- **Row 5 (2024):** Reports Catch = 3,701 kg, Trips = 6,787, CPUE = 0.85 kg/trip. (Recalculated: $3,701 / 6,787 = 0.55\text{ kg/trip}$).
- **Row 6 (2025):** Reports Catch = 23,583 kg, Trips = 4,378, CPUE = 1.39 kg/trip. (Recalculated: $23,583 / 4,378 = 5.39\text{ kg/trip}$).
- **Row 7 (2026):** Reports Catch = 3,342 kg, Trips = 2,403, CPUE = 3.48 kg/trip. (Recalculated: $3,342 / 2,403 = 1.39\text{ kg/trip}$).

**Required Confirmation from Research Team:**
1. Did a copy-paste row shift occur between 2024, 2025, and 2026 in the annual columns?
2. Which combination represents the true historical observations?
   - Combination A (Baseline): 2024 = (3,701 kg, 4,378 trips, 0.85 CPUE); 2025 = (3,342 kg, 2,403 trips, 1.39 CPUE); 2026 = (23,583 kg, 6,787 trips, 3.48 CPUE).
   - Combination B (New Workbook): 2024 = (3,701 kg, 6,787 trips); 2025 = (23,583 kg, 4,378 trips); 2026 = (3,342 kg, 2,403 trips).
3. If Combination B is intended, what explains the reported CPUE text values (0.85, 1.39, 3.48) which directly match Combination A?

---

### 2. Priority 2 — Reconciliation of 2025 and 2026 Quarterly Catch Sums

**Issue:**
- **2025 Catch:** $\text{Q1} (876) + \text{Q2} (4,921) + \text{Q3} (11,922) + \text{Q4} (3,990) = \mathbf{21,709\text{ kg}}$. However, reported annual catch is $\mathbf{23,583\text{ kg}}$ (deficit of 1,874 kg).
- **2026 Catch:** $\text{Q1} (0) + \text{Q2} (2,022) + \text{Q3} (922) + \text{Q4} (938) = \mathbf{3,882\text{ kg}}$. However, reported annual catch is $\mathbf{3,342\text{ kg}}$ (surplus of 540 kg).

**Required Confirmation from Research Team:**
1. For 2025, which quarterly catch values are missing or understated to account for the 1,874 kg gap?
2. For 2026, which quarterly catch values are overstated by 540 kg relative to the annual figure?
3. In 2026 Q1, is the catch of 0 kg an actual zero catch, or were catch records missing during that quarter?

---

### 3. Priority 3 — Provenance of Quarterly Trip / Arrival Figures

**Issue:**
Quarterly trip counts across all 5 years follow an invariant mathematical ratio:
- Q1 = ~30.00%
- Q2 = ~20.00%
- Q3 = ~15.00%
- Q4 = ~35.00%
The quarterly counts are exact integer roundings of the annual trip total multiplied by these percentages.

**Required Confirmation from Research Team:**
1. Are these quarterly vessel counts derived from an assumed seasonal percentage formula, or are they sums of daily/monthly harbormaster vessel logs?
2. Does the primary recording agency (Pelabuhan Perikanan / DKP) maintain original monthly trip logs?
3. If true empirical quarterly trip data do not exist, should AI modeling proceed using only annual nominal CPUE, or should synthetic seasonal disaggregation be avoided entirely?

---

### 4. Priority 4 — Clarification of Effort Counting Unit

**Issue:**
Quarterly columns are labelled `jumlah kapal` (number of vessels / arrivals), whereas the annual effort column is labelled `trip`.

**Required Confirmation from Research Team:**
1. Does `jumlah kapal` represent unique physical fishing boats, total vessel arrival events at the landing dock, or total fishing departures?
2. Is every vessel arrival treated as a single fishing trip?
3. What is the average trip duration (e.g. one-day fishing vs multi-day fishing)?

---

### 5. Priority 5 — 2026 Cutoff Date and Q4 Temporal Coverage

**Issue:**
Prior research notes indicate 2026 data only cover January to October (10 months). However, in `semua tahun (2).xlsx`, Q4 contains 938 kg catch and 842 trips (35% of the annual total).

**Required Confirmation from Research Team:**
1. What is the exact calendar cutoff date for the 2026 records?
2. Does Q4 2026 represent October only (1 month), or was an estimate generated for November–December?
3. If Q4 is October only, why was 35% of annual trips assigned to Q4?

---

### 6. Action Plan & Progression Roadmap

| Phase | Milestone | Blocker / Dependency | Target Deliverable |
| :--- | :--- | :--- | :--- |
| **Phase 1** | Research Team Clarification | Team response to Priorities 1–5 | Formally corrected source workbook |
| **Phase 2** | Preprocessing Revision | Resolution of row transpositions | Clean quarterly & annual normalized dataset |
| **Phase 3** | Task 4.3 Feasibility Gate | Empirical effort confirmation | Exploratory AI benchmarking (or restricted baseline) |

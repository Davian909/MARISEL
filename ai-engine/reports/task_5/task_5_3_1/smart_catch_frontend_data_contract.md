# MARISEL SMART CATCH FORECAST
## TASK 5.3.1 — AUDIT G: FRONTEND PRESENTATION DATA CONTRACT & INTERFACE SPECIFICATION
### SMART CATCH FORECAST DATA STRUCTURES, SCHEMAS & PRESENTATION BOUNDARIES

**Document ID:** MARISEL-531-DATA-CONTRACT  
**Date:** 2026-11-09  
**Role:** Senior Data Scientist, Frontend Data Contract Architect, and System Integrator  
**Target Application:** MARISEL Web Application — Smart Catch Forecast Module  
**Scope:** Data exchange contract between AI Engine experimental outputs and future UI rendering  
**Compliance Rule:** Architecture specification only. No Laravel, MariaDB, or frontend blade/vue files were modified.

---

### 1. Architectural Scope & Presentation Safety Rules

To ensure scientific integrity and prevent misinterpretation by end-users (fishermen, policy analysts, researchers), any future frontend implementation consuming Task 5.3 forecasts must strictly comply with the following architectural rules:

1. **Mandatory Scientific Caveats Display:**
   Every dashboard screen presenting 2027 forecasts must display prominent caveat notices indicating that these are provisional, regional nominal CPUE projections from DKP Kabupaten Serang, not localized predictions for Pulau Sangiang and not standardized fish biomass.
2. **Withholding of Misleading Metrics:**
   - ❌ **No AI Accuracy Percentages:** Do not fabricate or display artificial metrics like "92% Accuracy".
   - ❌ **No Gaussian Confidence Intervals:** Do not render $\hat{y} \pm 1.96 \sigma$ bands (which dip below zero).
   - ❌ **No Claim of Seasonality:** Constant forecasts must not be labeled as "stable seasonal patterns".
3. **Multi-Model Side-by-Side Presentation:**
   Because `ROBUST_SUPERIOR_MODEL_ESTABLISHED = False`, no single model may be labeled as "The Winner". Huber Robust AR(1), Historical Median, and Naive Persistence must be presented side-by-side.
4. **Intermediate Bridge Exclusion:**
   The 2026-Q4 intermediate recursive bridge must never be rendered as a 2027 forecast card or an observed complete quarter.

---

### 2. Frontend Contract Field Definitions

The data contract defines five primary UI sections:

```mermaid
flowchart TD
    API["Smart Catch Forecast API Payload<br/>(Future Integration Endpoint)"] --> Summary["A. Automatic Summary<br/>description, range, status, caveats"]
    API --> Cards["B. Four Quarterly Cards<br/>Q1-Q4 2027 projections & 2025 deltas"]
    API --> Chart["C. Model Comparison Chart<br/>Multi-model series across Q1-Q4 2027"]
    API --> Sensitivity["D. Scenario Sensitivity Table<br/>Scenarios A, B, B2 spreads & rank"]
    API --> Narratives["E. Two Distinct Narrative Blocks<br/>1. Analisis Hasil Prediksi (Numerical)<br/>2. Interpretasi Hasil Prediksi (Scientific)"]
```

---

### 3. Concrete Contract Schemas and Sample Verified Payloads

Below is the production-ready JSON schema specification with concrete, mathematically verified values from Task 5.3:

#### A. Automatic Summary Payload (`automatic_summary`)
```json
{
  "summary_title": "Ringkasan Prakiraan Tangkapan Ikan Selar Kuning 2027",
  "forecast_species": "Ikan Selar Kuning (Selaroides leptolepis)",
  "geographic_domain": "Statistik Pendaratan Regional DKP Kabupaten Serang / Banten",
  "forecast_origin": "2026-Q3",
  "forecast_origin_cpue_kg_per_trip": 2.5611,
  "nominal_catch_range_kg_per_trip": {
    "min_nominal_cpue": 1.2034,
    "max_nominal_cpue": 2.5611,
    "display_text": "1,20 – 2,56 kg/trip"
  },
  "operational_readiness": "EKSPLORATORI_AWAL_NON_OPERASIONAL",
  "executive_summary_text": "Prakiraan eksploratori CPUE regional untuk tahun 2027 mengindikasikan tingkat tangkapan berkisar antara 1,20 hingga 2,56 kg/trip, dengan model Huber Robust AR(1) memproyeksikan stabilitas pada ~1,70 kg/trip. Angka ini mencerminkan laju tangkapan nominal regional DKP Kabupaten Serang dan bukan merupakan prediksi kelimpahan stok lokal di perairan Pulau Sangiang.",
  "warning_badges": [
    "DATA_REGIONAL_BUKAN_LOKAL_SANGIANG",
    "CPUE_NOMINAL_UNSTANDARDIZED",
    "TIDAK_MENANGKAP_POLA_MUSIMAN",
    "INTERVAL_PREDIKSI_TIDAK_DIKALIBRASI"
  ]
}
```

#### B. Four Quarterly Cards Payload (`quarterly_forecast_cards`)
```json
[
  {
    "card_id": "2027_Q1",
    "quarter_code": "Q1 2027",
    "quarter_label": "Kuartal 1 (Januari – Maret 2027)",
    "horizon_step": 2,
    "target_month": "Maret 2027",
    "models": {
      "Huber_Robust_AR1": {
        "predicted_cpue_kg_per_trip": 1.7015,
        "absolute_change_vs_2025": 1.0343,
        "percentage_change_vs_2025": 155.02
      },
      "Historical_Median": {
        "predicted_cpue_kg_per_trip": 1.2034,
        "absolute_change_vs_2025": 0.5362,
        "percentage_change_vs_2025": 80.37
      },
      "Naive_Persistence": {
        "predicted_cpue_kg_per_trip": 2.5611,
        "absolute_change_vs_2025": 1.8939,
        "percentage_change_vs_2025": 283.86
      }
    },
    "reference_benchmark_2025": {
      "reference_quarter": "2025-Q1",
      "observed_cpue_kg_per_trip": 0.6672,
      "context_note": "Peningkatan persentase tinggi terjadi karena nilai aktual Q1 2025 merupakan titik terendah musiman historis."
    },
    "card_status": "EKSPLORATORI"
  },
  {
    "card_id": "2027_Q2",
    "quarter_code": "Q2 2027",
    "quarter_label": "Kuartal 2 (April – Juni 2027)",
    "horizon_step": 3,
    "target_month": "Juni 2027",
    "models": {
      "Huber_Robust_AR1": {
        "predicted_cpue_kg_per_trip": 1.7014,
        "absolute_change_vs_2025": -3.9162,
        "percentage_change_vs_2025": -69.71
      },
      "Historical_Median": {
        "predicted_cpue_kg_per_trip": 1.2034,
        "absolute_change_vs_2025": -4.4142,
        "percentage_change_vs_2025": -78.58
      },
      "Naive_Persistence": {
        "predicted_cpue_kg_per_trip": 2.5611,
        "absolute_change_vs_2025": -3.0565,
        "percentage_change_vs_2025": -54.41
      }
    },
    "reference_benchmark_2025": {
      "reference_quarter": "2025-Q2",
      "observed_cpue_kg_per_trip": 5.6176,
      "context_note": "Penurunan persentase mencerminkan perbandingan baseline lokasi terhadap puncak penangkapan kuartal 2 tahun 2025."
    },
    "card_status": "EKSPLORATORI"
  },
  {
    "card_id": "2027_Q3",
    "quarter_code": "Q3 2027",
    "quarter_label": "Kuartal 3 (Juli – September 2027)",
    "horizon_step": 4,
    "target_month": "September 2027",
    "models": {
      "Huber_Robust_AR1": {
        "predicted_cpue_kg_per_trip": 1.7014,
        "absolute_change_vs_2025": -16.4447,
        "percentage_change_vs_2025": -90.62
      },
      "Historical_Median": {
        "predicted_cpue_kg_per_trip": 1.2034,
        "absolute_change_vs_2025": -16.9427,
        "percentage_change_vs_2025": -93.37
      },
      "Naive_Persistence": {
        "predicted_cpue_kg_per_trip": 2.5611,
        "absolute_change_vs_2025": -15.5850,
        "percentage_change_vs_2025": -85.89
      }
    },
    "reference_benchmark_2025": {
      "reference_quarter": "2025-Q3",
      "observed_cpue_kg_per_trip": 18.1461,
      "context_note": "Penurunan tajam terjadi karena nilai aktual Q3 2025 merupakan lonjakan anomali musiman tertinggi dalam seri historis."
    },
    "card_status": "EKSPLORATORI"
  },
  {
    "card_id": "2027_Q4",
    "quarter_code": "Q4 2027",
    "quarter_label": "Kuartal 4 (Oktober – Desember 2027)",
    "horizon_step": 5,
    "target_month": "Desember 2027",
    "models": {
      "Huber_Robust_AR1": {
        "predicted_cpue_kg_per_trip": 1.7014,
        "absolute_change_vs_2025": -0.9030,
        "percentage_change_vs_2025": -34.67
      },
      "Historical_Median": {
        "predicted_cpue_kg_per_trip": 1.2034,
        "absolute_change_vs_2025": -1.4010,
        "percentage_change_vs_2025": -53.79
      },
      "Naive_Persistence": {
        "predicted_cpue_kg_per_trip": 2.5611,
        "absolute_change_vs_2025": -0.0433,
        "percentage_change_vs_2025": -1.66
      }
    },
    "reference_benchmark_2025": {
      "reference_quarter": "2025-Q4",
      "observed_cpue_kg_per_trip": 2.6044,
      "context_note": "Naive Persistence menunjukkan paritas sangat tinggi (-1.66%) terhadap tingkat penangkapan Q4 2025."
    },
    "card_status": "EKSPLORATORI"
  }
]
```

#### C. Model Comparison Chart Payload (`chart_model_comparison`)
```json
{
  "chart_type": "line",
  "x_axis": {
    "title": "Kuartal Target 2027",
    "categories": ["Q1 2027", "Q2 2027", "Q3 2027", "Q4 2027"]
  },
  "y_axis": {
    "title": "Nominal CPUE (kg/trip)",
    "min": 0.0,
    "max": 3.0
  },
  "series": [
    {
      "name": "Huber Robust AR(1)",
      "color": "#2563EB",
      "data": [1.7015, 1.7014, 1.7014, 1.7014],
      "tooltip_role": "Adaptive Robust Location Proxy"
    },
    {
      "name": "Historical Median",
      "color": "#10B981",
      "data": [1.2034, 1.2034, 1.2034, 1.2034],
      "tooltip_role": "Sample Median Baseline"
    },
    {
      "name": "Naive Persistence",
      "color": "#F59E0B",
      "data": [2.5611, 2.5611, 2.5611, 2.5611],
      "tooltip_role": "Origin Persistence Benchmark"
    }
  ]
}
```

#### D. Scenario Sensitivity Table Payload (`scenario_sensitivity_table`)
```json
{
  "table_title": "Analisis Sensitivitas Skenario Penanganan Data Q1 2026",
  "columns": [
    "Model",
    "Kuartal",
    "Skenario A (Lengkap)",
    "Skenario B (Target Eksklusi)",
    "Skenario B2 (Eksklusi Penuh)",
    "Rentang Sensitivitas (Spread)",
    "Tingkat Sensitivitas"
  ],
  "rows": [
    {
      "model": "Naive Persistence",
      "quarter": "Semua Kuartal (Q1–Q4)",
      "scen_a": 2.5611,
      "scen_b": 2.5611,
      "scen_b2": 2.5611,
      "spread_kg_per_trip": 0.0000,
      "sensitivity_level": "Sangat Invarian (0.0 kg/trip)"
    },
    {
      "model": "Huber Robust AR(1)",
      "quarter": "Q1 2027 (Puncak Sensitivitas)",
      "scen_a": 1.7015,
      "scen_b": 1.8899,
      "scen_b2": 1.6975,
      "spread_kg_per_trip": 0.1924,
      "sensitivity_level": "Rendah (Maks 0.1924 kg/trip)"
    },
    {
      "model": "Historical Median",
      "quarter": "Semua Kuartal (Q1–Q4)",
      "scen_a": 1.2034,
      "scen_b": 1.2034,
      "scen_b2": 1.8822,
      "spread_kg_per_trip": 0.6788,
      "sensitivity_level": "Moderat (0.6788 kg/trip)"
    }
  ]
}
```

#### E. Two Distinct Narrative Sections

```json
{
  "narrative_sections": {
    "analisis_hasil_prediksi": {
      "section_title": "Analisis Hasil Prediksi",
      "section_type": "NUMERICAL_OUTCOME_ANALYSIS",
      "content": "Proyeksi ketiga model konvergen dalam rentang sempit antara 1,20 hingga 2,56 kg/trip. Model Huber Robust AR(1) memproyeksikan lintasan stabil pada 1,70 kg/trip karena koefisien kemiringan autoregresif mendekati nol (phi ≈ -0,0077), menyebabkan model berperan sebagai penaksir lokasi robust. Historical Median menghasilkan nilai tetap 1,20 kg/trip berdasarkan median sampel historis, sedangkan Naive Persistence memproyeksikan nilai tetap 2,56 kg/trip berdasarkan observasi kuartal terakhir 2026-Q3. Perbedaan persentase terhadap tahun 2025 (+155% pada Q1 dan -91% pada Q3) dipicu oleh volatilitas musiman ekstrem pada tahun referensi 2025, bukan oleh fluktuasi internal model."
    },
    "interpretasi_hasil_prediksi": {
      "section_title": "Interpretasi Hasil Prediksi & Batasan Ilmiah",
      "section_type": "SCIENTIFIC_CAVEATS_AND_BOUNDARIES",
      "content": "Hasil proyeksi ini harus diinterpretasikan dengan kehati-hatian ilmiah yang ketat. Pertama, proyeksi ini didasarkan pada data pendaratan regional DKP Kabupaten Serang dan tidak dapat diartikan sebagai laju tangkapan spesifik di perairan sekitar Pulau Sangiang. Kedua, estimasi CPUE menggunakan denominasi trip turunan (derived effort) dan mencerminkan CPUE nominal, bukan kelimpahan stok terstandarisasi. Ketiga, proyeksi datar yang dihasilkan tidak membuktikan adanya pola musim yang konstan, melainkan karena ketiadaan komponen musiman (seasonal dummy / trigonometric terms) pada model kandidat. Keempat, interval prediksi dan tingkat akurasi persentase ditahan secara ketat karena ukuran sampel validasi bertingkat lima langkah tidak mencukupi untuk kalibrasi probabilistik yang valid."
    }
  }
}
```

---

### 5. Contract Readiness Assessment

- **Contract Specification Status:** ✅ `FRONTEND_DATA_CONTRACT_READY = True`
- **Laravel / DB Impact:** Zero modifications made to Laravel files, controllers, or database tables.
- **Integration Prerequisite:** The contract is fully prepared for future integration when the project transitions from experimental research to production development.

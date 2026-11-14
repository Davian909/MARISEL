# MARISEL SMART CATCH FORECAST
## TASK 5.3 — EXPLORATORY 2027 FORECAST RESULTS
### QUARTERLY PROJECTIONS, 2025 REFERENCE COMPARISON & USER-FACING PREPARATION

**Document ID:** MARISEL-53-RESULTS  
**Date:** 2026-11-09  
**Target Species:** Yellowstripe Scad (*Selaroides leptolepis* / Ikan Selar Kuning)  
**Forecast Origin:** `2026-Q3` (Index 19, CPUE = **2.5611 kg/trip**)  
**Primary Dataset:** `ai-engine/data/processed/task_5_3/exploratory_2027_forecasts.csv`

---

### 1. Primary 2027 Quarterly Projections Table

Provisional quarterly CPUE predictions (kg/trip) across all 3 models and 3 scenarios:

| Forecast Period | Horizon ($h$) | Scenario A: Huber AR(1) | Scenario A: Hist Median | Scenario A: Naive Persist | Scenario B: Huber AR(1) | Scenario B2: Huber AR(1) | Scenario B2: Hist Median |
|:---:|:---:|---:|---:|---:|---:|---:|---:|
| **2026-Q4 (Bridge)** | $h=1$ | *1.6948* | *1.2034* | *2.5611* | *1.8835* | *1.6910* | *1.8822* |
| **2027-Q1 (March)** | $h=2$ | **1.7015** | **1.2034** | **2.5611** | **1.8899** | **1.6975** | **1.8822** |
| **2027-Q2 (June)** | $h=3$ | **1.7014** | **1.2034** | **2.5611** | **1.8898** | **1.6975** | **1.8822** |
| **2027-Q3 (Sept)** | $h=4$ | **1.7014** | **1.2034** | **2.5611** | **1.8898** | **1.6975** | **1.8822** |
| **2027-Q4 (Dec)** | $h=5$ | **1.7014** | **1.2034** | **2.5611** | **1.8898** | **1.6975** | **1.8822** |

*(Note: 2026-Q4 represents the intermediate unobserved recursive bridge and is excluded from the four 2027 forecast cards).*

---

### 2. Reference Comparison Against Corresponding Quarter in 2025

Differences are evaluated strictly against the verified complete quarters of **2025** (Scenario A verified baseline):
- **2025-Q1 Observed CPUE:** **`0.6672` kg/trip**
- **2025-Q2 Observed CPUE:** **`5.6176` kg/trip**
- **2025-Q3 Observed CPUE:** **`18.1461` kg/trip**
- **2025-Q4 Observed CPUE:** **`2.6044` kg/trip**

$$\Delta_{\text{abs}} = \hat{y}_{2027} - y_{2025}, \quad \Delta_{\%} = \frac{\hat{y}_{2027} - y_{2025}}{y_{2025}} \times 100\%$$

#### Reference Comparison Table (Scenario A Projections):
| Period | Observed 2025 CPUE | Model | Projected 2027 CPUE | Absolute Change | Percentage Change | Reference Context |
|:---:|---:|---|---:|---:|---:|---|
| **2027-Q1** | 0.6672 kg/trip | **`Huber_Robust_AR1`** | **1.7015** | $+1.0343$ | **$+155.02\%$** | Compared to low Q1 2025 baseline |
| | | `Historical_Median` | 1.2034 | $+0.5362$ | $+80.37\%$ | Compared to low Q1 2025 baseline |
| | | `Naive_Persistence` | 2.5611 | $+1.8939$ | $+283.86\%$ | Compared to low Q1 2025 baseline |
| **2027-Q2** | 5.6176 kg/trip | **`Huber_Robust_AR1`** | **1.7014** | $-3.9162$ | **$-69.71\%$** | Compared to high Q2 2025 seasonal surge |
| | | `Historical_Median` | 1.2034 | $-4.4142$ | $-78.58\%$ | Compared to high Q2 2025 seasonal surge |
| | | `Naive_Persistence` | 2.5611 | $-3.0565$ | $-54.41\%$ | Compared to high Q2 2025 seasonal surge |
| **2027-Q3** | 18.1461 kg/trip | **`Huber_Robust_AR1`** | **1.7014** | $-16.4447$ | **$-90.62\%$** | Compared to extreme Q3 2025 historical peak |
| | | `Historical_Median` | 1.2034 | $-16.9427$ | $-93.37\%$ | Compared to extreme Q3 2025 historical peak |
| | | `Naive_Persistence` | 2.5611 | $-15.5850$ | $-85.89\%$ | Compared to extreme Q3 2025 historical peak |
| **2027-Q4** | 2.6044 kg/trip | **`Huber_Robust_AR1`** | **1.7014** | $-0.9030$ | **$-34.67\%$** | Compared to moderate Q4 2025 level |
| | | `Historical_Median` | 1.2034 | $-1.4010$ | $-53.79\%$ | Compared to moderate Q4 2025 level |
| | | `Naive_Persistence` | 2.5611 | $-0.0433$ | **$-1.66\%$** | Near parity with Q4 2025 level |

---

### 3. User-Facing Frontend Structure Preparation

This section details the layout components prepared for the future Smart Catch Forecast user interface:

#### A. Automatic Summary (Ringkasan Otomatis)
> *"Prakiraan eksploratori CPUE regional untuk tahun 2027 mengindikasikan proyeksi tingkat tangkapan berkisar antara **1,20 hingga 2,56 kg/trip**, dengan model Huber Robust AR(1) memproyeksikan stabilitas pada **~1,70 kg/trip**. Angka ini mencerminkan laju tangkapan nominal regional DKP Kabupaten Serang dan bukan merupakan prediksi kelimpahan stok lokal di perairan Pulau Sangiang."*

#### B. Four Quarterly Forecast Cards (Kartu Proyeksi Kuartalan 2027)

```carousel
### Q1 2027 (Januari – Maret)
- **Prakiraan CPUE:** **1,70 kg/trip** (Huber) / **1,20 kg/trip** (Median) / **2,56 kg/trip** (Persistence)
- **Perubahan vs Kuartal yang Sama 2025 (0,67 kg/trip):** **+155,0%** (Huber) / **+80,4%** (Median)
- **Status:** Eksploratori Awal
- **Catatan:** Peningkatan persentase tinggi terjadi karena nilai aktual Q1 2025 merupakan titik terendah musiman.
<!-- slide -->
### Q2 2027 (April – Juni)
- **Prakiraan CPUE:** **1,70 kg/trip** (Huber) / **1,20 kg/trip** (Median) / **2,56 kg/trip** (Persistence)
- **Perubahan vs Kuartal yang Sama 2025 (5,62 kg/trip):** **-69,7%** (Huber) / **-78,6%** (Median)
- **Status:** Eksploratori Awal
- **Catatan:** Penurunan mencerminkan perbandingan baseline lokasi terhadap puncak penangkapan kuartal 2 tahun 2025.
<!-- slide -->
### Q3 2027 (Juli – September)
- **Prakiraan CPUE:** **1,70 kg/trip** (Huber) / **1,20 kg/trip** (Median) / **2,56 kg/trip** (Persistence)
- **Perubahan vs Kuartal yang Sama 2025 (18,15 kg/trip):** **-90,6%** (Huber) / **-93,4%** (Median)
- **Status:** Eksploratori Awal
- **Catatan:** Q3 2025 merupakan lonjakan anomali musiman tertinggi dalam seri data historis.
<!-- slide -->
### Q4 2027 (Oktober – Desember)
- **Prakiraan CPUE:** **1,70 kg/trip** (Huber) / **1,20 kg/trip** (Median) / **2,56 kg/trip** (Persistence)
- **Perubahan vs Kuartal yang Sama 2025 (2,60 kg/trip):** **-34,7%** (Huber) / **-1,7%** (Persistence)
- **Status:** Eksploratori Awal
- **Catatan:** Naive Persistence menunjukkan paritas tinggi terhadap tingkat penangkapan Q4 2025.
```

#### C. Comparative Model Chart Data (Data Grafik Perbandingan Model)
Chart-ready JSON payload for frontend visualization across Q1–Q4 2027:

```json
{
  "labels": ["Q1 2027", "Q2 2027", "Q3 2027", "Q4 2027"],
  "series": [
    {
      "name": "Huber Robust AR(1) (Scenario A)",
      "data": [1.7015, 1.7014, 1.7014, 1.7014],
      "role": "adaptive_robust_location"
    },
    {
      "name": "Historical Median (Scenario A)",
      "data": [1.2034, 1.2034, 1.2034, 1.2034],
      "role": "sample_median_baseline"
    },
    {
      "name": "Naive Persistence (All Scenarios)",
      "data": [2.5611, 2.5611, 2.5611, 2.5611],
      "role": "last_known_origin_benchmark"
    }
  ]
}
```

#### D. Analisis Hasil Prediksi (Mathematical Analysis)
- Proyeksi ketiga model konvergen pada rentang nominal yang sangat sempit (**$1,20 - 2,56$ kg/trip**).
- Model Huber Robust AR(1) dan Historical Median memproyeksikan lintasan datar karena kemiringan autoregresif ($\phi \approx -0.007$) tertahan mendekati nol oleh leverage historis 2022-Q1 ($130,31$ kg/trip).
- Perbedaan persentase besar terhadap kuartal yang sama tahun 2025 bukan disebabkan oleh dinamika struktural model, melainkan akibat variabilitas musiman ekstrem pada tahun 2025 ($0,67$ hingga $18,15$ kg/trip).

#### E. Interpretasi Hasil Prediksi (Scientific & Research Caveat)
- Data historis mencerminkan pencatatan pendaratan regional DKP Kabupaten Serang dengan estimasi trip berbasis alokasi persentase tahunan, bukan trip aktual terverifikasi di perairan Pulau Sangiang.
- Nilai proyeksi ini adalah **indikator nominal tentatif**, bukan estimasi kelimpahan biomassa atau kuota penangkapan berkelanjutan.
- Tidak boleh digunakan sebagai dasar keputusan operasional penangkapan komersial atau kebijakan tanpa data perikanan berbasis logbook kapal harian.

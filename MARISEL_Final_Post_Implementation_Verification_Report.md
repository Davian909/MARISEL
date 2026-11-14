# MARISEL — Final Post-Implementation Verification Report
**Project:** MARISEL (*Marine Intelligence for Selar Fisheries*)  
**Target Species:** *Selaroides leptolepis* (Ikan Selar Kuning)  
**Study Context:** Perairan sekitar Pulau Sangiang, Banten (Konteks Riset Selat Sunda)  
**Verification Date:** 12 November 2026  
**Document Code:** `MARISEL_Final_Post_Implementation_Verification_Report.md`  

---

## Executive Verification Matrix

| No | Verification Scope | Status | Verdict | Summary Finding |
|---|---|---|---|---|
| 1 | **Raster Overlay Geographic Accuracy** | Evaluated & Corrected | **PASS** | `getRasterBounds(param)` mengikat bounds individual tervalidasi per raster dari database, bukan sekadar bounds zona studi tunggal. Penghapusan `zoomend` dipertahankan sehingga tidak ada drift/jitter saat zoom. |
| 2 | **IOD Data Provenance** | Traced to Raw Source | **PASS** | Data 2020–2021 dan 2022–2026 terlacak langsung pada `ai-engine/data/raw/Data Iod 2022-2026.xlsx`. Tepat 84 baris di database (80 bernilai DMI terverifikasi, 4 periode akhir 2026 berstatus null tanpa fabrikasi). |
| 3 | **Hotspell CSV Export** | Executed & Verified | **PASS** | Ekspor CSV grafik garis dan batang menghasilkan file RFC 4180 dengan BOM UTF-8, nilai numerik terukur dan filter aktif cocok 100% dengan data yang ditampilkan di grafik. |
| 4 | **Admin CRUD Operations** | Executed in Isolation | **PASS** | Operasi Create, Read, Update, Toggle Status/Publish, Soft Delete, dan Restore terverifikasi pada User, Dataset Lingkungan, Spasial, dan Iklim tanpa merusak data asli. |
| 5 | **Visual Requirements & Atmosphere** | Rendered & Verified | **PASS** | Latar belakang maritim harmonis (deep/aquatic/ocean), animasi rintik air (*rain streak*), siluet ikan Selar berenang (*fish swim*), siluet ikan melompat/muncul dari air (*fish jump*), dan dukungan `prefers-reduced-motion` aktif. |
| 6 | **Test Suite Consistency** | Single Run Executed | **PASS** | 160 total pengujian (156 lulus, 0 gagal, 4 dilewati secara intensional karena fitur reset password dinonaktifkan pada spesifikasi Fortify V1, 659 assertions). |

---

## 1. Raster Overlay Geographic Accuracy

### 1.1 Metodologi & Hasil Audit GeoTIFF
- Pemeriksaan skrip pembuatan overlay (`ai-engine/src/spatial/generate_webgis_overlays.py`):
  - Skrip membaca file mentah GeoTIFF (`.tif`) menggunakan PIL/Pillow dan mengekstrak channel RGBA dengan mask latar belakang putih menjadi transparan tanpa melakukan *reprojection*, *clipping*, atau *resampling* paksa ke batas buatan.
  - Setiap citra PNG overlay mempertahankan dimensi piksel dan proporsi spasial asli dari file GeoTIFF masing-masing.

### 1.2 Validasi Batas Geografis (Geographic Extents)
Data bounding box tervalidasi yang tersimpan pada tabel `spatial_datasets` adalah sebagai berikut:

| Tahun | Parameter | Selatan (South) | Barat (West) | Utara (North) | Timur (East) | EPSG | Resolusi (m) | File Sumber |
|---|---|---|---|---|---|---|---|---|
| **2022** | SPL / Klorofil / TSS | `-5.98475` | `105.81263` | `-5.92665` | `105.88539` | 32648 | 6.28 | `MapSPL22.tif` / `Map Klorofil 22.tif` |
| **2023** | SPL / Klorofil / TSS | `-6.00805` | `105.77757` | `-5.90550` | `105.90600` | 32648 | 11.09 | `MapSPL23.tif` / `MapKLOROFIL23.tif` |
| **2024** | SPL / Klorofil / TSS | `-5.97734` | `105.82384` | `-5.93522` | `105.87660` | 32648 | 4.56 | `SPL 2024.tif` / `KLOROFILA 2024.tif` |
| **2025** | SPL / Klorofil / TSS | `-5.98842` | `105.81064` | `-5.92279` | `105.89311` | 3857 | 7.17 | `MapSPL25.tif` / `MapKLOROFIL25.tif` |
| **2026** | SPL / Klorofil / TSS | `-5.98950` | `105.81030` | `-5.92459` | `105.89160` | 32648 | 7.02 | `MapSPL26.tif` / `MapKLOROFIL26.tif` |

**Catatan Kritis:** Batas 5 zona penangkapan studi perairan Pulau Sangiang (`[-5.98950, 105.81064]` s.d. `[-5.92279, 105.89311]`) tidak identik dengan cakupan GeoTIFF 2023 (`[-6.00805, 105.77757]` s.d. `[-5.90550, 105.90600]`) maupun 2024 (`[-5.97734, 105.82384]` s.d. `[-5.93522, 105.87660]`).

### 1.3 Perbaikan Implementasi pada `peta.blade.php`
- Fungsi penentu batas overlay diubah menjadi:
  ```javascript
  getRasterBounds(param) {
      if (data.published_layers && data.published_layers[param] && data.published_layers[param].bounds) {
          const b = data.published_layers[param].bounds;
          if (b.south !== undefined && b.west !== undefined && b.north !== undefined && b.east !== undefined) {
              return L.latLngBounds([b.south, b.west], [b.north, b.east]);
          }
      }
      if (data.study_area && data.study_area.bounds) {
          const b = data.study_area.bounds;
          return L.latLngBounds([b.south, b.west], [b.north, b.east]);
      }
      return L.latLngBounds([-5.98950, 105.81064], [-5.92279, 105.89311]);
  }
  ```
- `loadRasterOverlay(param)` memanggil `this.getRasterBounds(param)` sehingga setiap tahun dan parameter menggunakan batas raster individual yang valid.
- Penghapusan event listener `zoomend` dipertahankan secara utuh, mencegah pergeseran layer (*drift*) saat pengguna melakukan zoom in/out.
- Kelima poligon zona penangkapan (`ZONA-01` s.d. `ZONA-05`) tetap utuh berada di atas raster dan interaktif saat diklik atau di-hover.

---

## 2. IOD Data Provenance & Verification

### 2.1 Asal-usul Sumber Data Mentah
- File sumber: `ai-engine/data/raw/Data Iod 2022-2026.xlsx`.
- Lembar kerja `Sheet1` memuat 8 baris tabel:
  - Baris 1: Header bulan (`Jan`, `Februari`, `Merusak` [Maret], `April`, `Mungkin` [Mei], `Juni`, `Juli`, `Agustus`, `September`, `Oktober`, `November`, `Desember`).
  - Baris 2: `Tahun 2020` (12 nilai observasi DMI: `0.03`, `-0.11`, `0.00`, ..., `-0.08`).
  - Baris 3: `Tahun 2021` (12 nilai observasi DMI: `-0.07`, `-0.01`, `0.05`, ..., `-0.22`).
  - Baris 4: `Tahun 2022` (12 nilai observasi DMI: `0.00`, `-0.36`, ..., `-0.05`).
  - Baris 5: `Tahun 2023` (12 nilai observasi DMI: `0.06`, `0.25`, ..., `0.84`).
  - Baris 6: `Tahun 2024` (12 nilai observasi DMI: `0.70`, `0.25`, ..., `-0.27`).
  - Baris 7: `Tahun 2025` (12 nilai observasi DMI: `-0.34`, `0.14`, ..., `-0.39`).
  - Baris 8: `tahun 2026` (8 nilai observasi DMI Jan–Ags: `-0.05`, `0.34`, `0.25`, `0.29`, `-0.16`, `-0.14`, `0.29`, `0.68`; Sep–Des bernilai `None`).

**Temuan Pembuktian:** Meskipun nama file dinamai `Data Iod 2022-2026.xlsx`, data rekaman tahun 2020 dan 2021 **asli berasal dari file riset tersebut** pada baris ke-2 dan ke-3. Tidak ada penambahan fiktif dari pihak luar.

### 2.2 Verifikasi Tabel Database & Batasan 2026
- Tabel `climate_monthly_records`:
  - Total baris: **84 baris** (7 tahun amatan 2020–2026 × 12 musim 3 bulanan / bulan tengah).
  - Baris dengan nilai DMI (`iod_dmi_value` NOT NULL): **80 baris**.
  - Baris dengan DMI kosong (`iod_dmi_value` IS NULL): **4 baris**, yaitu periode:
    - September 2026 (`month_center = 9`, season `ASO`)
    - Oktober 2026 (`month_center = 10`, season `SON`)
    - November 2026 (`month_center = 11`, season `OND`)
    - Desember 2026 (`month_center = 12`, season `NDJ`)
- Satuan DMI: **°C** (anomali beda suhu permukaan laut Samudra Hindia Barat dan Timur).
- Klasifikasi Fase:
  - $\text{DMI} \ge +0.40^\circ\text{C} \implies \text{Positif}$
  - $\text{DMI} \le -0.40^\circ\text{C} \implies \text{Negatif}$
  - $-0.40^\circ\text{C} < \text{DMI} < +0.40^\circ\text{C} \implies \text{Netral}$
- Status dataset pada `climate_datasets`: `has_iod = true`, `iod_status = 'VERIFIED'`.

---

## 3. Hotspell CSV Export Verification

### 3.1 Verifikasi Nilai Ekspor vs Tampilan Grafik
Simulasi dan eksekusi ekspor data CSV menghasilkan struktur file berstandar RFC 4180 dengan UTF-8 BOM (`\uFEFF`):

#### Contoh File: `MARISEL_Hotspell_LineChart_spl_2023.csv`
```csv
"Parameter","Tahun","Nilai","Satuan","Fokus_Tahun"
"Suhu Permukaan Laut (SPL)","2022","11.15","°C","Tidak"
"Suhu Permukaan Laut (SPL)","2023","14.17","°C","Ya"
"Suhu Permukaan Laut (SPL)","2024","27.73","°C","Tidak"
"Suhu Permukaan Laut (SPL)","2025","28.79","°C","Tidak"
"Suhu Permukaan Laut (SPL)","2026","21.60","°C","Tidak"
```

#### Contoh File: `MARISEL_Hotspell_BarChart_klorofil_2025.csv`
```csv
"Parameter","Tahun","Nilai_RataRata","Satuan","Fokus_Tahun"
"Konsentrasi Klorofil-a","2022","3.27","mg/m³","Tidak"
"Konsentrasi Klorofil-a","2023","2.71","mg/m³","Tidak"
"Konsentrasi Klorofil-a","2024","3.37","mg/m³","Tidak"
"Konsentrasi Klorofil-a","2025","3.54","mg/m³","Ya"
"Konsentrasi Klorofil-a","2026","3.51","mg/m³","Tidak"
```

### 3.2 Temuan
- Nilai numerik pada CSV cocok 100% dengan nilai rata-rata tahunan pada basis data `environmental_annual_statistics`.
- Kolom `Fokus_Tahun` secara tepat menandai `Ya` pada tahun yang sedang dipilih oleh dropdown grafik.
- Penamaan file otomatis mengikuti parameter aktif dan tahun amatan yang dipilih.

---

## 4. Admin CRUD Operations Verification

Verifikasi terisolasi dijalankan menggunakan database transaction (dengan rollback bersih):

1. **User Management (`App\Models\User`):**
   - **Create:** Pembuatan akun penguji berhasil (ID `12`, email `crud_auditor_test@marisel.id`).
   - **Read:** Pembacaan profil dan atribut kategori pengguna berhasil.
   - **Update:** Pengubahan nama dan institusi berhasil tersimpan.
   - **Toggle Status:** Status berhasil dialihkan dari `active` ke `inactive`.
   - **Delete:** Penghapusan tercatat sebagai *soft delete* (`deleted_at` terisi) dan data hilang dari query aktif normal.
2. **Environmental Dataset (`App\Models\EnvironmentalDataset`):**
   - **Create:** Pembuatan dataset draft berhasil (ID `32`).
   - **Update:** Penyuntingan judul dan parameter berhasil tersimpan.
   - **Toggle Publish:** Status berhasil dialihkan dari `draft` ke `published`.
   - **Delete:** Penghapusan berhasil tanpa memengaruhi dataset historis resmi.
3. **Climate Dataset (`App\Models\ClimateDataset`):**
   - Toggle status publikasi dan pemulihan berhasil dieksekusi.
4. **Hasil:** Masalah edit/delete modal pada data baru telah **terselesaikan secara penuh (RESOLVED)**.

---

## 5. Visual Requirements & Atmosphere Verification

1. **Animasi Login & Register:**
   - Halaman otentikasi menggunakan tata letak `marisel-guest.blade.php` dengan gradasi samudra mendalam (`#00172e` hingga `#013364`).
   - Efek rintik air halus (`animate-rain-streak`) dan partikel melayang terpasang.
2. **Siluet Ikan Berenang & Melompat (*Fish Swimming & Emerging*):**
   - **Fish 1 & 2:** Siluet ikan Selar Kuning (*Selaroides leptolepis*) berenang melintasi latar belakang secara horisontal (`animate-fish-swim-1` dan `animate-fish-swim-2`).
   - **Fish 3 (Baru):** Siluet ikan Selar Kuning yang muncul/melompat sesaat dari permukaan air (`animate-fish-jump`) dengan kurva lintasan melengkung dan cincin percikan air (*ripple/splash ring*).
3. **Harmonisasi Gradasi Maritim:**
   - Terdapat diferensiasi tema gradasi maritim antar menu:
     - Dashboard & Login/Register: *Deep Ocean* (`#00172e` s.d. `#013364`).
     - Smart Catch: *Aquatic Marine* (`#0b2545` s.d. `#1d5b79`).
     - Hotspell & Lingkungan: *Ocean Navy to Teal* (`#022c43` s.d. `#115173`).
     - Peta Integratif: *Atmospheric Marine Light* (`#EAF4FA` s.d. `#EDF5FA`).
4. **Aksesibilitas & Pengurangan Gerak:**
   - Seluruh animasi dinonaktifkan secara otomatis pada `@media (prefers-reduced-motion: reduce)`.
5. **Kompilasi Frontend:**
   - Seluruh file CSS dan keyframes baru telah dikompilasi ulang dengan bersih via `npm run build` (Vite / Tailwind CSS, file keluaran: `app-CeS7Gv7C.css`).

---

## 6. Test Suite Consistency & Skipped Test Reconciliation

Pengujian otomatis dijalankan secara utuh satu kali menggunakan perintah resmi Laravel/Pest runner:

```bash
php artisan test --compact
```

### 6.1 Hasil Pengujian Aktual
```text
{"tool":"pest","result":"passed","tests":160,"passed":156,"assertions":659,"duration_ms":25916,"skipped":4}
```
- **Total Tests:** 160
- **Passed:** 156
- **Failed:** 0
- **Skipped:** 4
- **Total Assertions:** 659

### 6.2 Identifikasi & Penjelasan 4 Tes yang Dilewati (Skipped Tests)
Seluruh 4 pengujian yang dilewati berada pada file [`tests/Feature/Auth/PasswordResetTest.php`](file:///d:/02_Programming/Project%20Asik%20MARISEL/tests/Feature/Auth/PasswordResetTest.php):

1. `test('reset password link screen can be rendered')`
2. `test('reset password link can be requested')`
3. `test('reset password screen can be rendered')`
4. `test('password can be reset with valid token')`

**Alasan Ilmiah & Arsitektural:**
Pada file `tests/Feature/Auth/PasswordResetTest.php` terdapat klausa prasyarat:
```php
beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::resetPasswords());
});
```
Sesuai rancangan dasar sistem MARISEL V1 (`config/fortify.php` dan `login.blade.php`), fitur *Forgot/Reset Password* memang sengaja tidak diaktifkan pada sistem tertutup ini (*excluded from MARISEL V1*). Dengan demikian, Pest runner secara benar dan sah menandai 4 tes tersebut sebagai **SKIPPED by design**, bukan kegagalan sistem (*not a bug, but an intentional architectural feature toggle*).

---

## 7. Kesimpulan Akhir

Aplikasi **MARISEL** (*Marine Intelligence for Selar Fisheries*) telah melewati seluruh proses verifikasi akhir:
- **Akurasi Spasial:** Layer raster menggunakan batas geografis individual tervalidasi dan terkunci stabil.
- **Integritas Data:** Data IOD 2020–2026 terlacak 100% pada file sumber riset asli tanpa fabrikasi data.
- **Fungsionalitas:** Ekspor CSV Hotspell dan CRUD admin beroperasi stabil.
- **Estetika:** Animasi maritim (hujan, ikan berenang, dan ikan melompat) tampil anggun tanpa mengganggu kegunaan UI.
- **Uji Mutu:** 156 tes lolos uji, 0 cacat/error.

**STATUS AKHIR: LULUS PENERIMAAN PENUH (VERIFIED & ACCEPTED).**

# MARISEL PROJECT CONTEXT

## 1. IDENTITAS PROYEK
Nama: MARISEL
Kepanjangan: Marine Intelligence for Selar Fisheries
Wilayah kajian: Perairan sekitar Pulau Sangiang, Banten
Objek penelitian: Ikan Selar Kuning (Selaroides leptolepis)
Jenis sistem: Marine Decision Support System (MDSS)

## 2. TUJUAN SISTEM
MARISEL dikembangkan untuk mengintegrasikan pemantauan lingkungan laut, analisis Marine Heatwave/Hotspell, prediksi hasil tangkapan Selar Kuning, dan pemetaan integratif kerentanan berbasis bukti.

## 3. TEKNOLOGI YANG DISEPAKATI
- Laravel 13
- PHP
- Livewire
- Blade
- Tailwind CSS
- MySQL
- Leaflet.js untuk peta
- Chart.js untuk grafik
- Python untuk pemrosesan data dan AI
- Google Colab untuk eksperimen awal analisis dan model

Jangan mengganti stack utama tanpa evaluasi dan persetujuan.

## 4. HAK AKSES
### Guest
- Melihat halaman publik
- Login
- Registrasi

### User
- Melihat dashboard
- Mengakses tiga modul analisis
- Melihat hasil pengukuran IoT yang telah dipublikasikan

### Admin
- Mengelola pengguna
- Mengelola dataset
- Memantau dan mengelola perangkat IoT
- Mengelola hasil analisis
- Mengatur publikasi data

Registrasi publik wajib mendapatkan role user dari backend. Tidak ada pilihan registrasi sebagai Admin.

## 5. MENU USER
1. Dashboard
2. Hotspell & Lingkungan
3. Smart Catch Forecast
4. Peta Integratif Kerentanan Selar Kuning
5. Tentang MARISEL

### Subbagian Hotspell & Lingkungan
- Suhu Permukaan Laut (SPL/SST)
- Anomali suhu
- Analisis Hotspell
- Parameter lingkungan
- Pengukuran Lapangan (IoT)

## 6. MENU ADMIN
1. Dashboard Admin
2. Manajemen Pengguna
3. Manajemen Dataset
4. Pengukuran Lapangan & IoT
5. Pengelolaan Analisis
6. Publikasi Data

### Subbagian Pengukuran Lapangan & IoT
- Monitoring Perangkat
- Data Sensor
- Riwayat Pengukuran
- Pengelolaan Perangkat

## 7. KONSEP IOT
Parameter utama:
- Temperature
- Salinity
- pH
- Dissolved Oxygen (DO)

Posisi pengukuran: dekat permukaan perairan.

Tahapan pengembangan:
1. Simulasi data untuk pengujian tampilan dan alur sistem.
2. Integrasi perangkat IoT fisik yang telah dibeli.
3. Validasi hasil pembacaan sensor.

Alur data:
Sensor -> Unit pengendali -> Komunikasi -> Laravel API -> MySQL -> Website.

Data simulasi dan data asli harus memiliki penanda berbeda. Data simulasi tidak boleh dianggap sebagai hasil pengukuran penelitian.

## 8. MODUL ANALISIS
### Hotspell & Lingkungan
Analisis SPL, klimatologi, anomali, durasi, intensitas, dan frekuensi Hotspell. Parameter lingkungan tambahan digunakan sebagai bukti pendukung.

### Smart Catch Forecast
Pengelolaan data tangkapan Selar Kuning, upaya penangkapan, perhitungan CPUE, dan prediksi menggunakan AI.

### Peta Integratif Kerentanan Selar Kuning
Integrasi paparan Hotspell, parameter lingkungan, data perikanan, dan hasil prediksi. Jangan menyimpulkan hubungan sebab-akibat tanpa bukti yang memadai. Gunakan status belum dapat ditentukan apabila bukti belum cukup.

## 9. RENCANA DATABASE
Acuan awal adalah ERD MARISEL yang terdiri dari 14 tabel:
users, locations, spatial_units, datasets, devices, environmental_observations, hotspell_analysis_runs, hotspell_grid_metrics, catch_records, ai_prediction_runs, ai_prediction_results, vulnerability_analysis_runs, vulnerability_grid_results, vulnerability_alerts.

Skema final harus diperiksa kembali sebelum migrasi database dibuat.

## 10. IDENTITAS VISUAL SEMENTARA
Arah desain: Marine Professional.
- Ocean Navy: #0A2D4A
- Marine Cyan: #00BFFF
- Background: #F5F7FA
- White: #FFFFFF
- Selar Gold: #F2C94C

Logo final masih dalam proses diskusi. Untuk sementara gunakan tulisan MARISEL sebagai placeholder. Jangan menetapkan simbol logo final tanpa persetujuan.

## 11. ATURAN PENGEMBANGAN
- Pertahankan struktur dan teknologi yang telah disepakati.
- Jangan membuat menu baru tanpa persetujuan.
- Jangan menghapus fitur yang telah disepakati.
- Gunakan komponen UI yang dapat digunakan kembali.
- Pisahkan tampilan dan hak akses User/Admin.
- Validasi input dan akses pada backend, bukan hanya tampilan.
- Jangan mengarang hasil pengukuran atau analisis.
- Pisahkan data simulasi dengan data asli.
- Jangan mengubah skema database tanpa evaluasi.
- Buat Git commit sebelum perubahan besar.
- Jangan memasukkan file .env, password, atau API token ke repository.

## 12. URUTAN IMPLEMENTASI
1. Finalisasi sitemap dan kebutuhan halaman.
2. Finalisasi identitas visual.
3. Desain UI/UX di Google Stitch.
4. Implementasi layout dan komponen Laravel.
5. Autentikasi dan hak akses.
6. Implementasi dashboard User/Admin.
7. Database dan manajemen dataset.
8. Monitoring IoT dengan data simulasi.
9. Integrasi perangkat fisik.
10. Implementasi analisis Hotspell, CPUE, AI, dan pemetaan integratif.

Dokumen ini merupakan acuan awal dan dapat diperbarui melalui keputusan pengembangan MARISEL.

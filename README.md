# MARISEL — Marine Intelligence for Selar Fisheries

**Sistem Intelijen Spasial Kelautan dan Perikanan untuk Mendukung Pemantauan Lingkungan Perairan dan Analisis Perikanan Ikan Selar Kuning**

[![Website](https://img.shields.io/badge/Website-marisel.biz.id-087E8B?style=for-the-badge)](https://marisel.biz.id)
[![Repository](https://img.shields.io/badge/GitHub-Public_Repository-181717?style=for-the-badge&logo=github)](https://github.com/Davian909/MARISEL)

---

## 1. Tentang MARISEL

**MARISEL (Marine Intelligence for Selar Fisheries)** merupakan sistem informasi spasial kelautan dan perikanan berbasis web yang dikembangkan untuk mengintegrasikan informasi kondisi lingkungan perairan, analisis spasial, pemodelan kecerdasan buatan (*Artificial Intelligence*), dan informasi perikanan.

Proyek ini berfokus pada wilayah perairan sekitar **Pulau Sangiang, Banten**, dengan komoditas target **ikan Selar Kuning (*Selaroides leptolepis*)**.

MARISEL dikembangkan untuk membantu pengguna memperoleh, mengamati, dan memahami informasi kelautan dan perikanan melalui visualisasi data yang interaktif dan mudah diakses.

Sistem ini mengintegrasikan data lingkungan, informasi iklim, hasil pengolahan spasial, dan data historis perikanan ke dalam satu platform informasi.

## 2. Latar Belakang dan Tujuan

Kondisi lingkungan laut dan dinamika perikanan merupakan dua aspek yang saling berkaitan dalam pengelolaan sumber daya kelautan.

Namun, informasi mengenai kondisi lingkungan, perubahan parameter oseanografi, fenomena panas laut (*marine heatwave/hotspell*), serta dinamika hasil tangkapan sering kali tersedia dalam sumber dan bentuk penyajian yang berbeda.

MARISEL dikembangkan dengan tujuan:

- Mengintegrasikan informasi lingkungan perairan dan perikanan dalam satu sistem.
- Menyajikan visualisasi spasial kondisi perairan sekitar Pulau Sangiang.
- Mengamati perubahan parameter lingkungan dari tahun ke tahun.
- Mengembangkan pemodelan prediksi hasil tangkapan ikan Selar Kuning.
- Menyediakan informasi pendukung untuk memahami dinamika kelautan dan perikanan.
- Mempermudah akses informasi melalui platform web yang responsif.

## 3. Wilayah Studi dan Objek Penelitian

| Komponen | Keterangan |
|---|---|
| Nama sistem | MARISEL |
| Kepanjangan | Marine Intelligence for Selar Fisheries |
| Wilayah studi | Perairan sekitar Pulau Sangiang, Banten |
| Objek perikanan | Ikan Selar Kuning |
| Nama ilmiah | *Selaroides leptolepis* |
| Fokus lingkungan | SPL, Klorofil-a, dan TSS |
| Fokus iklim | ENSO dan Indian Ocean Dipole (IOD) |
| Pendekatan | Sistem Informasi, AI, dan WebGIS |

## 4. Fitur Utama

MARISEL memiliki empat modul analisis utama yang dapat diakses melalui dashboard pengguna.

### A. Smart Catch Forecast

Modul untuk menyajikan informasi historis dan prediksi hasil tangkapan ikan Selar Kuning.

Fitur utama:
- Visualisasi data historis hasil tangkapan.
- Analisis pola dan tren perikanan.
- Pemodelan prediksi hasil tangkapan berbasis deret waktu.
- Proyeksi untuk periode satu tahun ke depan dengan penyajian per triwulan.
- Visualisasi hasil analisis dalam bentuk grafik.

### B. Hotspell & Lingkungan

Modul untuk mengamati distribusi dan perubahan parameter lingkungan perairan.

Parameter utama:
- **Suhu Permukaan Laut (SPL):** menggambarkan kondisi termal permukaan laut.
- **Klorofil-a:** memberikan informasi mengenai sebaran pigmen yang berkaitan dengan fitoplankton.
- **Total Suspended Solids (TSS):** menggambarkan distribusi material padatan tersuspensi di perairan.

Fitur utama:
- Visualisasi peta hasil pengolahan spasial ArcGIS.
- Filter parameter lingkungan.
- Pemilihan tahun pengamatan 2022–2026.
- Grafik tren dan perbandingan antartahun.
- Pratinjau peta dalam tampilan lebih besar (*Lightbox*).
- Informasi deskripsi dan interpretasi hasil spasial.

### C. Peta Integratif Kerentanan

Modul WebGIS untuk menyajikan informasi spasial dan konteks kerentanan wilayah perairan melalui peta interaktif.

Fitur utama:
- Visualisasi peta interaktif berbasis Leaflet.
- Pengelolaan dan pemilihan lapisan peta (*map layers*).
- Informasi spasial dan legenda peta.
- Pemilihan periode analisis yang tersedia.
- Penyajian informasi pendukung kondisi lingkungan perairan.

### D. ENSO & IOD

Modul untuk menampilkan informasi dinamika iklim yang relevan sebagai konteks pendukung analisis kondisi lingkungan perairan.

Indikator utama:
- Oceanic Niño Index (ONI) untuk ENSO.
- Dipole Mode Index (DMI) untuk IOD.

Fitur utama:
- Visualisasi deret waktu indeks iklim.
- Informasi fase El Niño, La Niña, dan Netral.
- Visualisasi perubahan indeks IOD.
- Penyajian informasi iklim secara grafis dan informatif.

## 5. Teknologi yang Digunakan

MARISEL dikembangkan dengan mengintegrasikan beberapa teknologi berikut.

| Teknologi | Penggunaan |
|---|---|
| Laravel | Framework utama aplikasi web dan backend |
| PHP | Bahasa pemrograman backend |
| MySQL | Manajemen basis data |
| Python | Pengolahan dan pemodelan AI |
| Blade | Template antarmuka Laravel |
| Tailwind CSS | Styling dan desain responsif |
| Alpine.js | Interaksi antarmuka |
| JavaScript | Logika interaksi dan visualisasi |
| Vite | Build dan pengelolaan aset frontend |
| Leaflet | Visualisasi peta interaktif WebGIS |
| ArcGIS | Pengolahan dan penyusunan hasil peta spasial |
| Cloudflare Tunnel | Akses demonstrasi aplikasi melalui domain publik |

## 6. Arsitektur Sistem

Secara umum, MARISEL mengintegrasikan beberapa komponen utama dalam satu alur kerja.

```text
          SUMBER DATA
               |
       +-------+-------+
       |               |
  Data Perikanan   Data Lingkungan
       |               |
       +-------+-------+
               |
       PENGOLAHAN DATA
               |
       +-------+-------+
       |               |
   Backend Laravel   Python AI
       |               |
       +-------+-------+
               |
        BASIS DATA
            MySQL
               |
      VISUALISASI WEB
               |
     +---------+---------+
     |         |         |
  Dashboard  Grafik    WebGIS
     |         |         |
     +---------+---------+
               |
        PENGGUNA MARISEL
```

Arsitektur tersebut menggambarkan integrasi backend, basis data, pengolahan AI, dan antarmuka visualisasi dalam sistem MARISEL.

## 7. Tampilan Aplikasi

**Dokumentasi visual MARISEL**

<!-- Tambahkan screenshot aplikasi pada folder docs/images setelah menyiapkannya. -->

| Halaman | Dokumentasi |
|---|---|
| Dashboard Utama | `docs/images/dashboard.png` |
| Smart Catch Forecast | `docs/images/smart-catch.png` |
| Hotspell & Lingkungan | `docs/images/hotspell.png` |
| Peta Integratif Kerentanan | `docs/images/peta-integratif.png` |
| ENSO & IOD | `docs/images/enso-iod.png` |

Contoh penambahan gambar setelah file tersedia:

```markdown
![Dashboard MARISEL](docs/images/dashboard.png)
```

## 8. Akses Demonstrasi Online

Aplikasi MARISEL dapat diakses melalui alamat berikut:

**Website:**  
https://marisel.biz.id

Website dapat digunakan melalui perangkat laptop, desktop, tablet, maupun smartphone.

**Repository GitHub:**  
https://github.com/Davian909/MARISEL

Catatan: Website demonstrasi saat ini menggunakan server aplikasi yang dijalankan pada perangkat pengembang melalui Cloudflare Tunnel. Ketersediaan website bergantung pada kondisi perangkat, server aplikasi, dan koneksi internet.

## 9. Instalasi dan Menjalankan Proyek

### Persyaratan

Pastikan perangkat telah memiliki:
- PHP sesuai persyaratan pada `composer.json`.
- Composer.
- MySQL atau MariaDB.
- Node.js dan npm.
- Python untuk komponen AI Engine.

### Langkah instalasi

**1. Clone repository**

```bash
git clone https://github.com/Davian909/MARISEL.git
cd MARISEL
```

**2. Instal dependensi PHP**

```bash
composer install
```

**3. Buat konfigurasi lingkungan**

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

**4. Konfigurasikan database**

Buat database MySQL bernama `marisel`, kemudian sesuaikan konfigurasi database pada `.env`.

**5. Generate application key**

```bash
php artisan key:generate
```

**6. Jalankan migrasi**

Jalankan pada database proyek baru yang masih kosong:

```bash
php artisan migrate
```

**7. Instal dependensi frontend**

```bash
npm install
```

**8. Build aset frontend**

```bash
npm run build
```

**9. Jalankan aplikasi**

```bash
php artisan serve
```

Aplikasi secara default dapat diakses melalui:

```text
http://127.0.0.1:8000
```

Catatan: Komponen Python AI Engine memerlukan dependensi dan konfigurasi tersendiri. Pengoperasian penuh modul AI juga membutuhkan konfigurasi dan data pendukung yang sesuai. Jangan menggunakan file `.env` milik pengembang; buat konfigurasi lokal masing-masing.

## 10. Pengembangan dan Kontribusi

MARISEL dikembangkan sebagai proyek teknologi dan riset yang mengintegrasikan sistem informasi kelautan, kecerdasan buatan, pengolahan data, dan pemetaan spasial.

Pengembangan selanjutnya dapat diarahkan pada:
- Penyempurnaan pemodelan prediksi perikanan.
- Integrasi sumber data lingkungan yang lebih luas.
- Pengembangan pemantauan lingkungan berbasis IoT.
- Peningkatan analisis spasial dan visualisasi WebGIS.
- Pengembangan sistem pendukung pengambilan keputusan kelautan dan perikanan.

## 11. Pengembang

**MARISEL — Marine Intelligence for Selar Fisheries**

Dikembangkan dalam konteks pengembangan teknologi informasi kelautan dan perikanan.

**Program Studi:** Sistem Informasi Kelautan  
**Institusi:** Universitas Pendidikan Indonesia, Kampus Daerah Serang  
**Wilayah Studi:** Perairan sekitar Pulau Sangiang, Banten

## 12. Lisensi dan Penggunaan Data

Repository ini dipublikasikan untuk tujuan dokumentasi, evaluasi, dan peninjauan proyek.

Lisensi penggunaan ulang kode dan aset belum ditetapkan secara khusus. Publikasi repository tidak dengan sendirinya memberikan izin untuk menggunakan kembali, mendistribusikan, atau mengomersialkan kode, data, maupun aset milik pihak lain.

Sumber data, atribusi, dan ketentuan penggunaan masing-masing dataset perlu diperhatikan ketika melakukan penggunaan atau pengembangan lebih lanjut.

---

**MARISEL — Integrating Marine Data, Artificial Intelligence, and Spatial Intelligence for Sustainable Fisheries.**

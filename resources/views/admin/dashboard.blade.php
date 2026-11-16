<x-layouts.marisel-admin :title="__('Dashboard Admin')" breadcrumb="Dashboard">
@php
    $isPreview = request()->is('_preview*');
    $datasetUrl = $isPreview ? route('preview.admin.dataset') : route('admin.dataset');
    $penggunaUrl = $isPreview ? route('preview.admin.pengguna') : route('admin.pengguna');
    $iklimUrl = route('admin.iklim');
    $analisisUrl = $isPreview ? route('preview.admin.analisis') : route('admin.analisis');
    $petaUrl = $isPreview ? route('preview.user.peta') : (Route::has('user.peta') ? route('user.peta') : url('/peta'));
@endphp

<div class="flex flex-col w-full pb-10">
    <!-- Top Welcome Header & Date Range Filter -->
    <div class="px-4 sm:px-6 pt-6 pb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2">
                <h1 class="text-2xl lg:text-3xl font-headline font-bold text-on-surface">Selamat Datang, Administrator</h1>
                <span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed text-xs font-bold flex items-center gap-1 shadow-sm">
                    <span class="material-symbols-outlined notranslate text-xs" translate="no">bolt</span> Data Demo
                </span>
            </div>
            <p class="text-sm text-on-surface-variant">Pantau kondisi data kelautan, aktivitas perangkat, dan hasil analisis MARISEL dalam satu dashboard terintegrasi.</p>
        </div>
        <div class="flex items-center gap-2 bg-surface-container-low p-1.5 rounded-xl border border-outline-variant/30 text-xs">
            <button type="button" class="px-3 py-1.5 rounded-lg font-medium bg-primary text-on-primary transition-all date-filter-btn" data-range="today">Hari Ini</button>
            <button type="button" class="px-3 py-1.5 rounded-lg font-medium text-on-surface-variant hover:bg-surface-container transition-all date-filter-btn" data-range="7d">7 Hari</button>
            <button type="button" class="px-3 py-1.5 rounded-lg font-medium text-on-surface-variant hover:bg-surface-container transition-all date-filter-btn" data-range="30d">30 Hari</button>
            <div class="h-4 w-[1px] bg-outline-variant/50"></div>
            <button type="button" class="flex items-center gap-1 px-3 py-1.5 rounded-lg font-medium text-on-surface-variant hover:bg-surface-container transition-all">
                <span class="material-symbols-outlined notranslate text-sm" translate="no">calendar_today</span> Rentang Tanggal
            </button>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="px-4 sm:px-6 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Pengguna -->
            <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/20 shadow-sm hover:shadow-md transition-all cursor-pointer group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Total Pengguna</span>
                    <div class="w-10 h-10 rounded-lg bg-secondary/10 flex items-center justify-center text-secondary group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined notranslate" translate="no">group</span>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-headline font-bold text-on-surface">{{ $totalUsers ?? 2 }}</span>
                    <span class="text-xs text-tertiary-container font-medium flex items-center">
                        <span class="material-symbols-outlined notranslate text-xs" translate="no">trending_up</span>+12% bln ini
                    </span>
                </div>
                <span class="text-xs text-on-surface-variant mt-2 block">Pengguna terdaftar aktif</span>
            </div>

            <!-- Total Dataset -->
            <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/20 shadow-sm hover:shadow-md transition-all cursor-pointer group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Total Dataset</span>
                    <div class="w-10 h-10 rounded-lg bg-tertiary-fixed-dim/20 flex items-center justify-center text-on-tertiary-container group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined notranslate" translate="no">database</span>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-headline font-bold text-on-surface">{{ $totalDatasets ?? 15 }}</span>
                    <span class="text-xs text-tertiary-container font-medium flex items-center">
                        <span class="material-symbols-outlined notranslate text-xs" translate="no">trending_up</span>+3 baru
                    </span>
                </div>
                <span class="text-xs text-on-surface-variant mt-2 block">Dataset tersimpan &amp; terindeks</span>
            </div>

            <!-- Data Iklim -->
            <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/20 shadow-sm hover:shadow-md transition-all cursor-pointer group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Data Iklim</span>
                    <div class="w-10 h-10 rounded-lg bg-secondary-fixed/20 flex items-center justify-center text-secondary-fixed-dim group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined notranslate" translate="no">thermostat</span>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-headline font-bold text-on-surface">{{ $climateRecords ?? 84 }}</span>
                    <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed-dim/20 text-on-tertiary-container text-xs font-bold">Records</span>
                </div>
                <span class="text-xs text-on-surface-variant mt-2 block">Data ENSO/IOD iklim laut</span>
            </div>

            <!-- Analisis Tersimpan -->
            <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/20 shadow-sm hover:shadow-md transition-all cursor-pointer group">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Analisis Tersimpan</span>
                    <div class="w-10 h-10 rounded-lg bg-[#FFC857]/20 flex items-center justify-center text-[#9c7814] group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined notranslate" translate="no">analytics</span>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-headline font-bold text-on-surface">{{ $forecastRuns ?? 4 }}</span>
                    <span class="text-xs text-[#9c7814] font-medium flex items-center">
                        <span class="material-symbols-outlined notranslate text-xs" translate="no">done_all</span>Tervalidasi
                    </span>
                </div>
                <span class="text-xs text-on-surface-variant mt-2 block">Model &amp; laporan kalkulasi</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions Banner -->
    <div class="px-4 sm:px-6 mb-6">
        <div class="bg-primary-container text-on-primary p-5 rounded-xl flex flex-wrap items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-surface/10 flex items-center justify-center text-secondary-fixed">
                    <span class="material-symbols-outlined notranslate text-2xl" translate="no">bolt</span>
                </div>
                <div>
                    <h2 class="text-lg font-headline font-bold text-on-primary">Aksi Cepat Sistem</h2>
                    <p class="text-xs text-on-primary-container">Jalankan tugas operasional harian manajemen data dan pemantauan sensor secara instan.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ $datasetUrl }}" class="px-3.5 py-2 rounded-lg bg-surface text-primary text-xs font-bold hover:bg-surface-container transition-all flex items-center gap-1.5 shadow-sm">
                    <span class="material-symbols-outlined notranslate text-sm" translate="no">add_box</span> + Tambah Dataset
                </a>
                <a href="{{ $penggunaUrl }}" class="px-3.5 py-2 rounded-lg bg-surface/10 text-on-primary text-xs font-medium hover:bg-surface/20 transition-all flex items-center gap-1.5">
                    <span class="material-symbols-outlined notranslate text-sm" translate="no">group_add</span> Kelola Pengguna
                </a>
                <a href="{{ route('admin.iklim') }}" class="px-3.5 py-2 rounded-lg bg-surface/10 text-on-primary text-xs font-medium hover:bg-surface/20 transition-all flex items-center gap-1.5">
                    <span class="material-symbols-outlined notranslate text-sm" translate="no">thermostat</span> Data Iklim
                </a>
                <a href="{{ $analisisUrl }}" class="px-3.5 py-2 rounded-lg bg-[#FFC857] text-primary text-xs font-bold hover:bg-[#ffbe42] transition-all flex items-center gap-1.5 shadow-sm">
                    <span class="material-symbols-outlined notranslate text-sm" translate="no">insights</span> Lihat Hasil Analisis
                </a>
            </div>
        </div>
    </div>

    <!-- Grid: Tren Kondisi Lingkungan (8 cols) & Status Analisis (4 cols) -->
    <div class="px-4 sm:px-6 mb-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left: Tren Kondisi Lingkungan Chart -->
            <div class="lg:col-span-8 bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div>
                            <h2 class="text-base font-headline font-bold text-on-surface">Ringkasan Kondisi Lingkungan Tahunan</h2>
                            <p class="text-xs text-on-surface-variant">Rata-rata SPL Tahunan &amp; Anomali Suhu — Perairan Pulau Sangiang &amp; Teluk Banten (2022–2026)</p>
                        </div>
                        <div class="flex items-center gap-1 bg-surface p-1 rounded-lg border border-outline-variant/30 text-xs" id="year-selector-btns">
                            <button type="button" class="chart-year-btn px-2.5 py-1 rounded text-on-surface-variant hover:bg-surface-container font-medium" data-year="2022">2022</button>
                            <button type="button" class="chart-year-btn px-2.5 py-1 rounded text-on-surface-variant hover:bg-surface-container font-medium" data-year="2023">2023</button>
                            <button type="button" class="chart-year-btn px-2.5 py-1 rounded text-on-surface-variant hover:bg-surface-container font-medium" data-year="2024">2024</button>
                            <button type="button" class="chart-year-btn px-2.5 py-1 rounded text-on-surface-variant hover:bg-surface-container font-medium" data-year="2025">2025</button>
                            <button type="button" class="chart-year-btn px-2.5 py-1 rounded text-on-surface-variant hover:bg-surface-container font-medium" data-year="2026">2026*</button>
                            <button type="button" class="chart-year-btn px-2.5 py-1 rounded bg-primary text-on-primary font-medium" data-year="all">Semua</button>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 mb-4">
                        <label class="flex items-center gap-1.5 text-xs font-medium cursor-pointer">
                            <input checked type="checkbox" id="check-sst" class="rounded border-outline text-primary focus:ring-secondary w-3.5 h-3.5"/>
                            <span>SPL Rata-rata (°C)</span>
                        </label>
                        <label class="flex items-center gap-1.5 text-xs font-medium cursor-pointer">
                            <input checked type="checkbox" id="check-anomali" class="rounded border-outline text-tertiary-container focus:ring-tertiary-container w-3.5 h-3.5"/>
                            <span>Anomali Suhu (°C)</span>
                        </label>
                        <span class="ml-auto text-[10px] text-on-surface-variant/70 italic">Basis Data: environmental_annual_statistics (N=15 Rekaman)</span>
                    </div>

                    <!-- Year Detail Highlight Banner (Dynamic) -->
                    <div id="chart-year-detail" class="mb-3 px-3.5 py-2 bg-surface rounded-lg border border-outline-variant/30 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-primary" id="detail-year-label">2022–2026 (Semua Periode)</span>
                            <span class="text-on-surface-variant" id="detail-spl-label">SPL Rerata: <strong>20,69 °C</strong></span>
                            <span class="text-on-surface-variant" id="detail-anomali-label">Rentang Anomali: <strong>-9,31 s/d +8,33 °C</strong></span>
                        </div>
                        <span class="text-[11px] px-2 py-0.5 rounded bg-secondary/10 text-secondary font-semibold" id="detail-badge">Data Historis Valid</span>
                    </div>

                    <div class="h-60 w-full relative flex items-end pt-6 pb-2 px-2 bg-surface rounded-lg">
                        <div class="absolute inset-x-4 top-4 bottom-8 flex flex-col justify-between pointer-events-none opacity-20">
                            <div class="border-b border-outline w-full"></div>
                            <div class="border-b border-outline w-full"></div>
                            <div class="border-b border-outline w-full"></div>
                            <div class="border-b border-outline w-full"></div>
                        </div>
                        {{-- Annual SPL & Anomaly chart — 5 data points (2022-2026) derived from real DB stats --}}
                        <svg id="env-annual-chart" class="w-full h-full overflow-visible" preserveAspectRatio="none" viewBox="0 0 500 200">
                            {{-- Baseline zero anomaly reference line --}}
                            <line id="line-baseline" x1="20" y1="110" x2="480" y2="110" stroke="#94a3b8" stroke-dasharray="2" stroke-width="1" opacity="0.4"></line>
                            <text x="25" y="106" font-size="8.5" fill="#64748b" opacity="0.9">Acuan Anomali 0°C (Baseline Rerata 2022–2025: 20,46°C)</text>

                            {{-- SPL line: real values 11.15, 14.17, 27.73, 28.79, 21.60 (°C) --}}
                            <path id="path-sst" class="transition-all duration-500" d="M 40 127 L 145 114 L 250 56 L 355 52 L 460 82" fill="none" stroke="#087CA7" stroke-width="3"></path>

                            {{-- Anomaly line: real values -9.31, -6.29, +7.27, +8.33, +1.14 (°C) --}}
                            <path id="path-anomali" class="transition-all duration-500" d="M 40 157 L 145 142 L 250 74 L 355 68 L 460 104" fill="none" stroke="#00A29B" stroke-dasharray="4" stroke-width="2"></path>

                            {{-- Data point circles for SPL --}}
                            <g id="group-spl-points">
                                <circle class="chart-point cursor-pointer transition-transform duration-200" data-year="2022" cx="40" cy="127" fill="#087CA7" r="5.5"><title>2022: SPL 11.15°C (Anomali: -9.31°C)</title></circle>
                                <circle class="chart-point cursor-pointer transition-transform duration-200" data-year="2023" cx="145" cy="114" fill="#087CA7" r="5.5"><title>2023: SPL 14.17°C (Anomali: -6.29°C)</title></circle>
                                <circle class="chart-point cursor-pointer transition-transform duration-200" data-year="2024" cx="250" cy="56" fill="#087CA7" r="5.5"><title>2024: SPL 27.73°C (Anomali: +7.27°C)</title></circle>
                                <circle class="chart-point cursor-pointer transition-transform duration-200" data-year="2025" cx="355" cy="52" fill="#087CA7" r="5.5"><title>2025: SPL 28.79°C (Anomali: +8.33°C)</title></circle>
                                <circle class="chart-point cursor-pointer transition-transform duration-200" data-year="2026" cx="460" cy="82" fill="#f59e0b" r="6"><title>2026: SPL 21.60°C (DATA PARSIAL · Anomali: +1.14°C)</title></circle>
                            </g>

                            {{-- 2026 partial data indicator --}}
                            <text x="460" y="72" font-size="9" font-weight="bold" fill="#f59e0b" text-anchor="middle">Parsial</text>
                        </svg>
                        <div class="absolute bottom-1 left-4 right-4 flex justify-between text-xs text-on-surface-variant font-mono">
                            <span class="cursor-pointer font-medium hover:text-primary" onclick="selectYear('2022')">2022</span>
                            <span class="cursor-pointer font-medium hover:text-primary" onclick="selectYear('2023')">2023</span>
                            <span class="cursor-pointer font-medium hover:text-primary" onclick="selectYear('2024')">2024</span>
                            <span class="cursor-pointer font-medium hover:text-primary" onclick="selectYear('2025')">2025</span>
                            <span class="cursor-pointer text-warning-container font-semibold hover:underline" onclick="selectYear('2026')">2026*</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-outline-variant/20 flex flex-wrap items-center justify-between gap-2 text-xs text-on-surface-variant">
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined notranslate text-xs text-secondary" translate="no">info</span>
                        Sumber Data: Landsat 8 TIRS Band 10 (USGS/NASA) &amp; Olahan ArcGIS Zonal Statistics · Anomali dihitung terhadap Rerata 2022–2025 (20,46°C) · *2026: Data Parsial
                    </span>
                    <button type="button" id="btn-download-annual-csv" class="font-semibold text-primary hover:underline flex items-center gap-1 cursor-pointer">
                        <span class="material-symbols-outlined notranslate text-xs" translate="no">download</span>
                        Unduh Laporan CSV
                    </button>
                </div>
            </div>

            <!-- Right: Status Analisis -->
            <div class="lg:col-span-4 flex flex-col gap-4">
                <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/20 shadow-sm flex-1">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-headline font-bold text-on-surface">Status Analisis</h2>
                        <span class="text-xs text-on-surface-variant font-medium bg-surface px-2 py-0.5 rounded-full border border-outline-variant/20">3 Aktif</span>
                    </div>
                    <div class="space-y-3">
                        <!-- Hotspell -->
                        <div class="p-3.5 rounded-xl bg-surface border border-outline-variant/10 hover:border-outline-variant/40 transition-all flex flex-col gap-1">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-on-surface">Hotspell &amp; Lingkungan</span>
                                <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed-dim/20 text-on-tertiary-container text-[11px] font-bold">Selesai</span>
                            </div>
                            <p class="text-xs text-on-surface-variant">Kalkulasi suhu ekstrem perairan selatan.</p>
                            <div class="flex items-center justify-between mt-2 pt-2 border-t border-outline-variant/10">
                                <span class="text-xs text-on-surface-variant font-mono">2 jam lalu</span>
                                <a href="{{ $analisisUrl }}" class="text-xs font-bold text-primary hover:underline flex items-center gap-0.5">
                                    Lihat Detail <span class="material-symbols-outlined notranslate text-xs" translate="no">arrow_forward</span>
                                </a>
                            </div>
                        </div>

                        <!-- Smart Catch -->
                        <div class="p-3.5 rounded-xl bg-surface border border-outline-variant/10 hover:border-outline-variant/40 transition-all flex flex-col gap-1">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-on-surface">Smart Catch Forecast</span>
                                <span class="px-2 py-0.5 rounded-full bg-secondary/10 text-secondary text-[11px] font-bold">Dalam Proses</span>
                            </div>
                            <p class="text-xs text-on-surface-variant">Prediksi daerah tangkapan ikan pelagis.</p>
                            <div class="flex items-center justify-between mt-2 pt-2 border-t border-outline-variant/10">
                                <span class="text-xs text-on-surface-variant font-mono">Estimasi 45 mnt</span>
                                <a href="{{ $analisisUrl }}" class="text-xs font-bold text-primary hover:underline flex items-center gap-0.5">
                                    Lihat Detail <span class="material-symbols-outlined notranslate text-xs" translate="no">arrow_forward</span>
                                </a>
                            </div>
                        </div>

                        <!-- Peta Kerentanan -->
                        <div class="p-3.5 rounded-xl bg-surface border border-outline-variant/10 hover:border-outline-variant/40 transition-all flex flex-col gap-1">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-on-surface">Peta Kerentanan</span>
                                <span class="px-2 py-0.5 rounded-full bg-[#FFC857]/20 text-[#9c7814] text-[11px] font-bold">Menunggu</span>
                            </div>
                            <p class="text-xs text-on-surface-variant">Validasi indeks abrasi pesisir.</p>
                            <div class="flex items-center justify-between mt-2 pt-2 border-t border-outline-variant/10">
                                <span class="text-xs text-on-surface-variant font-mono">Antrean ke-2</span>
                                <a href="{{ $analisisUrl }}" class="text-xs font-bold text-primary hover:underline flex items-center gap-0.5">
                                    Lihat Detail <span class="material-symbols-outlined notranslate text-xs" translate="no">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Modul Terintegrasi MARISEL -->
    <div class="px-4 sm:px-6 mb-6">
        <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/20 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-headline font-bold text-on-surface">Status Integrasi Modul MARISEL</h2>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-800 text-xs font-bold flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span> Terkoneksi
                        </span>
                    </div>
                    <p class="text-xs text-on-surface-variant">Wilayah Studi: <span class="font-medium text-on-surface">Perairan sekitar Pulau Sangiang, Banten</span> &bull; 5 Modul Analisis Aktif</p>
                </div>
                <div class="flex items-center gap-1 bg-surface p-1 rounded-lg border border-outline-variant/30 text-xs">
                    <span class="px-2.5 py-1 text-on-surface-variant font-medium">Sistem Intelijen Perikanan Selar Kuning</span>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Smart Catch -->
                <a href="{{ $analisisUrl }}" class="bg-surface p-4 rounded-xl border border-outline-variant/10 flex flex-col justify-between hover:border-primary/40 transition-all group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-on-surface-variant font-medium">Smart Catch Forecast</span>
                        <span class="material-symbols-outlined notranslate text-primary group-hover:scale-110 transition-transform" translate="no">insights</span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-xl font-headline font-bold text-on-surface">EAFM Model</span>
                        <span class="text-xs text-emerald-700 font-medium">Aktif</span>
                    </div>
                    <div class="text-[11px] text-on-surface-variant mt-2 pt-2 border-t border-outline-variant/10 flex justify-between items-center">
                        <span>Prediksi CPUE Regional</span>
                        <span class="text-primary font-bold group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                    </div>
                </a>

                <!-- Hotspell & Lingkungan -->
                <a href="{{ route('admin.dataset') }}" class="bg-surface p-4 rounded-xl border border-outline-variant/10 flex flex-col justify-between hover:border-secondary/40 transition-all group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-on-surface-variant font-medium">Hotspell &amp; Lingkungan</span>
                        <span class="material-symbols-outlined notranslate text-secondary group-hover:scale-110 transition-transform" translate="no">waves</span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-xl font-headline font-bold text-on-surface">MHW &amp; SPL</span>
                        <span class="text-xs text-secondary font-medium">Terverifikasi</span>
                    </div>
                    <div class="text-[11px] text-on-surface-variant mt-2 pt-2 border-t border-outline-variant/10 flex justify-between items-center">
                        <span>Deteksi Ekstrem Termal</span>
                        <span class="text-secondary font-bold group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                    </div>
                </a>

                <!-- Peta Integratif -->
                <a href="{{ route('admin.spasial') }}" class="bg-surface p-4 rounded-xl border border-outline-variant/10 flex flex-col justify-between hover:border-sky-500/40 transition-all group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-on-surface-variant font-medium">Peta Spasial &amp; Zonasi</span>
                        <span class="material-symbols-outlined notranslate text-sky-600 group-hover:scale-110 transition-transform" translate="no">map</span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-xl font-headline font-bold text-on-surface">5 Zona Tangkap</span>
                        <span class="text-xs text-sky-700 font-medium">Spasial</span>
                    </div>
                    <div class="text-[11px] text-on-surface-variant mt-2 pt-2 border-t border-outline-variant/10 flex justify-between items-center">
                        <span>WebGIS Multilapis</span>
                        <span class="text-sky-600 font-bold group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                    </div>
                </a>

                <!-- ENSO & IOD -->
                <a href="{{ route('admin.iklim') }}" class="bg-surface p-4 rounded-xl border border-outline-variant/10 flex flex-col justify-between hover:border-amber-500/40 transition-all group">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-on-surface-variant font-medium">Iklim ENSO &amp; IOD</span>
                        <span class="material-symbols-outlined notranslate text-amber-600 group-hover:scale-110 transition-transform" translate="no">thermostat</span>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-xl font-headline font-bold text-on-surface">ONI &amp; DMI</span>
                        <span class="text-xs text-amber-700 font-medium">84 Bulan</span>
                    </div>
                    <div class="text-[11px] text-on-surface-variant mt-2 pt-2 border-t border-outline-variant/10 flex justify-between items-center">
                        <span>Indeks Iklim Laut</span>
                        <span class="text-amber-600 font-bold group-hover:translate-x-0.5 transition-transform">&rarr;</span>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Pemeriksaan Dataset Terbaru (Table + Search + Filter) -->
    <div class="px-4 sm:px-6 mb-6">
        <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/20 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-headline font-bold text-on-surface">Pemeriksaan Dataset Terbaru</h2>
                    <p class="text-xs text-on-surface-variant">Kelola dan verifikasi status keandalan dataset yang masuk ke repositori MARISEL.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <span class="material-symbols-outlined notranslate absolute left-3 top-2.5 text-outline text-sm" translate="no">search</span>
                        <input class="pl-9 pr-3 py-1.5 bg-surface rounded-lg text-xs border border-outline-variant/30 focus:outline-none focus:border-secondary w-full sm:w-56 text-on-surface" id="datasetSearch" placeholder="Cari nama dataset..." type="text"/>
                    </div>
                    <select class="px-3 py-1.5 bg-surface rounded-lg text-xs border border-outline-variant/30 focus:outline-none focus:border-secondary text-on-surface" id="statusFilter">
                        <option value="">Semua Status</option>
                        <option value="Valid">Valid</option>
                        <option value="Menunggu Validasi">Menunggu Validasi</option>
                        <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                    </select>
                    <select class="px-3 py-1.5 bg-surface rounded-lg text-xs border border-outline-variant/30 focus:outline-none focus:border-secondary text-on-surface" id="categoryFilter">
                        <option value="">Semua Kategori</option>
                        <option value="SST">SST &amp; Fisika</option>
                        <option value="Gelombang">Gelombang</option>
                        <option value="Perikanan">Perikanan</option>
                    </select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" id="datasetTable">
                    <thead>
                        <tr class="border-b border-outline-variant/20 text-xs font-semibold text-on-surface-variant bg-surface/50">
                            <th class="py-2.5 px-3">Nama Dataset</th>
                            <th class="py-2.5 px-3">Kategori</th>
                            <th class="py-2.5 px-3">Sumber / Pemilik</th>
                            <th class="py-2.5 px-3">Tanggal Masuk</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10 text-xs text-on-surface">
                        <tr class="hover:bg-surface/50 transition-colors" data-category="SST" data-status="Valid">
                            <td class="py-3 px-3 font-medium flex items-center gap-2">
                                <span class="material-symbols-outlined notranslate text-secondary text-sm" translate="no">database</span> Dataset SPL Tahunan Landsat 8 TIRS Band 10
                            </td>
                            <td class="py-3 px-3"><span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[11px]">SST &amp; Fisika</span></td>
                            <td class="py-3 px-3 text-on-surface-variant">USGS / NASA & Tim MARISEL</td>
                            <td class="py-3 px-3 font-mono text-xs">14 Okt 2023</td>
                            <td class="py-3 px-3"><span class="px-2 py-0.5 rounded-full bg-tertiary-fixed-dim/20 text-on-tertiary-container text-[11px] font-bold">Valid</span></td>
                            <td class="py-3 px-3 text-right">
                                <select class="px-2 py-1 bg-surface rounded border border-outline-variant/30 text-xs focus:outline-none focus:border-secondary">
                                    <option>Pilih Aksi</option>
                                    <option>Unduh</option>
                                    <option>Sunting</option>
                                    <option>Arsipkan</option>
                                </select>
                            </td>
                        </tr>
                        <tr class="hover:bg-surface/50 transition-colors" data-category="Gelombang" data-status="Menunggu Validasi">
                            <td class="py-3 px-3 font-medium flex items-center gap-2">
                                <span class="material-symbols-outlined notranslate text-secondary text-sm" translate="no">database</span> Wave Data Selat Sunda v2
                            </td>
                            <td class="py-3 px-3"><span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[11px]">Gelombang</span></td>
                            <td class="py-3 px-3 text-on-surface-variant">BMKG Stasiun Maritim</td>
                            <td class="py-3 px-3 font-mono text-xs">13 Okt 2023</td>
                            <td class="py-3 px-3"><span class="px-2 py-0.5 rounded-full bg-[#FFC857]/20 text-[#9c7814] text-[11px] font-bold">Menunggu Validasi</span></td>
                            <td class="py-3 px-3 text-right">
                                <select class="px-2 py-1 bg-surface rounded border border-outline-variant/30 text-xs focus:outline-none focus:border-secondary">
                                    <option>Pilih Aksi</option>
                                    <option>Validasi</option>
                                    <option>Tolak</option>
                                    <option>Detail</option>
                                </select>
                            </td>
                        </tr>
                        <tr class="hover:bg-surface/50 transition-colors" data-category="Perikanan" data-status="Perlu Perbaikan">
                            <td class="py-3 px-3 font-medium flex items-center gap-2">
                                <span class="material-symbols-outlined notranslate text-secondary text-sm" translate="no">database</span> Selar Catch Data Q3
                            </td>
                            <td class="py-3 px-3"><span class="px-2 py-0.5 rounded bg-surface-container text-on-surface text-[11px]">Perikanan</span></td>
                            <td class="py-3 px-3 text-on-surface-variant">KKP Fishery Unit</td>
                            <td class="py-3 px-3 font-mono text-xs">10 Okt 2023</td>
                            <td class="py-3 px-3"><span class="px-2 py-0.5 rounded-full bg-error/10 text-error text-[11px] font-bold">Perlu Perbaikan</span></td>
                            <td class="py-3 px-3 text-right">
                                <select class="px-2 py-1 bg-surface rounded border border-outline-variant/30 text-xs focus:outline-none focus:border-secondary">
                                    <option>Pilih Aksi</option>
                                    <option>Kirim Catatan</option>
                                    <option>Hapus</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Grid: Peta Wilayah Studi (8 cols) & Aktivitas Terbaru (4 cols) -->
    <div class="px-4 sm:px-6 mb-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left: Peta Wilayah Studi -->
            <div class="lg:col-span-8 bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-base font-headline font-bold text-on-surface">Peta Wilayah Studi</h2>
                            <p class="text-xs text-on-surface-variant">Perairan sekitar Pulau Sangiang, Banten, Indonesia</p>
                        </div>
                        <a href="{{ $petaUrl }}" class="px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-bold hover:bg-secondary transition-all flex items-center gap-1.5 shadow-sm">
                            <span class="material-symbols-outlined notranslate text-sm" translate="no">map</span> Buka Peta Integratif
                        </a>
                    </div>
                    <div class="w-full h-72 rounded-xl bg-cover bg-center relative overflow-hidden shadow-inner flex items-end p-4 border border-outline-variant/20" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg')">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent"></div>
                        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between w-full text-on-primary gap-2">
                            <div class="flex items-center gap-2 bg-primary/80 backdrop-blur-md px-3 py-1.5 rounded-lg border border-surface/10">
                                <span class="w-2.5 h-2.5 rounded-full bg-tertiary-fixed-dim animate-ping"></span>
                                <span class="text-xs font-medium">Selat Sunda — Zona Aktif Perairan Sangiang</span>
                            </div>
                            <div class="flex items-center gap-1 bg-surface/10 backdrop-blur-md px-2.5 py-1 rounded-lg text-xs">
                                <span class="material-symbols-outlined notranslate text-xs" translate="no">my_location</span> Lat: -5.92&deg; S, Lon: 105.85&deg; E
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Aktivitas Terbaru -->
            <div class="lg:col-span-4 bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/20 shadow-sm flex flex-col">
                <h2 class="text-base font-headline font-bold text-on-surface mb-4">Aktivitas Terbaru</h2>
                <div class="space-y-4 flex-1 overflow-y-auto max-h-72 pr-1">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-secondary/10 flex items-center justify-center text-secondary shrink-0 mt-0.5">
                            <span class="material-symbols-outlined notranslate text-sm" translate="no">upload_file</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-semibold text-on-surface">Dataset baru diunggah</span>
                            <span class="text-xs text-on-surface-variant">Admin menambahkan Dataset Landsat 8 SPL 2022–2026</span>
                            <span class="text-[10px] font-mono text-outline mt-0.5">10 menit lalu</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-700 shrink-0 mt-0.5">
                            <span class="material-symbols-outlined notranslate text-sm" translate="no">cloud_sync</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-semibold text-on-surface">Sinkronisasi Data Iklim Berhasil</span>
                            <span class="text-xs text-on-surface-variant">Dataset ENSO &amp; IOD terverifikasi (84 rekaman)</span>
                            <span class="text-[10px] font-mono text-outline mt-0.5">1 jam lalu</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#FFC857]/20 flex items-center justify-center text-[#9c7814] shrink-0 mt-0.5">
                            <span class="material-symbols-outlined notranslate text-sm" translate="no">person_add</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-semibold text-on-surface">Registrasi Pengguna Baru</span>
                            <span class="text-xs text-on-surface-variant">Dr. Hendra bergabung sebagai Peneliti</span>
                            <span class="text-[10px] font-mono text-outline mt-0.5">3 jam lalu</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0 mt-0.5">
                            <span class="material-symbols-outlined notranslate text-sm" translate="no">analytics</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-semibold text-on-surface">Kalkulasi Analisis Selesai</span>
                            <span class="text-xs text-on-surface-variant">Hotspell &amp; Lingkungan perairan selatan</span>
                            <span class="text-[10px] font-mono text-outline mt-0.5">5 jam lalu</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.date-filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.date-filter-btn').forEach(b => {
                b.classList.remove('bg-primary', 'text-on-primary');
                b.classList.add('text-on-surface-variant', 'hover:bg-surface-container');
            });
            this.classList.add('bg-primary', 'text-on-primary');
            this.classList.remove('text-on-surface-variant', 'hover:bg-surface-container');
        });
    });

    // Database-backed annual stats data payload
    window.mariselAnnualStats = @json($annualStats ?? []);

    const annualYearData = {
        '2022': { spl: '11,15 °C', anomali: '-9,31 °C', chla: '3,27 mg/m³', tss: '14,24 mg/L', badge: 'Terverifikasi (Landsat 8)', badgeCls: 'bg-primary/10 text-primary' },
        '2023': { spl: '14,17 °C', anomali: '-6,29 °C', chla: '2,71 mg/m³', tss: '15,41 mg/L', badge: 'Terverifikasi (Landsat 8)', badgeCls: 'bg-primary/10 text-primary' },
        '2024': { spl: '27,73 °C', anomali: '+7,27 °C', chla: '3,37 mg/m³', tss: '13,78 mg/L', badge: 'Terverifikasi (Landsat 8)', badgeCls: 'bg-primary/10 text-primary' },
        '2025': { spl: '28,79 °C', anomali: '+8,33 °C', chla: '3,54 mg/m³', tss: '13,40 mg/L', badge: 'Terverifikasi (Landsat 8)', badgeCls: 'bg-primary/10 text-primary' },
        '2026': { spl: '21,60 °C', anomali: '+1,14 °C', chla: '3,51 mg/m³', tss: '13,44 mg/L', badge: 'DATA PARSIAL (Belum Lengkap)', badgeCls: 'bg-warning-container/20 text-[#b45309]' },
        'all':  { spl: '20,69 °C (Rerata)', anomali: '-9,31 s/d +8,33 °C', chla: '3,28 mg/m³', tss: '14,05 mg/L', badge: 'Rekapitulasi 5 Tahun (N=15)', badgeCls: 'bg-secondary/10 text-secondary' },
    };

    function selectYear(yr) {
        document.querySelectorAll('.chart-year-btn').forEach(b => {
            if (b.dataset.year === yr) {
                b.classList.add('bg-primary', 'text-on-primary');
                b.classList.remove('text-on-surface-variant', 'hover:bg-surface-container');
            } else {
                b.classList.remove('bg-primary', 'text-on-primary');
                b.classList.add('text-on-surface-variant', 'hover:bg-surface-container');
            }
        });

        // Update detail banner
        const d = annualYearData[yr] || annualYearData['all'];
        const yearLabel = document.getElementById('detail-year-label');
        const splLabel = document.getElementById('detail-spl-label');
        const anomaliLabel = document.getElementById('detail-anomali-label');
        const badge = document.getElementById('detail-badge');

        if (yearLabel) yearLabel.textContent = yr === 'all' ? '2022–2026 (Semua Periode)' : `Tahun ${yr}` + (yr === '2026' ? ' (Parsial)' : '');
        if (splLabel) splLabel.innerHTML = `SPL: <strong>${d.spl}</strong> · Chl-a: <strong>${d.chla}</strong> · TSS: <strong>${d.tss}</strong>`;
        if (anomaliLabel) anomaliLabel.innerHTML = `Anomali SPL: <strong>${d.anomali}</strong>`;
        if (badge) {
            badge.textContent = d.badge;
            badge.className = `text-[11px] px-2 py-0.5 rounded font-semibold ${d.badgeCls}`;
        }

        // Highlight selected points in SVG
        document.querySelectorAll('.chart-point').forEach(p => {
            if (yr === 'all' || p.dataset.year === yr) {
                p.setAttribute('r', p.dataset.year === '2026' ? '6.5' : '6');
                p.style.opacity = '1';
                p.style.stroke = yr !== 'all' ? '#ffffff' : 'none';
                p.style.strokeWidth = yr !== 'all' ? '2' : '0';
            } else {
                p.setAttribute('r', '4');
                p.style.opacity = '0.35';
                p.style.stroke = 'none';
            }
        });
    }

    document.querySelectorAll('.chart-year-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            selectYear(this.dataset.year);
        });
    });

    document.querySelectorAll('.chart-point').forEach(p => {
        p.addEventListener('click', function() {
            selectYear(this.dataset.year);
        });
    });

    // CSV Download from real DB stats
    const downloadCsvBtn = document.getElementById('btn-download-annual-csv');
    if (downloadCsvBtn) {
        downloadCsvBtn.addEventListener('click', function() {
            const stats = window.mariselAnnualStats && window.mariselAnnualStats.length ? window.mariselAnnualStats : [
                { parameter: 'spl', year: 2022, statistic_type: 'mean', value: 11.15, unit: '°C', notes: 'Landsat 8' },
                { parameter: 'spl', year: 2023, statistic_type: 'mean', value: 14.17, unit: '°C', notes: 'Landsat 8' },
                { parameter: 'spl', year: 2024, statistic_type: 'mean', value: 27.73, unit: '°C', notes: 'Landsat 8' },
                { parameter: 'spl', year: 2025, statistic_type: 'mean', value: 28.79, unit: '°C', notes: 'Landsat 8' },
                { parameter: 'spl', year: 2026, statistic_type: 'mean', value: 21.60, unit: '°C', notes: 'Landsat 8 (Parsial)' },
                { parameter: 'chlorophyll_a', year: 2022, statistic_type: 'mean', value: 3.27, unit: 'mg/m³', notes: 'Landsat 8' },
                { parameter: 'chlorophyll_a', year: 2023, statistic_type: 'mean', value: 2.71, unit: 'mg/m³', notes: 'Landsat 8' },
                { parameter: 'chlorophyll_a', year: 2024, statistic_type: 'mean', value: 3.37, unit: 'mg/m³', notes: 'Landsat 8' },
                { parameter: 'chlorophyll_a', year: 2025, statistic_type: 'mean', value: 3.54, unit: 'mg/m³', notes: 'Landsat 8' },
                { parameter: 'chlorophyll_a', year: 2026, statistic_type: 'mean', value: 3.51, unit: 'mg/m³', notes: 'Landsat 8 (Parsial)' },
                { parameter: 'tss', year: 2022, statistic_type: 'mean', value: 14.24, unit: 'mg/L', notes: 'Landsat 8' },
                { parameter: 'tss', year: 2023, statistic_type: 'mean', value: 15.41, unit: 'mg/L', notes: 'Landsat 8' },
                { parameter: 'tss', year: 2024, statistic_type: 'mean', value: 13.78, unit: 'mg/L', notes: 'Landsat 8' },
                { parameter: 'tss', year: 2025, statistic_type: 'mean', value: 13.40, unit: 'mg/L', notes: 'Landsat 8' },
                { parameter: 'tss', year: 2026, statistic_type: 'mean', value: 13.44, unit: 'mg/L', notes: 'Landsat 8 (Parsial)' },
            ];

            let csvContent = "data:text/csv;charset=utf-8,";
            csvContent += "ID,Parameter,Tahun,Tipe_Statistik,Nilai,Satuan,Status,Catatan\n";
            stats.forEach((row, idx) => {
                const status = row.year === 2026 ? "DATA PARSIAL" : "TERVERIFIKASI";
                const cleanNotes = (row.notes || "").replace(/(\r\n|\n|\r|,)/gm, " ");
                csvContent += `${row.id || (idx+1)},${row.parameter},${row.year},${row.statistic_type},${row.value},"${row.unit}",${status},"${cleanNotes}"\n`;
            });

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "marisel_ringkasan_lingkungan_tahunan_2022_2026.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }

    const checkSst = document.getElementById('check-sst');
    const checkAnomali = document.getElementById('check-anomali');
    const pathSst = document.getElementById('path-sst');
    const pathAnomali = document.getElementById('path-anomali');
    const groupSplPoints = document.getElementById('group-spl-points');

    if (checkSst && pathSst) {
        checkSst.addEventListener('change', () => {
            pathSst.style.display = checkSst.checked ? '' : 'none';
            if (groupSplPoints) groupSplPoints.style.display = checkSst.checked ? '' : 'none';
        });
    }
    if (checkAnomali && pathAnomali) {
        checkAnomali.addEventListener('change', () => {
            pathAnomali.style.display = checkAnomali.checked ? '' : 'none';
        });
    }


    const searchInput = document.getElementById('datasetSearch');
    const statusFilter = document.getElementById('statusFilter');
    const categoryFilter = document.getElementById('categoryFilter');
    const tableRows = document.querySelectorAll('#datasetTable tbody tr');

    function filterTable() {
        const searchTerm = (searchInput ? searchInput.value : '').toLowerCase();
        const statusValue = statusFilter ? statusFilter.value : '';
        const categoryValue = categoryFilter ? categoryFilter.value : '';

        tableRows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const status = row.getAttribute('data-status');
            const category = row.getAttribute('data-category');

            const matchesSearch = text.includes(searchTerm);
            const matchesStatus = !statusValue || status === statusValue;
            const matchesCategory = !categoryValue || category === categoryValue;

            if (matchesSearch && matchesStatus && matchesCategory) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterTable);
    if (statusFilter) statusFilter.addEventListener('change', filterTable);
    if (categoryFilter) categoryFilter.addEventListener('change', filterTable);
</script>
</x-layouts.marisel-admin>

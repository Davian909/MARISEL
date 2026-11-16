<x-layouts.marisel-user :title="__('Dashboard — Sistem Intelijen Kelautan')">
@php
    $hotspellUrl  = Route::has('user.hotspell')    ? route('user.hotspell')    : url('/hotspell');
    $smartCatchUrl= Route::has('user.smart-catch') ? route('user.smart-catch') : url('/smart-catch');
    $petaUrl      = Route::has('user.peta')        ? route('user.peta')        : url('/peta');
@endphp

<div class="flex flex-col w-full">

    <!-- ═══════════════════════════════════════════════════════════
         HERO SECTION
    ═══════════════════════════════════════════════════════════ -->
    <section class="relative bg-primary text-on-primary py-16 px-6 lg:px-12 overflow-hidden bg-gradient-to-br from-primary via-primary-container to-secondary/40 min-h-[320px]">
        <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary-container/80 to-transparent z-0"></div>

        {{-- Animated Ocean Background --}}
        @include('partials.marisel-ocean-hero-bg', ['variant' => 'deep', 'waveClass' => 'h-24 sm:h-28'])

        <div class="max-w-7xl mx-auto relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-tertiary-container text-on-tertiary-container mb-6 shadow-sm animate-gentle-float">
                    <span class="material-symbols-outlined notranslate text-sm" translate="no">location_on</span>
                    Wilayah Studi: Perairan sekitar Pulau Sangiang, Banten
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-headline font-bold tracking-tight mb-4 text-white">
                    Selamat Datang, {{ auth()->check() ? auth()->user()->name : 'Pengguna MARISEL' }}
                </h1>
                <p class="text-base sm:text-lg text-inverse-primary mb-8 leading-relaxed">
                    Temukan informasi kondisi lingkungan perairan, dinamika Hotspell, dan prediksi perikanan Selar Kuning melalui MARISEL.
                </p>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="{{ $hotspellUrl }}"
                       class="px-6 py-3 rounded-lg bg-secondary-container text-on-secondary-container font-semibold hover:bg-secondary-fixed transition-colors flex items-center gap-2 shadow-sm text-sm">
                        <span class="material-symbols-outlined notranslate" translate="no">explore</span>
                        Jelajahi Kondisi Lingkungan
                    </a>
                    <a href="{{ $petaUrl }}"
                       class="px-6 py-3 rounded-lg bg-surface-container/10 text-white border border-outline-variant/30 font-semibold hover:bg-surface-container/20 transition-colors flex items-center gap-2 backdrop-blur-sm text-sm">
                        <span class="material-symbols-outlined notranslate" translate="no">map</span>
                        Lihat Peta Integratif
                    </a>
                </div>
            </div>

            <!-- System Status Card -->
            <div class="w-full md:w-auto bg-surface/10 backdrop-blur-md p-5 sm:p-6 rounded-2xl border border-white/10 flex flex-col gap-4 min-w-0 md:min-w-[280px]">
                <div class="flex items-center justify-between">
                    <span class="text-xs uppercase tracking-wider text-inverse-primary font-semibold">Status Sistem</span>
                    <span class="flex items-center gap-1.5 text-xs text-tertiary-fixed font-medium">
                        <span class="w-2 h-2 rounded-full bg-tertiary-fixed animate-pulse"></span>
                        Aktif / Real-time
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 pt-2 border-t border-white/10">
                    <div>
                        <span class="text-xs text-inverse-primary block">Update Terakhir</span>
                        <span class="text-sm text-white font-bold">Hari ini, 08:30 WIB</span>
                    </div>
                    <div>
                        <span class="text-xs text-inverse-primary block">Sumber Data</span>
                        <span class="text-sm text-white font-bold">NOAA CPC &amp; DKP Serang / TPI Karangantu</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════
         4 KPI METRIC CARDS
    ═══════════════════════════════════════════════════════════ -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 -mt-8 relative z-20 mb-16 w-full">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- SST Card -->
            <a href="{{ $hotspellUrl }}"
               class="block bg-surface-container-lowest p-6 rounded-xl shadow-md border border-outline-variant/20 hover:shadow-lg hover:border-secondary/40 transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-secondary-container/40 text-secondary flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-2xl notranslate" translate="no">device_thermostat</span>
                    </div>
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-secondary-container/20 text-on-secondary-container">SST</span>
                </div>
                <h3 class="text-xs text-on-surface-variant font-medium mb-1">Suhu Permukaan Laut (SST)</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-on-surface tabular-nums">29,4 °C</span>
                    <span class="text-xs text-secondary font-semibold flex items-center">
                        <span class="material-symbols-outlined text-xs notranslate" translate="no">arrow_upward</span> +0,4°C
                    </span>
                </div>
                <div class="flex items-center justify-between mt-2 pt-2 border-t border-outline-variant/10 text-xs text-on-surface-variant">
                    <span>Rata-rata Sangiang</span>
                    <span class="text-secondary font-semibold group-hover:translate-x-1 transition-transform flex items-center">&rarr;</span>
                </div>
            </a>

            <!-- Hotspell Status Card -->
            <a href="{{ $hotspellUrl }}"
               class="block bg-surface-container-lowest p-6 rounded-xl shadow-md border border-outline-variant/20 hover:shadow-lg hover:border-error/40 transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-error-container text-error flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-2xl notranslate" translate="no">waves</span>
                    </div>
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-error-container/30 text-on-error-container">Peringatan</span>
                </div>
                <h3 class="text-xs text-on-surface-variant font-medium mb-1">Status Hotspell</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-on-surface">Waspada Tinggi</span>
                </div>
                <div class="flex items-center justify-between mt-2 pt-2 border-t border-outline-variant/10 text-xs">
                    <span class="text-error font-medium">Durasi anomali: 14 Hari</span>
                    <span class="text-error font-semibold group-hover:translate-x-1 transition-transform flex items-center">&rarr;</span>
                </div>
            </a>

            <!-- Catch Prediction Card -->
            <a href="{{ $smartCatchUrl }}"
               class="block bg-surface-container-lowest p-6 rounded-xl shadow-md border border-outline-variant/20 hover:shadow-lg hover:border-tertiary-container/40 transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-tertiary-container/30 text-on-tertiary-container flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-2xl notranslate" translate="no">phishing</span>
                    </div>
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-tertiary-container/20 text-on-tertiary-container">Optimal</span>
                </div>
                <h3 class="text-xs text-on-surface-variant font-medium mb-1">Smart Catch Forecast</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-on-surface">Optimal</span>
                    <span class="text-xs text-on-tertiary-container font-semibold">Selar Kuning</span>
                </div>
                <div class="flex items-center justify-between mt-2 pt-2 border-t border-outline-variant/10 text-xs text-on-surface-variant">
                    <span>CPUE: 42,5 kg/trip</span>
                    <span class="text-on-tertiary-container font-semibold group-hover:translate-x-1 transition-transform flex items-center">&rarr;</span>
                </div>
            </a>

            <!-- Integrative Map Card -->
            <a href="{{ $petaUrl }}"
               class="block bg-surface-container-lowest p-6 rounded-xl shadow-md border border-outline-variant/20 hover:shadow-lg hover:border-primary/40 transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-primary-container text-inverse-primary flex items-center justify-center group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-2xl notranslate" translate="no">map</span>
                    </div>
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed">Integratif</span>
                </div>
                <h3 class="text-xs text-on-surface-variant font-medium mb-1">Status Peta Integratif</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-xl font-bold text-on-surface">Paparan Panas</span>
                </div>
                <div class="flex items-center justify-between mt-2 pt-2 border-t border-outline-variant/10 text-xs text-on-surface-variant">
                    <span>Risiko ekologis sedang</span>
                    <span class="text-primary font-semibold group-hover:translate-x-1 transition-transform flex items-center">&rarr;</span>
                </div>
            </a>

        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         MENGENAL MARISEL — 4 RESEARCH CONTEXT CARDS (STAGE B)
         Placing: Immediately below the 4 KPI summary cards
    ═══════════════════════════════════════════════════════════ -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 mb-20 w-full" id="mengenal-marisel">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-secondary font-semibold">Konteks &amp; Landasan Riset</span>
                <h2 class="text-2xl sm:text-3xl font-headline font-bold text-on-surface">Mengenal MARISEL</h2>
            </div>
            <p class="text-sm text-on-surface-variant max-w-lg">
                Sistem Intelijen Spasial Kelautan &amp; Perikanan berbasis integrasi bio-oseanografi, dinamika iklim, dan kecerdasan buatan di Selat Sunda.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Card 1: Mengenal Ikan Selar Kuning (Selaroides leptolepis) -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/20 hover:shadow-md hover:border-secondary/40 transition-all flex flex-col justify-between group overflow-hidden">
                {{-- Foto besar di atas --}}
                <div class="relative w-full h-48 sm:h-56 overflow-hidden bg-[#0353A4]/10">
                    <img src="{{ asset('images/selar-kuning-foto.jpg') }}"
                         alt="Foto Ikan Selar Kuning (Selaroides leptolepis) — spesies target penelitian MARISEL"
                         class="w-full h-full object-contain object-center"
                         loading="lazy" />
                    {{-- Badge atas kiri --}}
                    <span class="absolute top-3 left-3 text-[11px] font-bold px-3 py-1 rounded-full bg-secondary-container/90 text-on-secondary-container uppercase tracking-wider backdrop-blur-sm shadow-sm">
                        Spesies Target Riset
                    </span>
                    {{-- Badge atas kanan --}}
                    <span class="absolute top-3 right-3 text-[10px] font-mono px-2 py-1 rounded-full bg-surface/80 text-on-surface-variant backdrop-blur-sm">
                        Famili: Carangidae
                    </span>
                    {{-- Caption bawah foto --}}
                    <span class="absolute bottom-0 inset-x-0 text-[10px] text-center italic py-1 bg-black/40 text-white/90">
                        <em>Selaroides leptolepis</em> — Ikan Selar Kuning
                    </span>
                </div>

                {{-- Konten teks di bawah foto --}}
                <div class="p-4 sm:p-6 flex flex-col flex-1">
                    <div class="mb-3">
                        <h3 class="text-lg font-headline font-bold text-on-surface leading-snug">
                            Mengenal Ikan Selar Kuning <span class="text-secondary font-normal italic">(Selaroides leptolepis)</span>
                        </h3>
                        <p class="text-xs text-on-surface-variant mt-0.5">Komoditas pelagis kecil bernilai ekonomis tinggi perairan Banten</p>
                    </div>

                    <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-4">
                        Ikan Selar Kuning merupakan ikan pelagis kecil yang hidup berkelompok (<em>schooling</em>) di perairan pesisir dan neritik hingga kedalaman 50 meter. Di perairan Teluk Banten dan Selat Sunda, spesies ini menjadi pilar utama hasil tangkapan nelayan lokal dengan pendaratan dominan di PPN Karangantu.
                    </p>

                    <div class="grid grid-cols-2 gap-2.5 pt-3 border-t border-outline-variant/10 text-xs mb-auto">
                        <div class="p-2.5 rounded-xl bg-surface border border-outline-variant/10">
                            <span class="text-[10px] text-on-surface-variant block uppercase font-semibold">Tipe Ekologis</span>
                            <span class="text-xs font-bold text-on-surface">Pelagis Kecil Neritik</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-surface border border-outline-variant/10">
                            <span class="text-[10px] text-on-surface-variant block uppercase font-semibold">Karakteristik Pakan</span>
                            <span class="text-xs font-bold text-on-surface">Zooplankton &amp; Fitoplankton</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-outline-variant/10 flex items-center justify-between text-xs">
                        <span class="text-on-surface-variant/70 italic">Foto: <em>Selaroides leptolepis</em> &bull; Dokumentasi Ilmiah Spesies Perikanan</span>
                        <a href="{{ $smartCatchUrl }}" class="text-secondary font-semibold hover:underline flex items-center gap-1">
                            Prakiraan Tangkapan &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 2: Wilayah Studi Pulau Sangiang -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/20 hover:shadow-md hover:border-secondary/40 transition-all flex flex-col justify-between group overflow-hidden">
                {{-- Foto besar di atas --}}
                <div class="relative w-full h-48 sm:h-56 overflow-hidden">
                    <img src="{{ asset('images/pulau-sangiang-foto.jpg') }}"
                         alt="Foto aerial Pulau Sangiang, Banten — Wilayah studi utama MARISEL di Selat Sunda"
                         class="w-full h-full object-cover object-center"
                         loading="lazy" />
                    {{-- Badge atas kiri --}}
                    <span class="absolute top-3 left-3 text-[11px] font-bold px-3 py-1 rounded-full bg-primary/90 text-white uppercase tracking-wider backdrop-blur-sm shadow-sm">
                        Domain Spasial
                    </span>
                    {{-- Badge atas kanan --}}
                    <span class="absolute top-3 right-3 text-[10px] font-mono px-2 py-1 rounded-full bg-surface/80 text-on-surface-variant backdrop-blur-sm">
                        5°57' LS · 105°51' BT
                    </span>
                    {{-- Caption bawah foto --}}
                    <span class="absolute bottom-0 inset-x-0 text-[10px] text-center italic py-1 bg-black/40 text-white/90">
                        Pulau Sangiang — Selat Sunda, Banten
                    </span>
                </div>

                {{-- Konten teks di bawah foto --}}
                <div class="p-4 sm:p-6 flex flex-col flex-1">
                    <div class="mb-3">
                        <h3 class="text-lg font-headline font-bold text-on-surface leading-snug">
                            Wilayah Studi Pulau Sangiang &amp; Selat Sunda
                        </h3>
                        <p class="text-xs text-on-surface-variant mt-0.5">Koridor strategis pertemuan massa air Samudera Hindia &amp; Laut Jawa</p>
                    </div>

                    <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-4">
                        Pulau Sangiang berada di tengah Selat Sunda, Banten, dengan karakteristik hidrografi kompleks, arus pasang surut kuat, serta variabilitas bio-fisik dinamis. Kawasan ini memiliki status konservasi Taman Wisata Alam (TWA) Laut yang menaungi habitat terumbu karang dan daerah pemijahan serta asuhan biota laut dalam batas 5 zona analisis spasial MARISEL.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-3 border-t border-outline-variant/10 text-xs mb-auto">
                        <div class="p-2.5 rounded-xl bg-surface border border-outline-variant/10">
                            <span class="text-[10px] text-on-surface-variant block uppercase font-semibold">Cakupan Wilayah</span>
                            <span class="text-xs font-bold text-on-surface">Sangiang &amp; Teluk Banten</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-surface border border-outline-variant/10">
                            <span class="text-[10px] text-on-surface-variant block uppercase font-semibold">Kerangka Tata Ruang</span>
                            <span class="text-xs font-bold text-on-surface">Lima Zona Analisis Spasial MARISEL (Konteks EAFM)</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-outline-variant/10 flex items-center justify-between text-xs">
                        <span class="text-on-surface-variant/70 italic">Foto: Pulau Sangiang, Selat Sunda, Banten &bull; Wilayah Studi MARISEL</span>
                        <a href="{{ $petaUrl }}" class="text-secondary font-semibold hover:underline flex items-center gap-1">
                            Peta Tematik &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 3: Keterkaitan Ikan Selar Kuning dengan Hotspell -->
            <div class="bg-surface-container-lowest p-4 sm:p-6 rounded-2xl shadow-sm border border-outline-variant/20 hover:shadow-md hover:border-secondary/40 transition-all flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-error-container/30 text-on-error-container uppercase tracking-wider">
                            Dinamika Bio-Oseanografi
                        </span>
                        <span class="text-xs font-mono text-on-surface-variant">Kerangka Teoritis MHW</span>
                    </div>

                    <div class="flex items-start gap-4 mb-4">
                        <div class="w-14 h-14 rounded-2xl bg-error-container text-error flex items-center justify-center shrink-0 border border-error/20">
                            <span class="material-symbols-outlined notranslate text-3xl" translate="no">thermostat_auto</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-headline font-bold text-on-surface">
                                Hubungan Konseptual Hotspell &amp; Habitat Ikan Selar Kuning
                            </h3>
                            <p class="text-xs text-on-surface-variant mt-0.5">Kerangka teoritis &amp; hipotesis ekologis berbasis literatur oseanografi perikanan</p>
                        </div>
                    </div>

                    <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-4">
                        Berdasarkan kajian literatur kelautan, fenomena Hotspell (anomali kenaikan suhu permukaan laut) dihipotesiskan dapat mempengaruhi kedalaman lapisan termoklin serta produktivitas primer fitoplankton (diindikasikan oleh konsentrasi klorofil-a). Sebagai potensi respons ekologis, gerombolan ikan pelagis kecil seperti <em>Selaroides leptolepis</em> dihipotesiskan cenderung berpindah ke area atau lapisan yang lebih sejuk (<em>thermal refugia</em>), yang berpotensi mempengaruhi sebaran hasil tangkapan CPUE nelayan. Hubungan ini merupakan kerangka konseptual bio-oseanografi, bukan hasil pengukuran langsung dinamika kolom air oleh MARISEL.
                    </p>

                    <!-- Concept Flow Mechanism Diagram (SVG) -->
                    <div class="p-3 rounded-xl bg-surface border border-outline-variant/10 mb-2 overflow-x-auto">
                        <span class="text-[10px] text-on-surface-variant block uppercase font-semibold mb-2 text-center">Diagram Alur Hipotesis &amp; Hubungan Konseptual (Kajian Literatur)</span>
                        <div class="flex items-center justify-between text-[10px] font-medium text-center gap-1 min-w-[320px]">
                            <div class="p-1.5 rounded bg-red-50 text-red-700 flex-1 border border-red-200">
                                <strong>Hotspell SPL</strong><br>Anomali Suhu
                            </div>
                            <span class="text-outline text-xs">&rarr;</span>
                            <div class="p-1.5 rounded bg-emerald-50 text-emerald-700 flex-1 border border-emerald-200">
                                <strong>Klorofil-a</strong><br>Indikator Pakan
                            </div>
                            <span class="text-outline text-xs">&rarr;</span>
                            <div class="p-1.5 rounded bg-blue-50 text-blue-700 flex-1 border border-blue-200">
                                <strong>Potensi Ruaya</strong><br>Hipotesis Sejuk
                            </div>
                            <span class="text-outline text-xs">&rarr;</span>
                            <div class="p-1.5 rounded bg-amber-50 text-amber-700 flex-1 border border-amber-200">
                                <strong>Dinamika CPUE</strong><br>Hasil Tangkap
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-outline-variant/10 flex items-center justify-between text-xs">
                    <span class="text-on-surface-variant/70 italic">Status: Hipotesis Konseptual Literatur (Bukan Pengukuran Kolom Air Langsung)</span>
                    <a href="{{ $hotspellUrl }}" class="text-secondary font-semibold hover:underline flex items-center gap-1">
                        Analisis Hotspell &rarr;
                    </a>
                </div>
            </div>

            <!-- Card 4: Integrasi Empat Menu Utama MARISEL -->
            <div class="bg-surface-container-lowest p-4 sm:p-6 rounded-2xl shadow-sm border border-outline-variant/20 hover:shadow-md hover:border-secondary/40 transition-all flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-tertiary-fixed-dim/30 text-on-tertiary-container uppercase tracking-wider">
                            Arsitektur Sistem Terpadu
                        </span>
                        <span class="text-xs font-mono text-on-surface-variant">Kecerdasan Spasial EAFM</span>
                    </div>

                    <div class="flex items-start gap-4 mb-4">
                        <div class="w-14 h-14 rounded-2xl bg-[#0353A4]/15 text-[#0353A4] flex items-center justify-center shrink-0 border border-[#0353A4]/25">
                            <span class="material-symbols-outlined notranslate text-3xl" translate="no">hub</span>
                        </div>
                        <div>
                            <h3 class="text-lg font-headline font-bold text-on-surface">
                                Integrasi Empat Menu Utama MARISEL
                            </h3>
                            <p class="text-xs text-on-surface-variant mt-0.5">Sinergi sistemik empat pilar analisis untuk mendukung keputusan EAFM</p>
                        </div>
                    </div>

                    <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed mb-4">
                        MARISEL menghubungkan empat pilar analisis ke dalam satu alur intelijen pengambil keputusan: data <strong>ENSO &amp; IOD</strong> memetakan kondisi iklim makro regional; <strong>Hotspell &amp; Lingkungan</strong> melacak suhu ekstrem dan parameter bio-fisik perairan; <strong>Peta Integratif</strong> memvisualisasikan lima zona analisis spasial MARISEL; dan <strong>Smart Catch</strong> memproyeksikan deret waktu tangkapan CPUE menggunakan model kuantitatif (Robust Damped Trend / Huber AR1). Variabel lingkungan berfungsi sebagai konteks bio-oseanografi pendukung, bukan fitur numerik langsung model deret waktu perikanan.
                    </p>

                    <!-- 4 Pillars Connected Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        <a href="{{ route('user.enso-iod') }}" class="p-2 rounded-lg bg-surface border border-outline-variant/15 hover:border-secondary transition-all flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#00A6FB]"></span>
                            <span class="text-on-surface font-semibold text-[11px]">1. ENSO &amp; IOD (Iklim Makro)</span>
                        </a>
                        <a href="{{ $hotspellUrl }}" class="p-2 rounded-lg bg-surface border border-outline-variant/15 hover:border-secondary transition-all flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#EF4444]"></span>
                            <span class="text-on-surface font-semibold text-[11px]">2. Hotspell (Suhu Ekstrem)</span>
                        </a>
                        <a href="{{ $petaUrl }}" class="p-2 rounded-lg bg-surface border border-outline-variant/15 hover:border-secondary transition-all flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#087CA7]"></span>
                            <span class="text-on-surface font-semibold text-[11px]">3. Peta Spasial (5 Zona)</span>
                        </a>
                        <a href="{{ $smartCatchUrl }}" class="p-2 rounded-lg bg-surface border border-outline-variant/15 hover:border-secondary transition-all flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                            <span class="text-on-surface font-semibold text-[11px]">4. Smart Catch (AI CPUE)</span>
                        </a>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-outline-variant/10 flex items-center justify-between text-xs">
                    <span class="text-on-surface-variant/70 italic">Integrasi: Sinergi Konseptual Pengambil Keputusan (Bukan Fitur Numerik Langsung pada Model AI)</span>
                    <span class="text-primary font-bold">Terintegrasi Sistemik</span>
                </div>
            </div>

        </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════
         SECTION 1: KONDISI LINGKUNGAN PERAIRAN & REKAPITULASI TAHUNAN
    ═══════════════════════════════════════════════════════════ -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 mb-20 w-full" id="lingkungan">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-secondary font-semibold">Analisis Oseanografi</span>
                <h2 class="text-2xl sm:text-3xl font-headline font-bold text-on-surface">Kondisi Lingkungan Perairan</h2>
            </div>
            <p class="text-sm text-on-surface-variant max-w-md">
                Parameter bio-fisik perairan hasil observasi satelit Landsat 8 dan validasi data in-situ perikanan.
            </p>
        </div>

        <!-- Hotspell Alert Banner Card -->
        <div class="bg-surface-container-lowest p-6 sm:p-8 rounded-2xl shadow-sm border border-outline-variant/20 flex flex-col md:flex-row items-center justify-between gap-6 hover:shadow-md transition-shadow mb-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-secondary-container/30 text-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined notranslate text-3xl" translate="no">waves</span>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-on-surface mb-1">Status Pantauan Termal &amp; Hotspell Aktif</h3>
                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        SST rata-rata saat ini 29,4°C dengan status peringatan Hotspell <strong>Waspada Tinggi</strong> selama 14 hari di perairan Sangiang utara.
                    </p>
                </div>
            </div>
            <a href="{{ $hotspellUrl }}"
               class="px-6 py-3 rounded-lg bg-secondary-container text-on-secondary-container font-semibold hover:bg-secondary-fixed transition-colors flex items-center gap-2 whitespace-nowrap shadow-sm text-sm shrink-0">
                <span class="material-symbols-outlined notranslate" translate="no">analytics</span>
                Lihat Detail Hotspell
            </a>
        </div>

        <!-- STAGE A.2 — Rekapitulasi Tahunan Parameter Lingkungan (2022–2026) -->
        <div class="bg-surface-container-lowest p-6 sm:p-8 rounded-2xl shadow-sm border border-outline-variant/20">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-outline-variant/15">
                <div>
                    <h3 class="text-base font-headline font-bold text-on-surface">Rekapitulasi Parameter Oseanografi Tahunan (2022–2026)</h3>
                    <p class="text-xs text-on-surface-variant mt-0.5">Statistik nilai rata-rata tahunan parameter kualitas perairan di sekitar Pulau Sangiang</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-semibold px-2.5 py-1 rounded bg-secondary/10 text-secondary">
                        Basis Data: environmental_annual_statistics
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- 1. SPL (Suhu Permukaan Laut) Card -->
                <div class="p-4 rounded-xl bg-surface border border-outline-variant/15 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-primary uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined notranslate text-base" translate="no">device_thermostat</span>
                                SPL (Suhu Permukaan)
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded bg-primary/10 text-primary font-bold">°C</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2022</span>
                                <span class="font-bold text-on-surface">11,15 °C</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2023</span>
                                <span class="font-bold text-on-surface">14,17 °C</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2024</span>
                                <span class="font-bold text-on-surface">27,73 °C</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2025</span>
                                <span class="font-bold text-on-surface">28,79 °C</span>
                            </div>
                            <div class="flex items-center justify-between py-1">
                                <span class="text-amber-700 font-mono font-semibold">2026*</span>
                                <span class="font-bold text-amber-700">21,60 °C <span class="text-[9px] font-normal italic">(Parsial)</span></span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-outline-variant/10 flex items-center justify-between text-[11px] text-on-surface-variant">
                        <span>Rerata Historis:</span>
                        <span class="font-bold text-primary">20,69 °C</span>
                    </div>
                </div>

                <!-- 2. Klorofil-a Card -->
                <div class="p-4 rounded-xl bg-surface border border-outline-variant/15 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-secondary uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined notranslate text-base" translate="no">eco</span>
                                Klorofil-a
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded bg-secondary/10 text-secondary font-bold">mg/m³</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2022</span>
                                <span class="font-bold text-on-surface">3,27 mg/m³</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2023</span>
                                <span class="font-bold text-on-surface">2,71 mg/m³</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2024</span>
                                <span class="font-bold text-on-surface">3,37 mg/m³</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2025</span>
                                <span class="font-bold text-on-surface">3,54 mg/m³</span>
                            </div>
                            <div class="flex items-center justify-between py-1">
                                <span class="text-amber-700 font-mono font-semibold">2026*</span>
                                <span class="font-bold text-amber-700">3,51 mg/m³ <span class="text-[9px] font-normal italic">(Parsial)</span></span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-outline-variant/10 flex items-center justify-between text-[11px] text-on-surface-variant">
                        <span>Rerata Historis:</span>
                        <span class="font-bold text-secondary">3,28 mg/m³</span>
                    </div>
                </div>

                <!-- 3. TSS (Total Suspended Solids) Card -->
                <div class="p-4 rounded-xl bg-surface border border-outline-variant/15 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-tertiary-container uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined notranslate text-base" translate="no">water</span>
                                TSS (Sedimen Tersuspensi)
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded bg-tertiary-container/20 text-on-tertiary-container font-bold">mg/L</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2022</span>
                                <span class="font-bold text-on-surface">14,24 mg/L</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2023</span>
                                <span class="font-bold text-on-surface">15,41 mg/L</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2024</span>
                                <span class="font-bold text-on-surface">13,78 mg/L</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant font-mono">2025</span>
                                <span class="font-bold text-on-surface">13,40 mg/L</span>
                            </div>
                            <div class="flex items-center justify-between py-1">
                                <span class="text-amber-700 font-mono font-semibold">2026*</span>
                                <span class="font-bold text-amber-700">13,44 mg/L <span class="text-[9px] font-normal italic">(Parsial)</span></span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-outline-variant/10 flex items-center justify-between text-[11px] text-on-surface-variant">
                        <span>Rerata Historis:</span>
                        <span class="font-bold text-tertiary-container">14,05 mg/L</span>
                    </div>
                </div>

            </div>

            <div class="mt-4 pt-3 border-t border-outline-variant/10 flex flex-wrap items-center justify-between gap-2 text-[11px] text-on-surface-variant">
                <span>* Catatan: Nilai tahun 2026 merupakan observasi parsial. Nilai rata-rata diperoleh dari ekstraksi statistik zonal raster Landsat 8 TIRS/OLI (USGS/NASA) oleh tim peneliti MARISEL di ArcGIS. Anomali SPL dihitung terhadap baseline rerata 2022–2025 (20,46°C).</span>
                <span class="font-medium text-primary">Sumber: Ekstraksi Raster Zonal Landsat 8 (USGS/NASA)</span>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════
         SECTION 2: SMART CATCH FORECAST
    ═══════════════════════════════════════════════════════════ -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 mb-20 w-full" id="forecast">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-secondary font-semibold">Kecerdasan Perikanan</span>
                <h2 class="text-2xl sm:text-3xl font-headline font-bold text-on-surface">Prakiraan Tangkapan Cerdas</h2>
            </div>
            <p class="text-sm text-on-surface-variant max-w-md">
                Prediksi berbasis Machine Learning untuk optimasi hasil tangkapan Selar Kuning di sekitar Pulau Sangiang.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Catch Performance Card -->
            <div class="bg-surface-container-lowest p-5 sm:p-6 rounded-2xl shadow-sm border border-outline-variant/20 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Performa Tangkapan</span>
                        <span class="material-symbols-outlined notranslate text-secondary text-2xl" translate="no">trending_up</span>
                    </div>
                    <span class="text-3xl font-bold text-on-surface block mb-1 tabular-nums">42,5 kg</span>
                    <span class="text-xs text-secondary font-medium">Rata-rata CPUE per Perjalanan (-2.4% dari minggu lalu)</span>
                </div>
                <div class="mt-6 pt-6 border-t border-outline-variant/10 grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs text-on-surface-variant block">Upaya Total</span>
                        <span class="text-sm font-bold text-on-surface">18 Perjalanan / Hari</span>
                    </div>
                    <div>
                        <span class="text-xs text-on-surface-variant block">Area Rekomendasi</span>
                        <span class="text-sm font-bold text-secondary">Blok B-3 Sangiang</span>
                    </div>
                </div>
            </div>

            <!-- CPUE Trend Chart -->
            <div class="bg-surface-container-lowest p-5 sm:p-6 rounded-2xl shadow-sm border border-outline-variant/20 lg:col-span-2 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold text-on-surface">Tren CPUE Selar Kuning (7 Hari Terakhir)</h3>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-secondary-container/20 text-on-secondary-container">Model AI v2.4</span>
                    </div>
                    <div class="h-40 w-full flex items-end gap-2 sm:gap-4 pt-4 pb-2 px-2 border-b border-outline-variant/20 overflow-x-auto">
                        <div class="flex-1 min-w-[28px] flex flex-col items-center gap-2 h-full justify-end group">
                            <div class="w-full bg-secondary/60 rounded-t group-hover:bg-secondary transition-colors" style="height: 50%;"></div>
                            <span class="text-[10px] text-on-surface-variant">Sen</span>
                        </div>
                        <div class="flex-1 min-w-[28px] flex flex-col items-center gap-2 h-full justify-end group">
                            <div class="w-full bg-secondary/60 rounded-t group-hover:bg-secondary transition-colors" style="height: 65%;"></div>
                            <span class="text-[10px] text-on-surface-variant">Sel</span>
                        </div>
                        <div class="flex-1 min-w-[28px] flex flex-col items-center gap-2 h-full justify-end group">
                            <div class="w-full bg-secondary/60 rounded-t group-hover:bg-secondary transition-colors" style="height: 80%;"></div>
                            <span class="text-[10px] text-on-surface-variant">Rab</span>
                        </div>
                        <div class="flex-1 min-w-[28px] flex flex-col items-center gap-2 h-full justify-end group">
                            <div class="w-full bg-secondary rounded-t" style="height: 95%;"></div>
                            <span class="text-[10px] text-on-surface-variant">Kam</span>
                        </div>
                        <div class="flex-1 min-w-[28px] flex flex-col items-center gap-2 h-full justify-end group">
                            <div class="w-full bg-secondary rounded-t" style="height: 85%;"></div>
                            <span class="text-[10px] text-on-surface-variant">Jum</span>
                        </div>
                        <div class="flex-1 min-w-[28px] flex flex-col items-center gap-2 h-full justify-end group">
                            <div class="w-full bg-secondary/80 rounded-t" style="height: 70%;"></div>
                            <span class="text-[10px] text-on-surface-variant">Sab</span>
                        </div>
                        <div class="flex-1 min-w-[28px] flex flex-col items-center gap-2 h-full justify-end group">
                            <div class="w-full bg-secondary/80 rounded-t" style="height: 75%;"></div>
                            <span class="text-[10px] text-on-surface-variant">Min</span>
                        </div>
                    </div>
                </div>
                <div class="pt-4 flex justify-end">
                    <a href="{{ $smartCatchUrl }}"
                       class="text-xs text-secondary font-semibold hover:underline flex items-center gap-1">
                        Lihat Analisis Lengkap
                        <span class="material-symbols-outlined text-sm notranslate" translate="no">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Disclaimer Banner -->
        <div class="bg-primary-container text-on-primary-container p-5 sm:p-6 rounded-2xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-md">
            <div class="flex items-start gap-4">
                <span class="material-symbols-outlined notranslate text-3xl text-secondary-container mt-1 shrink-0" translate="no">info</span>
                <div>
                    <h4 class="text-base font-bold text-white mb-1">Catatan Disclaimer Prediksi AI</h4>
                    <p class="text-xs sm:text-sm text-inverse-primary leading-relaxed">
                        Prediksi merupakan keluaran model berdasarkan data dan periode yang dipilih, bukan jaminan hasil tangkapan aktual di lapangan.
                    </p>
                </div>
            </div>
            <button type="button"
                    class="px-5 py-2.5 rounded-lg bg-secondary-container text-on-secondary-container font-semibold hover:bg-secondary-fixed transition-colors text-xs whitespace-nowrap cursor-pointer shrink-0"
                    onclick="toggleForecastModal()">
                Detail Metodologi Model
            </button>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════════════════
         SECTION 3: PETA INTEGRATIF KERENTANAN
    ═══════════════════════════════════════════════════════════ -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 mb-20 w-full" id="peta">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs uppercase tracking-wider text-secondary font-semibold">Sistem Informasi Geografis Spasial</span>
                <h2 class="text-2xl sm:text-3xl font-headline font-bold text-on-surface">Peta Integratif Kerentanan Selar Kuning</h2>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-5 sm:p-8 rounded-2xl shadow-sm border border-outline-variant/20 flex flex-col md:flex-row items-center justify-between gap-6 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-primary-container text-inverse-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined notranslate text-3xl" translate="no">map</span>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-on-surface mb-1">Peta Tematik & Zonasi Lima Zona Analisis Spasial MARISEL</h3>
                    <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                        Visualisasi spasial interaktif untuk parameter SST, Hotspell, dan indeks ekologis kerentanan pesisir.
                    </p>
                </div>
            </div>
            <a href="{{ $petaUrl }}"
               class="px-6 py-3 rounded-lg bg-primary text-on-primary font-semibold hover:bg-primary-container transition-colors flex items-center gap-2 whitespace-nowrap shadow-sm text-sm w-full md:w-auto justify-center">
                <span class="material-symbols-outlined notranslate" translate="no">explore</span>
                Jelajahi Peta
            </a>
        </div>
    </section>

</div>

<!-- ═══════════════════════════════════════════════════════════
     FORECAST METHODOLOGY MODAL
═══════════════════════════════════════════════════════════ -->
<div class="fixed inset-0 z-50 bg-primary/60 backdrop-blur-sm hidden items-center justify-center p-4 sm:p-6" id="forecast-modal">
    <div class="bg-surface-container-lowest max-w-lg w-full p-5 sm:p-8 rounded-2xl shadow-2xl border border-outline-variant/20 relative max-h-[90vh] overflow-y-auto">
        <button type="button"
                class="absolute top-6 right-6 text-on-surface-variant hover:text-on-surface cursor-pointer"
                onclick="toggleForecastModal()">
            <span class="material-symbols-outlined notranslate" translate="no">close</span>
        </button>
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center">
                <span class="material-symbols-outlined notranslate text-xl" translate="no">psychology</span>
            </div>
            <h3 class="text-lg font-bold text-on-surface">Metodologi Model Prediksi AI</h3>
        </div>
        <p class="text-xs sm:text-sm text-on-surface-variant mb-6 leading-relaxed">
            Model Smart Catch Forecast menggunakan pendekatan <em>Robust Damped Trend</em> (peramalan deret waktu statistik robust berbasis Theil-Sen) yang dilatih dengan data historis CPUE kuartalan Ikan Selar Kuning (<em>Selaroides leptolepis</em>) di perairan sekitar Pulau Sangiang. Model ini terpilih berdasarkan evaluasi komparasi 5 kandidat model dengan metode <em>chronological backtesting</em>.
        </p>
        <div class="space-y-3 mb-8">
            <div class="flex items-center justify-between text-xs sm:text-sm p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/10">
                <span class="text-on-surface-variant font-medium">Model Terpilih</span>
                <span class="font-bold text-on-surface tabular-nums">Robust Damped Trend</span>
            </div>
            <div class="flex items-center justify-between text-xs sm:text-sm p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/10">
                <span class="text-on-surface-variant font-medium">MAE (Mean Absolute Error)</span>
                <span class="font-bold text-on-surface tabular-nums">3,16 kg/trip</span>
            </div>
            <div class="flex items-center justify-between text-xs sm:text-sm p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/10">
                <span class="text-on-surface-variant font-medium">Horizon Peramalan Tervalidasi</span>
                <span class="font-bold text-on-surface tabular-nums">≤ 5 Kuartal ke Depan</span>
            </div>
            <div class="flex items-center justify-between text-xs sm:text-sm p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/10">
                <span class="text-on-surface-variant font-medium">Variabel Target</span>
                <span class="font-bold text-on-surface">CPUE (kg/trip)</span>
            </div>
        </div>
        <button type="button"
                class="w-full py-3 rounded-xl bg-primary text-on-primary font-semibold hover:bg-primary-container transition-colors text-sm cursor-pointer shadow-sm"
                onclick="toggleForecastModal()">
            Tutup
        </button>
    </div>
</div>

<script>
    function toggleForecastModal() {
        const modal = document.getElementById('forecast-modal');
        if (modal) {
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }
    }
</script>

</x-layouts.marisel-user>

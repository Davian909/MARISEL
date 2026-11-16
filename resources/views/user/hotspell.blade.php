<x-layouts.marisel-user :title="__('Hotspell & Kondisi Lingkungan Perairan')">
@php
    $smartCatchUrl = Route::has('user.smart-catch') ? route('user.smart-catch') : url('/smart-catch');
    $petaUrl       = Route::has('user.peta')        ? route('user.peta')        : url('/peta');
@endphp

    <div class="flex flex-col w-full pb-16">

        <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
             SECTION A â€” ENVIRONMENTAL EXPLORER HERO
        â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
        <section class="relative bg-primary text-on-primary py-10 sm:py-16 px-4 sm:px-6 lg:px-12 overflow-hidden bg-gradient-to-br from-primary via-primary-container to-primary min-h-[340px]">
            <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-container/80 to-primary pointer-events-none"></div>

            {{-- Standardized Ocean Background Animations --}}
            @include('partials.marisel-ocean-hero-bg', ['variant' => 'deep', 'waveClass' => 'h-20 sm:h-24'])

            <div class="max-w-7xl mx-auto relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
                <div class="max-w-3xl">
                    <!-- Location Label Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-container/20 text-secondary-fixed-dim text-xs font-semibold mb-4 border border-secondary-fixed-dim/20 backdrop-blur-md animate-gentle-float">
                        <span class="material-symbols-outlined notranslate text-sm" translate="no">location_on</span>
                        PULAU SANGIANG &middot; BANTEN
                    </div>

                    <!-- Main Heading -->
                    <h1 class="text-3xl lg:text-5xl font-headline font-bold tracking-tight mb-4 text-on-primary leading-tight">
                        Mengenal Dinamika Lingkungan Perairan
                    </h1>

                    <!-- Supporting Description -->
                    <p class="text-base lg:text-lg text-inverse-primary/90 mb-8 leading-relaxed max-w-2xl">
                        Jelajahi hasil pengolahan spasial parameter lingkungan laut di wilayah perairan sekitar Pulau Sangiang dari tahun 2022 hingga 2026.
                    </p>

                    <!-- Quick Navigation CTA Buttons -->
                    <div class="flex flex-wrap gap-4 items-center">
                        <button type="button"
                                class="px-6 py-3 rounded-xl bg-secondary text-on-secondary font-semibold hover:bg-secondary/90 transition-all shadow-lg flex items-center gap-2 text-sm cursor-pointer hover:shadow-secondary/30"
                                onclick="document.getElementById('environmental-explorer').scrollIntoView({behavior: 'smooth'})">
                            <span class="material-symbols-outlined notranslate text-base" translate="no">explore</span>
                            Jelajahi Peta Eksplorasi
                        </button>
                        <button type="button"
                                class="px-6 py-3 rounded-xl bg-surface-container-lowest/10 text-on-primary border border-outline-variant/30 font-semibold hover:bg-surface-container-lowest/20 transition-all flex items-center gap-2 text-sm cursor-pointer"
                                onclick="document.getElementById('tren-sst-section').scrollIntoView({behavior: 'smooth'})">
                            <span class="material-symbols-outlined notranslate text-base" translate="no">monitoring</span>
                            Tren Suhu Laut
                        </button>
                        <a class="px-6 py-3 rounded-xl bg-surface-container-lowest/10 text-on-primary border border-outline-variant/30 font-semibold hover:bg-surface-container-lowest/20 transition-all flex items-center gap-2 text-sm"
                           href="{{ $petaUrl }}">
                            <span class="material-symbols-outlined notranslate text-base" translate="no">map</span>
                            Lihat Peta Integratif
                        </a>
                    </div>
                </div>

                <!-- 3 Compact Information Summary Cards -->
                <div class="w-full lg:w-80 flex flex-col gap-3">
                    <!-- Info Card 1 -->
                    <div class="bg-surface-container-lowest/10 backdrop-blur-md p-4 rounded-2xl border border-white/10 shadow-lg flex items-center gap-3.5 hover:bg-surface-container-lowest/15 transition-all">
                        <div class="w-11 h-11 rounded-xl bg-secondary/30 text-secondary-fixed flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined notranslate text-2xl" translate="no">tune</span>
                        </div>
                        <div class="flex-1">
                            <span class="text-xs text-inverse-primary/70 block uppercase tracking-wider font-semibold">Cakupan Data</span>
                            <span class="text-base font-bold text-white">03 Parameter Lingkungan</span>
                            <span class="text-[11px] text-inverse-primary/80 block mt-0.5">SPL &middot; Klorofil-a &middot; TSS</span>
                        </div>
                    </div>

                    <!-- Info Card 2 -->
                    <div class="bg-surface-container-lowest/10 backdrop-blur-md p-4 rounded-2xl border border-white/10 shadow-lg flex items-center gap-3.5 hover:bg-surface-container-lowest/15 transition-all">
                        <div class="w-11 h-11 rounded-xl bg-tertiary-container/40 text-tertiary-fixed flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined notranslate text-2xl" translate="no">calendar_month</span>
                        </div>
                        <div class="flex-1">
                            <span class="text-xs text-inverse-primary/70 block uppercase tracking-wider font-semibold">Rentang Waktu</span>
                            <span class="text-base font-bold text-white">05 Periode Tahunan</span>
                            <span class="text-[11px] text-inverse-primary/80 block mt-0.5">Tahun 2022, 2023, 2024, 2025, 2026</span>
                        </div>
                    </div>

                    <!-- Info Card 3 -->
                    <div class="bg-surface-container-lowest/10 backdrop-blur-md p-4 rounded-2xl border border-white/10 shadow-lg flex items-center gap-3.5 hover:bg-surface-container-lowest/15 transition-all">
                        <div class="w-11 h-11 rounded-xl bg-primary-fixed/20 text-primary-fixed flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined notranslate text-2xl" translate="no">layers</span>
                        </div>
                        <div class="flex-1">
                            <span class="text-xs text-inverse-primary/70 block uppercase tracking-wider font-semibold">Metode Spasial</span>
                            <span class="text-base font-bold text-white">GIS Environmental Analysis</span>
                            <span class="text-[11px] text-inverse-primary/80 block mt-0.5">Pemodelan ArcGIS &middot; Citra Satelit</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
             MARISEL ENVIRONMENTAL EXPLORER (SECTIONS B - G)
        â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
        <div id="environmental-explorer" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 pt-8 sm:pt-12 w-full flex flex-col gap-10">

            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-outline-variant/20 pb-4">
                <div>
                    <span class="text-xs uppercase tracking-wider text-secondary font-bold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm notranslate" translate="no">public</span>
                        MARISEL Environmental Explorer
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-headline font-bold text-on-surface mt-1">
                        Eksplorasi Spasial Parameter Lingkungan
                    </h2>
                </div>
                <p class="text-xs sm:text-sm text-on-surface-variant max-w-md">
                    Pilih parameter oseanografi dan tahun pengamatan untuk menampilkan peta spasial hasil pemodelan ArcGIS secara interaktif.
                </p>
            </div>

            <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
                 SECTION B â€” ENVIRONMENTAL PARAMETER SELECTION
            â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
            <div class="w-full">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-on-surface-variant flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                        1. Pilih Parameter Lingkungan
                    </h3>
                    <span class="text-xs text-on-surface-variant">Klik kartu parameter untuk beralih visualisasi</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Parameter 1: SPL -->
                    <button type="button"
                            id="param-card-spl"
                            onclick="selectParam('spl')"
                            class="param-select-card group text-left p-5 rounded-2xl border-2 transition-all cursor-pointer relative overflow-hidden bg-surface-container-lowest border-secondary shadow-md ring-2 ring-secondary/20">
                        <div class="flex items-start justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-secondary-container/40 text-secondary flex items-center justify-center group-hover:scale-105 transition-transform">
                                <span class="material-symbols-outlined notranslate text-2xl" translate="no">device_thermostat</span>
                            </div>
                            <span id="param-badge-spl" class="text-xs font-bold px-2.5 py-1 rounded-full bg-secondary text-on-secondary flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs notranslate" translate="no">check_circle</span> Terpilih
                            </span>
                        </div>
                        <div class="flex items-baseline gap-2 mb-1">
                            <span class="text-xl font-bold text-on-surface">SPL</span>
                            <span class="text-xs font-semibold text-secondary">&middot; Suhu Permukaan Laut</span>
                        </div>
                        <p class="text-xs text-on-surface-variant mb-2 font-medium">Sea Surface Temperature</p>
                        <p class="text-xs text-on-surface-variant/80 leading-relaxed border-t border-outline-variant/15 pt-2">
                            Menampilkan kondisi termal pada permukaan laut perairan Pulau Sangiang.
                        </p>
                    </button>

                    <!-- Parameter 2: Klorofil-a -->
                    <button type="button"
                            id="param-card-klorofil"
                            onclick="selectParam('klorofil')"
                            class="param-select-card group text-left p-5 rounded-2xl border-2 transition-all cursor-pointer relative overflow-hidden bg-surface-container-lowest border-outline-variant/30 hover:border-tertiary-fixed-dim hover:shadow-md">
                        <div class="flex items-start justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-tertiary-container/20 text-[#00897B] flex items-center justify-center group-hover:scale-105 transition-transform">
                                <span class="material-symbols-outlined notranslate text-2xl" translate="no">eco</span>
                            </div>
                            <span id="param-badge-klorofil" class="text-xs font-bold px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant hidden items-center gap-1">
                                <span class="material-symbols-outlined text-xs notranslate" translate="no">check_circle</span> Terpilih
                            </span>
                        </div>
                        <div class="flex items-baseline gap-2 mb-1">
                            <span class="text-xl font-bold text-on-surface">Klorofil-a</span>
                            <span class="text-xs font-semibold text-[#00897B]">&middot; Konsentrasi Klorofil-a</span>
                        </div>
                        <p class="text-xs text-on-surface-variant mb-2 font-medium">Chlorophyll-a</p>
                        <p class="text-xs text-on-surface-variant/80 leading-relaxed border-t border-outline-variant/15 pt-2">
                            Memberikan informasi sebaran pigmen klorofil-a yang berkaitan dengan fitoplankton.
                        </p>
                    </button>

                    <!-- Parameter 3: TSS -->
                    <button type="button"
                            id="param-card-tss"
                            onclick="selectParam('tss')"
                            class="param-select-card group text-left p-5 rounded-2xl border-2 transition-all cursor-pointer relative overflow-hidden bg-surface-container-lowest border-outline-variant/30 hover:border-primary/40 hover:shadow-md">
                        <div class="flex items-start justify-between mb-3">
                            <div class="w-12 h-12 rounded-xl bg-primary-container/20 text-primary flex items-center justify-center group-hover:scale-105 transition-transform">
                                <span class="material-symbols-outlined notranslate text-2xl" translate="no">waves</span>
                            </div>
                            <span id="param-badge-tss" class="text-xs font-bold px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant hidden items-center gap-1">
                                <span class="material-symbols-outlined text-xs notranslate" translate="no">check_circle</span> Terpilih
                            </span>
                        </div>
                        <div class="flex items-baseline gap-2 mb-1">
                            <span class="text-xl font-bold text-on-surface">TSS</span>
                            <span class="text-xs font-semibold text-primary">&middot; Padatan Tersuspensi</span>
                        </div>
                        <p class="text-xs text-on-surface-variant mb-2 font-medium">Total Suspended Solids</p>
                        <p class="text-xs text-on-surface-variant/80 leading-relaxed border-t border-outline-variant/15 pt-2">
                            Menampilkan distribusi material padatan tersuspensi di kolom perairan Sangiang.
                        </p>
                    </button>
                </div>
            </div>

            <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
                 SECTION C â€” ANNUAL PERIOD SELECTION
            â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
            <div class="bg-surface-container-lowest p-4 sm:p-6 rounded-2xl shadow-sm border border-outline-variant/20 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="material-symbols-outlined text-secondary notranslate text-lg" translate="no">calendar_month</span>
                        <h4 class="text-sm font-bold text-on-surface uppercase tracking-wider">Periode Pengamatan</h4>
                    </div>
                    <p class="text-xs text-on-surface-variant">Pilih tahun untuk melihat hasil pengolahan yang tersedia.</p>
                </div>

                <!-- Annual Selectable Buttons -->
                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                    <button type="button"
                            id="year-btn-2022"
                            onclick="selectYear('2022')"
                            class="year-filter-btn px-5 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer bg-surface-container text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface">
                        2022
                    </button>
                    <button type="button"
                            id="year-btn-2023"
                            onclick="selectYear('2023')"
                            class="year-filter-btn px-5 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer bg-primary text-on-primary shadow-sm ring-2 ring-primary/20">
                        2023
                    </button>
                    <button type="button"
                            id="year-btn-2024"
                            onclick="selectYear('2024')"
                            class="year-filter-btn px-5 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer bg-surface-container text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface">
                        2024
                    </button>
                    <button type="button"
                            id="year-btn-2025"
                            onclick="selectYear('2025')"
                            class="year-filter-btn px-5 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer bg-surface-container text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface">
                        2025
                    </button>
                    <button type="button"
                            id="year-btn-2026"
                            onclick="selectYear('2026')"
                            class="year-filter-btn px-5 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer bg-surface-container text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface">
                        2026
                    </button>
                 </div>

                </div>
            </div>

            <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
                 SECTION D â€” MAIN ENVIRONMENTAL MAP EXPLORER
            â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
            <div class="bg-surface-container-lowest p-4 sm:p-8 rounded-3xl shadow-sm border border-outline-variant/20 flex flex-col gap-6">
                <!-- Map Header & Dynamic Titles -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-outline-variant/15 pb-5">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs uppercase tracking-wider font-bold text-secondary">Peta Eksplorasi</span>
                            <span class="text-xs text-on-surface-variant">&middot;</span>
                            <span class="text-xs text-on-surface-variant">Hasil analisis spasial pilihanmu</span>
                        </div>
                        <h3 id="explorer-map-heading" class="text-xl sm:text-2xl font-bold font-headline text-on-surface">
                            Peta SPL &middot; 2023
                        </h3>
                        <p id="explorer-map-subheading" class="text-xs sm:text-sm text-secondary font-medium mt-0.5">
                            Distribusi Suhu Permukaan Laut (Sea Surface Temperature)
                        </p>
                    </div>

                    <!-- Meta Badges & Enlarge Control -->
                    <div class="flex flex-wrap items-center gap-2">
                        
                        <button type="button"
                                onclick="openMapLightbox()"
                                class="px-4 py-1.5 rounded-lg bg-secondary text-on-secondary hover:bg-secondary/90 transition-colors text-xs font-bold flex items-center gap-1.5 cursor-pointer shadow-sm">
                            <span class="material-symbols-outlined text-sm notranslate" translate="no">fullscreen</span>
                            Perbesar Peta
                        </button>
                    </div>
                </div>

                <!-- Main Map Image Display Container -->
                <div class="relative w-full rounded-2xl overflow-hidden border border-outline-variant/20 bg-slate-900 flex items-center justify-center min-h-[420px] sm:min-h-[500px] lg:min-h-[560px]">
                    <!-- Actual Map Image (Aspect Ratio Preserved with object-contain) -->
                    <img id="explorer-map-img"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q"
                         alt="Peta Eksplorasi Lingkungan Sangiang"
                          onclick="openMapLightbox()" class="w-full h-full max-h-[640px] object-contain transition-opacity duration-300 cursor-pointer" />

                    <!-- Empty State Container (Displayed if no published result is found) -->
                    <div id="explorer-map-empty" class="hidden absolute inset-0 bg-surface-container-low/95 flex-col items-center justify-center p-8 text-center z-20">
                        <div class="w-16 h-16 rounded-2xl bg-surface-container-high text-on-surface-variant flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined notranslate text-3xl" translate="no">map_off</span>
                        </div>
                        <h4 class="text-base font-bold text-on-surface mb-2">Belum Tersedia Publikasi Hasil Spasial</h4>
                        <p class="text-xs sm:text-sm text-on-surface-variant max-w-md mb-6 leading-relaxed">
                            Hasil pemodelan spasial ArcGIS untuk kombinasi parameter dan tahun ini belum dipublikasikan oleh tim administrator riset.
                        </p>
                        <button type="button"
                                onclick="selectYear('2023')"
                                class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-bold hover:bg-primary-container transition-colors shadow-sm">
                            Kembali ke Tahun 2023
                        </button>
                    </div>

                    <!-- Watermark / Coordinates Metadata Overlay (bottom left) -->
                    <div class="absolute bottom-3 left-3 bg-surface-container-lowest/80 backdrop-blur-md px-3 py-1.5 rounded-lg border border-white/20 text-[10px] text-on-surface pointer-events-none select-none hidden sm:flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                        <span id="explorer-meta-footer">Wilayah Studi Sangiang &middot; Georeferensi WGS84 / UTM 48S</span>
                    </div>

                    <!-- Source Watermark (bottom right) -->
                    <div class="absolute bottom-3 right-3 bg-surface-container-lowest/80 backdrop-blur-md px-3 py-1.5 rounded-lg border border-white/20 text-[10px] text-on-surface-variant pointer-events-none select-none">
                        ArcGIS Spatial Analyst &middot; MARISEL Engine
                    </div>
                </div>

                <!-- Map Action Footer Note -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between text-xs text-on-surface-variant pt-2 border-t border-outline-variant/15 gap-2">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-secondary notranslate" translate="no">info</span>
                        <span>Klik tombol <strong>Perbesar Peta</strong> untuk melihat peta dalam resolusi utuh beserta skala dan legenda lengkap.</span>
                    </div>

                </div>
            </div>

            <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
                 SECTION E â€” PARAMETER INFORMATION AND READING GUIDE
            â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
            <div id="explorer-cards-container" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Card 1: Deskripsi Hasil Analisis -->
                <div id="explorer-card-1" class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/20 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-secondary-container/40 text-secondary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined notranslate text-xl" translate="no">help</span>
                            </div>
                            <div>
                                <span class="text-xs uppercase tracking-wider font-bold text-secondary">Card 1</span>
                                <h4 class="text-base font-bold text-on-surface">Deskripsi Hasil Analisis</h4>
                            </div>
                        </div>
                        <p id="about-param-text" class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                            Menampilkan kondisi termal pada permukaan laut perairan Pulau Sangiang.
                        </p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-outline-variant/10 flex items-center justify-between text-xs text-on-surface-variant">
                        <span id="about-param-unit-badge" class="font-semibold text-secondary">Satuan Acuan: &deg;C</span>
                        <span class="material-symbols-outlined text-sm notranslate" translate="no">verified</span>
                    </div>
                </div>

                <!-- Card 2: Keterangan / Interpretasi Legenda -->
                <div id="explorer-card-2" class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/20 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-tertiary-container/30 text-[#00897B] flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined notranslate text-xl" translate="no">menu_book</span>
                            </div>
                            <div>
                                <span class="text-xs uppercase tracking-wider font-bold text-[#00897B]">Card 2</span>
                                <h4 class="text-base font-bold text-on-surface">Keterangan / Interpretasi Legenda</h4>
                            </div>
                        </div>
                        <p id="guide-param-text" class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                            Perhatikan pola warna pada peta untuk memahami variasi spasial suhu. Interpretasi nilai harus mengikuti legenda dan metode pengolahan asli.
                        </p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-outline-variant/10 flex items-center justify-between text-xs text-on-surface-variant">
                        <span class="font-semibold text-[#00897B]">Panduan Interpretasi Ilmiah</span>
                        <span class="material-symbols-outlined text-sm notranslate" translate="no">auto_stories</span>
                    </div>
                </div>
            </div>

            <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
                 SECTION G â€” WHY THESE ENVIRONMENTAL PARAMETERS MATTER
            â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
            <div class="bg-surface-container-low p-6 sm:p-8 rounded-3xl border border-outline-variant/15 flex flex-col gap-6">
                <div>
                    <span class="text-xs uppercase tracking-wider font-bold text-secondary">Edukasi &amp; Relevansi Ekologis</span>
                    <h3 class="text-xl font-bold font-headline text-on-surface mt-1">Mengapa Parameter Ini Penting?</h3>
                    <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">
                        Memahami korelasi antara parameter lingkungan perairan dengan ekosistem laut dan perikanan pelagis Selar Kuning.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Educational Card 1: SPL -->
                    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-secondary-container/40 text-secondary flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined notranslate text-2xl" translate="no">device_thermostat</span>
                            </div>
                            <h4 class="text-base font-bold text-on-surface mb-2">Suhu Permukaan Laut (SPL)</h4>
                            <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                                Memberikan gambaran mengenai kondisi termal permukaan laut yang sangat krusial bagi kenyamanan habitat, laju metabolisme, dan jalur ruaya ikan Selar.
                            </p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-outline-variant/10 text-[11px] font-semibold text-secondary">
                            Parameter Termal Oseanografi
                        </div>
                    </div>

                    <!-- Educational Card 2: Klorofil-a -->
                    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-tertiary-container/30 text-[#00897B] flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined notranslate text-2xl" translate="no">eco</span>
                            </div>
                            <h4 class="text-base font-bold text-on-surface mb-2">Konsentrasi Klorofil-a</h4>
                            <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                                Memberikan informasi mengenai sebaran pigmen fitoplankton sebagai indikator utama produktivitas primer dan ketersediaan rantai makanan alami di perairan.
                            </p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-outline-variant/10 text-[11px] font-semibold text-[#00897B]">
                            Indikator Produktivitas Primer
                        </div>
                    </div>

                    <!-- Educational Card 3: TSS -->
                    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-primary-container/20 text-primary flex items-center justify-center mb-4">
                                <span class="material-symbols-outlined notranslate text-2xl" translate="no">waves</span>
                            </div>
                            <h4 class="text-base font-bold text-on-surface mb-2">Total Suspended Solids (TSS)</h4>
                            <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                                Memberikan gambaran mengenai sebaran material tersuspensi di perairan yang mempengaruhi penetrasi sinar matahari dan kejernihan habitat terumbu karang.
                            </p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-outline-variant/10 text-[11px] font-semibold text-primary">
                            Kualitas Optik &amp; Sedimentasi
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
             SECTION: CHART ANALYSIS â€” LINE CHART + BAR CHART (2023â€“2026)
        â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 w-full mt-12" id="tren-sst-section">

            <!-- Section Header -->
            <div class="mb-6">
                <span class="text-xs font-bold text-secondary uppercase tracking-wider flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm notranslate" translate="no">monitoring</span>
                    Analisis Temporal Parameter Lingkungan
                </span>
                <h2 class="text-2xl font-headline font-bold text-on-surface mt-1">Tren &amp; Perbandingan Tahunan</h2>
                <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">Visualisasi pola perubahan parameter lingkungan pada periode pengamatan 2022–2026.</p>
                
            </div>

            <!-- Two-column chart grid: LINE (left) + BAR (right) â€” stack on mobile -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
                     LEFT: IMPROVED LINE CHART â€” Tren Perubahan Tahunan
                â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
                <div class="bg-surface-container-lowest rounded-3xl shadow-sm border border-outline-variant/20 flex flex-col overflow-hidden" id="line-chart-card">
                    <!-- Card Header -->
                    <div class="p-5 sm:p-6 border-b border-outline-variant/10">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div>
                                <span class="text-xs font-bold text-secondary uppercase tracking-wider">Line Chart</span>
                                <h4 class="text-base font-bold font-headline text-on-surface mt-0.5">Tren Perubahan Tahunan</h4>
                                <p class="text-xs text-on-surface-variant mt-0.5 leading-relaxed">Menampilkan pola perubahan parameter lingkungan pada periode 2022–2026.</p>
                            </div>
                            <!-- Year Dropdown â€” Line Chart (independent) -->
                            <div class="shrink-0">
                                <label class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider block mb-1">Pilih Tahun</label>
                                <div class="relative">
                                    <select id="line-chart-year"
                                            onchange="updateLineChart(this.value)"
                                            class="appearance-none bg-surface-container border border-outline-variant/40 text-on-surface text-xs font-semibold rounded-xl pl-3 pr-8 py-2 cursor-pointer hover:bg-surface-container-high transition-colors focus:outline-none focus:ring-2 focus:ring-secondary/30 focus:border-secondary">
                                        <option value="2022">2022</option>
                                        <option value="2023" selected>2023</option>
                                        <option value="2024">2024</option>
                                        <option value="2025">2025</option>
                                        <option value="2026">2026</option>
                                    </select>
                                    <span class="material-symbols-outlined notranslate pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm" translate="no">expand_more</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart Area: SVG Line Chart -->
                    <div class="p-4 sm:p-5 flex-1">
                        <!-- Legend -->
                        <div class="flex items-center gap-4 mb-4 text-xs text-on-surface-variant">
                            <span class="flex items-center gap-1.5 font-medium">
                                <svg width="20" height="8" aria-hidden="true"><line x1="0" y1="4" x2="20" y2="4" stroke="#0288D1" stroke-width="2.5" stroke-linecap="round"/><circle cx="10" cy="4" r="3" fill="#0288D1"/></svg>
                                Nilai Tahunan
                            </span>
                            <span class="flex items-center gap-1.5 font-medium">
                                <svg width="20" height="8" aria-hidden="true"><line x1="0" y1="4" x2="20" y2="4" stroke="#B0BEC5" stroke-width="2" stroke-dasharray="4 3" stroke-linecap="round"/></svg>
                                Rata-rata Referensi
                            </span>
                        </div>

                        <!-- Y-axis label + SVG chart -->
                        <div class="flex gap-2">
                            <!-- Y-axis label -->
                            <div class="flex flex-col justify-between text-[10px] text-on-surface-variant/70 font-mono text-right w-6 shrink-0 pb-6">
                                <span>100</span>
                                <span>75</span>
                                <span>50</span>
                                <span>25</span>
                                <span>0</span>
                            </div>
                            <!-- SVG Chart -->
                            <div class="flex-1 relative">
                                <svg id="line-chart-svg" viewBox="0 0 400 200" preserveAspectRatio="none"
                                     class="w-full h-48 sm:h-56 overflow-visible" aria-label="Line chart tren perubahan tahunan">

                                    <!-- Horizontal gridlines -->
                                    <line x1="0" y1="0"   x2="400" y2="0"   stroke="#B0BEC5" stroke-width="0.5" stroke-opacity="0.4"/>
                                    <line x1="0" y1="50"  x2="400" y2="50"  stroke="#B0BEC5" stroke-width="0.5" stroke-opacity="0.4"/>
                                    <line x1="0" y1="100" x2="400" y2="100" stroke="#B0BEC5" stroke-width="0.5" stroke-opacity="0.4"/>
                                    <line x1="0" y1="150" x2="400" y2="150" stroke="#B0BEC5" stroke-width="0.5" stroke-opacity="0.4"/>
                                    <line x1="0" y1="200" x2="400" y2="200" stroke="#B0BEC5" stroke-width="0.8" stroke-opacity="0.5"/>

                                    <!-- Reference average line (dashed) -->
                                    <line x1="0" y1="90" x2="400" y2="90" stroke="#B0BEC5" stroke-width="1.5" stroke-dasharray="6 4" stroke-opacity="0.7"/>

                                    <!-- Area fill under the line -->
                                    <defs>
                                        <linearGradient id="lineAreaGrad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#0288D1" stop-opacity="0.18"/>
                                            <stop offset="100%" stop-color="#0288D1" stop-opacity="0.02"/>
                                        </linearGradient>
                                    </defs>
                                    <polygon id="line-chart-area"
                                             points="40,120 120,110 200,80 280,60 360,70 360,200 40,200"
                                             fill="url(#lineAreaGrad)"/>

                                    <!-- Main data line -->
                                    <polyline id="line-chart-line"
                                              points="40,120 120,110 200,80 280,60 360,70"
                                              fill="none" stroke="#0288D1" stroke-width="2.5"
                                              stroke-linecap="round" stroke-linejoin="round"/>

                                    <!-- Data points with hover groups -->
                                    <g id="line-chart-points">
                                        <!-- 2022 -->
                                        <g class="line-chart-point-group" data-year="2022">
                                            <circle cx="40"  cy="120" r="8" fill="transparent" class="cursor-pointer"/>
                                            <circle cx="40"  cy="120" r="4.5" fill="#0288D1" stroke="white" stroke-width="2" class="transition-all"/>
                                        </g>
                                        <!-- 2023 -->
                                        <g class="line-chart-point-group" data-year="2023">
                                            <circle cx="120" cy="110" r="8" fill="transparent" class="cursor-pointer"/>
                                            <circle cx="120" cy="110" r="4.5" fill="#0288D1" stroke="white" stroke-width="2" class="transition-all"/>
                                        </g>
                                        <!-- 2024 -->
                                        <g class="line-chart-point-group" data-year="2024">
                                            <circle cx="200" cy="80"  r="8" fill="transparent" class="cursor-pointer"/>
                                            <circle cx="200" cy="80"  r="4.5" fill="#0288D1" stroke="white" stroke-width="2" class="transition-all"/>
                                        </g>
                                        <!-- 2025 -->
                                        <g class="line-chart-point-group" data-year="2025">
                                            <circle cx="280" cy="60"  r="8" fill="transparent" class="cursor-pointer"/>
                                            <circle cx="280" cy="60"  r="4.5" fill="#0288D1" stroke="white" stroke-width="2" class="transition-all"/>
                                        </g>
                                        <!-- 2026 -->
                                        <g class="line-chart-point-group" data-year="2026">
                                            <circle cx="360" cy="70"  r="8" fill="transparent" class="cursor-pointer"/>
                                            <circle cx="360" cy="70"  r="4.5" fill="#0288D1" stroke="white" stroke-width="2" class="transition-all"/>
                                        </g>
                                    </g>

                                    <!-- Highlighted year marker (vertical line) -->
                                    <line id="line-chart-highlight" x1="120" y1="0" x2="120" y2="200"
                                          stroke="#0288D1" stroke-width="1" stroke-opacity="0.3" stroke-dasharray="4 3"/>

                                    <!-- Year labels on X-axis -->
                                    <text x="40"  y="218" text-anchor="middle" font-size="11" fill="#607D8B" font-family="Inter,sans-serif">2022</text>
                                    <text x="120" y="218" text-anchor="middle" font-size="11" fill="#607D8B" font-family="Inter,sans-serif">2023</text>
                                    <text x="200" y="218" text-anchor="middle" font-size="11" fill="#607D8B" font-family="Inter,sans-serif">2024</text>
                                    <text x="280" y="218" text-anchor="middle" font-size="11" fill="#607D8B" font-family="Inter,sans-serif">2025</text>
                                    <text x="360" y="218" text-anchor="middle" font-size="11" fill="#607D8B" font-family="Inter,sans-serif">2026</text>

                                    <!-- Tooltip (hidden by default) -->
                                    <g id="line-chart-tooltip" display="none">
                                        <rect id="line-tooltip-bg" x="0" y="0" width="80" height="34" rx="5" fill="#1E3A5F" fill-opacity="0.92"/>
                                        <text id="line-tooltip-year" x="8" y="13" font-size="9" fill="#90CAF9" font-family="Inter,sans-serif" font-weight="600"></text>
                                        <text id="line-tooltip-val"  x="8" y="27" font-size="11" fill="white" font-family="Inter,sans-serif" font-weight="700"></text>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="px-5 pb-5 flex flex-col sm:flex-row items-start sm:items-center justify-between text-xs text-on-surface-variant gap-2 border-t border-outline-variant/10 pt-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span>Periode pengamatan 2022–2026</span>
                            <span class="text-outline-variant/60">&middot;</span>
                            <span class="font-mono text-[11px] text-on-surface-variant/80">MARISEL Scientific Engine v4.2</span>
                        </div>
                        <button type="button" onclick="exportLineChartCsv()" class="font-semibold text-secondary hover:underline flex items-center gap-1 cursor-pointer shrink-0">
                            Unduh Data CSV <span class="material-symbols-outlined notranslate text-sm" translate="no">download</span>
                        </button>
                    </div>
                </div>

                <!-- â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
                     RIGHT: NEW BAR CHART â€” Perbandingan Nilai Tahunan
                â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
                <div class="bg-surface-container-lowest rounded-3xl shadow-sm border border-outline-variant/20 flex flex-col overflow-hidden" id="bar-chart-card">
                    <!-- Card Header -->
                    <div class="p-5 sm:p-6 border-b border-outline-variant/10">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div>
                                <span class="text-xs font-bold text-secondary uppercase tracking-wider">Bar Chart</span>
                                <h4 class="text-base font-bold font-headline text-on-surface mt-0.5">Perbandingan Nilai Tahunan</h4>
                                <p class="text-xs text-on-surface-variant mt-0.5 leading-relaxed">Membandingkan nilai parameter lingkungan pada periode 2022–2026.</p>
                            </div>
                            <!-- Year Dropdown â€” Bar Chart (independent) -->
                            <div class="shrink-0">
                                <label class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider block mb-1">Pilih Tahun</label>
                                <div class="relative">
                                    <select id="bar-chart-year"
                                            onchange="updateBarChart(this.value)"
                                            class="appearance-none bg-surface-container border border-outline-variant/40 text-on-surface text-xs font-semibold rounded-xl pl-3 pr-8 py-2 cursor-pointer hover:bg-surface-container-high transition-colors focus:outline-none focus:ring-2 focus:ring-secondary/30 focus:border-secondary">
                                        <option value="2022">2022</option>
                                        <option value="2023">2023</option>
                                        <option value="2024">2024</option>
                                        <option value="2025" selected>2025</option>
                                        <option value="2026">2026</option>
                                    </select>
                                    <span class="material-symbols-outlined notranslate pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm" translate="no">expand_more</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart Area: SVG Bar Chart -->
                    <div class="p-4 sm:p-5 flex-1">
                        <!-- Legend -->
                        <div class="flex items-center gap-4 mb-4 text-xs text-on-surface-variant">
                            <span class="flex items-center gap-1.5 font-medium">
                                <span class="w-4 h-3 rounded-sm bg-secondary/80 inline-block"></span>
                                Nilai Tahunan
                            </span>
                            <span class="flex items-center gap-1.5 font-medium">
                                <span class="w-4 h-3 rounded-sm bg-[#FFB300]/80 inline-block"></span>
                                Tahun Dipilih
                            </span>
                        </div>

                        <!-- Y-axis label + SVG chart -->
                        <div class="flex gap-2">
                            <!-- Y-axis label -->
                            <div class="flex flex-col justify-between text-[10px] text-on-surface-variant/70 font-mono text-right w-6 shrink-0 pb-6">
                                <span>100</span>
                                <span>75</span>
                                <span>50</span>
                                <span>25</span>
                                <span>0</span>
                            </div>
                            <!-- SVG Chart -->
                            <div class="flex-1 relative">
                                <svg id="bar-chart-svg" viewBox="0 0 400 200" preserveAspectRatio="none"
                                     class="w-full h-48 sm:h-56 overflow-visible" aria-label="Bar chart perbandingan nilai tahunan">

                                    <!-- Horizontal gridlines -->
                                    <line x1="0" y1="0"   x2="400" y2="0"   stroke="#B0BEC5" stroke-width="0.5" stroke-opacity="0.4"/>
                                    <line x1="0" y1="50"  x2="400" y2="50"  stroke="#B0BEC5" stroke-width="0.5" stroke-opacity="0.4"/>
                                    <line x1="0" y1="100" x2="400" y2="100" stroke="#B0BEC5" stroke-width="0.5" stroke-opacity="0.4"/>
                                    <line x1="0" y1="150" x2="400" y2="150" stroke="#B0BEC5" stroke-width="0.5" stroke-opacity="0.4"/>
                                    <line x1="0" y1="200" x2="400" y2="200" stroke="#B0BEC5" stroke-width="0.8" stroke-opacity="0.5"/>

                                    <!-- Bar group: 5 bars for 2022, 2023, 2024, 2025, 2026 -->
                                    <!-- Bar widths: each ~60px wide with 25px gap in a 400px viewport -->
                                    <!-- Center positions: 60, 160, 240, 340 -->

                                    <defs>
                                        <linearGradient id="barGradNormal" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#0288D1" stop-opacity="0.85"/>
                                            <stop offset="100%" stop-color="#0288D1" stop-opacity="0.5"/>
                                        </linearGradient>
                                        <linearGradient id="barGradSelected" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#FFB300" stop-opacity="1"/>
                                            <stop offset="100%" stop-color="#FF8F00" stop-opacity="0.8"/>
                                        </linearGradient>
                                    </defs>

                                    <!-- 2022 bar: height 90px → y = 110 -->
                                    <rect id="bar-2022" data-year="2022"
                                          x="18" y="110" width="44" height="90" rx="5"
                                          fill="url(#barGradNormal)" style="cursor:pointer;"/>
                                    <!-- 2023 bar: height 110px → y = 90 -->
                                    <rect id="bar-2023" data-year="2023"
                                          x="98" y="90" width="44" height="110" rx="5"
                                          fill="url(#barGradNormal)" style="cursor:pointer;"/>
                                    <!-- 2024 bar: height 80px → y = 120 -->
                                    <rect id="bar-2024" data-year="2024"
                                          x="178" y="120" width="44" height="80" rx="5"
                                          fill="url(#barGradNormal)" style="cursor:pointer;"/>
                                    <!-- 2025 bar: height 140px → y = 60 (selected by default) -->
                                    <rect id="bar-2025" data-year="2025"
                                          x="258" y="60" width="44" height="140" rx="5"
                                          fill="url(#barGradSelected)" style="cursor:pointer;"/>
                                    <!-- 2026 bar: height 100px → y = 100 -->
                                    <rect id="bar-2026" data-year="2026"
                                          x="338" y="100" width="44" height="100" rx="5"
                                          fill="url(#barGradNormal)" style="cursor:pointer;"/>

                                    <!-- Value labels above bars -->
                                    <text id="bar-label-2022" x="40"  y="103" text-anchor="middle" font-size="10" fill="#0277BD" font-family="Inter,sans-serif" font-weight="700">40</text>
                                    <text id="bar-label-2023" x="120" y="83"  text-anchor="middle" font-size="10" fill="#0277BD" font-family="Inter,sans-serif" font-weight="700">45</text>
                                    <text id="bar-label-2024" x="200" y="113" text-anchor="middle" font-size="10" fill="#0277BD" font-family="Inter,sans-serif" font-weight="700">60</text>
                                    <text id="bar-label-2025" x="280" y="53"  text-anchor="middle" font-size="10" fill="#E65100" font-family="Inter,sans-serif" font-weight="700">70</text>
                                    <text id="bar-label-2026" x="360" y="93"  text-anchor="middle" font-size="10" fill="#0277BD" font-family="Inter,sans-serif" font-weight="700">50</text>

                                    <!-- X-axis year labels -->
                                    <text id="bar-xlabel-2022" x="40"  y="218" text-anchor="middle" font-size="11" fill="#607D8B" font-family="Inter,sans-serif">2022</text>
                                    <text id="bar-xlabel-2023" x="120" y="218" text-anchor="middle" font-size="11" fill="#607D8B" font-family="Inter,sans-serif">2023</text>
                                    <text id="bar-xlabel-2024" x="200" y="218" text-anchor="middle" font-size="11" fill="#607D8B" font-family="Inter,sans-serif">2024</text>
                                    <text id="bar-xlabel-2025" x="280" y="218" text-anchor="middle" font-size="11" fill="#E65100" font-family="Inter,sans-serif" font-weight="700">2025</text>
                                    <text id="bar-xlabel-2026" x="360" y="218" text-anchor="middle" font-size="11" fill="#607D8B" font-family="Inter,sans-serif">2026</text>

                                    <!-- Tooltip (hidden by default) -->
                                    <g id="bar-chart-tooltip" display="none">
                                        <rect id="bar-tooltip-bg" x="0" y="0" width="80" height="34" rx="5" fill="#1E3A5F" fill-opacity="0.92"/>
                                        <text id="bar-tooltip-year" x="8" y="13" font-size="9" fill="#90CAF9" font-family="Inter,sans-serif" font-weight="600"></text>
                                        <text id="bar-tooltip-val"  x="8" y="27" font-size="11" fill="white" font-family="Inter,sans-serif" font-weight="700"></text>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="px-5 pb-5 flex flex-col sm:flex-row items-start sm:items-center justify-between text-xs text-on-surface-variant gap-2 border-t border-outline-variant/10 pt-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span>Perbandingan nilai 5 periode tahunan</span>
                            <span class="text-outline-variant/60">&middot;</span>
                            <span class="font-mono text-[11px] text-on-surface-variant/80">MARISEL Scientific Engine v4.2</span>
                        </div>
                        <button type="button" onclick="exportBarChartCsv()" class="font-semibold text-secondary hover:underline flex items-center gap-1 cursor-pointer shrink-0">
                            Unduh Data CSV <span class="material-symbols-outlined notranslate text-sm" translate="no">download</span>
                        </button>
                    </div>
                </div>

            </div><!-- /grid -->
        </section>

    </div>

    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         MAP ENLARGEMENT LIGHTBOX MODAL
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <div id="map-lightbox-modal"
         class="fixed inset-0 z-50 bg-primary/80 backdrop-blur-md hidden items-center justify-center p-4 sm:p-6"
         onclick="if(event.target === this) closeMapLightbox()">
        <div class="bg-surface-container-lowest max-w-5xl w-full max-h-[92vh] rounded-3xl shadow-2xl border border-outline-variant/20 flex flex-col overflow-hidden animate-in fade-in zoom-in duration-200">
            <!-- Modal Header -->
            <div class="p-5 border-b border-outline-variant/15 flex items-center justify-between bg-surface-container-low">
                <div>
                    <h3 id="lightbox-title" class="text-lg font-bold font-headline text-on-surface">
                        Peta SPL &middot; 2023
                    </h3>
                    <p id="lightbox-subtitle" class="text-xs text-secondary font-medium">
                        Distribusi Suhu Permukaan Laut &middot; Perairan Pulau Sangiang
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button"
                            onclick="closeMapLightbox()"
                            class="w-10 h-10 rounded-xl bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors flex items-center justify-center cursor-pointer"
                            aria-label="Tutup preview">
                        <span class="material-symbols-outlined notranslate" translate="no">close</span>
                    </button>
                </div>
            </div>

            <!-- Modal Image Body -->
            <div class="flex-1 overflow-auto p-4 sm:p-6 bg-slate-950 flex items-center justify-center min-h-[360px]">
                <img id="lightbox-img"
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q"
                     alt="Enlarged Map Preview"
                     class="max-w-full max-h-[72vh] object-contain rounded-lg shadow-lg" />
            </div>

            <!-- Modal Footer -->
            <div class="p-4 bg-surface-container-low border-t border-outline-variant/15 flex flex-col sm:flex-row items-start sm:items-center justify-between text-xs text-on-surface-variant gap-2">
                <span id="lightbox-meta">Wilayah: Perairan sekitar Pulau Sangiang &middot; Format: ArcGIS Spasial JPG/Raster</span>
                <button type="button"
                        onclick="closeMapLightbox()"
                        class="px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold hover:bg-primary-container transition-colors cursor-pointer ml-auto sm:ml-0">
                    Tutup Tampilan
                </button>
            </div>
        </div>
    </div>

    <!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
         INTERACTIVE SCRIPTS â€” MARISEL ENVIRONMENTAL EXPLORER
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
    <script>
    // Server-provided published maps and statistics
    const publishedMapsData = @json($publishedMaps ?? []);
    const serverChartStatistics = @json($chartStatistics ?? []);

    // Base registry for environmental parameters
    const explorerData = {
        parameters: {
            spl: {
                name: "Suhu Permukaan Laut (SPL)",
                shortName: "SPL",
                english: "Sea Surface Temperature (SST)",
                icon: "device_thermostat",
                unit: "°C (Derajat Celsius)",
                about: "Menampilkan kondisi termal pada permukaan laut perairan Pulau Sangiang.",
                guide: "Perhatikan pola warna pada peta untuk memahami variasi spasial suhu. Interpretasi nilai harus mengikuti legenda dan metode pengolahan asli.",
                why: "Memberikan gambaran mengenai kondisi termal permukaan laut yang sangat krusial bagi kenyamanan habitat dan jalur ruaya ikan Selar.",
                maps: {
                    '2022': "https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q",
                    '2023': "https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q",
                    '2024': "https://lh3.googleusercontent.com/aida-public/AB6AXuCaTiRIRLPN_y5wqipX45F39u-8g6yaqwgTwxgvuX6LW-TGA-tZ6oWD5-OER3OoNqclCkp9wmL1EKOaJwEb7Wn6NsAy7LCmR_KrMZJ6AHBC7QC0dccq7vlqB1OHTUX2qU4F3xh8tZLt46tA_593UWky8R3ikJlnJheRISS2Crd1z2b_R1mL6UhY9NDCWuYgdkalwm4Hgv80DiPIEHX6fnfVSigNtUbjwuL6ktLx4Q",
                    '2025': "https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg",
                    '2026': "https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q"
                }
            },
            klorofil: {
                name: "Konsentrasi Klorofil-a",
                shortName: "Klorofil-a",
                english: "Chlorophyll-a",
                icon: "eco",
                unit: "mg/m³ (Miligram per Meter Kubik)",
                about: "Memberikan informasi mengenai sebaran pigmen klorofil-a yang berkaitan dengan fitoplankton.",
                guide: "Amati perbedaan pola konsentrasi pada area penelitian. Interpretasi harus mempertimbangkan nilai dan legenda peta.",
                why: "Memberikan informasi mengenai sebaran pigmen fitoplankton sebagai indikator produktivitas primer dan ketersediaan rantai pakan alami di perairan.",
                maps: {
                    '2022': "https://lh3.googleusercontent.com/aida-public/AB6AXuCaTiRIRLPN_y5wqipX45F39u-8g6yaqwgTwxgvuX6LW-TGA-tZ6oWD5-OER3OoNqclCkp9wmL1EKOaJwEb7Wn6NsAy7LCmR_KrMZJ6AHBC7QC0dccq7vlqB1OHTUX2qU4F3xh8tZLt46tA_593UWky8R3ikJlnJheRISS2Crd1z2b_R1mL6UhY9NDCWuYgdkalwm4Hgv80DiPIEHX6fnfVSigNtUbjwuL6ktLx4Q",
                    '2023': "https://lh3.googleusercontent.com/aida-public/AB6AXuCaTiRIRLPN_y5wqipX45F39u-8g6yaqwgTwxgvuX6LW-TGA-tZ6oWD5-OER3OoNqclCkp9wmL1EKOaJwEb7Wn6NsAy7LCmR_KrMZJ6AHBC7QC0dccq7vlqB1OHTUX2qU4F3xh8tZLt46tA_593UWky8R3ikJlnJheRISS2Crd1z2b_R1mL6UhY9NDCWuYgdkalwm4Hgv80DiPIEHX6fnfVSigNtUbjwuL6ktLx4Q",
                    '2024': "https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q",
                    '2025': "https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg",
                    '2026': "https://lh3.googleusercontent.com/aida-public/AB6AXuCaTiRIRLPN_y5wqipX45F39u-8g6yaqwgTwxgvuX6LW-TGA-tZ6oWD5-OER3OoNqclCkp9wmL1EKOaJwEb7Wn6NsAy7LCmR_KrMZJ6AHBC7QC0dccq7vlqB1OHTUX2qU4F3xh8tZLt46tA_593UWky8R3ikJlnJheRISS2Crd1z2b_R1mL6UhY9NDCWuYgdkalwm4Hgv80DiPIEHX6fnfVSigNtUbjwuL6ktLx4Q"
                }
            },
            tss: {
                name: "Total Suspended Solids (TSS)",
                shortName: "TSS",
                english: "Padatan Tersuspensi",
                icon: "waves",
                unit: "mg/L (Miligram per Liter)",
                about: "Menampilkan distribusi material padatan tersuspensi di perairan.",
                guide: "Amati variasi distribusi TSS pada peta dan kaitkan interpretasinya dengan sumber data serta satuan yang digunakan.",
                why: "Memberikan gambaran mengenai sebaran material tersuspensi di perairan yang mempengaruhi penetrasi sinar matahari dan kejernihan habitat.",
                maps: {
                    '2022': "https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg",
                    '2023': "https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg",
                    '2024': "https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q",
                    '2025': "https://lh3.googleusercontent.com/aida-public/AB6AXuCaTiRIRLPN_y5wqipX45F39u-8g6yaqwgTwxgvuX6LW-TGA-tZ6oWD5-OER3OoNqclCkp9wmL1EKOaJwEb7Wn6NsAy7LCmR_KrMZJ6AHBC7QC0dccq7vlqB1OHTUX2qU4F3xh8tZLt46tA_593UWky8R3ikJlnJheRISS2Crd1z2b_R1mL6UhY9NDCWuYgdkalwm4Hgv80DiPIEHX6fnfVSigNtUbjwuL6ktLx4Q",
                    '2026': "https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg"
                }
            }
        }
    };

    // Active State Variables
    let currentSelectedParam = 'spl';
    let currentSelectedYear = '2023';

    // Select Parameter Handler (Stage B)
    function selectParam(paramKey) {
        currentSelectedParam = paramKey;

        // Update Parameter Cards Visual State
        const paramKeys = ['spl', 'klorofil', 'tss'];
        paramKeys.forEach(k => {
            const card = document.getElementById('param-card-' + k);
            const badge = document.getElementById('param-badge-' + k);

            if (k === paramKey) {
                if (card) card.className = "param-select-card group text-left p-5 rounded-2xl border-2 transition-all cursor-pointer relative overflow-hidden bg-surface-container-lowest border-secondary shadow-md ring-2 ring-secondary/20";
                if (badge) badge.className = "text-xs font-bold px-2.5 py-1 rounded-full bg-secondary text-on-secondary flex items-center gap-1";
            } else {
                if (card) card.className = "param-select-card group text-left p-5 rounded-2xl border-2 transition-all cursor-pointer relative overflow-hidden bg-surface-container-lowest border-outline-variant/30 hover:border-secondary/40 hover:shadow-md";
                if (badge) badge.className = "text-xs font-bold px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant hidden items-center gap-1";
            }
        });

        // Update Explorer Display and sync charts
        updateExplorerDisplay();
        updateLineChart(lineChartYear);
        updateBarChart(barChartYear);
    }

    // Select Year Handler (Stage C)
    function selectYear(yearVal) {
        currentSelectedYear = yearVal;

        // Update Year Buttons Visual State (2022 to 2026)
        const years = ['2022', '2023', '2024', '2025', '2026'];
        years.forEach(y => {
            const btn = document.getElementById('year-btn-' + y);
            if (btn) {
                if (y === yearVal) {
                    btn.className = "year-filter-btn px-5 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer bg-primary text-on-primary shadow-sm ring-2 ring-primary/20";
                } else {
                    btn.className = "year-filter-btn px-5 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer bg-surface-container text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface";
                }
            }
        });

        // Update Explorer Display
        updateExplorerDisplay();
    }

    // Main Update Function
    function updateExplorerDisplay() {
        const pData = explorerData.parameters[currentSelectedParam];
        if (!pData) return;

        // 1. Update Map Section Titles
        const mapHeading = document.getElementById('explorer-map-heading');
        if (mapHeading) {
            mapHeading.textContent = `Peta ${pData.shortName} · ${currentSelectedYear}`;
        }

        const mapSubHeading = document.getElementById('explorer-map-subheading');
        if (mapSubHeading) {
            mapSubHeading.textContent = `Distribusi ${pData.name} (${pData.english})`;
        }

        // 2. Determine target map URL: check published DB records first, then fallback to registry
        let targetMapUrl = null;
        if (publishedMapsData && publishedMapsData[currentSelectedParam] && publishedMapsData[currentSelectedParam][currentSelectedYear]) {
            targetMapUrl = publishedMapsData[currentSelectedParam][currentSelectedYear].image_url;
        }
        if (!targetMapUrl && pData.maps && pData.maps[currentSelectedYear]) {
            targetMapUrl = pData.maps[currentSelectedYear];
        }

        // 3. Update Map Image & Empty State
        const mapImg = document.getElementById('explorer-map-img');
        const mapEmpty = document.getElementById('explorer-map-empty');

        if (targetMapUrl) {
            if (mapImg) {
                mapImg.src = targetMapUrl;
                mapImg.classList.remove('hidden');
            }
            if (mapEmpty) {
                mapEmpty.classList.add('hidden');
                mapEmpty.classList.remove('flex');
            }
            // Also update Lightbox Source
            const lightboxImg = document.getElementById('lightbox-img');
            if (lightboxImg) lightboxImg.src = targetMapUrl;
        } else {
            if (mapImg) mapImg.classList.add('hidden');
            if (mapEmpty) {
                mapEmpty.classList.remove('hidden');
                mapEmpty.classList.add('flex');
            }
        }

        // 4. Update Section E (Card 1: Deskripsi Hasil Analisis & Card 2: Keterangan / Interpretasi Legenda)
        // Retrieve the exact published dataset record associated with currently selected parameter and year
        const selectedDataset = (publishedMapsData && publishedMapsData[currentSelectedParam])
            ? publishedMapsData[currentSelectedParam][currentSelectedYear]
            : null;

        const card1 = document.getElementById('explorer-card-1');
        const card2 = document.getElementById('explorer-card-2');
        const cardsContainer = document.getElementById('explorer-cards-container');
        const aboutText = document.getElementById('about-param-text');
        const unitBadge = document.getElementById('about-param-unit-badge');
        const guideText = document.getElementById('guide-param-text');

        const desc = (selectedDataset && selectedDataset.description) ? String(selectedDataset.description).trim() : '';
        const legend = (selectedDataset && selectedDataset.legend_description) ? String(selectedDataset.legend_description).trim() : '';

        // Card 1 — Deskripsi Hasil Analisis
        if (desc) {
            if (aboutText) aboutText.textContent = desc;
            if (unitBadge) {
                const u = selectedDataset.unit || (pData ? pData.unit : '');
                unitBadge.textContent = u ? `Satuan Acuan: ${u}` : '';
                unitBadge.style.display = u ? '' : 'none';
            }
            if (card1) card1.classList.remove('hidden');
        } else {
            if (card1) card1.classList.add('hidden');
        }

        // Card 2 — Keterangan / Interpretasi Legenda
        if (legend) {
            if (guideText) guideText.textContent = legend;
            if (card2) card2.classList.remove('hidden');
        } else {
            if (card2) card2.classList.add('hidden');
        }

        // Hide container if both cards are hidden
        if (cardsContainer) {
            if (!desc && !legend) {
                cardsContainer.classList.add('hidden');
            } else {
                cardsContainer.classList.remove('hidden');
            }
        }

        // 5. Update Lightbox Titles
        const lightboxTitle = document.getElementById('lightbox-title');
        if (lightboxTitle) lightboxTitle.textContent = `Peta ${pData.shortName} · ${currentSelectedYear}`;

        const lightboxSubtitle = document.getElementById('lightbox-subtitle');
        if (lightboxSubtitle) lightboxSubtitle.textContent = `Distribusi ${pData.name} · Perairan Pulau Sangiang`;
    }

    // Lightbox Modal Controls (Stage D)
    function openMapLightbox() {
        const mapImg = document.getElementById('explorer-map-img');
        const lightboxImg = document.getElementById('lightbox-img');
        if (mapImg && lightboxImg && !mapImg.classList.contains('hidden') && mapImg.src) {
            lightboxImg.src = mapImg.src;
        }
        const modal = document.getElementById('map-lightbox-modal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeMapLightbox() {
        const modal = document.getElementById('map-lightbox-modal');
        if (modal) {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    // Close Lightbox on ESC key
    window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMapLightbox();
        }
    });

    // ═══════════════════════════════════════════════════════════════
    // CHART ANALYSIS — LINE CHART & BAR CHART (2022–2026) (Stage H)
    // ═══════════════════════════════════════════════════════════════

    // Data registry for charts with all 5 years (2022–2026)
    const chartPlaceholderData = {
        spl: {
            line: {
                '2022': { cy: 120, val: '40°C' },
                '2023': { cy: 110, val: '45°C' },
                '2024': { cy: 80,  val: '60°C' },
                '2025': { cy: 60,  val: '70°C' },
                '2026': { cy: 70,  val: '65°C' }
            },
            bar: {
                '2022': { h: 90,  val: '40' },
                '2023': { h: 110, val: '45' },
                '2024': { h: 80,  val: '60' },
                '2025': { h: 140, val: '70' },
                '2026': { h: 100, val: '50' }
            }
        },
        klorofil: {
            line: {
                '2022': { cy: 140, val: '0.6 mg/m³' },
                '2023': { cy: 130, val: '0.8 mg/m³' },
                '2024': { cy: 100, val: '1.0 mg/m³' },
                '2025': { cy: 70,  val: '1.3 mg/m³' },
                '2026': { cy: 90,  val: '1.1 mg/m³' }
            },
            bar: {
                '2022': { h: 60,  val: '0.6' },
                '2023': { h: 70,  val: '0.8' },
                '2024': { h: 100, val: '1.0' },
                '2025': { h: 130, val: '1.3' },
                '2026': { h: 110, val: '1.1' }
            }
        },
        tss: {
            line: {
                '2022': { cy: 130, val: '10 mg/L' },
                '2023': { cy: 120, val: '12 mg/L' },
                '2024': { cy: 90,  val: '22 mg/L' },
                '2025': { cy: 75,  val: '25 mg/L' },
                '2026': { cy: 85,  val: '23 mg/L' }
            },
            bar: {
                '2022': { h: 70,  val: '10' },
                '2023': { h: 80,  val: '12' },
                '2024': { h: 110, val: '22' },
                '2025': { h: 125, val: '25' },
                '2026': { h: 115, val: '23' }
            }
        }
    };

    // If server provides verified annual statistics, overlay them
    if (serverChartStatistics) {
        ['spl', 'klorofil', 'tss'].forEach(alias => {
            if (serverChartStatistics[alias] && serverChartStatistics[alias].has_data) {
                const sYears = serverChartStatistics[alias].years;
                ['2022', '2023', '2024', '2025', '2026'].forEach(y => {
                    const yr = parseInt(y);
                    if (sYears[yr] && sYears[yr].available && sYears[yr].value !== null) {
                        const val = sYears[yr].value;
                        const unit = serverChartStatistics[alias].unit;
                        // Map value into SVG chart height (assuming range 0-100 or specific to param)
                        let heightNorm = 100;
                        if (alias === 'spl') {
                            // SPL range roughly 25-35 C -> height 50-180
                            heightNorm = Math.min(180, Math.max(30, (val - 20) * 12));
                        } else if (alias === 'klorofil') {
                            // Chl range 0-2 mg/m3 -> height 20-180
                            heightNorm = Math.min(180, Math.max(20, val * 90));
                        } else {
                            // TSS range 0-50 mg/L
                            heightNorm = Math.min(180, Math.max(20, val * 4));
                        }
                        const cy = Math.max(20, Math.min(180, 200 - heightNorm));
                        chartPlaceholderData[alias].line[y] = { cy: cy, val: `${val} ${unit}` };
                        chartPlaceholderData[alias].bar[y]  = { h: heightNorm, val: String(val) };
                    }
                });
            }
        });
    }

    // X-positions for each year on the line chart (5 points: 40, 120, 200, 280, 360)
    const lineChartXPos = { '2022': 40, '2023': 120, '2024': 200, '2025': 280, '2026': 360 };
    // X-positions (center) for each bar
    const barChartXPos = { '2022': 40, '2023': 120, '2024': 200, '2025': 280, '2026': 360 };
    // Bar left x for each year (bar width 44)
    const barChartXLeft = { '2022': 18, '2023': 98, '2024': 178, '2025': 258, '2026': 338 };

    let lineChartYear = '2023';
    let barChartYear  = '2025';

    // ── Line Chart Update ──────────────────────────────────────────
    function updateLineChart(year) {
        lineChartYear = year;
        const param = chartPlaceholderData[currentSelectedParam] || chartPlaceholderData.spl;
        const pts = param.line;

        // Build polyline points & area polygon across all 5 years
        const years = ['2022', '2023', '2024', '2025', '2026'];
        let linePoints = '';
        let areaPoints = '';

        years.forEach(y => {
            const cx = lineChartXPos[y];
            const cy = pts[y].cy;
            linePoints += `${cx},${cy} `;
            areaPoints += `${cx},${cy} `;
        });
        // Close area polygon
        areaPoints = areaPoints.trim();
        const lastX = lineChartXPos['2026'];
        const firstX = lineChartXPos['2022'];
        areaPoints += ` ${lastX},200 ${firstX},200`;

        const lineEl = document.getElementById('line-chart-line');
        const areaEl = document.getElementById('line-chart-area');
        const hlEl   = document.getElementById('line-chart-highlight');

        if (lineEl) lineEl.setAttribute('points', linePoints.trim());
        if (areaEl) areaEl.setAttribute('points', areaPoints.trim());

        // Highlight selected year vertical line
        const hx = lineChartXPos[year] || lineChartXPos['2023'];
        if (hlEl) {
            hlEl.setAttribute('x1', hx);
            hlEl.setAttribute('x2', hx);
            hlEl.setAttribute('stroke-opacity', '0.5');
        }

        // Update all points — enlarge & highlight selected one
        years.forEach(y => {
            const cx = lineChartXPos[y];
            const cy = pts[y].cy;
            const grp = document.querySelector(`#line-chart-points [data-year="${y}"] circle:nth-child(2)`);
            if (grp) {
                if (y === year) {
                    grp.setAttribute('r', '7');
                    grp.setAttribute('fill', '#01579B');
                    grp.setAttribute('stroke-width', '2.5');
                } else {
                    grp.setAttribute('r', '4.5');
                    grp.setAttribute('fill', '#0288D1');
                    grp.setAttribute('stroke-width', '2');
                }
                grp.setAttribute('cx', cx);
                grp.setAttribute('cy', cy);
            }
            const hitCircle = document.querySelector(`#line-chart-points [data-year="${y}"] circle:nth-child(1)`);
            if (hitCircle) {
                hitCircle.setAttribute('cx', cx);
                hitCircle.setAttribute('cy', cy);
            }
        });
    }

    // ── Bar Chart Update ───────────────────────────────────────────
    function updateBarChart(year) {
        barChartYear = year;
        const param = chartPlaceholderData[currentSelectedParam] || chartPlaceholderData.spl;
        const pts = param.bar;
        const years = ['2022', '2023', '2024', '2025', '2026'];

        // Update X-axis labels
        years.forEach(y => {
            const xlabel = document.getElementById('bar-xlabel-' + y);
            if (xlabel) {
                if (y === year) {
                    xlabel.setAttribute('fill', '#E65100');
                    xlabel.setAttribute('font-weight', '700');
                } else {
                    xlabel.setAttribute('fill', '#607D8B');
                    xlabel.setAttribute('font-weight', 'normal');
                }
            }
        });

        // Update each bar and label
        years.forEach(y => {
            const bar   = document.getElementById('bar-' + y);
            const label = document.getElementById('bar-label-' + y);
            const data  = pts[y];
            const isSelected = (y === year);

            if (bar && data) {
                const barY = 200 - data.h;
                bar.setAttribute('y', barY);
                bar.setAttribute('height', data.h);
                bar.setAttribute('fill', isSelected ? 'url(#barGradSelected)' : 'url(#barGradNormal)');
            }
            if (label && data) {
                const labelY = 200 - data.h - 7;
                label.setAttribute('y', labelY);
                label.textContent = data.val;
                label.setAttribute('fill', isSelected ? '#E65100' : '#0277BD');
                label.setAttribute('font-weight', isSelected ? '700' : '600');
            }
        });
    }

    // ── Tooltip interaction — Line Chart ──────────────────────────
    (function setupLineTooltips() {
        const years = ['2022', '2023', '2024', '2025', '2026'];
        years.forEach(y => {
            const grp = document.querySelector(`#line-chart-points [data-year="${y}"]`);
            if (!grp) return;
            grp.addEventListener('mouseenter', function() {
                const param = chartPlaceholderData[currentSelectedParam] || chartPlaceholderData.spl;
                const d = param.line[y];
                const cx = lineChartXPos[y];
                const cy = d ? d.cy : 100;
                const val = d ? d.val : '—';

                const tip   = document.getElementById('line-chart-tooltip');
                const tyear = document.getElementById('line-tooltip-year');
                const tval  = document.getElementById('line-tooltip-val');

                if (!tip) return;
                const tx = Math.min(cx - 4, 316);
                const ty = Math.max(cy - 48, 2);
                tip.setAttribute('transform', `translate(${tx}, ${ty})`);
                if (tyear) tyear.textContent = `Tahun ${y}`;
                if (tval)  tval.textContent  = val;
                tip.setAttribute('display', 'block');
            });
            grp.addEventListener('mouseleave', function() {
                const tip = document.getElementById('line-chart-tooltip');
                if (tip) tip.setAttribute('display', 'none');
            });
        });
    })();

    // ── Tooltip interaction — Bar Chart ───────────────────────────
    (function setupBarTooltips() {
        const years = ['2022', '2023', '2024', '2025', '2026'];
        years.forEach(y => {
            const bar = document.getElementById('bar-' + y);
            if (!bar) return;
            bar.addEventListener('mouseenter', function() {
                const param = chartPlaceholderData[currentSelectedParam] || chartPlaceholderData.spl;
                const d = param.bar[y];
                const cx = barChartXPos[y];
                const data = d || { h: 100, val: '—' };

                const tip   = document.getElementById('bar-chart-tooltip');
                const tyear = document.getElementById('bar-tooltip-year');
                const tval  = document.getElementById('bar-tooltip-val');

                if (!tip) return;
                const tx = Math.min(cx - 36, 316);
                const ty = Math.max(200 - data.h - 50, 2);
                tip.setAttribute('transform', `translate(${tx}, ${ty})`);
                if (tyear) tyear.textContent = `Tahun ${y}`;
                if (tval)  tval.textContent  = data.val;
                tip.setAttribute('display', 'block');
            });
            bar.addEventListener('mouseleave', function() {
                const tip = document.getElementById('bar-chart-tooltip');
                if (tip) tip.setAttribute('display', 'none');
            });
        });
    })();

    // ── Initial render on DOM ready ────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        updateExplorerDisplay();
        updateLineChart('2023');
        updateBarChart('2025');
    });

    // ── CSV Export Handlers (Line Chart & Bar Chart) ───────────────
    function exportLineChartCsv() {
        const pData = (explorerData && explorerData.parameters && explorerData.parameters[currentSelectedParam]) || { name: 'SPL', unit: '°C' };
        const paramName = pData.name || currentSelectedParam.toUpperCase();
        const unit = pData.unit || '';
        const years = ['2022', '2023', '2024', '2025', '2026'];
        const pChart = (chartPlaceholderData && chartPlaceholderData[currentSelectedParam]) || chartPlaceholderData.spl;

        let csv = '\uFEFF"Parameter","Tahun","Nilai","Satuan","Fokus_Tahun"\n';
        years.forEach(y => {
            const valStr = (pChart.line && pChart.line[y]) ? pChart.line[y].val : '';
            const numVal = valStr.replace(/[^0-9.,-]/g, '').trim();
            const isFokus = (y === lineChartYear) ? 'Ya' : 'Tidak';
            csv += `"${paramName}","${y}","${numVal}","${unit}","${isFokus}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `MARISEL_Hotspell_LineChart_${currentSelectedParam}_${lineChartYear}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    function exportBarChartCsv() {
        const pData = (explorerData && explorerData.parameters && explorerData.parameters[currentSelectedParam]) || { name: 'SPL', unit: '°C' };
        const paramName = pData.name || currentSelectedParam.toUpperCase();
        const unit = pData.unit || '';
        const years = ['2022', '2023', '2024', '2025', '2026'];
        const pChart = (chartPlaceholderData && chartPlaceholderData[currentSelectedParam]) || chartPlaceholderData.spl;

        let csv = '\uFEFF"Parameter","Tahun","Nilai_RataRata","Satuan","Fokus_Tahun"\n';
        years.forEach(y => {
            const valStr = (pChart.bar && pChart.bar[y]) ? pChart.bar[y].val : '';
            const isFokus = (y === barChartYear) ? 'Ya' : 'Tidak';
            csv += `"${paramName}","${y}","${valStr}","${unit}","${isFokus}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `MARISEL_Hotspell_BarChart_${currentSelectedParam}_${barChartYear}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

</script>
</x-layouts.marisel-user>





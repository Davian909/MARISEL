<x-layouts.marisel-user :title="__('Peta Integratif Kerentanan')">
@php
    $petaData = $petaData ?? ($webGisData ?? []);
    $selectedYear = (int) ($selectedYear ?? 2026);
    $selectedQuarter = $selectedQuarter ?? ($petaData['selected_quarter'] ?? 'annual');
    $isPredictionMode = $petaData['is_prediction_mode'] ?? ($selectedYear === 2027);
    $predictionNotice = $petaData['prediction_notice'] ?? 'PREDIKSI SPASIAL LINGKUNGAN 2027 BELUM TERSEDIA';
    $predictionMessage = $petaData['prediction_message'] ?? 'Smart Catch Forecast memodelkan estimasi CPUE regional non-spasial. Tidak tersedia raster prediksi spasial lingkungan untuk tahun 2027.';
    $availableYears = [2022, 2023, 2024, 2025, 2026, 2027];
    $availableQuarters = ['annual', 'Q1', 'Q2', 'Q3', 'Q4'];
    $annualFisheries = $petaData['annual_fisheries'] ?? null;
    $selectedQuarterData = $petaData['selected_quarter_data'] ?? null;
    $zones = $petaData['zones'] ?? [];
    $selectedZoneObj = $petaData['selected_zone'] ?? ($zones[0] ?? null);
    $spawningLocations = $petaData['spawning_locations'] ?? [];
    $recommendations = $petaData['recommendations'] ?? [];
    $qualityFlags = $petaData['quality_flags'] ?? [];
    $publishedLayers = $petaData['published_layers'] ?? [];

    // Environmental stats per year (from controller)
    $envStats = $envStats ?? [];
    $currentYearEnv = $envStats[$selectedYear] ?? [];
    $splStat = $currentYearEnv['spl'] ?? null;
    $chlStat = $currentYearEnv['chlorophyll_a'] ?? null;
    $tssStat = $currentYearEnv['tss'] ?? null;

    // Published ArcGIS layout maps
    $publishedMaps = $publishedMaps ?? [];

    // ENSO context
    $ensoContext = $ensoContext ?? [];
    $ensoPhase = $ensoContext['phase'] ?? 'N/A';
    $ensoIntensity = $ensoContext['intensity'] ?? 'NEUTRAL';

    // Multi-year fisheries trend (from controller or petaData)
    $fisheriesTrend = $fisheriesTrend ?? ($petaData['fisheries_trend'] ?? []);

    // ENSO phase badge styling
    $ensoBadgeClass = match(true) {
        str_contains(strtolower($ensoPhase), 'niña') || str_contains($ensoPhase, 'La') => 'bg-sky-100 text-sky-800',
        str_contains(strtolower($ensoPhase), 'niño') || str_contains($ensoPhase, 'El') => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-700',
    };
@endphp

    <!-- Leaflet CSS & JS: Local Assets with CDN Fallback -->
    <link rel="stylesheet" href="/vendor/leaflet/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="/vendor/leaflet/leaflet.js"></script>
    <script>
        if (typeof L === 'undefined') {
            document.write('<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"><\/script>');
        }
    </script>

    <style>
        .leaflet-container {
            font-family: 'Inter', sans-serif !important;
            background-color: #0b1a2e !important;
        }
        .leaflet-popup-content-wrapper {
            background: #ffffff;
            color: #1e293b;
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
            padding: 0.5rem;
        }
        .leaflet-popup-tip { background: #ffffff; }
        .peta-map-tab-active { background: var(--md-sys-color-primary); color: var(--md-sys-color-on-primary); }
        .chart-bar { transition: height 0.4s ease; }

        /* Robust WebGIS Layout System — Prevents any column crushing */
        .marisel-peta-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: start;
            width: 100%;
        }

        /* Large screens (1024px to 1279px): 2 columns, Map gets wide breathing room */
        @media (min-width: 1024px) and (max-width: 1279px) {
            .marisel-peta-grid {
                display: grid !important;
                grid-template-columns: 290px minmax(0, 1fr) !important;
                gap: 1.25rem !important;
            }
            .marisel-peta-col-controls {
                width: 290px !important;
                min-width: 0 !important;
            }
            .marisel-peta-col-map {
                min-width: 0 !important;
                width: 100% !important;
            }
            .marisel-peta-col-zone {
                grid-column: 1 / -1 !important;
                width: 100% !important;
            }
        }

        /* Extra Large screens (>= 1280px): Spacious 3 columns, Map guaranteed spacious width */
        @media (min-width: 1280px) {
            .marisel-peta-grid {
                display: grid !important;
                grid-template-columns: 290px minmax(520px, 1fr) 330px !important;
                gap: 1.5rem !important;
            }
            .marisel-peta-col-controls {
                width: 290px !important;
                min-width: 0 !important;
            }
            .marisel-peta-col-map {
                min-width: 520px !important;
                width: 100% !important;
            }
            .marisel-peta-col-zone {
                width: 330px !important;
                min-width: 0 !important;
            }
        }

        /* Full HD & Wide screens (>= 1536px) */
        @media (min-width: 1536px) {
            .marisel-peta-grid {
                grid-template-columns: 310px minmax(640px, 1fr) 350px !important;
            }
            .marisel-peta-col-controls {
                width: 310px !important;
            }
            .marisel-peta-col-zone {
                width: 350px !important;
            }
        }
    </style>

    <div class="flex flex-col w-full bg-surface pb-16" x-data="mariselIntegratedWebGis({{ json_encode($petaData) }})">
        <div class="max-w-[1536px] mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full space-y-6">

            {{-- ── 1. PAGE HEADER ──────────────────────────────────────────────── --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-outline-variant/15">
                <div>
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-secondary-container/30 text-secondary flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs notranslate" translate="no">location_on</span>
                            <span>Wilayah Studi: Pulau Sangiang &amp; Sekitarnya, Selat Sunda</span>
                        </span>
                        <span class="text-xs text-outline">&bull;</span>
                        <span class="text-xs font-mono text-on-surface-variant">5°55'S — 5°59'S &bull; 105°48'E — 105°55'E</span>
                        <span class="text-xs text-outline">&bull;</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $isPredictionMode ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $isPredictionMode ? 'Mode Prediksi 2027' : 'Mode Observasi Historis (2022–2026)' }}
                        </span>
                        {{-- ENSO Context Chip --}}
                        @if(!$isPredictionMode && $ensoPhase !== 'N/A')
                            <a href="{{ route('user.enso-iod') }}" class="px-2.5 py-0.5 rounded text-[11px] font-bold {{ $ensoBadgeClass }} flex items-center gap-1 hover:opacity-80 transition-opacity">
                                <span class="material-symbols-outlined text-xs notranslate" translate="no">thermostat</span>
                                <span>ENSO {{ $selectedYear }}: {{ $ensoPhase }}</span>
                                <span class="material-symbols-outlined text-xs notranslate" translate="no">open_in_new</span>
                            </a>
                        @endif
                    </div>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-headline font-extrabold text-on-surface tracking-tight">
                        Peta Integratif Kerentanan
                    </h1>
                    <p class="text-xs sm:text-sm text-on-surface-variant max-w-4xl mt-1 leading-relaxed">
                        Platform WebGIS pengambil keputusan berbasis ekosistem (EAFM). Mengintegrasikan lapisan oseanografi raster (SPL, Klorofil-a, TSS), zonasi penangkapan ikan, status pemanfaatan sumberdaya, serta area perlindungan pemijahan dan asuhan benih <em>Selaroides leptolepis</em>.
                    </p>
                </div>

                {{-- Temporal Selectors --}}
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2 shrink-0 max-w-full">
                    <div class="flex items-center bg-surface-container rounded-2xl p-1 border border-outline-variant/20 shadow-sm text-xs overflow-x-auto max-w-full">
                        <span class="px-2.5 text-on-surface-variant font-bold text-[10px] uppercase tracking-wider shrink-0">Tahun:</span>
                        @foreach ($availableYears as $yr)
                            <a href="{{ route('user.peta', ['year' => $yr, 'quarter' => $selectedQuarter]) }}"
                               class="px-2.5 py-1 rounded-xl font-bold transition-all shrink-0 {{ $selectedYear === $yr ? ($yr === 2027 ? 'bg-amber-500 text-white shadow-sm' : 'bg-primary text-on-primary shadow-sm') : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
                                {{ $yr }}
                            </a>
                        @endforeach
                    </div>
                    <div class="flex items-center bg-surface-container rounded-2xl p-1 border border-outline-variant/20 shadow-sm text-xs overflow-x-auto max-w-full">
                        <span class="px-2.5 text-on-surface-variant font-bold text-[10px] uppercase tracking-wider shrink-0">Periode:</span>
                        @foreach ($availableQuarters as $q)
                            <a href="{{ route('user.peta', ['year' => $selectedYear, 'quarter' => $q]) }}"
                               class="px-2.5 py-1 rounded-xl font-bold transition-all shrink-0 {{ $selectedQuarter === $q ? 'bg-secondary text-on-secondary shadow-sm' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
                                {{ $q === 'annual' ? 'Tahunan' : $q }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ── 2. GOVERNANCE NOTICE ─────────────────────────────────────────── --}}
            <div class="p-3 bg-sky-500/10 border border-sky-500/20 rounded-xl text-xs text-sky-900 flex items-center justify-between flex-wrap gap-2">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined notranslate text-sky-700 text-sm" translate="no">schedule</span>
                    <span>
                        <strong>Kaidah Resolusi Temporal:</strong> Lapisan raster lingkungan (SPL, Klorofil, TSS) berstatus <code class="font-bold bg-sky-100 px-1 py-0.5 rounded text-[11px]">KOMPOSIT TAHUNAN</code>. Pemilihan triwulan menggabungkan data upaya armada &amp; tangkapan aktual triwulanan tanpa memalsukan resolusi raster lingkungan.
                    </span>
                </div>
                <span class="text-[10px] font-bold uppercase tracking-wider bg-sky-200 text-sky-800 px-2 py-0.5 rounded">Scientific Data Governance</span>
            </div>

            {{-- ── 3. PREDICTION MODE NOTICE (2027) ───────────────────────────── --}}
            @if ($isPredictionMode)
                <div class="p-5 rounded-2xl bg-amber-500/10 border border-amber-500/30 shadow-sm flex items-start gap-3.5">
                    <span class="material-symbols-outlined notranslate text-2xl text-amber-600 shrink-0 mt-0.5" translate="no">info</span>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-amber-900">{{ $predictionNotice }}</h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-200 text-amber-900">RESTRIKSI ILMIAH MARISEL</span>
                        </div>
                        <p class="text-xs text-amber-800 leading-relaxed">{{ $predictionMessage }}</p>
                    </div>
                </div>
            @endif

            {{-- ── 4. MAIN THREE-COLUMN WORKSPACE ──────────────────────────────── --}}
            <div class="marisel-peta-grid grid grid-cols-1 gap-6 items-start">

                {{-- ── COLUMN 1: LAYER CONTROLS ────────────────────────────────── --}}
                <div class="marisel-peta-col-controls space-y-4">
                    <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm space-y-5">
                        <div class="flex items-center justify-between pb-3 border-b border-outline-variant/15">
                            <h3 class="text-sm font-headline font-bold text-on-surface flex items-center gap-1.5">
                                <span class="material-symbols-outlined notranslate text-primary text-base" translate="no">tune</span>
                                Kontrol Lapisan Peta
                            </h3>
                            <span class="text-[10px] text-on-surface-variant font-mono">Tahun {{ $selectedYear }}</span>
                        </div>

                        {{-- GROUP 1: RASTER PARAMETER --}}
                        <div class="space-y-3">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant block">Group 1 — Raster Oseanografi</span>
                            <div class="space-y-2">
                                <label class="flex items-center justify-between p-2.5 rounded-xl border transition-all cursor-pointer"
                                       :class="activeParameter === 'spl' ? 'border-primary bg-primary/5 font-bold text-primary' : 'border-outline-variant/20 text-on-surface hover:bg-surface-container-low'">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" name="param_select" value="spl" x-model="activeParameter" @change="switchParameter('spl')" class="text-primary focus:ring-primary">
                                        <span class="text-xs">Suhu Muka Laut (SPL)</span>
                                    </div>
                                    <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant">°C</span>
                                </label>
                                <label class="flex items-center justify-between p-2.5 rounded-xl border transition-all cursor-pointer"
                                       :class="activeParameter === 'chlorophyll_a' ? 'border-primary bg-primary/5 font-bold text-primary' : 'border-outline-variant/20 text-on-surface hover:bg-surface-container-low'">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" name="param_select" value="chlorophyll_a" x-model="activeParameter" @change="switchParameter('chlorophyll_a')" class="text-primary focus:ring-primary">
                                        <span class="text-xs">Klorofil-a (Fitoplankton)</span>
                                    </div>
                                    <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant">mg/m³</span>
                                </label>
                                <label class="flex items-center justify-between p-2.5 rounded-xl border transition-all cursor-pointer"
                                       :class="activeParameter === 'tss' ? 'border-primary bg-primary/5 font-bold text-primary' : 'border-outline-variant/20 text-on-surface hover:bg-surface-container-low'">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" name="param_select" value="tss" x-model="activeParameter" @change="switchParameter('tss')" class="text-primary focus:ring-primary">
                                        <span class="text-xs">Padatan Tersuspensi (TSS)</span>
                                    </div>
                                    <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant">mg/L</span>
                                </label>
                            </div>
                            <div class="pt-2">
                                <div class="flex items-center justify-between text-[11px] text-on-surface-variant mb-1 font-medium">
                                    <span>Transparansi Raster</span>
                                    <span x-text="Math.round(rasterOpacity * 100) + '%'" class="font-mono font-bold"></span>
                                </div>
                                <input type="range" min="0" max="1" step="0.05" x-model="rasterOpacity" @input="updateOpacity()" class="w-full accent-primary h-1.5 bg-surface-container rounded-lg cursor-pointer">
                            </div>
                        </div>

                        {{-- GROUP 2–5: VECTOR OVERLAYS --}}
                        <div class="space-y-3 pt-3 border-t border-outline-variant/15">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant block">Group 2–5 — Lapisan Tematik</span>
                            <div class="space-y-2 text-xs">
                                <label class="flex items-center justify-between p-2 rounded-xl bg-surface-container-low border border-outline-variant/20 cursor-pointer hover:bg-surface-container">
                                    <span class="flex items-center gap-2 text-on-surface font-semibold">
                                        <span class="w-2.5 h-2.5 rounded bg-blue-500"></span>
                                        Zonasi Penangkapan (5 Zona)
                                    </span>
                                    <input type="checkbox" x-model="showZones" @change="renderZones()" class="rounded text-primary focus:ring-primary">
                                </label>
                                <label class="flex items-center justify-between p-2 rounded-xl bg-surface-container-low border border-outline-variant/20 cursor-pointer hover:bg-surface-container">
                                    <span class="flex items-center gap-2 text-on-surface font-semibold">
                                        <span class="w-2.5 h-2.5 rounded bg-amber-500"></span>
                                        Status Pemanfaatan Selar
                                    </span>
                                    <input type="checkbox" x-model="showUtilizationStatus" @change="renderZones()" class="rounded text-primary focus:ring-primary">
                                </label>
                                <label class="flex items-center justify-between p-2 rounded-xl bg-surface-container-low border border-outline-variant/20 cursor-pointer hover:bg-surface-container">
                                    <span class="flex items-center gap-2 text-on-surface font-semibold">
                                        <span class="w-2.5 h-2.5 rounded bg-purple-500"></span>
                                        Daerah Pemijahan &amp; Asuhan
                                    </span>
                                    <input type="checkbox" x-model="showSpawning" @change="toggleSpawningLayer()" class="rounded text-primary focus:ring-primary">
                                </label>
                                <label class="flex items-center justify-between p-2 rounded-xl bg-surface-container-low border border-outline-variant/20 cursor-pointer hover:bg-surface-container">
                                    <span class="flex items-center gap-2 text-on-surface font-semibold">
                                        <span class="w-2.5 h-2.5 rounded border border-dashed border-sky-400"></span>
                                        Batas Cagar Alam Sangiang
                                    </span>
                                    <input type="checkbox" x-model="showBoundary" @change="toggleBoundaryLayer()" class="rounded text-primary focus:ring-primary">
                                </label>
                            </div>
                        </div>

                        {{-- SYMBOLOGY LEGEND --}}
                        <div class="pt-3 border-t border-outline-variant/15 text-[11px] space-y-2">
                            <span class="font-bold text-on-surface-variant block uppercase tracking-wider text-[10px]">Legenda Simbologi Ilmiah</span>
                            <div class="space-y-1 text-on-surface-variant">
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-purple-600"></span><span>Area Pemijahan Potensial (Tubir/Karang)</span></div>
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-sky-400"></span><span>Daerah Asuhan Benih (Laguna Lamun)</span></div>
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-red-500"></span><span>Zona Lebih Tangkap (Overfishing)</span></div>
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-emerald-500"></span><span>Zona Pemanfaatan Terkendali</span></div>
                                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded bg-blue-500"></span><span>Zona Pemanfaatan Rendah</span></div>
                            </div>
                        </div>
                    </div>

                    {{-- ENSO CONTEXT CARD --}}
                    @if(!$isPredictionMode)
                        <div class="p-4 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm text-xs space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined notranslate text-sm text-secondary" translate="no">thermostat</span>
                                    Konteks Iklim ENSO
                                </span>
                                <a href="{{ route('user.enso-iod') }}" class="text-primary text-[10px] font-bold hover:underline flex items-center gap-0.5">
                                    Detail
                                    <span class="material-symbols-outlined notranslate text-xs" translate="no">open_in_new</span>
                                </a>
                            </div>
                            <div class="p-2.5 rounded-xl {{ $ensoBadgeClass }} space-y-1">
                                <div class="font-bold text-sm">{{ $ensoPhase }}</div>
                                <div class="text-[10px] opacity-80">Tahun {{ $selectedYear }} &bull; ONI: {{ $ensoContext['oni_range'] ?? 'N/A' }}</div>
                            </div>
                            <p class="text-on-surface-variant text-[10px] leading-snug">{{ $ensoContext['note'] ?? '' }}</p>
                            <div class="text-[9px] text-on-surface-variant/60 font-mono">Sumber: {{ $ensoContext['source'] ?? 'NOAA ONI v5' }}</div>
                        </div>
                    @endif
                </div>

                {{-- ── COLUMN 2: CENTER MAP ─────────────────────────────────────── --}}
                <div class="marisel-peta-col-map space-y-4">
                    <div class="relative bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-md" style="overflow: visible;">
                        {{-- Leaflet Map Canvas — overflow-hidden on canvas only for rounded corners --}}
                        <div id="marisel-map" class="w-full z-10 rounded-t-2xl" style="height: clamp(380px, 60vh, 580px); min-height: 380px; width: 100%; overflow: hidden;"></div>

                        {{-- Top-Left: Active Layer Indicator --}}
                        <div class="absolute top-3 left-3 z-20 flex flex-col gap-1.5 pointer-events-none">
                            <div class="px-3 py-1.5 rounded-xl bg-surface/95 backdrop-blur-md shadow-md border border-outline-variant/30 text-xs font-bold text-on-surface flex items-center gap-2 pointer-events-auto">
                                <span class="material-symbols-outlined notranslate text-base text-primary" translate="no">layers</span>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span x-text="getParameterName(activeParameter)"></span>
                                        <span class="text-primary font-mono font-bold">({{ $selectedYear }})</span>
                                    </div>
                                    <div class="text-[10px] text-on-surface-variant font-normal">Peta Asli WebGIS Sangiang</div>
                                </div>
                            </div>
                            <div class="px-2.5 py-1 rounded-lg bg-surface/90 backdrop-blur-md text-[10px] font-semibold text-on-surface-variant border border-outline-variant/20 shadow-sm pointer-events-auto">
                                Klik area perairan untuk sampling piksel koordinat
                            </div>
                            <div x-show="georeferencingMissing" x-cloak class="px-2.5 py-1.5 rounded-lg bg-amber-500/95 backdrop-blur-md text-[10px] font-bold text-white border border-amber-600 shadow-md flex items-center gap-1.5 pointer-events-auto">
                                <span class="material-symbols-outlined notranslate text-xs" translate="no">warning</span>
                                <span>Georeferensi <span x-text="missingParamLabel"></span> Belum Terverifikasi &bull; Overlay Dinonaktifkan</span>
                            </div>
                        </div>

                        {{-- Top-Right: Basemap Switcher (Satelit / Terang / OSM) --}}
                        <div class="absolute top-3 right-3 z-20 flex items-center bg-surface/95 backdrop-blur-md rounded-xl p-1 shadow-md border border-outline-variant/30 text-xs pointer-events-auto">
                            <button type="button" @click="switchBasemap('satellite')"
                                    :class="activeBasemap === 'satellite' ? 'bg-primary text-white shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container'"
                                    class="px-2.5 py-1 rounded-lg text-[11px] transition-all flex items-center gap-1">
                                <span class="material-symbols-outlined notranslate text-xs" translate="no">satellite_alt</span>
                                Satelit
                            </button>
                            <button type="button" @click="switchBasemap('carto')"
                                    :class="activeBasemap === 'carto' ? 'bg-primary text-white shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container'"
                                    class="px-2.5 py-1 rounded-lg text-[11px] transition-all flex items-center gap-1">
                                <span class="material-symbols-outlined notranslate text-xs" translate="no">wb_sunny</span>
                                Terang
                            </button>
                            <button type="button" @click="switchBasemap('osm')"
                                    :class="activeBasemap === 'osm' ? 'bg-primary text-white shadow-sm font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container'"
                                    class="px-2.5 py-1 rounded-lg text-[11px] transition-all flex items-center gap-1">
                                <span class="material-symbols-outlined notranslate text-xs" translate="no">map</span>
                                OSM
                            </button>
                        </div>

                        {{-- Bottom Bar: Coordinates & Sampler --}}
                        <div class="p-3 bg-surface-container-lowest border-t border-outline-variant/15 flex items-center justify-between text-xs text-on-surface-variant flex-wrap gap-2">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined notranslate text-sm text-secondary" translate="no">pin_drop</span>
                                <span x-text="clickedCoord ? 'Koordinat: ' + clickedCoord.lat.toFixed(4) + '°S, ' + clickedCoord.lon.toFixed(4) + '°E' : 'Pusat Sangiang: -5.9557°S, 105.8490°E'"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <template x-if="sampledPixel">
                                    <span class="px-2.5 py-1 rounded-lg bg-primary-container/20 text-primary font-bold flex items-center gap-1 border border-primary/20">
                                        <span class="material-symbols-outlined notranslate text-xs" translate="no">colorize</span>
                                        Nilai Piksel: <span x-text="sampledPixel.value !== null ? sampledPixel.value + ' ' + sampledPixel.unit : 'Luar Liputan'"></span>
                                    </span>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- ── ENVIRONMENTAL ANNUAL STATS CARDS (below map) ── --}}
                    @if(!$isPredictionMode)
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @php
                                $envCards = [
                                    ['key' => 'spl', 'label' => 'SPL', 'fullName' => 'Suhu Muka Laut', 'icon' => 'thermostat', 'stat' => $splStat, 'color' => 'text-red-600 bg-red-50 border-red-100'],
                                    ['key' => 'chlorophyll_a', 'label' => 'Klorofil-a', 'fullName' => 'Konsentrasi Fitoplankton', 'icon' => 'eco', 'stat' => $chlStat, 'color' => 'text-emerald-700 bg-emerald-50 border-emerald-100'],
                                    ['key' => 'tss', 'label' => 'TSS', 'fullName' => 'Padatan Tersuspensi', 'icon' => 'water_full', 'stat' => $tssStat, 'color' => 'text-amber-700 bg-amber-50 border-amber-100'],
                                ];
                            @endphp
                            @foreach($envCards as $ec)
                                <div class="p-3 rounded-xl border {{ $ec['color'] }} text-center space-y-1 bg-surface-container-lowest/90 shadow-sm">
                                    <span class="material-symbols-outlined notranslate text-base" translate="no">{{ $ec['icon'] }}</span>
                                    <div class="text-[10px] font-bold uppercase tracking-wider opacity-70">{{ $ec['label'] }}</div>
                                    <div class="text-sm font-extrabold font-mono">
                                        @if($ec['stat'])
                                            {{ number_format($ec['stat']['value'], 2) }}
                                            <span class="text-[10px] font-normal opacity-70">{{ $ec['stat']['unit'] }}</span>
                                        @else
                                            <span class="text-[11px] opacity-50">N/A</span>
                                        @endif
                                    </div>
                                    <div class="text-[9px] opacity-60">Rata-rata {{ $selectedYear }}</div>
                                    <div class="text-[9px] font-bold opacity-70">
                                        <span class="px-1 py-0.5 rounded {{ $ec['stat'] ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                            {{ $ec['stat'] ? 'LEVEL A' : 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- ── COLUMN 3: ZONE INFORMATION PANEL ───────────────────────── --}}
                <div class="marisel-peta-col-zone space-y-4">
                    <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-outline-variant/15">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-primary block">Informasi Zona Terpilih</span>
                                <h3 class="text-sm font-headline font-extrabold text-on-surface" x-text="currentZone.zone_name"></h3>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-primary/10 text-primary" x-text="currentZone.zone_code"></span>
                        </div>

                        {{-- A. ZONE IDENTITY --}}
                        <div class="space-y-1 text-xs">
                            <div class="flex justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant">Kedalaman:</span>
                                <span class="font-bold text-on-surface" x-text="currentZone.depth_range"></span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant">Alat Tangkap Utama:</span>
                                <span class="font-bold text-on-surface truncate max-w-[150px]" x-text="currentZone.primary_gears" :title="currentZone.primary_gears"></span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-outline-variant/10">
                                <span class="text-on-surface-variant">Status Wilayah:</span>
                                <span class="font-bold text-on-surface truncate max-w-[150px]" x-text="currentZone.management_status"></span>
                            </div>
                        </div>

                        {{-- B. ENVIRONMENTAL INDICATORS (from DB, not hardcoded) --}}
                        <div class="p-3 rounded-xl bg-surface-container-low space-y-2 border border-outline-variant/20">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Indikator Lingkungan Rata-rata</span>
                                <span class="text-[9px] font-bold bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded">{{ $selectedYear }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-1.5 text-center text-xs">
                                <div class="p-1.5 rounded bg-surface">
                                    <span class="text-[9px] text-on-surface-variant block">SPL</span>
                                    <span class="font-bold text-on-surface">
                                        @if($splStat) {{ number_format($splStat['value'], 1) }} °C
                                        @else <span class="text-gray-400">N/A</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="p-1.5 rounded bg-surface">
                                    <span class="text-[9px] text-on-surface-variant block">Klorofil-a</span>
                                    <span class="font-bold text-on-surface">
                                        @if($chlStat) {{ number_format($chlStat['value'], 2) }} mg/m³
                                        @else <span class="text-gray-400">N/A</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="p-1.5 rounded bg-surface">
                                    <span class="text-[9px] text-on-surface-variant block">TSS</span>
                                    <span class="font-bold text-on-surface">
                                        @if($tssStat) {{ number_format($tssStat['value'], 1) }} mg/L
                                        @else <span class="text-gray-400">N/A</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="text-[9px] text-on-surface-variant/70 text-center">Sumber: Raster Komposit Tahunan (LEVEL A)</div>
                        </div>

                        {{-- C. FISHERIES PRODUCTION --}}
                        <div class="p-3 rounded-xl bg-surface-container-low space-y-2 border border-outline-variant/20 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Produksi Selar Kuning</span>
                                <span class="text-[10px] font-bold text-primary">{{ $selectedYear }} ({{ $selectedQuarter === 'annual' ? 'Tahunan' : $selectedQuarter }})</span>
                            </div>
                            @if($annualFisheries)
                                <div class="space-y-1.5">
                                    <div class="flex justify-between items-center">
                                        <span class="text-on-surface-variant flex items-center gap-1">Total Tangkapan: <span class="px-1 py-0.2 bg-emerald-100 text-emerald-800 rounded font-bold text-[9px]">LEVEL A</span></span>
                                        <span class="font-bold text-on-surface">{{ number_format($annualFisheries->total_catch_kg, 0, ',', '.') }} kg</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-on-surface-variant flex items-center gap-1">Upaya (Trips): <span class="px-1 py-0.2 bg-emerald-100 text-emerald-800 rounded font-bold text-[9px]">LEVEL A</span></span>
                                        <span class="font-bold text-on-surface">{{ number_format($annualFisheries->total_trips, 0, ',', '.') }} trip</span>
                                    </div>

                                    {{-- CPUE Provenance & Arithmetic Reconciliation --}}
                                    <div class="space-y-1 pt-1 border-t border-outline-variant/15">
                                        <div class="flex justify-between items-center">
                                            <span class="text-on-surface-variant flex items-center gap-1">CPUE (Tercatat di Sumber): <span class="px-1 py-0.2 bg-sky-100 text-sky-800 rounded font-bold text-[9px]">LEVEL B</span></span>
                                            <span class="font-bold text-primary">{{ number_format($annualFisheries->cpue_source_recorded ?? $annualFisheries->cpue_kg_per_trip, 2, ',', '.') }} kg/trip</span>
                                        </div>
                                        @php
                                            $arithmeticCpue = $annualFisheries->total_trips > 0 
                                                ? ($annualFisheries->total_catch_kg / $annualFisheries->total_trips) 
                                                : 0;
                                            $dispCalcCpue = $annualFisheries->cpue_calculated ?? $arithmeticCpue;
                                            $isRequiresReconciliation = ($annualFisheries->cpue_reconciliation_status === 'REQUIRES_RECONCILIATION')
                                                || (abs(($annualFisheries->cpue_source_recorded ?? $annualFisheries->cpue_kg_per_trip) - $dispCalcCpue) > 0.05);
                                        @endphp
                                        <div class="flex justify-between items-center text-[11px]">
                                            <span class="text-on-surface-variant flex items-center gap-1">CPUE (Kalkulasi catch/trip): <span class="px-1 py-0.2 bg-slate-100 text-slate-700 rounded font-bold text-[9px]">ARITMETIKA</span></span>
                                            <span class="font-mono font-semibold {{ $isRequiresReconciliation ? 'text-amber-700' : 'text-on-surface' }}">{{ number_format($dispCalcCpue, 2, ',', '.') }} kg/trip</span>
                                        </div>
                                        @if($isRequiresReconciliation)
                                            <div class="p-2 rounded-lg bg-amber-500/10 border border-amber-500/20 text-[10px] text-amber-900 leading-tight space-y-0.5">
                                                <div class="font-bold flex items-center gap-1 text-amber-800">
                                                    <span class="material-symbols-outlined notranslate text-xs text-amber-600" translate="no">warning</span>
                                                    <span>Inkonsistensi Lembar Kerja Sumber</span>
                                                </div>
                                                <p>CPUE tercatat di sumber ({{ number_format($annualFisheries->cpue_source_recorded ?? $annualFisheries->cpue_kg_per_trip, 2, ',', '.') }} kg/trip) berbeda dari hasil kalkulasi catch/trip ({{ number_format($dispCalcCpue, 2, ',', '.') }} kg/trip). Nilai asli sumber dipertahankan. Tidak direkonstruksi.</p>
                                            </div>
                                        @endif
                                    </div>

                                    @if($selectedQuarterData)
                                        <div class="pt-1 border-t border-outline-variant/15 flex justify-between items-center text-[11px] text-secondary">
                                            <span class="flex items-center gap-1">Armada Triwulan: <span class="px-1 py-0.2 bg-purple-100 text-purple-800 rounded font-bold text-[9px]">LEVEL B (PROKSI)</span></span>
                                            <span class="font-bold">{{ $selectedQuarterData->vessel_count }} kapal</span>
                                        </div>
                                    @endif
                                </div>
                                @if($annualFisheries->data_coverage_note && (str_contains($annualFisheries->data_coverage_note, 'PARSIAL') || str_contains($annualFisheries->data_coverage_note, 'CATATAN')))
                                    <div class="p-2 rounded-lg bg-amber-50 border border-amber-200 text-[10px] text-amber-800 leading-tight">
                                        <strong>Cakupan Data {{ $selectedYear }}:</strong> {{ $annualFisheries->data_coverage_note }}
                                    </div>
                                @endif
                                <div class="text-[10px] text-on-surface-variant/80 bg-surface-container/60 p-2 rounded-lg leading-tight border border-outline-variant/10">
                                    <strong>Catatan Provenance:</strong> Data pendaratan tingkat regional Banten/PPN Karangantu. Pembagian armada triwulan menggunakan proksi alokasi musiman. Status per zona merupakan atribusi eksploratori (Level C).
                                </div>
                            @else
                                <div class="text-on-surface-variant italic text-[11px]">Data perikanan tahun {{ $selectedYear }} belum terdaftar.</div>
                            @endif
                        </div>

                        {{-- D. FISHERIES UTILIZATION STATUS --}}
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-on-surface-variant font-medium block">Status Pemanfaatan:</span>
                                    <span class="text-[9px] text-on-surface-variant/70">Sumber: Lembar kerja riset (kolom 'overfishing')</span>
                                </div>
                                @if($annualFisheries)
                                    @php
                                        $statusColors = match($annualFisheries->utilization_status) {
                                            'overfishing' => 'bg-red-100 text-red-700',
                                            'optimal' => 'bg-emerald-100 text-emerald-700',
                                            default => 'bg-sky-100 text-sky-700',
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $statusColors }}">
                                        {{ $annualFisheries->status_label ?? ucfirst($annualFisheries->utilization_status) }}
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-700">TIDAK TERSEDIA</span>
                                @endif
                            </div>
                            @if($annualFisheries)
                                <div class="flex items-center gap-2">
                                    <span class="text-on-surface-variant">Indeks Pemanfaatan:</span>
                                    <div class="flex-1 bg-surface-container rounded-full h-1.5">
                                        <div class="h-1.5 rounded-full {{ $annualFisheries->utilization_status === 'overfishing' ? 'bg-red-500' : ($annualFisheries->utilization_status === 'optimal' ? 'bg-emerald-500' : 'bg-sky-500') }}"
                                             style="width: {{ min(100, ($annualFisheries->utilization_index ?? 0) * 100) }}%"></div>
                                    </div>
                                    <span class="font-bold font-mono text-[11px]">{{ number_format($annualFisheries->utilization_index ?? 0, 2) }}</span>
                                </div>
                            @endif
                            <div class="p-2.5 rounded-xl bg-amber-500/10 border border-amber-500/20 text-[11px] text-amber-900 space-y-1">
                                <div class="font-bold flex items-center gap-1">
                                    <span class="material-symbols-outlined notranslate text-xs text-amber-700" translate="no">verified</span>
                                    Status Growth Overfishing:
                                </div>
                                <span class="font-mono font-bold text-[10px] px-1.5 py-0.2 bg-amber-200 text-amber-800 rounded">INSUFFICIENT_EVIDENCE</span>
                                <p class="text-[10px] text-amber-800 leading-snug">Memerlukan data sebaran frekuensi panjang biologis (Lc vs Lm). Tidak difabrikasi dalam sistem.</p>
                            </div>
                        </div>

                        {{-- E. SPAWNING INFORMATION --}}
                        <div class="p-3 rounded-xl bg-purple-500/10 border border-purple-500/20 text-xs text-purple-900 space-y-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700 block">Karakteristik Pemijahan / Asuhan</span>
                            <div class="font-bold" x-text="currentZone.spawning_ground_status === 'NURSERY' ? 'Daerah Asuhan Benih (Nursery Ground)' : 'Area Pemijahan Potensial'"></div>
                            <p class="text-[11px] text-purple-800" x-text="currentZone.spawning_evidence_type"></p>
                            <div class="text-[10px] text-purple-700 font-semibold" x-text="'Musim Puncak: ' + currentZone.spawning_season"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── 6. MULTI-YEAR FISHERIES TREND ───────────────────────────────── --}}
            @if(count($fisheriesTrend) > 0)
                <div class="space-y-4 pt-4 border-t border-outline-variant/15">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <span class="text-xs font-bold text-primary uppercase tracking-wider">Analisis Multitahun</span>
                            <h2 class="text-xl font-headline font-extrabold text-on-surface">Tren Perikanan Selar Kuning 2022–2026</h2>
                            <p class="text-xs text-on-surface-variant mt-0.5">Berdasarkan data pendaratan tercatat di PPN Karangantu / DKPP Banten.</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-primary-container/20 text-primary self-start sm:self-auto">LEVEL A — DATA TERVERIFIKASI</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @php
                            $trendYears = array_keys($fisheriesTrend);
                            $maxCatch = max(array_column($fisheriesTrend, 'catch_kg'));
                            $maxTrips = max(array_column($fisheriesTrend, 'trips'));
                            $maxCpue  = max(array_column($fisheriesTrend, 'cpue'));
                            $chartH = 100; // chart height in px for bars
                        @endphp

                        {{-- CATCH TREND --}}
                        <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined notranslate text-primary text-base" translate="no">set_meal</span>
                                <span class="text-sm font-headline font-bold text-on-surface">Total Tangkapan</span>
                                <span class="text-[10px] font-bold bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded">kg/tahun</span>
                            </div>
                            <div class="flex items-end gap-1.5 h-[100px]">
                                @foreach($fisheriesTrend as $yr => $td)
                                    @php
                                        $barH = $maxCatch > 0 ? max(4, round(($td['catch_kg'] / $maxCatch) * $chartH)) : 4;
                                        $isSelected = $yr === $selectedYear;
                                        $statusC = match($td['status'] ?? '') {
                                            'overfishing' => 'bg-red-500',
                                            'optimal' => 'bg-emerald-500',
                                            default => 'bg-sky-500',
                                        };
                                    @endphp
                                    <div class="flex flex-col items-center flex-1 gap-0.5">
                                        <span class="text-[8px] text-on-surface-variant font-mono">{{ number_format($td['catch_kg']/1000, 0) }}k</span>
                                        <div class="w-full {{ $statusC }} {{ $isSelected ? 'ring-2 ring-offset-1 ring-primary' : '' }} rounded-sm transition-all"
                                             style="height: {{ $barH }}px; opacity: {{ $isSelected ? '1' : '0.65' }}"></div>
                                        <span class="text-[8px] font-bold {{ $isSelected ? 'text-primary' : 'text-on-surface-variant' }}">{{ $yr }}{{ $yr === 2026 ? '*' : '' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- CPUE TREND --}}
                        <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined notranslate text-secondary text-base" translate="no">trending_up</span>
                                <span class="text-sm font-headline font-bold text-on-surface">CPUE</span>
                                <span class="text-[10px] font-bold bg-sky-100 text-sky-700 px-1.5 py-0.5 rounded">kg/trip</span>
                            </div>
                            <div class="flex items-end gap-1.5 h-[100px]">
                                @foreach($fisheriesTrend as $yr => $td)
                                    @php
                                        $barH = $maxCpue > 0 ? max(4, round(($td['cpue'] / $maxCpue) * $chartH)) : 4;
                                        $isSelected = $yr === $selectedYear;
                                    @endphp
                                    <div class="flex flex-col items-center flex-1 gap-0.5">
                                        <span class="text-[8px] text-on-surface-variant font-mono">{{ number_format($td['cpue'], 1) }}</span>
                                        <div class="w-full bg-secondary {{ $isSelected ? 'ring-2 ring-offset-1 ring-secondary' : '' }} rounded-sm transition-all"
                                             style="height: {{ $barH }}px; opacity: {{ $isSelected ? '1' : '0.55' }}"></div>
                                        <span class="text-[8px] font-bold {{ $isSelected ? 'text-secondary' : 'text-on-surface-variant' }}">{{ $yr }}{{ $yr === 2026 ? '*' : '' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- STATUS TABLE --}}
                        <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined notranslate text-amber-600 text-base" translate="no">assessment</span>
                                <span class="text-sm font-headline font-bold text-on-surface">Status Pemanfaatan</span>
                            </div>
                            <div class="space-y-1.5 text-xs">
                                @foreach($fisheriesTrend as $yr => $td)
                                    @php
                                        $isSelected = $yr === $selectedYear;
                                        $statusColors2 = match($td['status'] ?? '') {
                                            'overfishing' => 'bg-red-100 text-red-700',
                                            'optimal' => 'bg-emerald-100 text-emerald-700',
                                            default => 'bg-sky-100 text-sky-700',
                                        };
                                    @endphp
                                    <div class="flex items-center justify-between p-1.5 rounded-lg {{ $isSelected ? 'bg-primary/10 border border-primary/20' : 'bg-surface-container-low' }}">
                                        <span class="font-bold {{ $isSelected ? 'text-primary' : 'text-on-surface-variant' }}">{{ $yr }}{{ $yr === 2026 ? ' (Parsial)*' : '' }}</span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $statusColors2 }}">
                                            {{ $td['status_label'] ?? ucfirst($td['status'] ?? 'N/A') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                            <div class="text-[10px] text-on-surface-variant/70 leading-snug pt-1 border-t border-outline-variant/15">
                                Status pemanfaatan tercatat pada lembar kerja sumber: semua tahun (3).xlsx (kolom 'overfishing')
                            </div>
                        </div>
                    </div>

                    {{-- Data Quality & Reconciliation Notice --}}
                    <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/20 text-xs text-amber-900 leading-relaxed flex items-start gap-2.5">
                        <span class="material-symbols-outlined notranslate text-base text-amber-700 shrink-0 mt-0.5" translate="no">flag</span>
                        <div class="space-y-1">
                            <div class="font-bold text-amber-900">Catatan Kualitas &amp; Rekonsiliasi Data Tren Perikanan:</div>
                            <ul class="list-disc list-inside space-y-0.5 text-[11px] text-amber-800">
                                <li><strong>*2026: DATA PARSIAL:</strong> Data mencakup Q1–Q4 2026 (Q1 tercatat 0 kg tangkapan). Jumlah tangkapan triwulanan tercatat (3.882 kg) berbeda dari sel tahunan tercatat (3.342 kg).</li>
                                <li><strong>2025:</strong> Jumlah tangkapan triwulanan tercatat (21.709 kg) berbeda dari sel tahunan tercatat (23.583 kg; selisih 1.874 kg).</li>
                                <li><strong>CPUE 2024–2026:</strong> Nilai CPUE tercatat di lembar kerja berbeda dari hasil pembagian catch/trip. Nilai asli sumber dipertahankan untuk integritas data mentah.</li>
                            </ul>
                        </div>
                    </div>

                    {{-- Selected Year Notes --}}
                    @if(isset($fisheriesTrend[$selectedYear]) && !empty($fisheriesTrend[$selectedYear]['notes']))
                        <div class="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/20 text-xs text-on-surface-variant leading-relaxed flex items-start gap-2">
                            <span class="material-symbols-outlined notranslate text-sm text-primary shrink-0 mt-0.5" translate="no">info</span>
                            <span><strong class="text-on-surface">Catatan {{ $selectedYear }}:</strong> {{ $fisheriesTrend[$selectedYear]['notes'] }}</span>
                        </div>
                    @endif
                </div>
            @endif

            {{-- ── 7. EAFM RECOMMENDATIONS ─────────────────────────────────────── --}}
            <div class="space-y-6 pt-4 border-t border-outline-variant/15">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="text-xs font-bold text-primary uppercase tracking-wider">Pendekatan Ekosistem Pengelolaan Perikanan</span>
                        <h2 class="text-xl font-headline font-extrabold text-on-surface">Mitigasi &amp; Rekomendasi Berbasis Indikator EAFM</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-primary-container/20 text-primary self-start sm:self-auto">
                        RECOMMENDATIONS BASED ON AVAILABLE EAFM INDICATORS
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($recommendations as $rec)
                        @php
                            $catColors = match($rec['category'] ?? '') {
                                'OVERFISHING'         => ['bg' => 'bg-red-500/5', 'border' => 'border-red-200', 'badge' => 'bg-red-100 text-red-700', 'icon' => 'warning'],
                                'CONTROLLED'          => ['bg' => 'bg-emerald-500/5', 'border' => 'border-emerald-200', 'badge' => 'bg-emerald-100 text-emerald-700', 'icon' => 'check_circle'],
                                'LOW_UTILIZATION'     => ['bg' => 'bg-sky-500/5', 'border' => 'border-sky-200', 'badge' => 'bg-sky-100 text-sky-700', 'icon' => 'explore'],
                                'SPAWNING_PROTECTION' => ['bg' => 'bg-purple-500/5', 'border' => 'border-purple-200', 'badge' => 'bg-purple-100 text-purple-700', 'icon' => 'nest_eco_leaf'],
                                'GROWTH_OVERFISHING'  => ['bg' => 'bg-amber-500/5', 'border' => 'border-amber-200', 'badge' => 'bg-amber-100 text-amber-800', 'icon' => 'straighten'],
                                default               => ['bg' => 'bg-gray-50', 'border' => 'border-gray-200', 'badge' => 'bg-gray-100 text-gray-700', 'icon' => 'info'],
                            };
                        @endphp
                        <div class="p-5 rounded-2xl border {{ $catColors['bg'] }} {{ $catColors['border'] }} shadow-sm flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $catColors['badge'] }}">
                                        {{ str_replace('_', ' ', $rec['category'] ?? '') }}
                                    </span>
                                    <span class="text-[10px] font-semibold text-on-surface-variant">Keyakinan: {{ $rec['confidence_level'] ?? 'N/A' }}</span>
                                </div>
                                <h4 class="text-sm font-headline font-bold text-on-surface flex items-start gap-1.5">
                                    <span class="material-symbols-outlined notranslate text-base shrink-0 mt-0.5 text-primary" translate="no">{{ $catColors['icon'] }}</span>
                                    {{ $rec['title'] ?? '' }}
                                </h4>
                                <p class="text-xs text-on-surface-variant leading-relaxed">{{ $rec['recommendation_text'] ?? '' }}</p>
                            </div>
                            @if(!empty($rec['action_steps']))
                                <div class="space-y-2 pt-2 border-t border-outline-variant/15 text-xs">
                                    <span class="font-bold text-on-surface block text-[11px]">Tindak Lanjut EAFM Terarah:</span>
                                    <ul class="list-disc list-inside space-y-1 text-on-surface-variant text-[11px] leading-snug">
                                        @foreach ($rec['action_steps'] as $act)
                                            <li>{{ $act }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/20 text-xs text-on-surface-variant leading-relaxed">
                    <strong>Batasan Ruang Lingkup EAFM:</strong> Kerangka kerja EAFM Indonesia mencakup 6 domain (Sumberdaya Ikan, Habitat &amp; Ekosistem, Teknologi Penangkapan, Sosial, Ekonomi, dan Kelembagaan). Rekomendasi di atas dihasilkan dari indikator bio-fisik dan upaya penangkapan yang tersedia pada basis data MARISEL saat ini, dan <em>bukan</em> merupakan kajian penuh enam domain EAFM.
                </div>
            </div>

            {{-- ── 8. ALIGNMENT TO PROPOSAL RESEARCH QUESTIONS ─────────────────── --}}
            <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="text-xs font-bold text-primary uppercase tracking-wider">Kesesuaian Pertanyaan Riset Proposal MARISEL</span>
                        <h3 class="text-lg font-headline font-bold text-on-surface">Peran &amp; Batasan Modul Peta Integratif Kerentanan</h3>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 self-start sm:self-auto">
                        PARTIAL — VISUALISASI KONTEKSTUAL
                    </span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-surface-container-low border border-outline-variant/15 space-y-1">
                        <div class="font-bold text-on-surface flex items-center gap-1">
                            <span class="material-symbols-outlined notranslate text-xs text-primary" translate="no">thermostat</span>
                            RQ 1: Dinamika MHW Selat Sunda
                        </div>
                        <p class="text-on-surface-variant text-[11px] leading-relaxed">
                            Analisis kuantitatif deteksi gelombang panas laut (MHW harian, ambang persentil ke-90, durasi, intensitas kumulatif) dihitung secara khusus pada modul <strong>Hotspell &amp; Lingkungan</strong>. Modul Peta Integratif menyajikan visualisasi spasial sebaran SPL tahunan pendukung.
                        </p>
                    </div>
                    <div class="p-3 rounded-xl bg-surface-container-low border border-outline-variant/15 space-y-1">
                        <div class="font-bold text-on-surface flex items-center gap-1">
                            <span class="material-symbols-outlined notranslate text-xs text-primary" translate="no">public</span>
                            RQ 2: Modulasi Iklim ENSO / IOD
                        </div>
                        <p class="text-on-surface-variant text-[11px] leading-relaxed">
                            Analisis episode iklim ENSO (NOAA ONI v5) dan status DMI dikaji pada modul <strong>ENSO &amp; IOD</strong>. Modul Peta Integratif mengintegrasikan konteks fase iklim sebagai anotasi lingkungan makro terhadap tahun amatan terpilih.
                        </p>
                    </div>
                    <div class="p-3 rounded-xl bg-surface-container-low border border-outline-variant/15 space-y-1">
                        <div class="font-bold text-on-surface flex items-center gap-1">
                            <span class="material-symbols-outlined notranslate text-xs text-primary" translate="no">insights</span>
                            RQ 3: Prediksi Tangkapan &amp; Pengelolaan
                        </div>
                        <p class="text-on-surface-variant text-[11px] leading-relaxed">
                            Model machine learning peramalan hasil tangkapan dijalankan pada modul <strong>Smart Catch Forecast</strong>. Modul Peta Integratif menyatukan bukti spasial bio-fisik, zonasi penangkapan tradisional Sangiang, dan rekomendasi EAFM berbasis indikator riil yang tersedia.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Leaflet Interactive Alpine.js Component --}}
    <script>
        function mariselIntegratedWebGis(data) {
            return {
                selectedYear: data.selected_year || 2026,
                isPredictionMode: data.is_prediction_mode || false,
                activeParameter: 'spl',
                activeBasemap: 'satellite',
                rasterOpacity: 0.75,
                georeferencingMissing: false,
                missingParamLabel: '',
                showZones: true,
                showUtilizationStatus: true,
                showSpawning: true,
                showBoundary: true,
                map: null,
                baseLayers: {},
                rasterLayer: null,
                boundaryLayer: null,
                zonesLayerGroup: null,
                spawningLayerGroup: null,
                clickedCoord: null,
                sampledPixel: null,
                _mapInitialized: false,
                zones: data.zones || [],
                currentZone: data.selected_zone || (data.zones && data.zones[0]) || {
                    zone_code: 'ZONA-01',
                    zone_name: 'Zona Utara Pulau Sangiang',
                    depth_range: '30 - 55 meter',
                    primary_gears: 'Pancing Bejoran, Pancing Ulur',
                    management_status: 'Zona Pemanfaatan Terbatas',
                    spawning_ground_status: 'POTENTIAL',
                    spawning_evidence_type: 'Kajian Klorofil-a & Oseanografi',
                    spawning_season: 'Mei - Agustus'
                },

                init() {
                    // Poll until both Leaflet (L) and the DOM container are ready
                    // before attempting to initialize the map.
                    const self = this;
                    let attempts = 0;
                    const maxAttempts = 40; // 40 × 150ms = 6 seconds max

                    function tryInit() {
                        attempts++;
                        const container = document.getElementById('marisel-map');
                        if (typeof L !== 'undefined' && container && container.offsetWidth > 50) {
                            self.initMap(data);
                        } else if (attempts < maxAttempts) {
                            setTimeout(tryInit, 150);
                        } else {
                            console.warn('[MARISEL] Leaflet not available after 6s. Map skipped.');
                        }
                    }

                    this.$nextTick(() => { tryInit(); });
                },

                getParameterName(p) {
                    const names = {
                        'spl': 'Suhu Muka Laut (SPL)',
                        'chlorophyll_a': 'Klorofil-a (Fitoplankton)',
                        'tss': 'Total Suspended Solids (TSS)'
                    };
                    return names[p] || p.toUpperCase();
                },

                initMap(data) {
                    if (this._mapInitialized) return;
                    this._mapInitialized = true;

                    const centerLat = -5.9557;
                    const centerLon = 105.8490;

                    this.map = L.map('marisel-map', {
                        center: [centerLat, centerLon],
                        zoom: 12,
                        minZoom: 9,
                        maxZoom: 18,
                        attributionControl: true,
                        zoomControl: true
                    });

                    // Define all three basemap tile layers
                    this.baseLayers = {
                        satellite: L.tileLayer(
                            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                            { maxZoom: 18, attribution: 'Tiles © Esri' }
                        ),
                        carto: L.tileLayer(
                            'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png',
                            { subdomains: 'abcd', maxZoom: 19, attribution: '© CartoDB' }
                        ),
                        osm: L.tileLayer(
                            'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                            { maxZoom: 19, attribution: '© OpenStreetMap contributors' }
                        )
                    };

                    // Add the default (satellite) basemap
                    this.baseLayers[this.activeBasemap].addTo(this.map);

                    const bounds = data.study_area ? data.study_area.bounds : {
                        west: 105.81064, east: 105.89311, south: -5.98950, north: -5.92279
                    };

                    const bboxPolygon = [
                        [bounds.north, bounds.west],
                        [bounds.north, bounds.east],
                        [bounds.south, bounds.east],
                        [bounds.south, bounds.west]
                    ];

                    this.boundaryLayer = L.polygon(bboxPolygon, {
                        color: '#38bdf8', weight: 2.5, dashArray: '6, 5', fillOpacity: 0.04
                    }).addTo(this.map);

                    // Render zones FIRST using FeatureGroup so bounds are permanently locked
                    this.zonesLayerGroup = L.featureGroup().addTo(this.map);
                    this.spawningLayerGroup = L.layerGroup().addTo(this.map);
                    this.renderZones();
                    this.renderSpawningLocations(data.spawning_locations || []);

                    // Load raster strictly locked to zone bounds
                    this.loadRasterOverlay(this.activeParameter);

                    this.map.on('click', (e) => { this.handleMapClick(e.latlng); });

                    // Invalidate size after DOM settles and on window resize
                    setTimeout(() => { if (this.map) this.map.invalidateSize(); }, 100);
                    setTimeout(() => { if (this.map) this.map.invalidateSize(); }, 400);
                    setTimeout(() => { if (this.map) this.map.invalidateSize(); }, 900);
                    window.addEventListener('resize', () => { if (this.map) this.map.invalidateSize(); });
                },

                switchBasemap(type) {
                    if (!this.map || !this.baseLayers[type]) return;

                    // Remove all basemaps
                    Object.values(this.baseLayers).forEach(layer => {
                        if (this.map.hasLayer(layer)) this.map.removeLayer(layer);
                    });

                    // Add selected basemap (below raster/vector layers)
                    this.baseLayers[type].addTo(this.map);
                    this.activeBasemap = type;

                    // Bring overlay layers to front so they stay on top
                    if (this.rasterLayer) this.rasterLayer.bringToFront();
                    if (this.boundaryLayer) this.boundaryLayer.bringToFront();
                    if (this.zonesLayerGroup) this.zonesLayerGroup.bringToFront();
                    if (this.spawningLayerGroup) this.spawningLayerGroup.bringToFront();
                },

                getRasterBounds(param) {
                    // Use individual validated geographic bounds for this specific raster layer
                    if (data.published_layers && data.published_layers[param] && data.published_layers[param].bounds) {
                        const b = data.published_layers[param].bounds;
                        if (b.south !== undefined && b.west !== undefined && b.north !== undefined && b.east !== undefined &&
                            b.south !== null && b.west !== null && b.north !== null && b.east !== null) {
                            return L.latLngBounds([b.south, b.west], [b.north, b.east]);
                        }
                    }
                    // Scientific Data Integrity: Do NOT silently fallback to study-area or hardcoded bounds.
                    // Return null to ensure unverified or missing georeferencing is not simulated.
                    return null;
                },

                getZoneBounds() {
                    // Strictly locked to the established 5-zone study area of Pulau Sangiang
                    if (data.study_area && data.study_area.bounds) {
                        const b = data.study_area.bounds;
                        return L.latLngBounds([b.south, b.west], [b.north, b.east]);
                    }
                    if (this.zonesLayerGroup && typeof this.zonesLayerGroup.getBounds === 'function' && this.zonesLayerGroup.getLayers().length > 0) {
                        try {
                            const grpBounds = this.zonesLayerGroup.getBounds();
                            if (grpBounds && grpBounds.isValid()) {
                                return grpBounds;
                            }
                        } catch (e) {}
                    }
                    return L.latLngBounds(
                        [-5.98950, 105.81064],
                        [-5.92279, 105.89311]
                    );
                },

                loadRasterOverlay(param) {
                    if (this.isPredictionMode) {
                        if (this.rasterLayer) {
                            this.map.removeLayer(this.rasterLayer);
                            this.rasterLayer = null;
                        }
                        this.georeferencingMissing = false;
                        return;
                    }

                    const overlayUrl = '/storage/spatial_overlays/' + param + '_' + this.selectedYear + '.png';
                    const rasterBounds = this.getRasterBounds(param);

                    if (!rasterBounds) {
                        if (this.rasterLayer) {
                            this.map.removeLayer(this.rasterLayer);
                            this.rasterLayer = null;
                        }
                        this.georeferencingMissing = true;
                        this.missingParamLabel = this.getParameterName(param);
                        return;
                    }

                    this.georeferencingMissing = false;

                    // Always remove and recreate to prevent zoom-drift when switching year/param
                    if (this.rasterLayer) {
                        this.map.removeLayer(this.rasterLayer);
                        this.rasterLayer = null;
                    }
                    this.rasterLayer = L.imageOverlay(overlayUrl, rasterBounds, {
                        opacity: this.rasterOpacity,
                        interactive: false,
                        zIndex: 10
                    }).addTo(this.map);

                    // Bring zones and spawning markers above raster
                    if (this.zonesLayerGroup) this.zonesLayerGroup.bringToFront();
                    if (this.spawningLayerGroup) this.spawningLayerGroup.bringToFront();
                },

                switchParameter(param) {
                    this.activeParameter = param;
                    this.loadRasterOverlay(param);
                },

                updateOpacity() {
                    if (this.rasterLayer) this.rasterLayer.setOpacity(this.rasterOpacity);
                },

                getZoneFillColor(zone) {
                    if (!this.showUtilizationStatus) return '#3b82f6';
                    const statusColors = {
                        'overfishing': '#ef4444',
                        'optimal': '#10b981',
                        'underfishing': '#0284c7'
                    };
                    const status = zone.utilization_status || (data.annual_fisheries ? data.annual_fisheries.utilization_status : 'underfishing');
                    return statusColors[status] || '#0284c7';
                },

                renderZones() {
                    if (!this.zonesLayerGroup) return;
                    this.zonesLayerGroup.clearLayers();
                    if (!this.showZones) return;

                    this.zones.forEach((zone) => {
                        if (zone.polygon_geojson && zone.polygon_geojson.coordinates) {
                            const rawCoords = zone.polygon_geojson.coordinates[0];
                            const latLngs = rawCoords.map(c => [c[1], c[0]]);
                            const fillColor = this.getZoneFillColor(zone);

                            const poly = L.polygon(latLngs, {
                                color: '#1d4ed8', weight: 2, fillColor: fillColor, fillOpacity: 0.15
                            });

                            poly.on('mouseover', (e) => { e.target.setStyle({ fillOpacity: 0.35, weight: 3 }); });
                            poly.on('mouseout', (e) => { e.target.setStyle({ fillOpacity: 0.15, weight: 2 }); });
                            poly.on('click', () => { this.currentZone = zone; });

                            const statusLabel = data.annual_fisheries ? data.annual_fisheries.utilization_status : '—';
                            poly.bindTooltip(
                                '<strong>' + zone.zone_code + '</strong><br>' + zone.zone_name +
                                '<br><span style="font-size:10px;opacity:0.7;">Status: ' + statusLabel + ' (regional)</span>',
                                { sticky: true }
                            );

                            this.zonesLayerGroup.addLayer(poly);
                        }
                    });
                },

                renderSpawningLocations(locations) {
                    if (!this.spawningLayerGroup) return;
                    this.spawningLayerGroup.clearLayers();
                    if (!this.showSpawning) return;

                    locations.forEach((loc) => {
                        const isNursery = loc.location_type === 'NURSERY_GROUND';
                        const color = isNursery ? '#38bdf8' : '#9333ea';

                        const marker = L.circleMarker([loc.latitude, loc.longitude], {
                            radius: 9, color: color, fillColor: color, fillOpacity: 0.85, weight: 2.5
                        });

                        marker.bindPopup(
                            '<div style="padding:4px;min-width:160px">' +
                            '<div style="font-weight:700;font-size:12px;color:#1e293b;margin-bottom:3px">' + loc.name + '</div>' +
                            '<div style="font-size:11px;color:#475569;font-weight:600">' + (isNursery ? 'Daerah Asuhan (Nursery)' : 'Pemijahan Potensial') + '</div>' +
                            '<div style="font-size:10px;color:#64748b;margin-top:2px">' + loc.evidence_source + '</div>' +
                            '<div style="font-size:10px;color:#7c3aed;font-weight:700;margin-top:4px">Puncak: ' + loc.spawning_period + '</div>' +
                            '</div>'
                        );
                        this.spawningLayerGroup.addLayer(marker);
                    });
                },

                toggleSpawningLayer() {
                    if (this.showSpawning) {
                        this.renderSpawningLocations(data.spawning_locations || []);
                    } else {
                        if (this.spawningLayerGroup) this.spawningLayerGroup.clearLayers();
                    }
                },

                toggleBoundaryLayer() {
                    if (!this.map || !this.boundaryLayer) return;
                    if (this.showBoundary) {
                        this.boundaryLayer.addTo(this.map);
                    } else {
                        this.map.removeLayer(this.boundaryLayer);
                    }
                },

                handleMapClick(latlng) {
                    this.clickedCoord = { lat: latlng.lat, lon: latlng.lng };

                    if (this.isPredictionMode) {
                        this.sampledPixel = { value: null, unit: '', status: 'PREDICTION_MODE_NO_RASTER' };
                        return;
                    }

                    fetch('/peta/sample-point?lat=' + latlng.lat + '&lon=' + latlng.lng + '&year=' + this.selectedYear + '&parameter=' + this.activeParameter)
                        .then(res => res.json())
                        .then(json => {
                            this.sampledPixel = json;
                            if (json.value !== null) {
                                L.popup()
                                    .setLatLng(latlng)
                                    .setContent('<div style="padding:4px;font-size:12px"><strong>' + this.getParameterName(this.activeParameter) + '</strong><br>Nilai: ' + json.value + ' ' + json.unit + '<br><span style="font-size:10px;color:#64748b;font-family:monospace">' + latlng.lat.toFixed(4) + ', ' + latlng.lng.toFixed(4) + '</span></div>')
                                    .openOn(this.map);
                            }
                        })
                        .catch(() => { this.sampledPixel = null; });
                }
            };
        }
    </script>

</x-layouts.marisel-user>

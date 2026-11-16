<x-layouts.marisel-admin :title="__('Manajemen Data Spasial')" breadcrumb="Manajemen Data Spasial">
@php
    $activeTab = $activeTab ?? 'overview';
    $stats = $stats ?? [];
    $coverageMatrix = $stats['coverage_matrix'] ?? [];
    $isPrediction2027Available = $stats['is_prediction_2027_available'] ?? false;
    $prediction2027Notice = $stats['prediction_2027_notice'] ?? '';
    $defaultStudyArea = $defaultStudyArea ?? null;
    $deletedDatasets = $deletedDatasets ?? collect();
@endphp

    <div class="px-4 sm:px-6 py-6 flex flex-col gap-6" x-data="{
        uploadModalOpen: false,
        detailModalOpen: false,
        deleteModalOpen: false,
        activeDataset: null,
        datasetToDelete: null,
        deletionReason: '',
        showDetail(ds) {
            this.activeDataset = ds;
            this.detailModalOpen = true;
        },
        openDeleteModal(ds) {
            this.datasetToDelete = ds;
            this.deletionReason = '';
            this.deleteModalOpen = true;
        }
    }">
        <!-- 1. Page Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-secondary-container/20 text-secondary">
                        Manajemen Data Spasial
                    </span>
                    <span class="text-xs text-outline">&bull;</span>
                    <span class="text-xs font-medium text-on-surface-variant">Wilayah Studi: Perairan Pulau Sangiang, Selat Sunda</span>
                </div>
                <h1 class="text-2xl font-headline font-bold text-on-surface">Manajemen Data Spasial &amp; Oseanografi</h1>
                <p class="text-xs text-on-surface-variant mt-0.5">
                    Inventarisasi berkas raster geospasial (GeoTIFF), penataan layer Leaflet WebGIS, validasi sistem proyeksi (CRS), pengelolaan batas studi Pulau Sangiang, dan kontrol publikasi ke Peta Integratif Kerentanan.
                </p>
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex items-center gap-2.5">
                <form method="POST" action="{{ route('admin.spasial.audit-all') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-2.5 bg-surface-container text-on-surface text-xs font-semibold rounded-xl hover:bg-surface-container-high transition-all shadow-sm flex items-center gap-1.5 cursor-pointer border border-outline-variant/20" title="Jalankan audit massal validasi integritas dan sistem koordinat semua berkas raster">
                        <span class="material-symbols-outlined text-sm notranslate text-secondary" translate="no">fact_check</span>
                        <span>Audit Seluruh Raster</span>
                    </button>
                </form>

                <button type="button" @click="uploadModalOpen = true" class="px-4 py-2.5 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm flex items-center gap-2 cursor-pointer">
                    <span class="material-symbols-outlined text-sm notranslate" translate="no">upload_file</span>
                    <span>+ Unggah GeoTIFF Baru</span>
                </button>
            </div>
        </div>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-xs text-emerald-800 dark:text-emerald-300 flex items-center gap-3">
                <span class="material-symbols-outlined text-emerald-600 dark:text-emerald-400 notranslate" translate="no">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('warning'))
            <div class="p-4 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-xs text-amber-800 dark:text-amber-300 flex items-center gap-3">
                <span class="material-symbols-outlined text-amber-600 dark:text-amber-400 notranslate" translate="no">warning</span>
                <span>{{ session('warning') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-xs text-rose-800 dark:text-rose-300 flex items-center gap-3">
                <span class="material-symbols-outlined text-rose-600 dark:text-rose-400 notranslate" translate="no">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-xs text-rose-800 dark:text-rose-300 flex flex-col gap-1">
                <div class="flex items-center gap-2 font-bold">
                    <span class="material-symbols-outlined text-rose-600 dark:text-rose-400 notranslate" translate="no">error</span>
                    <span>Validasi gagal:</span>
                </div>
                <ul class="list-disc list-inside pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- 2. Internal Navigation Tabs (6 Sections) -->
        <div class="border-b border-outline-variant/20 flex items-center gap-2 overflow-x-auto pb-1 select-none text-xs">
            <a href="{{ route('admin.spasial', ['tab' => 'overview']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'overview' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">dashboard</span>
                <span>A. Ringkasan</span>
            </a>

            <a href="{{ route('admin.spasial', ['tab' => 'datasets']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'datasets' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">layers</span>
                <span>B. Dataset Lingkungan ({{ $datasets->count() }})</span>
            </a>

            <a href="{{ route('admin.spasial', ['tab' => 'regions']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'regions' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">map</span>
                <span>C. Wilayah Studi Sangiang</span>
            </a>

            <a href="{{ route('admin.spasial', ['tab' => 'validation']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'validation' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">verified</span>
                <span>D. Validasi &amp; CRS Audit</span>
                @if (($stats['needs_reprojection_count'] ?? 0) > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white">
                        {{ $stats['needs_reprojection_count'] }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.spasial', ['tab' => 'layers']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'layers' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">palette</span>
                <span>E. Konfigurasi Simbologi</span>
            </a>

            <a href="{{ route('admin.spasial', ['tab' => 'publication']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'publication' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">publish</span>
                <span>F. Publikasi WebGIS</span>
            </a>

            <a href="{{ route('admin.spasial', ['tab' => 'fisheries']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'fisheries' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">sailing</span>
                <span>G. Pemanfaatan Perikanan &amp; Zona</span>
            </a>
        </div>

        <!-- 3. Tab Contents -->

        {{-- ========================================================================= --}}
        {{-- TAB A: RINGKASAN DATA SPASIAL --}}
        {{-- ========================================================================= --}}
        @if ($activeTab === 'overview')
            <div class="space-y-6">
                <!-- 4 KPI Stat Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Total Dataset Raster</span>
                            <span class="material-symbols-outlined text-xl text-primary notranslate" translate="no">dataset</span>
                        </div>
                        <div class="text-3xl font-headline font-bold text-on-surface">{{ $stats['total_datasets'] ?? 0 }}</div>
                        <p class="text-[11px] text-on-surface-variant mt-1">GeoTIFF 1280x1024 (2022–2026)</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Terverifikasi Spasial</span>
                            <span class="material-symbols-outlined text-xl text-emerald-600 notranslate" translate="no">check_circle</span>
                        </div>
                        <div class="text-3xl font-headline font-bold text-emerald-600">{{ $stats['verified_count'] ?? 0 }}</div>
                        <p class="text-[11px] text-on-surface-variant mt-1">WGS 1984 UTM 48N (EPSG:32648)</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Perlu Penyesuaian / CRS</span>
                            <span class="material-symbols-outlined text-xl text-amber-500 notranslate" translate="no">sync_problem</span>
                        </div>
                        <div class="text-3xl font-headline font-bold text-amber-500">{{ $stats['needs_reprojection_count'] ?? 0 }}</div>
                        <p class="text-[11px] text-on-surface-variant mt-1">Raster 2025 (Web Mercator EPSG:3857)</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Dipublikasikan ke WebGIS</span>
                            <span class="material-symbols-outlined text-xl text-sky-600 notranslate" translate="no">public</span>
                        </div>
                        <div class="text-3xl font-headline font-bold text-sky-600">{{ $stats['published_count'] ?? 0 }}</div>
                        <p class="text-[11px] text-on-surface-variant mt-1">Aktif pada portal /peta</p>
                    </div>
                </div>

                <!-- 2027 Scientific Restriction Notice Card -->
                <div class="p-5 rounded-2xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 text-on-surface shadow-sm">
                    <div class="flex items-start gap-3.5">
                        <span class="material-symbols-outlined text-2xl text-amber-600 dark:text-amber-400 notranslate shrink-0 mt-0.5" translate="no">info</span>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-amber-900 dark:text-amber-200">Status Prakiraan Spasial Lingkungan 2027: BELUM TERSEDIA</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-200 dark:bg-amber-900 text-amber-900 dark:text-amber-100">
                                    NON-SPATIAL CPUE ONLY
                                </span>
                            </div>
                            <p class="text-xs text-amber-800 dark:text-amber-300 leading-relaxed">
                                MARISEL saat ini menghasilkan prakiraan tangkapan perikanan kuartalan 2027 melalui <strong>Smart Catch Forecast (Model Robust Damped Trend)</strong> sebagai estimasi CPUE tangkapan regional non-spasial DKP Kab. Serang. Sistem <strong>tidak memiliki</strong> model prognostik sirkulasi laut numerik untuk menurunkan raster suhu (SPL), klorofil-a, atau TSS gridded tahun 2027 di atas perairan Pulau Sangiang. Peta interaktif tetap menggunakan data observasi terverifikasi 2022–2026.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Environmental Parameter Coverage Matrix (2022-2026) -->
                <div class="p-6 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-on-surface">Matriks Cakupan Parameter Oseanografi &amp; Ketersediaan Raster</h3>
                            <p class="text-xs text-on-surface-variant mt-0.5">Status inventarisasi 15 berkas GeoTIFF perairan Pulau Sangiang periode 2022–2026</p>
                        </div>
                        <a href="{{ route('admin.spasial', ['tab' => 'datasets']) }}" class="text-xs text-primary hover:text-secondary font-semibold flex items-center gap-1">
                            <span>Kelola Dataset</span>
                            <span class="material-symbols-outlined text-sm notranslate" translate="no">arrow_forward</span>
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-surface-container text-on-surface-variant font-bold border-b border-outline-variant/20">
                                <tr>
                                    <th class="py-3 px-4">Parameter Oseanografi</th>
                                    <th class="py-3 px-4 text-center">Tahun 2022</th>
                                    <th class="py-3 px-4 text-center">Tahun 2023</th>
                                    <th class="py-3 px-4 text-center">Tahun 2024</th>
                                    <th class="py-3 px-4 text-center">Tahun 2025</th>
                                    <th class="py-3 px-4 text-center">Tahun 2026</th>
                                    <th class="py-3 px-4 text-center bg-surface-container-high/60">Prakiraan 2027</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10">
                                @php
                                    $paramRows = [
                                        ['key' => 'spl', 'label' => 'Suhu Permukaan Laut (SPL)', 'icon' => 'thermostat', 'color' => 'text-rose-500'],
                                        ['key' => 'chlorophyll_a', 'label' => 'Konsentrasi Klorofil-a', 'icon' => 'eco', 'color' => 'text-emerald-500'],
                                        ['key' => 'tss', 'label' => 'Total Suspended Solids (TSS)', 'icon' => 'water', 'color' => 'text-amber-500'],
                                    ];
                                @endphp
                                @foreach ($paramRows as $p)
                                    <tr class="hover:bg-surface-container/30 transition-colors">
                                        <td class="py-3.5 px-4 font-semibold text-on-surface flex items-center gap-2">
                                            <span class="material-symbols-outlined text-base {{ $p['color'] }} notranslate" translate="no">{{ $p['icon'] }}</span>
                                            <span>{{ $p['label'] }}</span>
                                        </td>
                                        @foreach ([2022, 2023, 2024, 2025, 2026] as $yr)
                                            @php
                                                $cell = $coverageMatrix[$p['key']][$yr] ?? null;
                                            @endphp
                                            <td class="py-3.5 px-4 text-center">
                                                @if ($cell)
                                                    <div class="inline-flex flex-col items-center gap-1">
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $cell['status'] === 'verified' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' }}">
                                                            EPSG:{{ $cell['epsg'] }}
                                                        </span>
                                                        <span class="text-[10px] text-on-surface-variant font-medium">
                                                            {{ $cell['mean'] ? number_format($cell['mean'], 2) . ' ' . $cell['unit'] : 'GeoTIFF' }}
                                                        </span>
                                                    </div>
                                                @else
                                                    <span class="text-outline text-[11px]">-</span>
                                                @endif
                                            </td>
                                        @endforeach
                                        <td class="py-3.5 px-4 text-center bg-surface-container-high/30">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-400">
                                                TIDAK TERSEDIA
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Study Area Quick Overview & GIS Integration Link -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-6 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm space-y-3">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary notranslate" translate="no">location_on</span>
                            <h3 class="text-sm font-bold text-on-surface">Wilayah Studi Inti: Pulau Sangiang</h3>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Cagar Alam dan Taman Wisata Alam Laut Pulau Sangiang (Kecamatan Anyar, Kabupaten Serang) dengan koridor oseanografi Selat Sunda.
                        </p>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="p-2.5 rounded-xl bg-surface-container">
                                <span class="text-[10px] text-on-surface-variant block uppercase font-bold">Bujur Barat - Timur</span>
                                <span class="font-mono font-bold text-on-surface">105.81064°E — 105.89311°E</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-surface-container">
                                <span class="text-[10px] text-on-surface-variant block uppercase font-bold">Lintang Selatan - Utara</span>
                                <span class="font-mono font-bold text-on-surface">-5.98950°S — -5.92279°N</span>
                            </div>
                        </div>
                        <div class="pt-2">
                            <a href="{{ route('admin.spasial', ['tab' => 'regions']) }}" class="text-xs text-primary hover:text-secondary font-semibold flex items-center gap-1">
                                <span>Kelola Batas Poligon Wilayah</span>
                                <span class="material-symbols-outlined text-sm notranslate" translate="no">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <div class="p-6 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm space-y-3">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary notranslate" translate="no">travel_explore</span>
                            <h3 class="text-sm font-bold text-on-surface">Integrasi ke Portal Peta Pengguna</h3>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Dataset raster yang berstatus <strong>Published</strong> langsung disinkronkan ke modul <strong>Peta Integratif Kerentanan (/peta)</strong> untuk visualisasi overlay interaktif Leaflet.js.
                        </p>
                        <div class="flex items-center gap-3 pt-2">
                            <a href="{{ route('user.peta') }}" target="_blank" class="px-4 py-2 bg-secondary text-on-secondary rounded-xl text-xs font-semibold hover:bg-primary transition-all flex items-center gap-1.5 shadow-sm">
                                <span class="material-symbols-outlined text-sm notranslate" translate="no">open_in_new</span>
                                <span>Buka Portal Peta Interaktif</span>
                            </a>
                            <a href="{{ route('admin.spasial', ['tab' => 'publication']) }}" class="text-xs text-on-surface-variant hover:text-on-surface font-semibold">
                                Atur Kontrol Publikasi &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ========================================================================= --}}
        {{-- TAB B: DATASET LINGKUNGAN (SPL, KLOROFIL-A, TSS) --}}
        {{-- ========================================================================= --}}
        @if ($activeTab === 'datasets')
            <div class="space-y-6">
                <!-- Filter Bar -->
                <div class="p-4 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <form method="GET" action="{{ route('admin.spasial') }}" class="flex flex-wrap items-center gap-3 flex-1">
                        <input type="hidden" name="tab" value="datasets">
                        
                        <div class="relative min-w-[200px]">
                            <span class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-base notranslate" translate="no">search</span>
                            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama berkas, CRS..."
                                   class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-outline-variant/30 bg-surface focus:outline-none focus:ring-2 focus:ring-primary/30">
                        </div>

                        <select name="parameter" class="text-xs py-2 px-3 rounded-xl border border-outline-variant/30 bg-surface">
                            <option value="">Semua Parameter</option>
                            <option value="spl" {{ ($filters['parameter'] ?? '') === 'spl' ? 'selected' : '' }}>SPL (Suhu Permukaan Laut)</option>
                            <option value="chlorophyll_a" {{ ($filters['parameter'] ?? '') === 'chlorophyll_a' ? 'selected' : '' }}>Klorofil-a</option>
                            <option value="tss" {{ ($filters['parameter'] ?? '') === 'tss' ? 'selected' : '' }}>TSS (Total Suspended Solids)</option>
                        </select>

                        <select name="year" class="text-xs py-2 px-3 rounded-xl border border-outline-variant/30 bg-surface">
                            <option value="">Semua Tahun</option>
                            @foreach ([2026, 2025, 2024, 2023, 2022] as $yr)
                                <option value="{{ $yr }}" {{ (string)($filters['year'] ?? '') === (string)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>

                        <select name="validation_status" class="text-xs py-2 px-3 rounded-xl border border-outline-variant/30 bg-surface">
                            <option value="">Semua Status Validasi</option>
                            <option value="verified" {{ ($filters['validation_status'] ?? '') === 'verified' ? 'selected' : '' }}>Terverifikasi (UTM 48N)</option>
                            <option value="needs_reprojection" {{ ($filters['validation_status'] ?? '') === 'needs_reprojection' ? 'selected' : '' }}>Perlu Reproyeksi</option>
                        </select>

                        <button type="submit" class="px-3.5 py-2 bg-surface-container text-on-surface text-xs font-semibold rounded-xl hover:bg-surface-container-high transition-colors">
                            Filter
                        </button>

                        @if (!empty($filters['q']) || !empty($filters['parameter']) || !empty($filters['year']) || !empty($filters['validation_status']))
                            <a href="{{ route('admin.spasial', ['tab' => 'datasets']) }}" class="text-xs text-rose-500 hover:underline">
                                Reset
                            </a>
                        @endif
                    </form>

                    <button type="button" @click="uploadModalOpen = true" class="px-4 py-2 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm flex items-center gap-1.5 shrink-0">
                        <span class="material-symbols-outlined text-sm notranslate" translate="no">upload_file</span>
                        <span>Unggah GeoTIFF</span>
                    </button>
                </div>

                <!-- Datasets Table -->
                <div class="rounded-2xl bg-surface border border-outline-variant/15 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-surface-container text-on-surface-variant font-bold border-b border-outline-variant/20">
                                <tr>
                                    <th class="py-3 px-4">Dataset &amp; Berkas</th>
                                    <th class="py-3 px-4">Parameter</th>
                                    <th class="py-3 px-4 text-center">Tahun</th>
                                    <th class="py-3 px-4">Dimensi &amp; Resolusi</th>
                                    <th class="py-3 px-4">Sistem Proyeksi (CRS)</th>
                                    <th class="py-3 px-4 text-center">Validasi</th>
                                    <th class="py-3 px-4 text-center">Publikasi</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10">
                                @forelse ($datasets as $ds)
                                    <tr class="hover:bg-surface-container/30 transition-colors">
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-on-surface">{{ $ds->dataset_name }}</div>
                                            <div class="text-[11px] font-mono text-on-surface-variant truncate max-w-xs" title="{{ $ds->file_path }}">
                                                {{ $ds->original_filename }}
                                            </div>
                                            <div class="text-[10px] text-outline mt-0.5">
                                                {{ number_format($ds->file_size_bytes / 1024, 1) }} KB &bull; SHA: {{ substr($ds->sha256_checksum, 0, 8) }}...
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 font-medium text-on-surface">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $ds->parameter === 'spl' ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/50 dark:text-rose-200' : ($ds->parameter === 'chlorophyll_a' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200') }}">
                                                {{ strtoupper($ds->parameter) }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-center font-bold text-on-surface">
                                            {{ $ds->observation_year }}
                                        </td>
                                        <td class="py-3.5 px-4 text-on-surface">
                                            <div>{{ $ds->raster_width }} &times; {{ $ds->raster_height }} px ({{ $ds->num_bands }}b)</div>
                                            <div class="text-[10px] text-outline font-mono">
                                                ~{{ number_format($ds->pixel_scale_x, 2) }} m/px
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-medium text-on-surface">{{ $ds->crs_name }}</div>
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-mono font-bold bg-surface-container text-on-surface-variant">
                                                EPSG:{{ $ds->epsg_code }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if ($ds->validation_status === 'verified')
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200 inline-flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-xs notranslate" translate="no">verified</span>
                                                    <span>Terverifikasi</span>
                                                </span>
                                            @elseif ($ds->validation_status === 'needs_reprojection')
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200 inline-flex items-center gap-1" title="Format EPSG:3857 memerlukan reproyeksi ke UTM Zone 48N">
                                                    <span class="material-symbols-outlined text-xs notranslate" translate="no">sync_problem</span>
                                                    <span>Perlu Reproyeksi</span>
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200">
                                                    {{ ucfirst($ds->validation_status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if ($ds->isPublished())
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-200">
                                                    Published
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                                    Draft
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-right">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <button type="button" @click="showDetail({{ json_encode($ds) }})" class="p-1.5 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container" title="Detail Metadata Spasial">
                                                    <span class="material-symbols-outlined text-base notranslate" translate="no">info</span>
                                                </button>

                                                <form method="POST" action="{{ route('admin.spasial.audit', $ds->id) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="p-1.5 rounded-lg text-on-surface-variant hover:text-secondary hover:bg-surface-container" title="Audit Ulang Berkas Ini">
                                                        <span class="material-symbols-outlined text-base notranslate" translate="no">check_circle</span>
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('admin.spasial.toggle-publish', $ds->id) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="p-1.5 rounded-lg {{ $ds->isPublished() ? 'text-amber-600 hover:bg-amber-50' : 'text-sky-600 hover:bg-sky-50' }}" title="{{ $ds->isPublished() ? 'Tarik Publikasi' : 'Publikasikan ke Portal Peta' }}">
                                                        <span class="material-symbols-outlined text-base notranslate" translate="no">{{ $ds->isPublished() ? 'visibility_off' : 'publish' }}</span>
                                                    </button>
                                                </form>

                                                @if ($ds->canBeDeleted())
                                                    <button type="button" @click="openDeleteModal({{ json_encode($ds) }})" class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40" title="Hapus Dataset (Soft-Delete)">
                                                        <span class="material-symbols-outlined text-base notranslate" translate="no">delete</span>
                                                    </button>
                                                @elseif ($ds->isSeeded())
                                                    <span class="p-1.5 rounded-lg text-outline/40 cursor-not-allowed" title="Dataset dasar penelitian (seeded) dilindungi dari penghapusan">
                                                        <span class="material-symbols-outlined text-base notranslate" translate="no">lock</span>
                                                    </span>
                                                @elseif ($ds->isPublished())
                                                    <span class="p-1.5 rounded-lg text-amber-500/70 cursor-not-allowed" title="Tarik publikasi (unpublish) terlebih dahulu sebelum menghapus dataset">
                                                        <span class="material-symbols-outlined text-base notranslate" translate="no">block</span>
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 text-center text-xs text-on-surface-variant">
                                            Tidak ada dataset raster spasial yang sesuai dengan kriteria filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Trash / Deleted Datasets Management -->
                <div class="p-6 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-outline-variant/15">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-rose-500 notranslate" translate="no">delete_sweep</span>
                            <div>
                                <h3 class="text-sm font-bold text-on-surface">Tempat Sampah Dataset Terhapus ({{ count($deletedDatasets ?? []) }})</h3>
                                <p class="text-xs text-on-surface-variant">Daftar dataset raster yang dihapus sementara (soft-delete). Berkas fisik tetap utuh dan dapat dipulihkan sewaktu-waktu.</p>
                            </div>
                        </div>
                    </div>

                    @if (!empty($deletedDatasets) && count($deletedDatasets) > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-surface-container text-on-surface-variant font-bold border-b border-outline-variant/20">
                                    <tr>
                                        <th class="py-2.5 px-3">Dataset &amp; Berkas</th>
                                        <th class="py-2.5 px-3">Parameter &amp; Tahun</th>
                                        <th class="py-2.5 px-3">Alasan Penghapusan</th>
                                        <th class="py-2.5 px-3">Dihapus Oleh</th>
                                        <th class="py-2.5 px-3">Waktu Hapus</th>
                                        <th class="py-2.5 px-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant/10">
                                    @foreach ($deletedDatasets as $del)
                                        <tr class="hover:bg-surface-container/20">
                                            <td class="py-2.5 px-3 font-semibold text-on-surface">
                                                <div>{{ $del->dataset_name }}</div>
                                                <span class="text-[10px] text-outline font-mono">{{ $del->original_filename }}</span>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <span class="uppercase font-medium text-on-surface">{{ $del->parameter }}</span>
                                                <span class="text-outline">&bull;</span>
                                                <span>{{ $del->observation_year }}</span>
                                            </td>
                                            <td class="py-2.5 px-3 text-on-surface-variant text-[11px] max-w-xs">
                                                {{ $del->deletion_reason ?? 'Tidak ada alasan tercatat' }}
                                            </td>
                                            <td class="py-2.5 px-3 text-on-surface-variant">
                                                {{ $del->deletedBy?->name ?? 'Admin' }}
                                            </td>
                                            <td class="py-2.5 px-3 text-outline text-[11px] whitespace-nowrap">
                                                {{ $del->deleted_at ? $del->deleted_at->format('d/m/Y H:i') : '-' }}
                                            </td>
                                            <td class="py-2.5 px-3 text-right">
                                                <form method="POST" action="{{ route('admin.spasial.restore', $del->id) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-sm transition-all flex items-center gap-1 ml-auto">
                                                        <span class="material-symbols-outlined text-xs notranslate" translate="no">restore_from_trash</span>
                                                        <span>Pulihkan</span>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="py-6 text-center text-xs text-on-surface-variant flex flex-col items-center justify-center gap-1">
                            <span class="material-symbols-outlined text-2xl text-outline/40 notranslate" translate="no">auto_delete</span>
                            <span>Tempat sampah kosong. Tidak ada dataset raster yang sedang dihapus sementara.</span>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- ========================================================================= --}}
        {{-- TAB C: WILAYAH STUDI SANGIANG --}}
        {{-- ========================================================================= --}}
        @if ($activeTab === 'regions')
            <div class="space-y-6">
                @if ($defaultStudyArea)
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Left: Info Card & Coordinates -->
                        <div class="lg:col-span-1 space-y-4">
                            <div class="p-6 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm space-y-4">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary notranslate" translate="no">verified_user</span>
                                    <h3 class="text-sm font-bold text-on-surface">Wilayah Studi Inti Terverifikasi</h3>
                                </div>
                                <div>
                                    <div class="text-base font-bold text-on-surface">{{ $defaultStudyArea->area_name }}</div>
                                    <p class="text-xs text-on-surface-variant mt-1 leading-relaxed">
                                        {{ $defaultStudyArea->description }}
                                    </p>
                                </div>

                                <div class="border-t border-outline-variant/20 pt-4 space-y-3">
                                    <span class="text-xs font-bold text-on-surface block uppercase tracking-wider">Bounding Box Koordinat (WGS84)</span>
                                    <div class="grid grid-cols-2 gap-2 text-xs">
                                        <div class="p-3 rounded-xl bg-surface-container">
                                            <span class="text-[10px] text-on-surface-variant block uppercase font-bold">Bujur Barat (West)</span>
                                            <span class="font-mono font-bold text-on-surface">{{ $defaultStudyArea->bbox_west }}°E</span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-surface-container">
                                            <span class="text-[10px] text-on-surface-variant block uppercase font-bold">Bujur Timur (East)</span>
                                            <span class="font-mono font-bold text-on-surface">{{ $defaultStudyArea->bbox_east }}°E</span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-surface-container">
                                            <span class="text-[10px] text-on-surface-variant block uppercase font-bold">Lintang Selatan (South)</span>
                                            <span class="font-mono font-bold text-on-surface">{{ $defaultStudyArea->bbox_south }}°S</span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-surface-container">
                                            <span class="text-[10px] text-on-surface-variant block uppercase font-bold">Lintang Utara (North)</span>
                                            <span class="font-mono font-bold text-on-surface">{{ $defaultStudyArea->bbox_north }}°N</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-3 rounded-xl bg-sky-50 dark:bg-sky-950/30 border border-sky-200 dark:border-sky-800 text-[11px] text-sky-800 dark:text-sky-300">
                                    <strong>Status Vektor:</strong> Wilayah poligon ini digunakan sebagai mask batas analisis spasial dan pemotongan (clipping) layer oseanografi pada Phase 3 WebGIS.
                                </div>
                            </div>
                        </div>

                        <!-- Right: GeoJSON Editor & Form -->
                        <div class="lg:col-span-2">
                            <form method="POST" action="{{ route('admin.spasial.study-area.update', $defaultStudyArea->id) }}" class="p-6 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm space-y-4">
                                @csrf
                                @method('PUT')

                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-sm font-bold text-on-surface">Konfigurasi Batas Poligon Geospasial (GeoJSON)</h3>
                                        <p class="text-xs text-on-surface-variant mt-0.5">Sesuaikan nama wilayah studi, bounding box koordinat, atau poligon GeoJSON</p>
                                    </div>
                                    <button type="submit" class="px-4 py-2 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm">
                                        Simpan Perubahan
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                                    <div>
                                        <label class="block font-semibold text-on-surface mb-1">Nama Wilayah</label>
                                        <input type="text" name="area_name" value="{{ old('area_name', $defaultStudyArea->area_name) }}" required
                                               class="w-full px-3 py-2 rounded-xl border border-outline-variant/30 bg-surface text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30">
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-on-surface mb-1">Deskripsi Singkat</label>
                                        <input type="text" name="description" value="{{ old('description', $defaultStudyArea->description) }}"
                                               class="w-full px-3 py-2 rounded-xl border border-outline-variant/30 bg-surface text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
                                    <div>
                                        <label class="block font-semibold text-on-surface mb-1">Bbox Barat (West)</label>
                                        <input type="number" step="0.00001" name="bbox_west" value="{{ old('bbox_west', $defaultStudyArea->bbox_west) }}" required
                                               class="w-full px-3 py-2 rounded-xl border border-outline-variant/30 bg-surface font-mono">
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-on-surface mb-1">Bbox Timur (East)</label>
                                        <input type="number" step="0.00001" name="bbox_east" value="{{ old('bbox_east', $defaultStudyArea->bbox_east) }}" required
                                               class="w-full px-3 py-2 rounded-xl border border-outline-variant/30 bg-surface font-mono">
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-on-surface mb-1">Bbox Selatan (South)</label>
                                        <input type="number" step="0.00001" name="bbox_south" value="{{ old('bbox_south', $defaultStudyArea->bbox_south) }}" required
                                               class="w-full px-3 py-2 rounded-xl border border-outline-variant/30 bg-surface font-mono">
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-on-surface mb-1">Bbox Utara (North)</label>
                                        <input type="number" step="0.00001" name="bbox_north" value="{{ old('bbox_north', $defaultStudyArea->bbox_north) }}" required
                                               class="w-full px-3 py-2 rounded-xl border border-outline-variant/30 bg-surface font-mono">
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-semibold text-on-surface mb-1 text-xs">Struktur Fitur GeoJSON (FeatureCollection)</label>
                                    <textarea name="geojson_data" rows="12" class="w-full px-3 py-2.5 rounded-xl border border-outline-variant/30 bg-surface font-mono text-[11px] text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/30">{{ old('geojson_data', $defaultStudyArea->geojson_data) }}</textarea>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- ========================================================================= --}}
        {{-- TAB D: VALIDASI & CRS AUDIT MATRIX --}}
        {{-- ========================================================================= --}}
        @if ($activeTab === 'validation')
            <div class="space-y-6">
                <!-- Action & Status Banner -->
                <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-on-surface">Matriks Audit Integritas Spasial &amp; Sistem Proyeksi (CRS)</h3>
                        <p class="text-xs text-on-surface-variant mt-0.5">
                            Pemeriksaan otomatis 4 aspek: Keberadaan berkas, konsistensi dimensi (1280x1024), proyeksi (EPSG:32648 vs 3857), dan cakupan area Pulau Sangiang.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.spasial.audit-all') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm flex items-center gap-1.5 cursor-pointer">
                            <span class="material-symbols-outlined text-sm notranslate" translate="no">refresh</span>
                            <span>Jalankan Ulang Seluruh Audit</span>
                        </button>
                    </form>
                </div>

                <!-- Forensic Comparison Table -->
                <div class="rounded-2xl bg-surface border border-outline-variant/15 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-surface-container text-on-surface-variant font-bold border-b border-outline-variant/20">
                                <tr>
                                    <th class="py-3 px-4">Dataset Raster</th>
                                    <th class="py-3 px-4 text-center">Tahun</th>
                                    <th class="py-3 px-4">CRS &amp; EPSG</th>
                                    <th class="py-3 px-4">Pemeriksaan Dimensi</th>
                                    <th class="py-3 px-4">ModelTiepoint &amp; Scale</th>
                                    <th class="py-3 px-4 text-center">Overlap Sangiang</th>
                                    <th class="py-3 px-4 text-center">Status Audit</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10">
                                @foreach ($datasets as $ds)
                                    <tr class="hover:bg-surface-container/30 transition-colors">
                                        <td class="py-3 px-4 font-semibold text-on-surface">
                                            <div>{{ $ds->dataset_name }}</div>
                                            <span class="text-[10px] text-outline font-mono">{{ $ds->original_filename }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-center font-bold text-on-surface">
                                            {{ $ds->observation_year }}
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-1.5">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold {{ $ds->epsg_code === 32648 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' }}">
                                                    EPSG:{{ $ds->epsg_code }}
                                                </span>
                                            </div>
                                            <span class="text-[10px] text-on-surface-variant">{{ $ds->crs_name }}</span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="text-emerald-600 font-semibold flex items-center gap-1">
                                                <span class="material-symbols-outlined text-xs notranslate" translate="no">check</span>
                                                <span>{{ $ds->raster_width }} &times; {{ $ds->raster_height }} ({{ $ds->data_type }})</span>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 font-mono text-[10px] text-on-surface-variant">
                                            <div>Scale: {{ number_format($ds->pixel_scale_x, 3) }}m</div>
                                            <div>TP: {{ number_format($ds->tiepoint_x, 1) }}, {{ number_format($ds->tiepoint_y, 1) }}</div>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="text-emerald-600 font-bold flex items-center justify-center gap-1">
                                                <span class="material-symbols-outlined text-xs notranslate" translate="no">verified</span>
                                                <span>Sesuai</span>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            @if ($ds->validation_status === 'verified')
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-200">
                                                    VALID
                                                </span>
                                            @elseif ($ds->validation_status === 'needs_reprojection')
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200" title="Web Mercator EPSG:3857">
                                                    PERLU REPROYEKSI
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-800">
                                                    {{ strtoupper($ds->validation_status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-right">
                                            <form method="POST" action="{{ route('admin.spasial.audit', $ds->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 bg-surface-container hover:bg-surface-container-high text-on-surface text-[11px] font-semibold rounded-lg transition-colors">
                                                    Audit Ulang
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Explanation Note on CRS Divergence -->
                <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm space-y-2 text-xs text-on-surface-variant">
                    <h4 class="font-bold text-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-amber-500 notranslate" translate="no">lightbulb</span>
                        <span>Catatan Teknis Proyeksi EPSG:3857 vs EPSG:32648</span>
                    </h4>
                    <p class="leading-relaxed">
                        Hasil audit forensik Phase 1 membuktikan bahwa berkas tahun 2025 (<code>MapSPL25.tif</code>, <code>MapKLOROFIL25.tif</code>, dan <code>MapTSS25.tif</code>) diekspor menggunakan proyeksi <strong>WGS 84 / Pseudo-Mercator (EPSG:3857)</strong> dengan satuan meter sferis, sedangkan berkas 2022, 2023, 2024, dan 2026 diproyeksikan dalam <strong>WGS 1984 UTM Zone 48N (EPSG:32648)</strong>. Pada Leaflet.js WebGIS, peta dasar menggunakan EPSG:3857, sehingga raster 2025 dapat ditampilkan langsung sebagai tile atau image overlay dengan koordinat sudut terverifikasi.
                    </p>
                </div>
            </div>
        @endif

        {{-- ========================================================================= --}}
        {{-- TAB E: KONFIGURASI SIMBOLOGI & LAYER WEBGIS --}}
        {{-- ========================================================================= --}}
        @if ($activeTab === 'layers')
            <div class="space-y-6">
                <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm">
                    <h3 class="text-sm font-bold text-on-surface">Konfigurasi Tampilan Layer WebGIS &amp; Palet Warna Simbologi</h3>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        Atur transparansi (opasitas), palet pewarnaan kartografi, urutan tumpukan (z-index), dan aktivasi layer pada antarmuka Leaflet pengguna.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($layerConfigs as $lc)
                        <form method="POST" action="{{ route('admin.spasial.layer.update', $lc->id) }}" class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm flex flex-col justify-between space-y-4">
                            @csrf
                            @method('PUT')

                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono {{ $lc->dataset?->parameter === 'spl' ? 'bg-rose-100 text-rose-800' : ($lc->dataset?->parameter === 'chlorophyll_a' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ strtoupper($lc->dataset?->parameter ?? 'LAYER') }} &bull; {{ $lc->dataset?->observation_year }}
                                    </span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_active_layer" value="1" {{ $lc->is_active_layer ? 'checked' : '' }} class="sr-only peer">
                                        <div class="w-9 h-5 bg-surface-container peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
                                        <span class="ml-2 text-[10px] font-bold text-on-surface-variant">Aktif</span>
                                    </label>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-on-surface mb-1">Judul Tampilan Layer</label>
                                    <input type="text" name="display_title" value="{{ $lc->display_title }}" required
                                           class="w-full px-3 py-1.5 text-xs rounded-xl border border-outline-variant/30 bg-surface text-on-surface focus:outline-none focus:ring-1 focus:ring-primary">
                                </div>

                                <!-- Color Palette Preview Bar -->
                                <div>
                                    <span class="block text-[11px] font-semibold text-on-surface mb-1">Palet Warna Simbologi</span>
                                    @php
                                        $colors = $lc->color_palette_json ?? ['#313695', '#4575b4', '#74add1', '#abd9e9', '#fdae61', '#f46d43', '#d73027'];
                                    @endphp
                                    <div class="h-5 rounded-lg flex overflow-hidden border border-outline-variant/30 shadow-inner">
                                        @foreach ($colors as $col)
                                            <div class="flex-1 h-full" style="background-color: {{ $col }};" title="{{ $col }}"></div>
                                        @endforeach
                                    </div>
                                    <div class="flex justify-between text-[9px] text-outline mt-1">
                                        <span>Rendah</span>
                                        <span>Optimal</span>
                                        <span>Tinggi</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <label class="block font-semibold text-on-surface mb-1 text-[11px]">Ganti Preset</label>
                                        <select name="preset_palette" class="w-full px-2 py-1.5 text-[11px] rounded-xl border border-outline-variant/30 bg-surface">
                                            <option value="">Pertahankan</option>
                                            <option value="thermal">Thermal (SPL)</option>
                                            <option value="chlorophyll">Chlorophyll (Chl-a)</option>
                                            <option value="turbidity">Turbidity (TSS)</option>
                                            <option value="grayscale">Grayscale</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-on-surface mb-1 text-[11px]">Urutan Z-Index</label>
                                        <input type="number" name="display_order" value="{{ $lc->display_order }}" min="1" max="100"
                                               class="w-full px-2 py-1 text-[11px] rounded-xl border border-outline-variant/30 bg-surface">
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between text-[11px] font-semibold text-on-surface mb-1">
                                        <span>Opasitas Default</span>
                                        <span class="font-mono text-primary font-bold" x-data="{ op: {{ $lc->default_opacity }} }" x-text="Math.round(op * 100) + '%'"></span>
                                    </div>
                                    <input type="range" name="default_opacity" min="0.1" max="1.0" step="0.05" value="{{ $lc->default_opacity }}"
                                           class="w-full accent-primary cursor-pointer">
                                </div>
                            </div>

                            <button type="submit" class="w-full py-2 bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-semibold rounded-xl transition-colors border border-outline-variant/20">
                                Simpan Konfigurasi
                            </button>
                        </form>
                    @empty
                        <div class="col-span-3 py-12 text-center text-xs text-on-surface-variant">
                            Belum ada konfigurasi layer yang terdaftar.
                        </div>
                    @endforelse
                </div>
            </div>
        @endif

        {{-- ========================================================================= --}}
        {{-- TAB F: VERSI & KONTROL PUBLIKASI --}}
        {{-- ========================================================================= --}}
        @if ($activeTab === 'publication')
            <div class="space-y-6">
                <!-- Status Header Card -->
                <div class="p-6 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-on-surface">Tata Kelola &amp; Status Publikasi Layer WebGIS</h3>
                        <p class="text-xs text-on-surface-variant mt-0.5">
                            Kontrol sinkronisasi layer raster ke antarmuka peta interaktif publik MARISEL (/peta).
                        </p>
                    </div>

                    <a href="{{ route('user.peta') }}" target="_blank" class="px-4 py-2.5 bg-sky-600 text-white text-xs font-semibold rounded-xl hover:bg-sky-700 transition-all shadow-sm flex items-center gap-2 shrink-0">
                        <span class="material-symbols-outlined text-sm notranslate" translate="no">visibility</span>
                        <span>Lihat Hasil di Portal Peta &rarr;</span>
                    </a>
                </div>

                <!-- Publication Datasets Table -->
                <div class="rounded-2xl bg-surface border border-outline-variant/15 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-surface-container text-on-surface-variant font-bold border-b border-outline-variant/20">
                                <tr>
                                    <th class="py-3 px-4">Dataset Raster</th>
                                    <th class="py-3 px-4">Parameter</th>
                                    <th class="py-3 px-4 text-center">Tahun</th>
                                    <th class="py-3 px-4 text-center">Status Publikasi</th>
                                    <th class="py-3 px-4">Waktu Rilis</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10">
                                @foreach ($datasets as $ds)
                                    <tr class="hover:bg-surface-container/30 transition-colors">
                                        <td class="py-3.5 px-4 font-semibold text-on-surface">
                                            {{ $ds->dataset_name }}
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="font-medium text-on-surface uppercase">{{ $ds->parameter }}</span>
                                        </td>
                                        <td class="py-3.5 px-4 text-center font-bold text-on-surface">
                                            {{ $ds->observation_year }}
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            @if ($ds->isPublished())
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-100 text-sky-800 dark:bg-sky-900/50 dark:text-sky-200 inline-flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-xs notranslate" translate="no">public</span>
                                                    <span>Tampil di Peta User</span>
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                                    Draf Internal
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-on-surface-variant text-[11px]">
                                            {{ $ds->published_at ? $ds->published_at->format('d M Y, H:i') : 'Belum Pernah' }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right">
                                            <form method="POST" action="{{ route('admin.spasial.toggle-publish', $ds->id) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all {{ $ds->isPublished() ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-primary text-on-primary hover:bg-secondary' }}">
                                                    {{ $ds->isPublished() ? 'Tarik Publikasi' : 'Rilis ke WebGIS' }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Audit Log History -->
                <div class="p-6 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm space-y-4">
                    <h3 class="text-sm font-bold text-on-surface">Log Aktivitas &amp; Jejak Rekam Spasial (Audit Trail)</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-surface-container text-on-surface-variant font-bold border-b border-outline-variant/20">
                                <tr>
                                    <th class="py-2.5 px-3">Waktu</th>
                                    <th class="py-2.5 px-3">Aksi</th>
                                    <th class="py-2.5 px-3">Status</th>
                                    <th class="py-2.5 px-3">Keterangan</th>
                                    <th class="py-2.5 px-3">Aktor</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10">
                                @forelse ($auditLogs as $log)
                                    <tr class="hover:bg-surface-container/20">
                                        <td class="py-2.5 px-3 text-outline text-[11px] whitespace-nowrap">
                                            {{ $log->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="py-2.5 px-3 font-mono font-semibold text-on-surface">
                                            {{ $log->action }}
                                        </td>
                                        <td class="py-2.5 px-3">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $log->status === 'success' ? 'bg-emerald-100 text-emerald-800' : ($log->status === 'failed' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                                {{ strtoupper($log->status) }}
                                            </span>
                                        </td>
                                        <td class="py-2.5 px-3 text-on-surface">
                                            {{ $log->message }}
                                        </td>
                                        <td class="py-2.5 px-3 text-on-surface-variant">
                                            {{ $log->actor?->name ?? 'Sistem' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-on-surface-variant">
                                            Belum ada log aktivitas tercatat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        {{-- ========================================================================= --}}
        {{-- MODAL UNGGAH GEOTIFF BARU --}}
        {{-- ========================================================================= --}}
        <div x-show="uploadModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div @click.away="uploadModalOpen = false" class="bg-surface rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-outline-variant/20 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary notranslate" translate="no">upload_file</span>
                        <h3 class="text-base font-bold text-on-surface">Unggah Berkas GeoTIFF Baru</h3>
                    </div>
                    <button type="button" @click="uploadModalOpen = false" class="text-on-surface-variant hover:text-on-surface">
                        <span class="material-symbols-outlined notranslate" translate="no">close</span>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.spasial.upload') }}" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold text-on-surface mb-1">Pilih Berkas GeoTIFF (.tif / .tiff)</label>
                        <input type="file" name="raster_file" accept=".tif,.tiff" required
                               class="w-full text-xs file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary hover:file:bg-secondary cursor-pointer border border-outline-variant/30 rounded-xl p-2 bg-surface">
                        <span class="text-[10px] text-outline mt-1 block">Maksimal 100MB. Header GeoTIFF (ModelTiepoint &amp; Scale) akan diperiksa secara otomatis.</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-on-surface mb-1">Parameter Oseanografi</label>
                            <select name="parameter" required class="w-full px-3 py-2 rounded-xl border border-outline-variant/30 bg-surface">
                                <option value="spl">Suhu Permukaan Laut (SPL)</option>
                                <option value="chlorophyll_a">Klorofil-a</option>
                                <option value="tss">Total Suspended Solids (TSS)</option>
                                <option value="composite_pressure">Indeks Tekanan Gabungan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-on-surface mb-1">Tahun Observasi</label>
                            <input type="number" name="observation_year" min="2000" max="2035" value="{{ date('Y') }}" required
                                   class="w-full px-3 py-2 rounded-xl border border-outline-variant/30 bg-surface">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-on-surface mb-1">Nama Dataset (Opsional)</label>
                        <input type="text" name="dataset_name" placeholder="Biarkan kosong untuk penamaan otomatis"
                               class="w-full px-3 py-2 rounded-xl border border-outline-variant/30 bg-surface">
                    </div>

                    <div class="p-3 rounded-xl bg-surface-container text-[11px] text-on-surface-variant space-y-1">
                        <div class="font-bold flex items-center gap-1 text-on-surface">
                            <span class="material-symbols-outlined text-xs notranslate" translate="no">info</span>
                            <span>Proses Otomatis Setelah Unggah:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5">
                            <li>Ekstraksi dimensi raster, jumlah band, dan tipe data.</li>
                            <li>Kalkulasi SHA-256 dan verifikasi keaslian berkas.</li>
                            <li>Pemeriksaan CRS (EPSG:32648 vs EPSG:3857).</li>
                            <li>Kalkulasi bounding box koordinat dan overlap wilayah Pulau Sangiang.</li>
                        </ul>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-outline-variant/20">
                        <button type="button" @click="uploadModalOpen = false" class="px-4 py-2 bg-surface-container text-on-surface rounded-xl hover:bg-surface-container-high transition-colors font-semibold">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-primary text-on-primary rounded-xl hover:bg-secondary transition-all font-semibold shadow-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-sm notranslate" translate="no">cloud_upload</span>
                            <span>Unggah &amp; Validasi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ========================================================================= --}}
        {{-- MODAL DETAIL METADATA SPASIAL --}}
        {{-- ========================================================================= --}}
        <div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div @click.away="detailModalOpen = false" class="bg-surface rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-outline-variant/20 space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                    <div>
                        <h3 class="text-base font-bold text-on-surface" x-text="activeDataset ? activeDataset.dataset_name : 'Detail Metadata'"></h3>
                        <span class="text-xs font-mono text-outline" x-text="activeDataset ? activeDataset.original_filename : ''"></span>
                    </div>
                    <button type="button" @click="detailModalOpen = false" class="text-on-surface-variant hover:text-on-surface">
                        <span class="material-symbols-outlined notranslate" translate="no">close</span>
                    </button>
                </div>

                <template x-if="activeDataset">
                    <div class="space-y-4 text-xs">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <div class="p-3 rounded-xl bg-surface-container">
                                <span class="text-[10px] text-on-surface-variant block uppercase font-bold">Parameter</span>
                                <span class="font-bold text-on-surface uppercase" x-text="activeDataset.parameter"></span>
                            </div>
                            <div class="p-3 rounded-xl bg-surface-container">
                                <span class="text-[10px] text-on-surface-variant block uppercase font-bold">Tahun</span>
                                <span class="font-bold text-on-surface" x-text="activeDataset.observation_year"></span>
                            </div>
                            <div class="p-3 rounded-xl bg-surface-container">
                                <span class="text-[10px] text-on-surface-variant block uppercase font-bold">Dimensi</span>
                                <span class="font-bold text-on-surface" x-text="activeDataset.raster_width + ' × ' + activeDataset.raster_height"></span>
                            </div>
                            <div class="p-3 rounded-xl bg-surface-container">
                                <span class="text-[10px] text-on-surface-variant block uppercase font-bold">EPSG Code</span>
                                <span class="font-bold font-mono text-on-surface" x-text="'EPSG:' + activeDataset.epsg_code"></span>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-surface-container space-y-2">
                            <span class="font-bold text-on-surface block uppercase text-[10px]">Koordinat Bounding Box (Derajat Desimal WGS84)</span>
                            <div class="grid grid-cols-2 gap-2 font-mono">
                                <div>Barat (West): <span class="font-bold" x-text="activeDataset.bbox_west + '°E'"></span></div>
                                <div>Timur (East): <span class="font-bold" x-text="activeDataset.bbox_east + '°E'"></span></div>
                                <div>Selatan (South): <span class="font-bold" x-text="activeDataset.bbox_south + '°S'"></span></div>
                                <div>Utara (North): <span class="font-bold" x-text="activeDataset.bbox_north + '°N'"></span></div>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-surface-container space-y-2">
                            <span class="font-bold text-on-surface block uppercase text-[10px]">Informasi Kartografi &amp; Geometris</span>
                            <div class="grid grid-cols-2 gap-2">
                                <div>CRS: <span class="font-medium" x-text="activeDataset.crs_name"></span></div>
                                <div>Resolusi: <span class="font-medium font-mono" x-text="activeDataset.pixel_scale_x + ' m/px'"></span></div>
                                <div>Tiepoint X: <span class="font-medium font-mono" x-text="activeDataset.tiepoint_x"></span></div>
                                <div>Tiepoint Y: <span class="font-medium font-mono" x-text="activeDataset.tiepoint_y"></span></div>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-surface-container space-y-1">
                            <span class="font-bold text-on-surface block uppercase text-[10px]">Integritas Berkas &amp; Jalur Fisik</span>
                            <div class="text-[11px] font-mono break-all text-on-surface-variant" x-text="'Jalur: ' + activeDataset.file_path"></div>
                            <div class="text-[11px] font-mono break-all text-on-surface-variant" x-text="'SHA-256: ' + activeDataset.sha256_checksum"></div>
                        </div>

                        <div class="p-4 rounded-xl border border-outline-variant/30 space-y-1">
                            <span class="font-bold text-on-surface block uppercase text-[10px]">Catatan Validasi Sistem:</span>
                            <p class="text-on-surface-variant text-[11px] leading-relaxed" x-text="activeDataset.validation_notes || 'Dataset terverifikasi lengkap.'"></p>
                        </div>
                    </div>
                </template>

                <div class="flex justify-end pt-2 border-t border-outline-variant/20">
                    <button type="button" @click="detailModalOpen = false" class="px-5 py-2 bg-surface-container text-on-surface rounded-xl hover:bg-surface-container-high font-semibold text-xs transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        {{-- ========================================================================= --}}
        {{-- TAB G: PEMANFAATAN PERIKANAN & ZONA TANGKAP --}}
        {{-- ========================================================================= --}}
        @if ($activeTab === 'fisheries')
            <div class="space-y-6">
                {{-- Fisheries KPI Overview --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm">
                        <span class="text-xs font-bold text-on-surface-variant block mb-1">Zona Penangkapan Aktif</span>
                        <span class="text-2xl font-headline font-extrabold text-on-surface">{{ $fisheriesOverview['total_zones'] ?? 5 }}</span>
                        <span class="text-[11px] text-primary font-semibold block mt-1">Perairan Sekitar Pulau Sangiang</span>
                    </div>
                    <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm">
                        <span class="text-xs font-bold text-on-surface-variant block mb-1">Titik Pemijahan &amp; Asuhan</span>
                        <span class="text-2xl font-headline font-extrabold text-purple-700">{{ $fisheriesOverview['total_spawning'] ?? 3 }}</span>
                        <span class="text-[11px] text-purple-600 font-semibold block mt-1">Nursery &amp; Potential Spawning</span>
                    </div>
                    <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm">
                        <span class="text-xs font-bold text-on-surface-variant block mb-1">Rekam Tahunan Perikanan</span>
                        <span class="text-2xl font-headline font-extrabold text-emerald-700">{{ $fisheriesOverview['total_annual_records'] ?? 5 }}</span>
                        <span class="text-[11px] text-emerald-600 font-semibold block mt-1">Time-Series 2022–2026</span>
                    </div>
                    <div class="p-5 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm">
                        <span class="text-xs font-bold text-on-surface-variant block mb-1">Rekomendasi Terbimbing EAFM</span>
                        <span class="text-2xl font-headline font-extrabold text-secondary">{{ $fisheriesOverview['total_recommendations'] ?? 6 }}</span>
                        <span class="text-[11px] text-secondary font-semibold block mt-1">Berbasis Indikator Spesifik</span>
                    </div>
                </div>

                {{-- Dataset Catalog Card --}}
                <div class="p-6 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-outline-variant/15">
                        <div>
                            <h3 class="text-sm font-bold text-on-surface">Katalog Dataset Pemanfaatan Sumberdaya Ikan</h3>
                            <p class="text-xs text-on-surface-variant mt-0.5">Dataset spreadsheet produksi penangkapan dan upaya armada nelayan Selar Kuning.</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead>
                                <tr class="border-b border-outline-variant/30 text-on-surface-variant uppercase text-[10px] tracking-wider">
                                    <th class="pb-2.5 font-bold">Nama Dataset</th>
                                    <th class="pb-2.5 font-bold">Nama Berkas</th>
                                    <th class="pb-2.5 font-bold text-center">Spesies Target</th>
                                    <th class="pb-2.5 font-bold text-center">Cakupan Tahun</th>
                                    <th class="pb-2.5 font-bold text-center">Status Ukuran Ikan</th>
                                    <th class="pb-2.5 font-bold text-center">Publikasi</th>
                                    <th class="pb-2.5 font-bold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10">
                                @if(isset($fisheriesOverview['datasets']))
                                    @foreach($fisheriesOverview['datasets'] as $fds)
                                        <tr class="hover:bg-surface-container-low transition-colors">
                                            <td class="py-3 font-bold text-on-surface">
                                                {{ $fds->name }}
                                                @if($fds->is_seeded)
                                                    <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] bg-secondary-container/20 text-secondary font-bold">Riset Primer</span>
                                                @endif
                                            </td>
                                            <td class="py-3 text-on-surface-variant font-mono text-[11px]">{{ $fds->file_name }}</td>
                                            <td class="py-3 text-center text-on-surface font-medium">{{ $fds->species }}</td>
                                            <td class="py-3 text-center text-on-surface">{{ $fds->start_year }} – {{ $fds->end_year }}</td>
                                            <td class="py-3 text-center">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                                    INSUFFICIENT_EVIDENCE
                                                </span>
                                            </td>
                                            <td class="py-3 text-center">
                                                @if($fds->is_published)
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">TERBIT</span>
                                                @else
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700">DRAF</span>
                                                @endif
                                            </td>
                                            <td class="py-3 text-right">
                                                <form method="POST" action="{{ route('admin.spasial.fisheries.toggle-publish', $fds) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition-all {{ $fds->is_published ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}">
                                                        {{ $fds->is_published ? 'Batal Terbit' : 'Terbitkan' }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Fishing Zones Management Table --}}
                <div class="p-6 rounded-2xl bg-surface border border-outline-variant/15 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-outline-variant/15">
                        <div>
                            <h3 class="text-sm font-bold text-on-surface">Zonasi Penangkapan Ikan Sekitar Pulau Sangiang</h3>
                            <p class="text-xs text-on-surface-variant mt-0.5">Batas spasial 5 zona penangkapan dan karakteristik kedalaman operasional armada nelayan.</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left">
                            <thead>
                                <tr class="border-b border-outline-variant/30 text-on-surface-variant uppercase text-[10px] tracking-wider">
                                    <th class="pb-2.5 font-bold">Kode</th>
                                    <th class="pb-2.5 font-bold">Nama Zona</th>
                                    <th class="pb-2.5 font-bold">Kedalaman</th>
                                    <th class="pb-2.5 font-bold">Alat Tangkap Utama</th>
                                    <th class="pb-2.5 font-bold text-center">Status Pemijahan/Asuhan</th>
                                    <th class="pb-2.5 font-bold text-center">Status Zonasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10">
                                @foreach(\App\Models\FisheriesZone::all() as $zn)
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="py-2.5 font-mono font-bold text-primary">{{ $zn->zone_code }}</td>
                                        <td class="py-2.5 font-bold text-on-surface">{{ $zn->zone_name }}</td>
                                        <td class="py-2.5 text-on-surface-variant">{{ $zn->depth_range }}</td>
                                        <td class="py-2.5 text-on-surface-variant">{{ $zn->primary_gears }}</td>
                                        <td class="py-2.5 text-center">
                                            @if($zn->spawning_ground_status === 'NURSERY')
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-100 text-sky-800">Daerah Asuhan (Nursery)</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800">Pemijahan Potensial</span>
                                            @endif
                                        </td>
                                        <td class="py-2.5 text-center text-on-surface-variant font-medium">
                                            {{ $zn->management_status }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Scientific Precautionary Notice --}}
                <div class="p-5 rounded-2xl bg-amber-500/5 border border-amber-500/20 text-xs text-amber-900 space-y-2">
                    <div class="font-bold flex items-center gap-1.5">
                        <span class="material-symbols-outlined notranslate text-amber-700 text-base" translate="no">policy</span>
                        Aturan Ketat Penetapan Status Growth Overfishing &amp; Rekomendasi EAFM
                    </div>
                    <p class="leading-relaxed">
                        Penetapan status <strong>growth overfishing</strong> memerlukan data empiris sebaran frekuensi panjang (length-frequency) ikan selar kuning dan titik acuan biologi (Lm/Linf). Karena berkas spreadsheet riset saat ini tidak memuat pengukuran ukuran ikan, sistem MARISEL mencatat status sebagai <code class="bg-amber-100 px-1 py-0.5 rounded font-mono font-bold">INSUFFICIENT_EVIDENCE</code> demi ketaatan pada kaidah ilmiah yang ketat.
                    </p>
                </div>
            </div>
        @endif

        {{-- ========================================================================= --}}
        {{-- MODAL HAPUS DATASET (SOFT-DELETE) --}}
        {{-- ========================================================================= --}}
        <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div @click.away="deleteModalOpen = false" class="bg-surface rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-outline-variant/20 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                    <div class="flex items-center gap-2 text-rose-600">
                        <span class="material-symbols-outlined notranslate" translate="no">warning</span>
                        <h3 class="text-base font-bold text-on-surface">Konfirmasi Penghapusan Dataset</h3>
                    </div>
                    <button type="button" @click="deleteModalOpen = false" class="text-on-surface-variant hover:text-on-surface">
                        <span class="material-symbols-outlined notranslate" translate="no">close</span>
                    </button>
                </div>

                <template x-if="datasetToDelete">
                    <form method="POST" :action="'{{ url('admin/spasial') }}/' + datasetToDelete.id" class="space-y-4 text-xs">
                        @csrf
                        @method('DELETE')

                        <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800 text-rose-900 dark:text-rose-200 space-y-2">
                            <p class="font-bold">Apakah Anda yakin ingin menghapus dataset ini dari katalog aktif?</p>
                            <div class="font-mono text-[11px] space-y-0.5">
                                <div>Dataset: <strong x-text="datasetToDelete.dataset_name"></strong></div>
                                <div>Berkas: <span x-text="datasetToDelete.original_filename"></span></div>
                                <div>Parameter: <span class="uppercase font-bold" x-text="datasetToDelete.parameter"></span> &bull; Tahun: <span x-text="datasetToDelete.observation_year"></span></div>
                            </div>
                            <p class="text-[11px] text-rose-700 dark:text-rose-300">
                                Mekanisme ini menggunakan <strong>Safe Soft-Delete</strong>. Berkas fisik dan jejak audit tidak akan dimusnahkan secara permanen, dan dataset dapat dipulihkan melalui menu Tempat Sampah.
                            </p>
                        </div>

                        <div>
                            <label class="block font-semibold text-on-surface mb-1">
                                Alasan Penghapusan <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="deletion_reason" x-model="deletionReason" required rows="3" placeholder="Tuliskan alasan mengapa dataset ini dihapus dari sistem (misal: kesalahan koordinat, data duplikat, dll)..."
                                      class="w-full px-3 py-2 rounded-xl border border-outline-variant/30 bg-surface text-on-surface focus:outline-none focus:ring-2 focus:ring-rose-500/30 text-xs"></textarea>
                            <span class="text-[10px] text-outline mt-1 block">Alasan ini akan dicatat ke dalam log audit integritas sistem.</span>
                        </div>

                        <div class="flex justify-end gap-2 pt-2 border-t border-outline-variant/20">
                            <button type="button" @click="deleteModalOpen = false" class="px-4 py-2 bg-surface-container text-on-surface rounded-xl hover:bg-surface-container-high transition-colors font-semibold">
                                Batal
                            </button>
                            <button type="submit" :disabled="!deletionReason.trim()"
                                    class="px-5 py-2 bg-rose-600 hover:bg-rose-700 disabled:opacity-50 text-white rounded-xl transition-all font-semibold shadow-sm flex items-center gap-1.5 cursor-pointer">
                                <span class="material-symbols-outlined text-sm notranslate" translate="no">delete</span>
                                <span>Hapus (Soft-Delete)</span>
                            </button>
                        </div>
                    </form>
                </template>
            </div>
        </div>

    </div>
</x-layouts.marisel-admin>

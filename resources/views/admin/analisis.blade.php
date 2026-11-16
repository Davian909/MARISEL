<x-layouts.marisel-admin :title="__('Manajemen Smart Catch Forecast')" breadcrumb="Pengelolaan Analisis">
@php
    $activeTab = $activeTab ?? 'overview';
    $selectedRun = $selectedRun ?? null;
    $hasSelectedRun = ! empty($selectedRun);
    $cardPayload = $selectedRun?->card_payload_json ?? null;
    $chartPayloads = $selectedRun?->chart_payloads_json ?? [];
    $evalMetrics = $selectedRun?->evaluation_metrics_json ?? [];
    $challengerEval = $selectedRun?->challenger_evaluation_json ?? null;
    $edaReport = $selectedRun?->eda_report_json ?? null;

    $analysisNarrative = $selectedRun?->currentNarrative('analysis');
    $interpretNarrative = $selectedRun?->currentNarrative('interpretation');

    $isPublished = $selectedRun?->isPublished() ?? false;
@endphp

    <div class="px-4 sm:px-6 py-6 flex flex-col gap-6">
        <!-- 1. Page Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-secondary-container/20 text-secondary">
                        Pengelolaan Analisis
                    </span>
                    <span class="text-xs text-outline">&bull;</span>
                    <span class="text-xs font-medium text-on-surface-variant">Statistik Regional DKP Kab. Serang</span>
                </div>
                <h1 class="text-2xl font-headline font-bold text-on-surface">Manajemen Smart Catch Forecast</h1>
                <p class="text-xs text-on-surface-variant mt-0.5">
                    Pusat kendali dataset perikanan, integrasi pemodelan AI, peninjauan hasil prediksi kuartalan, pengelolaan narasi, dan tata kelola publikasi resmi MARISEL.
                </p>
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex items-center gap-2.5">
                <form method="POST" action="{{ route('admin.analisis.import') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-2.5 bg-surface-container text-on-surface text-xs font-semibold rounded-xl hover:bg-surface-container-high transition-all shadow-sm flex items-center gap-1.5 cursor-pointer border border-outline-variant/20" title="Impor otomatis artefak JSON Task 5.3.2 yang telah teraudit">
                        <span class="material-symbols-outlined text-sm notranslate text-secondary" translate="no">download</span>
                        <span>Import Hasil AI Task 5.3.2</span>
                    </button>
                </form>

                <a href="{{ route('admin.analisis', ['tab' => 'modeling']) }}" class="px-4 py-2.5 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm flex items-center gap-2 cursor-pointer">
                    <span class="material-symbols-outlined text-sm notranslate" translate="no">play_arrow</span>
                    <span>+ Tambah Prediksi Baru</span>
                </a>
            </div>
        </div>

        <!-- Flash Status & Error Messages -->
        @if (session('status'))
            <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-xs text-emerald-800 dark:text-emerald-300 flex items-center gap-3">
                <span class="material-symbols-outlined text-emerald-600 dark:text-emerald-400 notranslate" translate="no">check_circle</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-xs text-rose-800 dark:text-rose-300 flex flex-col gap-1">
                <div class="flex items-center gap-2 font-bold">
                    <span class="material-symbols-outlined text-rose-600 dark:text-rose-400 notranslate" translate="no">error</span>
                    <span>Terjadi kesalahan:</span>
                </div>
                <ul class="list-disc list-inside pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- 2. Internal Navigation Tabs (7 Sections) -->
        <div class="border-b border-outline-variant/20 flex items-center gap-2 overflow-x-auto pb-1 select-none text-xs">
            <a href="{{ route('admin.analisis', ['tab' => 'overview']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'overview' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">dashboard</span>
                <span>A. Ringkasan</span>
            </a>

            <a href="{{ route('admin.analisis', ['tab' => 'datasets']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'datasets' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">database</span>
                <span>B. Manajemen Dataset</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $activeTab === 'datasets' ? 'bg-on-primary/20 text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">{{ $stats['total_datasets'] }}</span>
            </a>

            <a href="{{ route('admin.analisis', ['tab' => 'modeling']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'modeling' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">psychology</span>
                <span>C. Pemodelan AI</span>
            </a>

            <a href="{{ route('admin.analisis', ['tab' => 'review', 'run_id' => $selectedRun?->id]) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'review' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">fact_check</span>
                <span>D. Review Prediksi</span>
                @if ($stats['pending_reviews'] > 0)
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-amber-500 text-white font-bold">{{ $stats['pending_reviews'] }}</span>
                @endif
            </a>

            <a href="{{ route('admin.analisis', ['tab' => 'narratives', 'run_id' => $selectedRun?->id]) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'narratives' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">edit_note</span>
                <span>E. Analisis &amp; Narasi</span>
            </a>

            <a href="{{ route('admin.analisis', ['tab' => 'publication', 'run_id' => $selectedRun?->id]) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'publication' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">publish</span>
                <span>F. Publikasi</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $activeTab === 'publication' ? 'bg-on-primary/20 text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">{{ $stats['published_versions'] }}</span>
            </a>

            <a href="{{ route('admin.analisis', ['tab' => 'history']) }}"
               class="px-4 py-2.5 rounded-xl font-semibold transition-all flex items-center gap-2 whitespace-nowrap {{ $activeTab === 'history' ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-base notranslate" translate="no">history</span>
                <span>G. Riwayat Versi</span>
            </a>
        </div>

        <!-- ============================================================== -->
        <!-- TAB A: RINGKASAN SMART CATCH                                   -->
        <!-- ============================================================== -->
        @if ($activeTab === 'overview')
            <div class="flex flex-col gap-6">
                <!-- 4 KPI Summary Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- KPI 1 -->
                    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Dataset Tersedia</span>
                            <div class="w-9 h-9 rounded-xl bg-secondary-container/20 flex items-center justify-center text-secondary">
                                <span class="material-symbols-outlined text-lg notranslate" translate="no">database</span>
                            </div>
                        </div>
                        <div>
                            <span class="text-3xl font-headline font-bold text-on-surface">{{ $stats['total_datasets'] }}</span>
                            <span class="text-xs text-on-surface-variant block mt-1">Dataset pendaratan terverifikasi</span>
                        </div>
                    </div>

                    <!-- KPI 2 -->
                    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Total Pemodelan</span>
                            <div class="w-9 h-9 rounded-xl bg-primary-container/20 flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-lg notranslate" translate="no">auto_graph</span>
                            </div>
                        </div>
                        <div>
                            <span class="text-3xl font-headline font-bold text-on-surface">{{ $stats['total_runs'] }}</span>
                            <span class="text-xs text-on-surface-variant block mt-1">Eksekusi / versi AI terdaftar</span>
                        </div>
                    </div>

                    <!-- KPI 3 -->
                    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-amber-700 dark:text-amber-400 uppercase tracking-wider">Menunggu Review</span>
                            <div class="w-9 h-9 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-600">
                                <span class="material-symbols-outlined text-lg notranslate" translate="no">pending_actions</span>
                            </div>
                        </div>
                        <div>
                            <span class="text-3xl font-headline font-bold text-amber-600 dark:text-amber-400">{{ $stats['pending_reviews'] }}</span>
                            <span class="text-xs text-on-surface-variant block mt-1">Perlu ditinjau sebelum rilis</span>
                        </div>
                    </div>

                    <!-- KPI 4 -->
                    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">Versi Dipublikasikan</span>
                            <div class="w-9 h-9 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-600">
                                <span class="material-symbols-outlined text-lg notranslate" translate="no">verified</span>
                            </div>
                        </div>
                        <div>
                            <span class="text-3xl font-headline font-bold text-emerald-600 dark:text-emerald-400">{{ $stats['published_versions'] }}</span>
                            <span class="text-xs text-on-surface-variant block mt-1">Aktif pada dasbor pengguna</span>
                        </div>
                    </div>
                </div>

                <!-- Latest Forecast Run & Active Publication Banner -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Card A: Versi Prakiraan Terbaru -->
                    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-bold text-on-surface flex items-center gap-2">
                                    <span class="material-symbols-outlined text-secondary notranslate" translate="no">insights</span>
                                    Versi Prakiraan Terbaru
                                </h3>
                                @if ($stats['latest_run'])
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-surface-container text-on-surface">
                                        {{ $stats['latest_run']->run_code }}
                                    </span>
                                @endif
                            </div>

                            @if ($stats['latest_run'])
                                <div class="space-y-3 text-xs">
                                    <div class="flex justify-between py-2 border-b border-outline-variant/10">
                                        <span class="text-on-surface-variant">Tahun Sasaran:</span>
                                        <span class="font-bold text-on-surface">{{ $stats['latest_run']->forecast_year }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-outline-variant/10">
                                        <span class="text-on-surface-variant">Asal Prakiraan:</span>
                                        <span class="font-semibold text-on-surface">{{ $stats['latest_run']->forecast_origin }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-outline-variant/10">
                                        <span class="text-on-surface-variant">Model Rekomendasi:</span>
                                        <span class="font-bold text-purple-600 dark:text-purple-400">{{ $stats['latest_run']->featured_model }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-outline-variant/10">
                                        <span class="text-on-surface-variant">Status Eksekusi / Draf:</span>
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-surface-container text-on-surface">
                                            {{ ucfirst($stats['latest_run']->status) }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-outline-variant/10">
                                        <span class="text-on-surface-variant">Status Review:</span>
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold {{ $stats['latest_run']->review_status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ ucfirst(str_replace('_', ' ', $stats['latest_run']->review_status)) }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="p-6 text-center text-xs text-on-surface-variant bg-surface-container-low rounded-xl">
                                    <span class="material-symbols-outlined text-2xl mb-1 text-outline notranslate" translate="no">history</span>
                                    <p>Belum ada eksekusi pemodelan yang terdaftar di basis data.</p>
                                    <p class="mt-2 text-secondary font-semibold">Gunakan tombol "Import Hasil AI Task 5.3.2" di atas untuk mendaftarkan keluaran yang telah terverifikasi.</p>
                                </div>
                            @endif
                        </div>

                        @if ($stats['latest_run'])
                            <div class="pt-4 mt-4 border-t border-outline-variant/15 flex items-center justify-between text-xs">
                                <span class="text-outline">Dibuat: {{ $stats['latest_run']->created_at?->diffForHumans() }}</span>
                                <a href="{{ route('admin.analisis', ['tab' => 'review', 'run_id' => $stats['latest_run']->id]) }}" class="text-secondary font-semibold hover:underline flex items-center gap-1">
                                    Buka Review <span class="material-symbols-outlined text-xs notranslate" translate="no">arrow_forward</span>
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Card B: Status Publikasi Dasbor User -->
                    <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-bold text-on-surface flex items-center gap-2">
                                    <span class="material-symbols-outlined text-emerald-600 notranslate" translate="no">verified</span>
                                    Status Publikasi Dasbor User
                                </h3>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $stats['active_publication'] ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-surface-container text-on-surface-variant' }}">
                                    {{ $stats['active_publication'] ? 'Publikasi Resmi Aktif' : 'Draf Eksploratori (Fallback)' }}
                                </span>
                            </div>

                            @if ($stats['active_publication'])
                                @php $pub = $stats['active_publication']; @endphp
                                <div class="space-y-3 text-xs">
                                    <div class="flex justify-between py-2 border-b border-outline-variant/10">
                                        <span class="text-on-surface-variant">Tahun Publikasi:</span>
                                        <span class="font-bold text-on-surface">{{ $pub->forecast_year }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-outline-variant/10">
                                        <span class="text-on-surface-variant">Versi Run Terkait:</span>
                                        <span class="font-mono font-bold text-secondary">{{ $pub->forecastRun?->run_code }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-outline-variant/10">
                                        <span class="text-on-surface-variant">Model Unggulan:</span>
                                        <span class="font-semibold text-on-surface">{{ $pub->featured_model }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-outline-variant/10">
                                        <span class="text-on-surface-variant">Dipublikasikan Oleh:</span>
                                        <span class="font-semibold text-on-surface">{{ $pub->publisher?->name ?? 'Admin Master' }}</span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-outline-variant/10">
                                        <span class="text-on-surface-variant">Waktu Rilis:</span>
                                        <span class="font-semibold text-on-surface">{{ $pub->published_at?->format('d M Y, H:i') }} WIB</span>
                                    </div>
                                </div>
                            @else
                                <div class="p-6 text-center text-xs text-on-surface-variant bg-surface-container-low rounded-xl">
                                    <span class="material-symbols-outlined text-2xl mb-1 text-secondary notranslate" translate="no">visibility</span>
                                    <p class="font-semibold text-on-surface">Dasbor user saat ini menampilkan pratinjau Task 5.3.2</p>
                                    <p class="mt-1 leading-relaxed">
                                        Halaman user (`/smart-catch`) tetap aktif menyajikan 4 kartu dan 4 grafik secara fallback. Begitu Anda mempublikasikan versi melalui tab Publikasi, dasbor user akan otomatis beralih ke data resmi yang Anda tetapkan.
                                    </p>
                                </div>
                            @endif
                        </div>

                        <div class="pt-4 mt-4 border-t border-outline-variant/15 flex items-center justify-between text-xs">
                            <a href="{{ route('user.smart-catch') }}" target="_blank" class="text-secondary font-semibold hover:underline flex items-center gap-1">
                                Pratinjau Dasbor User <span class="material-symbols-outlined text-xs notranslate" translate="no">open_in_new</span>
                            </a>
                            <a href="{{ route('admin.analisis', ['tab' => 'publication']) }}" class="text-primary font-semibold hover:underline">
                                Kelola Publikasi &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Modul Overview (Preserved from original Pengelolaan Analisis screen) -->
                <div>
                    <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider mb-3">Ikhtisar Modul Pipeline Analisis</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Modul 1: Hotspell -->
                        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-bold text-secondary uppercase tracking-wider">Modul 1</span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                </div>
                                <h4 class="text-base font-bold text-on-surface mb-2">Deteksi Hotspell &amp; Anomali</h4>
                                <p class="text-xs text-on-surface-variant mb-4">Algoritma perhitungan deviasi suhu 20 tahunan, intensitas anomali termal, dan durasi paparan panas di Selat Sunda.</p>
                            </div>
                            <div class="pt-4 border-t border-outline-variant/10 flex items-center justify-between text-xs">
                                <span class="text-outline">Status: Aktif</span>
                                <a href="{{ route('user.hotspell') }}" class="text-secondary font-semibold hover:underline">Lihat Modul</a>
                            </div>
                        </div>

                        <!-- Modul 2: Smart Catch Forecast -->
                        <div class="bg-surface-container-lowest p-6 rounded-2xl border-2 border-secondary/30 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-bold text-secondary uppercase tracking-wider">Modul 2 (Pusat Kendali)</span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-secondary animate-pulse"></span>
                                </div>
                                <h4 class="text-base font-bold text-on-surface mb-2">Smart Catch AI Forecast</h4>
                                <p class="text-xs text-on-surface-variant mb-4">Model Robust Damped Trend (&phi;=0.90) &amp; Huber AR(1) untuk estimasi CPUE nominal kuartalan Selar Kuning di Serang.</p>
                            </div>
                            <div class="pt-4 border-t border-outline-variant/10 flex items-center justify-between text-xs">
                                <span class="text-secondary font-bold">Terintegrasi Task 5.5</span>
                                <a href="{{ route('admin.analisis', ['tab' => 'review']) }}" class="text-secondary font-semibold hover:underline">Kelola Prediksi</a>
                            </div>
                        </div>

                        <!-- Modul 3: Integrasi Spasial -->
                        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-bold text-secondary uppercase tracking-wider">Modul 3</span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                </div>
                                <h4 class="text-base font-bold text-on-surface mb-2">Integrasi Kerentanan Spasial</h4>
                                <p class="text-xs text-on-surface-variant mb-4">Penggabungan layer spasial oseanografi dan logbook penangkapan untuk pemetaan risiko ekosistem Pulau Sangiang.</p>
                            </div>
                            <div class="pt-4 border-t border-outline-variant/10 flex items-center justify-between text-xs">
                                <span class="text-outline">Status: Aktif</span>
                                <a href="{{ route('user.peta') }}" class="text-secondary font-semibold hover:underline">Lihat WebGIS</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- TAB B: MANAJEMEN DATASET                                       -->
        <!-- ============================================================== -->
        @if ($activeTab === 'datasets')
            <div class="flex flex-col gap-6">
                <!-- Dataset Upload Form -->
                <div class="bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/20 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-bold text-on-surface">Unggah Dataset Pendaratan Ikan Baru</h3>
                            <p class="text-xs text-on-surface-variant">Tambahkan data deret waktu pendaratan ikan Selar Kuning (.xlsx, .csv). File asli otoritatif tidak akan pernah tertimpa.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md bg-secondary-container/20 text-secondary text-xs font-semibold">
                            Excel (.xlsx) / CSV
                        </span>
                    </div>

                    <form method="POST" action="{{ route('admin.analisis.dataset.upload') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                            <div class="flex flex-col gap-1">
                                <label for="dataset_name" class="font-semibold text-on-surface">Nama Dataset *</label>
                                <input type="text" id="dataset_name" name="dataset_name" required value="{{ old('dataset_name') }}" placeholder="cth: Data Pendaratan DKP Serang 2022-2026" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary">
                            </div>

                            <div class="flex flex-col gap-1">
                                <label for="source_name" class="font-semibold text-on-surface">Sumber Data</label>
                                <input type="text" id="source_name" name="source_name" value="{{ old('source_name', 'DKP Kabupaten Serang / Banten') }}" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary">
                            </div>

                            <div class="flex flex-col gap-1">
                                <label for="dataset_file" class="font-semibold text-on-surface">Pilih Berkas Excel / CSV *</label>
                                <input type="file" id="dataset_file" name="dataset_file" required accept=".xlsx,.csv" class="px-3.5 py-2 rounded-xl bg-surface border border-outline-variant/30 text-on-surface file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary cursor-pointer">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                            <div class="flex flex-col gap-1">
                                <label for="period_start" class="font-semibold text-on-surface">Periode Awal</label>
                                <input type="text" id="period_start" name="period_start" value="{{ old('period_start', '2022-Q1') }}" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary">
                            </div>

                            <div class="flex flex-col gap-1">
                                <label for="period_end" class="font-semibold text-on-surface">Periode Akhir</label>
                                <input type="text" id="period_end" name="period_end" value="{{ old('period_end', '2026-Q3') }}" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary">
                            </div>

                            <div class="flex flex-col gap-1">
                                <label for="description" class="font-semibold text-on-surface">Deskripsi / Catatan Audit</label>
                                <input type="text" id="description" name="description" value="{{ old('description') }}" placeholder="Catatan tambahan mengenai dataset..." class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary">
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="px-5 py-2.5 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm flex items-center gap-2 cursor-pointer">
                                <span class="material-symbols-outlined text-sm notranslate" translate="no">upload</span>
                                <span>Unggah &amp; Validasi Dataset</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Table of Registered Datasets -->
                <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/20 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-outline-variant/15 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-on-surface">Daftar Dataset Terdaftar</h3>
                            <p class="text-xs text-on-surface-variant">Dataset yang telah diunggah dan terhitung SHA-256 untuk pemodelan CPUE.</p>
                        </div>
                        <span class="text-xs text-on-surface-variant font-medium">Total: {{ $datasets->count() }} dataset aktif</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-surface-container-low border-b border-outline-variant/20 text-on-surface-variant font-semibold">
                                    <th class="py-3 px-4">Nama Dataset</th>
                                    <th class="py-3 px-4">Sumber</th>
                                    <th class="py-3 px-4">Periode</th>
                                    <th class="py-3 px-4">Ukuran &amp; Tipe</th>
                                    <th class="py-3 px-4">Checksum SHA-256</th>
                                    <th class="py-3 px-4">Kesiapan Audit</th>
                                    <th class="py-3 px-4">Diunggah</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                                @forelse ($datasets as $ds)
                                    <tr class="hover:bg-surface-container/30 transition-colors">
                                        <td class="py-3 px-4 font-bold">
                                            {{ $ds->dataset_name }}
                                            <span class="block text-[10px] text-on-surface-variant font-mono font-normal">{{ $ds->original_filename }}</span>
                                            @if ($ds->parent_dataset_id)
                                                <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[9px] bg-primary/10 text-primary font-normal">Turunan #{{ $ds->parent_dataset_id }}</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-on-surface-variant">{{ $ds->source_name }}</td>
                                        <td class="py-3 px-4 font-medium">{{ $ds->period_start }} s/d {{ $ds->period_end }}</td>
                                        <td class="py-3 px-4 font-mono">
                                            {{ $ds->formattedFileSize() }}
                                            <span class="block text-[10px] uppercase text-outline">{{ $ds->file_type ?? 'xlsx' }}</span>
                                        </td>
                                        <td class="py-3 px-4 font-mono text-[11px] text-on-surface-variant" title="{{ $ds->sha256 }}">
                                            {{ substr($ds->sha256, 0, 10) }}...{{ substr($ds->sha256, -6) }}
                                        </td>
                                        <td class="py-3 px-4">
                                            @php
                                                $badgeColors = [
                                                    'READY' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300',
                                                    'READY_WITH_WARNINGS' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300',
                                                    'NEEDS_REMEDIATION' => 'bg-orange-100 text-orange-800 dark:bg-orange-950/40 dark:text-orange-300',
                                                    'BLOCKED' => 'bg-rose-100 text-rose-800 dark:bg-rose-950/40 dark:text-rose-300',
                                                ];
                                                $st = $ds->readiness_status ?? 'READY';
                                            @endphp
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $badgeColors[$st] ?? $badgeColors['READY'] }}">
                                                {{ $st }}
                                            </span>
                                            @if ($ds->issues && $ds->issues->count() > 0)
                                                <span class="block text-[10px] text-on-surface-variant mt-0.5">{{ $ds->issues->count() }} temuan audit</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-on-surface-variant">
                                            {{ $ds->created_at?->format('d M Y') }}
                                            <span class="block text-[10px]">{{ $ds->uploader?->name ?? 'Admin' }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-right space-x-1">
                                            <form method="POST" action="{{ route('admin.analisis.dataset.audit', $ds) }}" class="inline">
                                                @csrf
                                                <button type="submit" title="Jalankan Audit Forensik Kualitas Data" class="px-2.5 py-1 rounded-lg bg-secondary/10 text-secondary hover:bg-secondary/20 transition-colors text-[11px] font-semibold cursor-pointer">
                                                    Audit
                                                </button>
                                            </form>
                                            @if ($ds->readiness_status === 'NEEDS_REMEDIATION' || ($ds->issues && $ds->issues->where('resolution_status', 'unresolved')->count() > 0))
                                                <form method="POST" action="{{ route('admin.analisis.dataset.derive', $ds) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" title="Buat Versi Turunan Hasil Remediasi" class="px-2.5 py-1 rounded-lg bg-primary/10 text-primary hover:bg-primary/20 transition-colors text-[11px] font-semibold cursor-pointer">
                                                        Remediasi
                                                    </button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('admin.analisis.dataset.archive', $ds) }}" onsubmit="return confirm('Apakah Anda yakin ingin mengarsipkan dataset ini?');" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-surface-container text-on-surface-variant hover:text-error hover:bg-surface-container-high transition-colors text-[11px] font-semibold cursor-pointer">
                                                    Arsipkan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 px-4 text-center text-xs text-on-surface-variant">
                                            <span class="material-symbols-outlined text-3xl mb-1 text-outline notranslate" translate="no">database</span>
                                            <p>Belum ada dataset pendaratan tambahan yang diunggah.</p>
                                            <p class="text-[11px] text-outline mt-1">Buku kerja mentah otoritatif (semua tahun (2).xlsx) tersimpan aman di direktori inti AI Engine.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- TAB C: PEMODELAN AI                                            -->
        <!-- ============================================================== -->
        @if ($activeTab === 'modeling')
            <div class="flex flex-col gap-6">
                <!-- Direct Import Card for Verified Task 5.3.2 Payloads -->
                <div class="bg-gradient-to-r from-secondary-container/30 to-primary-container/20 p-6 rounded-3xl border border-secondary/20 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="material-symbols-outlined text-secondary notranslate" translate="no">verified</span>
                            <span class="text-xs font-bold text-secondary uppercase tracking-wider">Keluaran AI Terverifikasi Tersedia</span>
                        </div>
                        <h3 class="text-base font-bold text-on-surface">Impor Artefak Pemodelan AI Task 5.3.2</h3>
                        <p class="text-xs text-on-surface-variant max-w-2xl mt-1 leading-relaxed">
                            Enam berkas payload resmi (Kartu Proyeksi, Perbandingan 4 Model, Tren Historis, Sensitivitas Skenario, Evaluasi Kohor Adil N=11, dan Narasi) telah siap diimpor ke basis data tanpa eksekusi ulang script.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.analisis.import') }}">
                        @csrf
                        <button type="submit" class="px-5 py-3 bg-secondary text-on-secondary text-xs font-semibold rounded-xl hover:bg-secondary/90 transition-all shadow-md flex items-center gap-2 cursor-pointer whitespace-nowrap">
                            <span class="material-symbols-outlined text-sm notranslate" translate="no">download</span>
                            <span>Import Hasil AI yang Tersedia</span>
                        </button>
                    </form>
                </div>

                <!-- Form: Tambah Hasil Prediksi Baru -->
                <div class="bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/20 shadow-sm">
                    <div class="mb-5 pb-3 border-b border-outline-variant/15 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-on-surface">Form: Tambah Hasil Prediksi Baru (Eksekusi AI)</h3>
                            <p class="text-xs text-on-surface-variant">Konfigurasi parameter dan jalankan inferensi model deret waktu CPUE Selar Kuning.</p>
                        </div>
                        <span class="text-xs font-mono px-2.5 py-1 rounded bg-surface-container text-on-surface-variant font-medium">
                            Horizon: 2027 (Kuartal 1 &ndash; 4)
                        </span>
                    </div>

                    <form method="POST" action="{{ route('admin.analisis.run') }}" class="space-y-5 text-xs">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- Field A: Dataset -->
                            <div class="flex flex-col gap-1">
                                <label for="forecast_dataset_id" class="font-semibold text-on-surface">A. Sumber Dataset Pendaratan</label>
                                <select id="forecast_dataset_id" name="forecast_dataset_id" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary cursor-pointer">
                                    <option value="">Buku Kerja Otoritatif Task 4 &amp; 5 (Default)</option>
                                    @foreach ($datasets as $ds)
                                        <option value="{{ $ds->id }}">{{ $ds->dataset_name }} ({{ $ds->period_start }} s/d {{ $ds->period_end }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Field B: Tahun Prediksi -->
                            <div class="flex flex-col gap-1">
                                <label for="forecast_year" class="font-semibold text-on-surface">B. Tahun Sasaran Prediksi</label>
                                <select id="forecast_year" name="forecast_year" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary cursor-pointer">
                                    <option value="2027" selected>2027 (Didukung Pipeline Saat Ini)</option>
                                    <option value="2028" disabled>2028 (Memerlukan Data Aktual 2027)</option>
                                </select>
                                <span class="text-[10px] text-outline">Horizon 2027 didukung deret waktu 2022&ndash;2026.</span>
                            </div>

                            <!-- Field C: Model Rekomendasi -->
                            <div class="flex flex-col gap-1">
                                <label for="featured_model" class="font-semibold text-on-surface">C. Model Formulasi Unggulan</label>
                                <select id="featured_model" name="featured_model" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary cursor-pointer">
                                    <option value="Robust_Damped_Trend" selected>Robust_Damped_Trend (Rekomendasi Task 5.3.2)</option>
                                    <option value="Damped_ETS_Trend">Damped_ETS_Trend (Challenger Task 5.6 - SciPy)</option>
                                    <option value="Huber_Robust_AR1">Huber_Robust_AR1 (Adaptive Location)</option>
                                    <option value="Historical_Median">Historical_Median (Baseline Statis)</option>
                                    <option value="Naive_Persistence">Naive_Persistence (Benchmark Terakhir)</option>
                                </select>
                            </div>

                            <!-- Field D: Skenario Default -->
                            <div class="flex flex-col gap-1">
                                <label for="default_scenario" class="font-semibold text-on-surface">D. Skenario Penanganan Data Nol</label>
                                <select id="default_scenario" name="default_scenario" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary cursor-pointer">
                                    <option value="Scenario_A" selected>Skenario A (Observasi Nol Disertakan Penuh)</option>
                                    <option value="Scenario_B">Skenario B (Observasi Nol Dikecualikan Target)</option>
                                    <option value="Scenario_B2">Skenario B2 (Observasi Nol Dikecualikan Tren)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Field E: Parameter Konfigurasi Read-Only -->
                        <div class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/15 flex flex-col gap-2">
                            <span class="font-bold text-on-surface flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-secondary text-sm notranslate" translate="no">lock</span>
                                E. Parameter Konfigurasi Model Terverifikasi (Read-Only)
                            </span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-[11px] text-on-surface-variant mt-1">
                                <div>Damping Factor (&phi;): <strong class="text-on-surface font-mono">0.90</strong></div>
                                <div>Sensitivitas (&phi; alt): <strong class="text-on-surface font-mono">0.85 &amp; 0.95</strong></div>
                                <div>Estimator Tren: <strong class="text-on-surface font-mono">Theil-Sen Median</strong></div>
                                <div>Kohor Evaluasi: <strong class="text-on-surface font-mono">N = 11 Asal Uji</strong></div>
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="px-6 py-2.5 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm flex items-center gap-2 cursor-pointer">
                                <span class="material-symbols-outlined text-sm notranslate" translate="no">smart_toy</span>
                                <span>Jalankan Pemodelan AI</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Evaluasi Komparasi Model & Penantang (Kohor Adil N=11 Asal Uji) -->
                <div class="bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/20 shadow-sm flex flex-col gap-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-outline-variant/15">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-secondary text-base notranslate" translate="no">leaderboard</span>
                                <h3 class="text-base font-bold text-on-surface">Evaluasi Komparasi Model &amp; Penantang (Kohor Adil N=11 Asal Uji)</h3>
                            </div>
                            <p class="text-xs text-on-surface-variant mt-0.5">
                                Seluruh 5 kandidat model deret waktu dievaluasi menggunakan metodologi <em>Expanding-Window Backtesting</em> pada rentang asal uji kronologis yang identik (<span class="font-mono font-medium">T=8 s/d T=18</span>).
                            </p>
                        </div>
                        <span class="text-xs font-mono px-3 py-1 rounded-full bg-secondary-container/30 text-secondary font-semibold self-start sm:self-auto">
                            Horizon: h = 1 (1-Step Ahead)
                        </span>
                    </div>

                    <!-- Comparison Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-surface-container-low text-on-surface-variant uppercase text-[10px] tracking-wider font-bold">
                                <tr>
                                    <th class="px-4 py-3 rounded-l-xl">Peringkat &amp; Nama Model</th>
                                    <th class="px-4 py-3">Peran / Kategori</th>
                                    <th class="px-4 py-3 text-right">MAE (kg/trip)</th>
                                    <th class="px-4 py-3 text-right">RMSE (kg/trip)</th>
                                    <th class="px-4 py-3 text-right">WAPE (%)</th>
                                    <th class="px-4 py-3 text-center">Folds Kohor</th>
                                    <th class="px-4 py-3 rounded-r-xl text-center">Status Keputusan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                                <!-- Rank 1: Robust Damped Trend -->
                                <tr class="bg-secondary-container/10 font-medium">
                                    <td class="px-4 py-3.5 flex items-center gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-secondary text-on-secondary text-[11px] font-bold flex items-center justify-center">1</span>
                                        <div>
                                            <span class="font-bold text-on-surface">Robust Damped Trend</span>
                                            <span class="text-[10px] text-secondary font-mono block">&phi; = 0.90 &bull; Theil-Sen</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-on-surface-variant">Featured Model (Rekomendasi Utama)</td>
                                    <td class="px-4 py-3.5 text-right font-mono font-bold text-secondary">3,16</td>
                                    <td class="px-4 py-3.5 text-right font-mono">5,76</td>
                                    <td class="px-4 py-3.5 text-right font-mono">95,9%</td>
                                    <td class="px-4 py-3.5 text-center font-mono">11 Asal Uji</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            Rekomendasi Rilis
                                        </span>
                                    </td>
                                </tr>

                                <!-- Rank 2: Huber Robust AR(1) -->
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="px-4 py-3 flex items-center gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-surface-container text-on-surface-variant text-[11px] font-bold flex items-center justify-center">2</span>
                                        <div>
                                            <span class="font-semibold text-on-surface">Huber Robust AR(1)</span>
                                            <span class="text-[10px] text-on-surface-variant font-mono block">&delta; = 1.345 &bull; IRLS</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-on-surface-variant">Adaptive Location Proxy</td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold">2,98</td>
                                    <td class="px-4 py-3 text-right font-mono">5,43</td>
                                    <td class="px-4 py-3 text-right font-mono">90,4%</td>
                                    <td class="px-4 py-3 text-center font-mono">11 Asal Uji</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300" title="Koefisien AR(1) kolaps (phi approx -0.0077), berfungsi sebagai proxy lokasi statis">
                                            Kolaps &bull; Garis Datar
                                        </span>
                                    </td>
                                </tr>

                                <!-- Rank 3: Historical Median -->
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="px-4 py-3 flex items-center gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-surface-container text-on-surface-variant text-[11px] font-bold flex items-center justify-center">3</span>
                                        <div>
                                            <span class="font-semibold text-on-surface">Historical Median</span>
                                            <span class="text-[10px] text-on-surface-variant font-mono block">Median Non-parametrik</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-on-surface-variant">Baseline Statis Non-parametrik</td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold">3,02</td>
                                    <td class="px-4 py-3 text-right font-mono">5,62</td>
                                    <td class="px-4 py-3 text-right font-mono">91,7%</td>
                                    <td class="px-4 py-3 text-center font-mono">11 Asal Uji</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-surface-container text-on-surface-variant">
                                            Baseline Pembanding
                                        </span>
                                    </td>
                                </tr>

                                <!-- Rank 4: Damped ETS Trend (Task 5.6 Challenger) -->
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="px-4 py-3 flex items-center gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-purple-100 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 text-[11px] font-bold flex items-center justify-center">4</span>
                                        <div>
                                            <span class="font-semibold text-on-surface">Damped ETS Trend</span>
                                            <span class="text-[10px] text-purple-600 dark:text-purple-400 font-mono block">Penantang Task 5.6 &bull; SciPy</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-on-surface-variant">Challenger Eksponensial Teruji</td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold">3,60</td>
                                    <td class="px-4 py-3 text-right font-mono">5,85</td>
                                    <td class="px-4 py-3 text-right font-mono">109,4%</td>
                                    <td class="px-4 py-3 text-center font-mono">11 Asal Uji</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-300">
                                            Penantang Teruji
                                        </span>
                                    </td>
                                </tr>

                                <!-- Rank 5: Naive Persistence -->
                                <tr class="hover:bg-surface-container-low/50 transition-colors">
                                    <td class="px-4 py-3 flex items-center gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-surface-container text-on-surface-variant text-[11px] font-bold flex items-center justify-center">5</span>
                                        <div>
                                            <span class="font-semibold text-on-surface">Naive Persistence</span>
                                            <span class="text-[10px] text-on-surface-variant font-mono block">y(t+h) = y(t)</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-on-surface-variant">Benchmark Observasi Terakhir</td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold">3,99</td>
                                    <td class="px-4 py-3 text-right font-mono">6,41</td>
                                    <td class="px-4 py-3 text-right font-mono">121,1%</td>
                                    <td class="px-4 py-3 text-center font-mono">11 Asal Uji</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-surface-container text-on-surface-variant">
                                            Benchmark Terbawah
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- 4-Pillar Decision Matrix -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 pt-2">
                        <div class="p-3.5 rounded-2xl bg-surface-container-low border border-outline-variant/15 flex flex-col gap-1">
                            <span class="font-bold text-on-surface flex items-center gap-1.5 text-xs">
                                <span class="material-symbols-outlined text-secondary text-sm notranslate" translate="no">target</span>
                                1. Akurasi Prediksi
                            </span>
                            <p class="text-[11px] text-on-surface-variant leading-relaxed">
                                Huber AR(1) memiliki MAE terendah (2,98), namun selisih terhadap Robust Damped Trend (3,16) hanya 0,18 kg/trip dalam batas variasi wajar sampel kecil N=19.
                            </p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-surface-container-low border border-outline-variant/15 flex flex-col gap-1">
                            <span class="font-bold text-on-surface flex items-center gap-1.5 text-xs">
                                <span class="material-symbols-outlined text-secondary text-sm notranslate" translate="no">tune</span>
                                2. Stabilitas Parameter
                            </span>
                            <p class="text-[11px] text-on-surface-variant leading-relaxed">
                                Robust Damped Trend mempertahankan laju tren Theil-Sen (b = -0,0103) dengan faktor redaman &phi;=0,90. Huber AR(1) mengalami kolaps koefisien (&phi; &approx; -0,0077) menjadi garis datar.
                            </p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-surface-container-low border border-outline-variant/15 flex flex-col gap-1">
                            <span class="font-bold text-on-surface flex items-center gap-1.5 text-xs">
                                <span class="material-symbols-outlined text-secondary text-sm notranslate" translate="no">shield</span>
                                3. Ketahanan Pencilan
                            </span>
                            <p class="text-[11px] text-on-surface-variant leading-relaxed">
                                Robust Damped Trend 100% kebal terhadap leverage pencilan 2022-Q1 (130,31 kg/trip) karena menggunakan median kemiringan pasangan tanpa asumsi distribusi normal.
                            </p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-surface-container-low border border-outline-variant/15 flex flex-col gap-1">
                            <span class="font-bold text-on-surface flex items-center gap-1.5 text-xs">
                                <span class="material-symbols-outlined text-secondary text-sm notranslate" translate="no">trending_up</span>
                                4. Plausibilitas Trajektori
                            </span>
                            <p class="text-[11px] text-on-surface-variant leading-relaxed">
                                Robust Damped Trend memproyeksikan trajektori kuartalan realistis (1,09 &rarr; 1,07 kg/trip), menghindari ekstrapolasi linear negatif maupun garis konstan buatan.
                            </p>
                        </div>
                    </div>

                    <!-- Disqualification & Scope Boundaries -->
                    <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-amber-600 dark:text-amber-400 text-lg notranslate mt-0.5" translate="no">gavel</span>
                            <div>
                                <span class="font-bold text-on-surface">Penyaringan Metodologis &amp; Audit Diskualifikasi Model Kompleks</span>
                                <p class="text-[11px] text-on-surface-variant mt-0.5 leading-relaxed">
                                    Model Deep Learning (LSTM, GRU) dan Neural Prophet secara ketat <strong>didiskualifikasi</strong> karena ukuran sampel deret waktu pendaratan (N = 19) jauh di bawah batas kelayakan minimal (N &ge; 100). Penggunaan arsitektur kompleks pada dataset pendek terbukti menyebabkan memorisasi noise dan pseudoreplikasi statistik.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- TAB D: REVIEW HASIL PREDIKSI                                    -->
        <!-- ============================================================== -->
        @if ($activeTab === 'review')
            <div class="flex flex-col gap-6">
                <!-- Run Selector Bar -->
                <div class="bg-surface-container-lowest p-4 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-wrap items-center justify-between gap-4">
                    <form method="GET" action="{{ route('admin.analisis') }}" class="flex items-center gap-3">
                        <input type="hidden" name="tab" value="review">
                        <label for="select_run_id" class="text-xs font-bold text-on-surface whitespace-nowrap">Pilih Versi Run:</label>
                        <select id="select_run_id" name="run_id" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl bg-surface border border-outline-variant/30 text-xs font-semibold text-on-surface outline-none focus:border-secondary cursor-pointer">
                            @foreach ($allRuns as $r)
                                <option value="{{ $r->id }}" {{ $selectedRun?->id === $r->id ? 'selected' : '' }}>
                                    {{ $r->run_code }} ({{ $r->forecast_year }} &bull; {{ $r->featured_model }} &bull; {{ ucfirst($r->status) }})
                                </option>
                            @endforeach
                        </select>
                    </form>

                    @if ($hasSelectedRun)
                        <div class="flex items-center gap-2 text-xs">
                            <span class="text-on-surface-variant font-medium">Status:</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold {{ $selectedRun->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-surface-container text-on-surface' }}">
                                {{ ucfirst($selectedRun->status) }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold {{ $selectedRun->review_status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                Review: {{ ucfirst($selectedRun->review_status) }}
                            </span>
                        </div>
                    @endif
                </div>

                @if ($hasSelectedRun)
                    <!-- Sub-section 1: Preview 4 Prediction Cards (Matching User Page) -->
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider">A. Pratinjau 4 Kartu Kuartalan 2027 (Dasbor User)</h3>
                            <span class="text-xs font-medium text-purple-600 dark:text-purple-400 font-mono">Model: {{ $selectedRun->featured_model }}</span>
                        </div>

                        @php
                            $previewCards = $cardPayload['cards_by_scenario'][$selectedRun->default_scenario] ?? [];
                        @endphp

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            @foreach ($previewCards as $idx => $c)
                                @php
                                    $predVal = $c['predicted_cpue'] ?? 0;
                                    $refVal  = $c['reference_cpue'] ?? 0;
                                    $pctVal  = $c['percentage_change'] ?? 0;
                                    $isPos   = $pctVal >= 0;
                                @endphp
                                <div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm border border-outline-variant/15 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-xs font-bold text-on-surface-variant">Kuartal {{ $idx + 1 }}</span>
                                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-secondary-container/20 text-secondary">
                                                {{ $c['month_label'] ?? '' }}
                                            </span>
                                        </div>
                                        <div class="flex items-baseline gap-2 mt-1">
                                            <span class="text-2xl font-bold font-headline text-secondary">
                                                {{ number_format($predVal, 2, ',', '.') }}
                                            </span>
                                            <span class="text-xs text-on-surface-variant font-medium">kg/trip</span>
                                        </div>
                                        <div class="mt-3 pt-2 border-t border-outline-variant/10 flex items-center justify-between text-xs">
                                            <span class="text-on-surface-variant">Ref 2025: <strong>{{ number_format($refVal, 2, ',', '.') }}</strong></span>
                                            <span class="font-semibold px-1.5 py-0.5 rounded text-[10px] {{ $isPos ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                                {{ ($isPos ? '+' : '') . number_format($pctVal, 1, ',', '.') }}%
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mt-3 text-[10px] text-on-surface-variant truncate">
                                        {{ $c['context_note'] ?? 'Proyeksi teredam' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Sub-section 2: AI Model Decision Reconciliation & Challenger Evaluation -->
                    <div class="bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/20 shadow-sm flex flex-col gap-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-outline-variant/15">
                            <div>
                                <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-secondary text-base notranslate" translate="no">balance</span>
                                    B. Rekonsiliasi Keputusan Model AI &amp; Evaluasi Penantang
                                </h3>
                                <p class="text-xs text-on-surface-variant mt-0.5">
                                    Verifikasi komparatif antara model terpilih (<strong class="text-on-surface">{{ $selectedRun->featured_model }}</strong>) terhadap baseline historis 2025 dan penantang.
                                </p>
                            </div>
                            <span class="text-xs font-mono px-2.5 py-1 rounded bg-secondary-container/20 text-secondary font-bold self-start sm:self-auto">
                                {{ $selectedRun->model_version ?? 'v5.7.1-Optimized' }}
                            </span>
                        </div>

                        <!-- 2027 Quarterly Reconciliation Table vs 2025 Baseline -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-surface-container-low text-on-surface-variant uppercase text-[10px] tracking-wider font-bold">
                                    <tr>
                                        <th class="px-4 py-2.5 rounded-l-xl">Kuartal Sasaran</th>
                                        <th class="px-4 py-2.5">Horizon</th>
                                        <th class="px-4 py-2.5 text-right">Prediksi CPUE (kg/trip)</th>
                                        <th class="px-4 py-2.5 text-right">Referensi 2025 (kg/trip)</th>
                                        <th class="px-4 py-2.5 text-right">Perubahan (%)</th>
                                        <th class="px-4 py-2.5 rounded-r-xl">Karakterisasi Dinamika Pendaratan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant/10">
                                    @php
                                        $reconCards = $cardPayload['cards_by_scenario'][$selectedRun->default_scenario] ?? [];
                                    @endphp
                                    @forelse ($reconCards as $idx => $rc)
                                        @php
                                            $pVal = $rc['predicted_cpue'] ?? 0;
                                            $rVal = $rc['reference_cpue'] ?? 0;
                                            $pct  = $rc['percentage_change'] ?? 0;
                                            $isUp = $pct >= 0;
                                        @endphp
                                        <tr class="hover:bg-surface-container-low/40">
                                            <td class="px-4 py-3 font-bold text-on-surface">
                                                {{ $rc['quarter'] ?? ('2027-Q' . ($idx + 1)) }} ({{ $rc['month_label'] ?? '' }})
                                            </td>
                                            <td class="px-4 py-3 font-mono text-on-surface-variant">h = {{ $idx + 2 }} (Origin: 2026-Q3)</td>
                                            <td class="px-4 py-3 text-right font-mono font-bold text-secondary text-sm">
                                                {{ number_format($pVal, 4, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-3 text-right font-mono text-on-surface-variant">
                                                {{ number_format($rVal, 4, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-3 text-right">
                                                <span class="font-bold font-mono px-2 py-0.5 rounded text-[11px] {{ $isUp ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                                    {{ ($isUp ? '+' : '') . number_format($pct, 2, ',', '.') }}%
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-on-surface-variant text-[11px]">
                                                {{ $rc['context_note'] ?? 'Proyeksi teredam stabil' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-4 text-center text-on-surface-variant italic">
                                                Data kuartalan belum tergenerasi untuk run ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Technical Reconciliation Note -->
                        <div class="p-3.5 rounded-2xl bg-surface-container-low border border-outline-variant/15 text-xs text-on-surface-variant leading-relaxed">
                            <strong class="text-on-surface font-semibold">Catatan Rekonsiliasi Variasi Persentase:</strong>
                            Nilai perubahan ekstrem pada kuartal 3 (-94,1%) mencerminkan sifat anomali lonjakan pendaratan historis 2025-Q3 (CPUE 18,15 kg/trip) yang disebabkan oleh konsentrasi armada musiman. Formulasi <em>Robust Damped Trend</em> dengan benar meredam ekstrapolasi berlebih sehingga proyeksi 2027 kembali pada trajektori kelimpahan nominal wajar (1,07 s/d 1,09 kg/trip).
                        </div>
                    </div>

                    <!-- Sub-section 3: Scientific Caveats & Quality Checks -->
                    <div class="bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/20 shadow-sm">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-amber-500 text-base notranslate" translate="no">verified_user</span>
                                C. Lembar Kendali Kualitas Ilmiah &amp; Batasan Data
                            </h3>
                            <span class="text-xs px-2.5 py-0.5 rounded bg-amber-500/10 text-amber-700 font-semibold">Tervalidasi Terpisah</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                            <div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-1">
                                <span class="font-bold text-on-surface">1. Cakupan Geografis</span>
                                <p class="text-on-surface-variant leading-relaxed">Statistik regional DKP Kab. Serang. Tidak boleh diartikan sebagai kelimpahan stok lokal Pulau Sangiang.</p>
                            </div>
                            <div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-1">
                                <span class="font-bold text-on-surface">2. Kualifikasi CPUE Nominal</span>
                                <p class="text-on-surface-variant leading-relaxed">Derived effort (30%, 20%, 15%, 35%). Mencerminkan laju tangkapan nominal, bukan biomassa terstandarisasi.</p>
                            </div>
                            <div class="p-3.5 rounded-xl bg-surface-container-low flex flex-col gap-1">
                                <span class="font-bold text-on-surface">3. Penahanan Klaim Akurasi AI</span>
                                <p class="text-on-surface-variant leading-relaxed">Interval prediksi parametrik &amp; klaim akurasi % AI ditiadakan secara ketat demi kepatuhan integritas statistik.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sub-section 4: Review Decision Form -->
                    <div class="bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/20 shadow-sm">
                        <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider mb-3">D. Formulir Keputusan Review Administrator</h3>
                        <form method="POST" action="{{ route('admin.analisis.review', $selectedRun) }}" class="space-y-4 text-xs">
                            @csrf
                            @method('PATCH')
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="flex flex-col gap-1">
                                    <label for="review_status" class="font-semibold text-on-surface">Keputusan Review *</label>
                                    <select id="review_status" name="review_status" required class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary cursor-pointer">
                                        <option value="under_review" {{ $selectedRun->review_status === 'under_review' ? 'selected' : '' }}>Dalam Proses Peninjauan (Under Review)</option>
                                        <option value="approved" {{ $selectedRun->review_status === 'approved' ? 'selected' : '' }}>Disetujui untuk Dipublikasikan (Approved)</option>
                                        <option value="rejected" {{ $selectedRun->review_status === 'rejected' ? 'selected' : '' }}>Ditolak / Kembalikan ke Draf (Rejected)</option>
                                    </select>
                                </div>

                                <div class="md:col-span-2 flex flex-col gap-1">
                                    <label for="review_notes" class="font-semibold text-on-surface">Catatan Peninjauan</label>
                                    <input type="text" id="review_notes" name="review_notes" value="{{ old('review_notes', $selectedRun->review_notes) }}" placeholder="Catatan metodologi, verifikasi angka, atau alasan persetujuan..." class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary">
                                </div>
                            </div>

                            <div class="pt-2 flex justify-between items-center">
                                <span class="text-[11px] text-outline">
                                    Terakhir ditinjau: {{ $selectedRun->reviewed_at?->format('d M Y, H:i') ?? 'Belum pernah' }} oleh {{ $selectedRun->reviewer?->name ?? '—' }}
                                </span>
                                <button type="submit" class="px-5 py-2 bg-primary text-on-primary font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm cursor-pointer">
                                    Simpan Keputusan Review
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="p-8 text-center text-xs text-on-surface-variant bg-surface-container-lowest rounded-3xl border border-outline-variant/20">
                        <p>Belum ada versi pemodelan yang dipilih atau terdaftar di basis data.</p>
                    </div>
                @endif
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- TAB E: ANALISIS & INTERPRETASI (NARASI)                        -->
        <!-- ============================================================== -->
        @if ($activeTab === 'narratives')
            <div class="flex flex-col gap-6">
                <!-- Run Selector -->
                <div class="bg-surface-container-lowest p-4 rounded-2xl border border-outline-variant/20 shadow-sm flex items-center justify-between">
                    <form method="GET" action="{{ route('admin.analisis') }}" class="flex items-center gap-3">
                        <input type="hidden" name="tab" value="narratives">
                        <label for="select_narrative_run" class="text-xs font-bold text-on-surface">Pilih Versi Run:</label>
                        <select id="select_narrative_run" name="run_id" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl bg-surface border border-outline-variant/30 text-xs font-semibold text-on-surface outline-none focus:border-secondary cursor-pointer">
                            @foreach ($allRuns as $r)
                                <option value="{{ $r->id }}" {{ $selectedRun?->id === $r->id ? 'selected' : '' }}>
                                    {{ $r->run_code }} ({{ $r->forecast_year }} &bull; {{ $r->featured_model }})
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <span class="text-xs font-medium text-on-surface-variant">
                        Pengelolaan 2 Kolom Narasi Terpisah Sesuai Kesepakatan
                    </span>
                </div>

                @if ($hasSelectedRun)
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Field 1: Analisis Hasil Prediksi (Numerical Outcome Analysis) -->
                        <div class="bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-sm font-bold text-secondary uppercase tracking-wider flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-base notranslate" translate="no">analytics</span>
                                        Field 1 &bull; Analisis Hasil Prediksi
                                    </h3>
                                    <span class="text-[10px] px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-mono">
                                        Revisi #{{ $analysisNarrative?->revision_number ?? 1 }}
                                    </span>
                                </div>
                                <p class="text-xs text-on-surface-variant mb-4 leading-relaxed">
                                    Menjelaskan sintesis numerik prediksi 2027, perbedaan kuartalan, dinamika lintas model, dan komparasi terhadap tahun referensi 2025.
                                </p>

                                <form method="POST" action="{{ route('admin.analisis.narrative', $selectedRun) }}" class="space-y-3 text-xs">
                                    @csrf
                                    <input type="hidden" name="narrative_type" value="analysis">
                                    <input type="hidden" name="title" value="Analisis Hasil Prediksi">
                                    <textarea name="content" rows="12" class="w-full p-4 rounded-2xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary leading-relaxed font-sans text-xs" required>{{ old('content', $analysisNarrative?->content) }}</textarea>

                                    <div class="flex items-center justify-between pt-2">
                                        <span class="text-[11px] text-outline">Terakhir diubah: {{ $analysisNarrative?->updated_at?->diffForHumans() ?? 'Draf awal AI' }}</span>
                                        <button type="submit" class="px-5 py-2 bg-secondary text-on-secondary font-semibold rounded-xl hover:bg-secondary/90 transition-all shadow-sm cursor-pointer">
                                            Simpan Draf Analisis
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Field 2: Interpretasi Hasil Prediksi & Batasan Ilmiah -->
                        <div class="bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-sm font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-base notranslate" translate="no">warning</span>
                                        Field 2 &bull; Interpretasi &amp; Batasan Ilmiah
                                    </h3>
                                    <span class="text-[10px] px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-mono">
                                        Revisi #{{ $interpretNarrative?->revision_number ?? 1 }}
                                    </span>
                                </div>
                                <p class="text-xs text-on-surface-variant mb-4 leading-relaxed">
                                    Menjelaskan konteks perikanan, batasan CPUE nominal, derived effort, absensi musiman, dan penegasan bahwa hasil berstatus eksploratori.
                                </p>

                                <form method="POST" action="{{ route('admin.analisis.narrative', $selectedRun) }}" class="space-y-3 text-xs">
                                    @csrf
                                    <input type="hidden" name="narrative_type" value="interpretation">
                                    <input type="hidden" name="title" value="Interpretasi Hasil Prediksi & Batasan Ilmiah">
                                    <textarea name="content" rows="12" class="w-full p-4 rounded-2xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary leading-relaxed font-sans text-xs" required>{{ old('content', $interpretNarrative?->content) }}</textarea>

                                    <div class="flex items-center justify-between pt-2">
                                        <span class="text-[11px] text-outline">Terakhir diubah: {{ $interpretNarrative?->updated_at?->diffForHumans() ?? 'Draf awal AI' }}</span>
                                        <button type="submit" class="px-5 py-2 bg-amber-600 text-white font-semibold rounded-xl hover:bg-amber-700 transition-all shadow-sm cursor-pointer">
                                            Simpan Draf Interpretasi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- TAB F: PUBLIKASI HASIL                                         -->
        <!-- ============================================================== -->
        @if ($activeTab === 'publication')
            <div class="flex flex-col gap-6">
                <!-- Active Publication Status Banner -->
                @php $activePub = $stats['active_publication']; @endphp
                <div class="bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/20 shadow-sm">
                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="material-symbols-outlined text-emerald-600 notranslate" translate="no">verified</span>
                                <span class="text-xs font-bold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">Status Publikasi Resmi</span>
                            </div>
                            <h3 class="text-lg font-bold text-on-surface">
                                {{ $activePub ? "Versi {$activePub->forecastRun?->run_code} Aktif untuk Tahun {$activePub->forecast_year}" : "Belum Ada Publikasi Resmi untuk Tahun 2027" }}
                            </h3>
                            <p class="text-xs text-on-surface-variant mt-0.5">
                                {{ $activePub ? "Dipublikasikan pada {$activePub->published_at?->format('d M Y, H:i')} WIB oleh " . ($activePub->publisher?->name ?? 'Admin') : "Dasbor user saat ini menyajikan pratinjau fallback Task 5.3.2." }}
                            </p>
                        </div>

                        @if ($activePub)
                            <form method="POST" action="{{ route('admin.analisis.unpublish', $activePub) }}" onsubmit="return confirm('Apakah Anda yakin ingin menarik publikasi ini? Dasbor user akan kembali ke mode draf fallback.');">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 border border-rose-200 dark:border-rose-800 text-xs font-semibold rounded-xl hover:bg-rose-100 transition-all cursor-pointer">
                                    Tarik Publikasi (Unpublish)
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Publish Selected Run Form -->
                @if ($hasSelectedRun)
                    <div class="bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/20 shadow-sm">
                        <h3 class="text-sm font-bold text-on-surface uppercase tracking-wider mb-2">Formulir Publikasi Versi Terpilih</h3>
                        <p class="text-xs text-on-surface-variant mb-4">
                            Mempublikasikan versi <strong class="text-on-surface font-mono">{{ $selectedRun->run_code }}</strong> akan menjadikannya data resmi yang dibaca oleh dasbor user (`/smart-catch`).
                        </p>

                        <form method="POST" action="{{ route('admin.analisis.publish', $selectedRun) }}" class="space-y-4 text-xs" onsubmit="return confirm('Apakah Anda yakin ingin mempublikasikan versi ini ke dasbor user?');">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="flex flex-col gap-1">
                                    <label class="font-semibold text-on-surface">Model Unggulan Dipublikasikan</label>
                                    <input type="text" name="featured_model" readonly value="{{ $selectedRun->featured_model }}" class="px-3.5 py-2.5 rounded-xl bg-surface-container border border-outline-variant/20 text-on-surface font-mono font-semibold">
                                </div>

                                <div class="flex flex-col gap-1">
                                    <label class="font-semibold text-on-surface">Skenario Default Tampilan</label>
                                    <input type="text" name="default_scenario" readonly value="{{ $selectedRun->default_scenario }}" class="px-3.5 py-2.5 rounded-xl bg-surface-container border border-outline-variant/20 text-on-surface font-mono font-semibold">
                                </div>

                                <div class="flex flex-col gap-1">
                                    <label for="publication_notes" class="font-semibold text-on-surface">Catatan Publikasi (Opsional)</label>
                                    <input type="text" id="publication_notes" name="publication_notes" placeholder="cth: Rilis resmi evaluasi kuartalan 2027" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface outline-none focus:border-secondary">
                                </div>
                            </div>

                            <div class="pt-2 flex justify-end">
                                <button type="submit" class="px-6 py-2.5 bg-emerald-700 text-white font-semibold text-xs rounded-xl hover:bg-emerald-800 transition-all shadow-sm flex items-center gap-2 cursor-pointer">
                                    <span class="material-symbols-outlined text-sm notranslate" translate="no">publish</span>
                                    <span>Publikasikan ke Dasbor User</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        @endif

        <!-- ============================================================== -->
        <!-- TAB G: RIWAYAT PREDIKSI                                        -->
        <!-- ============================================================== -->
        @if ($activeTab === 'history')
            <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/20 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-outline-variant/15 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-on-surface">Riwayat Seluruh Versi Pemodelan AI</h3>
                        <p class="text-xs text-on-surface-variant">Daftar rekaman eksekusi, peninjauan, dan publikasi prakiraan CPUE kuartalan.</p>
                    </div>
                    <span class="text-xs text-on-surface-variant font-medium">Total: {{ $allRuns->count() }} versi</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant/20 text-on-surface-variant font-semibold">
                                <th class="py-3 px-4">ID Run</th>
                                <th class="py-3 px-4">Tahun</th>
                                <th class="py-3 px-4">Model Unggulan</th>
                                <th class="py-3 px-4">Sumber Asal</th>
                                <th class="py-3 px-4">Status Run</th>
                                <th class="py-3 px-4">Review</th>
                                <th class="py-3 px-4">Waktu Dibuat</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                            @forelse ($allRuns as $r)
                                <tr class="hover:bg-surface-container/30 transition-colors">
                                    <td class="py-3 px-4 font-mono font-bold">{{ $r->run_code }}</td>
                                    <td class="py-3 px-4 font-semibold">{{ $r->forecast_year }}</td>
                                    <td class="py-3 px-4 text-secondary font-semibold">{{ $r->featured_model }}</td>
                                    <td class="py-3 px-4 text-on-surface-variant">{{ $r->source_type === 'ai_engine_import' ? 'Impor AI Task 5.3.2' : 'Eksekusi Pipeline' }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $r->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-surface-container text-on-surface-variant' }}">
                                            {{ ucfirst($r->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $r->review_status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ ucfirst(str_replace('_', ' ', $r->review_status)) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-on-surface-variant">{{ $r->created_at?->format('d M Y, H:i') }}</td>
                                    <td class="py-3 px-4 text-right space-x-1">
                                        <a href="{{ route('admin.analisis', ['tab' => 'review', 'run_id' => $r->id]) }}" class="px-2 py-1 rounded bg-secondary-container/20 text-secondary hover:bg-secondary-container/40 text-[11px] font-semibold">
                                            Review
                                        </a>
                                        <a href="{{ route('admin.analisis', ['tab' => 'narratives', 'run_id' => $r->id]) }}" class="px-2 py-1 rounded bg-surface-container text-on-surface hover:bg-surface-container-high text-[11px] font-semibold">
                                            Narasi
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-8 px-4 text-center text-xs text-on-surface-variant">
                                        Belum ada rekaman eksekusi atau versi pemodelan. Gunakan tab C atau tombol Impor untuk menambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-layouts.marisel-admin>

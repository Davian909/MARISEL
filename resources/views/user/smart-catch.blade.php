<x-layouts.marisel-user :title="__('Smart Catch Forecast')">
@php
    $hotspellUrl = Route::has('user.hotspell') ? route('user.hotspell') : url('/hotspell');
    $petaUrl     = Route::has('user.peta')     ? route('user.peta')     : url('/peta');

    $selectedYear     = $selectedYear ?? '2027';
    $selectedScenario = $selectedScenario ?? 'Scenario_A';
    $availableYears   = $availableYears ?? ['2027' => 'Tahun 2027 (Prakiraan Eksploratori AI)'];
    $availableScenarios = $availableScenarios ?? [
        'Scenario_A'  => 'Skenario A (Observasi Nol 2026-Q1 Disertakan Penuh)',
        'Scenario_B'  => 'Skenario B (Observasi Nol Dikecualikan dari Target)',
        'Scenario_B2' => 'Skenario B2 (Observasi Nol Dikecualikan dari Tren Theil-Sen)',
    ];

    $hasPayloads = ! empty($forecastPayloads);
    $cardPayload = $forecastPayloads['card_payload'] ?? null;
    $narrativePayload = $forecastPayloads['narrative'] ?? null;
    $comparisonPayload = $forecastPayloads['model_comparison'] ?? null;
    $historicalPayload = $forecastPayloads['historical_forecast'] ?? null;
    $sensitivityPayload = $forecastPayloads['scenario_sensitivity'] ?? null;
    $evaluationPayload = $forecastPayloads['model_evaluation'] ?? null;

    $cards = $selectedCards ?? ($cardPayload['cards_by_scenario'][$selectedScenario] ?? []);
@endphp

    <div class="flex flex-col w-full pb-16">
        <!-- 1. Hero Section -->
        <section class="bg-primary text-on-primary py-16 px-6 lg:px-12 relative overflow-hidden bg-gradient-to-br from-primary via-primary-container to-primary">
            <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-container/80 to-primary pointer-events-none"></div>
            @include('partials.marisel-ocean-hero-bg', ['variant' => 'deep', 'waveClass' => 'h-20 sm:h-24'])
            <div class="max-w-7xl mx-auto relative z-10 flex flex-col gap-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface-container-low/10 text-primary-fixed text-xs font-semibold backdrop-blur-md w-fit">
                    <span class="material-symbols-outlined text-sm notranslate" translate="no">analytics</span>
                    Statistik Regional: DKP Kabupaten Serang / Banten
                </div>
                <div class="max-w-3xl">
                    <h1 class="text-3xl lg:text-5xl font-headline font-bold text-on-primary mb-3">
                        Smart Catch Forecast
                    </h1>
                    <p class="text-base lg:text-lg text-primary-fixed-dim leading-relaxed">
                        Dasbor analitik berbasis kecerdasan buatan (AI) untuk pemodelan potensi perikanan Ikan Selar Kuning (<em>Selaroides leptolepis</em>), evaluasi dinamika CPUE nominal kuartalan, dan simulasi sensitivitas skenario perikanan di Banten.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 pt-2 text-xs">
                    <span class="px-3 py-1 rounded-lg bg-secondary text-on-secondary font-semibold">Spesies Target: Selar Kuning</span>
                    <span class="px-3 py-1 rounded-lg bg-surface-container-low/20 text-on-primary font-medium flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-xs notranslate" translate="no">auto_graph</span>
                        Model Terpilih: Robust Damped Trend (&phi; = 0.90)
                    </span>
                    <span class="px-3 py-1 rounded-lg bg-amber-500/20 text-amber-200 border border-amber-400/30 font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-xs notranslate" translate="no">science</span>
                        Prediksi Eksploratif
                    </span>
                </div>
                <div class="flex flex-wrap gap-4 pt-4">
                    <button type="button" class="px-6 py-3 rounded-xl bg-secondary text-on-secondary text-xs font-semibold hover:bg-secondary/90 transition-colors shadow-lg flex items-center gap-2 cursor-pointer" onclick="document.getElementById('forecast-results-section').scrollIntoView({behavior: 'smooth'})">
                        <span class="material-symbols-outlined notranslate text-base" translate="no">query_stats</span>
                        Jelajahi Proyeksi 2027
                    </button>
                    <a href="{{ $hotspellUrl }}" class="px-6 py-3 rounded-xl bg-surface-container-low/10 text-on-primary text-xs font-semibold hover:bg-surface-container-low/20 transition-colors backdrop-blur-md flex items-center gap-2">
                        <span class="material-symbols-outlined notranslate text-base" translate="no">waves</span>
                        Kondisi Hotspell &amp; Oseanografi
                    </a>
                </div>
            </div>
        </section>

        <!-- SECTION A: Dynamic Forecast Filter Bar -->
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-12 -mt-8 relative z-20 mb-10">
            <div class="bg-surface-container-lowest shadow-xl rounded-2xl p-4 sm:p-6 flex flex-wrap gap-4 items-center justify-between border border-outline-variant/15">
                <div class="flex flex-wrap items-center gap-4 sm:gap-6 flex-1 w-full">
                    <!-- Filter Tahun Prakiraan -->
                    <div class="flex flex-col gap-1 w-full sm:w-auto min-w-0 sm:min-w-[180px]">
                        <label for="filter-year" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs notranslate" translate="no">calendar_today</span>
                            Tahun Prakiraan
                        </label>
                        <select id="filter-year" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface text-xs font-medium outline-none focus:border-secondary transition-all cursor-pointer w-full">
                            @foreach ($availableYears as $yKey => $yLabel)
                                <option value="{{ $yKey }}" {{ $selectedYear === $yKey ? 'selected' : '' }}>{{ $yLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Skenario Sensitivitas -->
                    <div class="flex flex-col gap-1 w-full sm:w-auto min-w-0 sm:min-w-[260px] flex-1 max-w-xl">
                        <label for="filter-scenario" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs notranslate" translate="no">tune</span>
                            Skenario Sensitivitas Data Nol
                        </label>
                        <select id="filter-scenario" class="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant/30 text-on-surface text-xs font-medium outline-none focus:border-secondary transition-all cursor-pointer w-full">
                            @foreach ($availableScenarios as $sKey => $sLabel)
                                <option value="{{ $sKey }}" {{ $selectedScenario === $sKey ? 'selected' : '' }}>{{ $sLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Model Aktif Terpilih -->
                    <div class="flex flex-col gap-1 w-full sm:w-auto min-w-0 sm:min-w-[200px]">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider flex items-center gap-1">
                            <span class="material-symbols-outlined text-xs notranslate" translate="no">psychology</span>
                            Model Formulasi
                        </label>
                        <div class="px-3.5 py-2.5 rounded-xl bg-surface-container text-on-surface text-xs font-semibold flex items-center gap-2 border border-outline-variant/20">
                            <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                            <span>Robust Damped Trend</span>
                            <span class="text-[10px] text-purple-700 bg-purple-100 dark:bg-purple-900/30 dark:text-purple-300 px-1.5 py-0.5 rounded font-mono font-medium">Task 5.3.2</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <span id="filter-scenario-badge" class="px-3.5 py-2 rounded-xl bg-secondary/10 text-secondary text-xs font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm notranslate" translate="no">check_circle</span>
                        <span id="active-scenario-text">Skenario A Aktif</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- SECTION B: Four Quarterly Prediction Cards for 2027 -->
        <div class="max-w-7xl mx-auto w-full px-6 lg:px-12 mb-10" id="forecast-results-section">
            @if (($forecastPayloads['publication_status'] ?? '') === 'unpublished')
                <div class="p-4 mb-6 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-800 dark:text-amber-200 flex items-center gap-3 shadow-sm">
                    <span class="material-symbols-outlined text-amber-600 notranslate" translate="no">info</span>
                    <div class="text-xs">
                        <strong class="font-bold">Status Publikasi:</strong>
                        <span>{{ $forecastPayloads['notice'] ?? 'Prakiraan tahun 2027 telah ditarik dari publikasi oleh administrator dan sedang tidak aktif.' }}</span>
                        <span class="block mt-1">Belum tersedia data hasil pemodelan.</span>
                    </div>
                </div>
            @elseif (! ($forecastPayloads['is_published'] ?? false))
                <div class="p-4 mb-6 rounded-2xl bg-surface-container border border-outline-variant/20 text-on-surface-variant flex items-center gap-3 shadow-sm">
                    <span class="material-symbols-outlined text-secondary notranslate" translate="no">science</span>
                    <div class="text-xs">
                        <strong class="font-bold text-on-surface">Pratinjau Draf Eksploratori (Fallback Task 5.3.2):</strong>
                        <span>Belum tersedia data hasil pemodelan.</span>
                    </div>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-xl font-headline font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary notranslate" translate="no">grid_view</span>
                        Proyeksi Kuartalan 2027 — Ikan Selar Kuning
                    </h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        Estimasi laju tangkapan nominal per unit penangkapan (CPUE nominal) menggunakan model <strong class="text-on-surface">Robust Damped Trend</strong> (&phi; = 0.90).
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-medium border border-outline-variant/20">
                        Basis Komparasi: Tahun Referensi 2025
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="quarterly-cards-container">
                @php
                    $quartersMeta = [
                        0 => ['label' => 'Kuartal 1 (Q1)', 'date' => 'Maret 2027', 'icon' => 'calendar_month'],
                        1 => ['label' => 'Kuartal 2 (Q2)', 'date' => 'Juni 2027', 'icon' => 'calendar_month'],
                        2 => ['label' => 'Kuartal 3 (Q3)', 'date' => 'September 2027', 'icon' => 'calendar_month'],
                        3 => ['label' => 'Kuartal 4 (Q4)', 'date' => 'Desember 2027', 'icon' => 'calendar_month'],
                    ];
                @endphp

                @for ($i = 0; $i < 4; $i++)
                    @php
                        $c = $cards[$i] ?? null;
                        $predVal = $c['predicted_cpue'] ?? null;
                        $refVal  = $c['reference_cpue'] ?? null;
                        $pctVal  = $c['percentage_change'] ?? null;
                        $context = $c['context_note'] ?? 'Proyeksi teredam bertahap';
                        $monthLabel = $c['month_label'] ?? $quartersMeta[$i]['date'];
                        $isPositive = ($pctVal !== null && $pctVal >= 0);
                    @endphp
                    <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-outline-variant/15 flex flex-col justify-between transition-all hover:shadow-md card-quarter" id="card-q{{ $i + 1 }}">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">{{ $quartersMeta[$i]['label'] }}</span>
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-secondary-container/20 text-secondary">
                                    {{ $monthLabel }}
                                </span>
                            </div>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span class="text-3xl font-bold font-headline text-secondary card-predicted-value">
                                    {{ $predVal !== null ? number_format($predVal, 2, ',', '.') : '—' }}
                                </span>
                                <span class="text-xs font-semibold text-on-surface-variant">kg/trip</span>
                            </div>

                            <!-- Perubahan vs Tahun 2025 -->
                            <div class="mt-4 pt-3 border-t border-outline-variant/10 flex items-center justify-between text-xs">
                                <span class="text-on-surface-variant">Ref 2025: <strong class="text-on-surface card-reference-value">{{ $refVal !== null ? number_format($refVal, 2, ',', '.') : '—' }}</strong></span>
                                <span class="card-pct-badge font-semibold px-2 py-0.5 rounded text-[11px] flex items-center gap-0.5 {{ $isPositive ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/40 dark:text-rose-300' }}">
                                    <span class="material-symbols-outlined text-[13px] notranslate card-pct-icon" translate="no">{{ $isPositive ? 'arrow_upward' : 'arrow_downward' }}</span>
                                    <span class="card-pct-text">{{ $pctVal !== null ? ($isPositive ? '+' : '') . number_format($pctVal, 1, ',', '.') . '%' : '—' }}</span>
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-outline-variant/10 flex items-center justify-between text-[11px] text-on-surface-variant">
                            <span class="truncate card-context-note">{{ $context }}</span>
                            <span class="px-1.5 py-0.5 bg-surface-container rounded text-[10px] font-mono shrink-0">Eksploratori</span>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- SECTION C: Four Interactive Charts (2-Column × 2-Row Grid on Desktop) -->
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-12 mb-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">

                <!-- CHART 1: Perbandingan Prediksi Model (Lintas 4 Model) -->
                <div class="bg-surface-container-lowest p-4 sm:p-7 rounded-3xl shadow-sm border border-outline-variant/15 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div>
                                <span class="text-xs font-bold text-secondary uppercase tracking-wider">Multi-Model Forecasting</span>
                                <h3 class="text-lg font-headline font-bold text-on-surface mt-0.5">Perbandingan Prediksi Model (2027)</h3>
                            </div>
                            <span class="px-2.5 py-1 rounded bg-secondary-container/20 text-secondary text-xs font-semibold w-fit">
                                4 Formulasi AI
                            </span>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed mb-4">
                            Perbandingan lintasan proyeksi kuartalan 2027 antara <strong>Robust Damped Trend</strong> (ungu), <strong>Huber AR(1)</strong> (biru), <strong>Historical Median</strong> (hijau), dan <strong>Naive Persistence</strong> (kuning).
                        </p>
                    </div>

                    <div class="w-full h-80 relative">
                        <canvas id="chart-model-comparison"></canvas>
                    </div>

                    <div class="mt-4 pt-3 border-t border-outline-variant/10 flex flex-wrap items-center justify-between text-[11px] text-on-surface-variant gap-2">
                        <span>Rentang Proyeksi: <strong class="text-on-surface">1,07 &ndash; 2,56 kg/trip</strong></span>
                        <span class="font-mono text-purple-600 dark:text-purple-400 font-semibold">&phi; = 0.90 (Damping Faktor)</span>
                    </div>
                </div>

                <!-- CHART 2: Tren Historis dan Prediksi CPUE (2022–2027) -->
                <div class="bg-surface-container-lowest p-4 sm:p-7 rounded-3xl shadow-sm border border-outline-variant/15 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div>
                                <span class="text-xs font-bold text-secondary uppercase tracking-wider">Deret Waktu Historis &amp; Proyeksi</span>
                                <h3 class="text-lg font-headline font-bold text-on-surface mt-0.5">Tren Historis dan Prediksi CPUE</h3>
                            </div>
                            <div class="flex items-center gap-1.5 bg-surface-container p-1 rounded-xl text-xs">
                                <button type="button" id="btn-toggle-focused" class="px-3 py-1 rounded-lg bg-surface font-semibold text-secondary shadow-sm transition-all cursor-pointer">
                                    Tampilan Fokus
                                </button>
                                <button type="button" id="btn-toggle-full" class="px-3 py-1 rounded-lg text-on-surface-variant font-medium hover:text-on-surface transition-all cursor-pointer">
                                    Lengkap
                                </button>
                            </div>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed mb-4" id="historical-chart-description">
                            Rangkaian waktu historis pasca-outlier (2022-Q2 s/d 2026-Q3), titik bridge rekursif model 2026-Q4 (1,10 kg/trip), dan prakiraan 2027.
                        </p>
                    </div>

                    <div class="w-full h-80 relative">
                        <canvas id="chart-historical-forecast"></canvas>
                    </div>

                    <!-- Callout Kualitas Data & Anotasi Oktober 2026 -->
                    <div class="mt-4 p-3 rounded-xl bg-surface-container-low/70 border border-outline-variant/15 text-[11px] text-on-surface-variant flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-amber-500 text-base shrink-0 mt-0.5 notranslate" translate="no">info</span>
                        <div>
                            <span class="font-semibold text-on-surface">Pemisahan Integritas Data 2026-Q4:</span>
                            Data parsial bulan Oktober 2026 (938 kg / 842 trip = 1,1140 kg/trip) diisolasi dan tidak digabung ke deret aktual kuartal penuh. Titik 2026-Q4 pada kurva merupakan jembatan rekursif model-generated (1,101 kg/trip).
                        </div>
                    </div>
                </div>

                <!-- CHART 3: Sensitivitas Prediksi Berdasarkan Skenario -->
                <div class="bg-surface-container-lowest p-4 sm:p-7 rounded-3xl shadow-sm border border-outline-variant/15 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div>
                                <span class="text-xs font-bold text-secondary uppercase tracking-wider">Analisis Sensitivitas</span>
                                <h3 class="text-lg font-headline font-bold text-on-surface mt-0.5">Sensitivitas Prediksi Berdasarkan Skenario</h3>
                            </div>
                            <span class="px-2.5 py-1 rounded bg-secondary-container/20 text-secondary text-xs font-semibold w-fit">
                                Dampak Nol 2026-Q1
                            </span>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed mb-4">
                            Simulasi pengaruh perlakuan observasi nol pada 2026-Q1 terhadap proyeksi <strong>Robust Damped Trend</strong> lintas Skenario A, B, dan B2.
                        </p>
                    </div>

                    <div class="w-full h-80 relative">
                        <canvas id="chart-scenario-sensitivity"></canvas>
                    </div>

                    <div class="mt-4 p-3 rounded-xl bg-surface-container-low/70 border border-outline-variant/15 text-[11px] text-on-surface-variant">
                        <div class="flex items-center justify-between font-semibold text-on-surface mb-1">
                            <span>Spread Maksimum: 1,1291 kg/trip (Q4)</span>
                            <span class="text-secondary">Rata-rata: 1,0821 kg/trip</span>
                        </div>
                        <p class="leading-relaxed">
                            Pada <strong>Skenario B2</strong>, pengecualian observasi nol membalik kemiringan tren Theil-Sen dari negatif (-0,0103) menjadi positif (+0,0390), menggeser proyeksi dari ~1,08 ke ~2,18 kg/trip.
                        </p>
                    </div>
                </div>

                <!-- CHART 4: Evaluasi Performa Model (Backtesting Empiris N=11) -->
                <div class="bg-surface-container-lowest p-4 sm:p-7 rounded-3xl shadow-sm border border-outline-variant/15 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div>
                                <span class="text-xs font-bold text-secondary uppercase tracking-wider">Verifikasi Empiris Adil</span>
                                <h3 class="text-lg font-headline font-bold text-on-surface mt-0.5">Evaluasi &amp; Validasi Metrik Model AI</h3>
                            </div>
                            <span class="px-2.5 py-1 rounded bg-secondary-container/20 text-secondary text-xs font-semibold w-fit">
                                N = 11 Asal Uji Identik
                            </span>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed mb-4">
                            Hasil evaluasi backtesting kronologis <em>rolling-origin</em> (Window=8, Horizon=1) pada kohor validasi yang adil dan identik (T=8 hingga T=18).
                        </p>
                    </div>

                    <div class="w-full h-80 relative">
                        <canvas id="chart-model-evaluation"></canvas>
                    </div>

                    <div class="mt-4 p-3 rounded-xl bg-surface-container-low/70 border border-outline-variant/15 text-[11px] text-on-surface-variant">
                        <div class="flex items-center justify-between font-semibold text-on-surface mb-1">
                            <span>Keunggulan vs Benchmark Naive:</span>
                            <span class="text-emerald-700 dark:text-emerald-400 font-bold">MAE -20,8% (3,16 vs 3,99 kg/trip)</span>
                        </div>
                        <p class="leading-relaxed">
                            Model Robust Damped Trend mendekati Huber AR(1) (MAE 2,98 kg/trip) sambil menyediakan lintasan tren teredam yang realistis. Klaim persentase akurasi AI ditiadakan secara ketat.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <!-- SECTION D: Two Structured Analysis Cards below the Charts -->
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-12 mb-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">

                <!-- CARD 1: Analisis Hasil Prediksi (Numerical Outcome Analysis) -->
                <div class="bg-surface-container-lowest p-5 sm:p-8 rounded-3xl shadow-sm border border-outline-variant/15 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-bold text-secondary uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-sm notranslate" translate="no">analytics</span>
                                Analisis Hasil Prediksi
                            </span>
                            <span class="text-[11px] px-2.5 py-1 rounded bg-secondary-container/20 text-secondary font-semibold">
                                Ringkasan Numerik 2027
                            </span>
                        </div>
                        <h3 class="text-xl font-headline font-bold text-on-surface mb-4">Sintesis Proyeksi CPUE Kuartalan 2027</h3>

                        <div class="space-y-4 text-xs leading-relaxed text-on-surface-variant">
                            <div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-1.5">
                                <span class="font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-secondary text-sm notranslate" translate="no">trending_down</span>
                                    Rentang &amp; Lintasan Kuartalan (Q1 &ndash; Q4 2027)
                                </span>
                                <p>
                                    Nilai prediksi berada pada rentang <strong>1,07 hingga 2,56 kg/trip</strong> lintas model dan skenario. Model terpilih <em>Robust Damped Trend</em> memproyeksikan penurunan bertahap yang teredam dari <strong>1,0926 kg/trip (Q1)</strong> menjadi <strong>1,0722 kg/trip (Q4)</strong>, mencerminkan kemiringan Theil-Sen historis <em>b</em> = -0,0103 kg/trip per kuartal.
                                </p>
                            </div>

                            <div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-1.5">
                                <span class="font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-secondary text-sm notranslate" translate="no">compare</span>
                                    Dinamika Lintas Model Formulasi
                                </span>
                                <p>
                                    Model Huber Robust AR(1) memproyeksikan lintasan datar pada ~1,70 kg/trip karena koefisien autoregresif mendekati nol. Historical Median konstan pada 1,20 kg/trip, sedangkan Naive Persistence konstan pada 2,56 kg/trip. Robust Damped Trend berhasil memberikan variasi tren bertahap tanpa menghasilkan lonjakan buatan.
                                </p>
                            </div>

                            <div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-1.5">
                                <span class="font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-secondary text-sm notranslate" translate="no">history</span>
                                    Komparasi Terhadap Baseline Tahun Referensi 2025
                                </span>
                                <p>
                                    Dibandingkan tahun 2025, Kuartal 1 menunjukkan kenaikan (+63,8% pada Damped Trend) karena 2025-Q1 merupakan palung historis (0,67 kg/trip). Sebaliknya, Kuartal 3 menunjukkan penurunan (-94,1%) akibat puncak anomali ekstrem 2025-Q3 (18,15 kg/trip).
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-outline-variant/15 flex items-center justify-between text-xs text-on-surface-variant">
                        <span>Algoritma: Theil-Sen Median Estimator + Damped Trend (&phi;=0.90)</span>
                        <span class="font-semibold text-secondary">MARISEL AI Engine</span>
                    </div>
                </div>

                <!-- CARD 2: Interpretasi Hasil Prediksi & Batasan Ilmiah -->
                <div class="bg-surface-container-lowest p-5 sm:p-8 rounded-3xl shadow-sm border border-outline-variant/15 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-sm notranslate" translate="no">warning</span>
                                Interpretasi Ilmiah &amp; Batasan
                            </span>
                            <span class="text-[11px] px-2.5 py-1 rounded bg-amber-500/10 text-amber-700 dark:text-amber-300 font-semibold border border-amber-500/20">
                                Validitas Riset
                            </span>
                        </div>
                        <h3 class="text-xl font-headline font-bold text-on-surface mb-4">Konteks Metodologi &amp; Kualifikasi Data</h3>

                        <div class="space-y-4 text-xs leading-relaxed text-on-surface-variant">
                            <div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-1.5">
                                <span class="font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-amber-500 text-sm notranslate" translate="no">map</span>
                                    Cakupan Geografis Regional (Bukan Sangiang Lokal)
                                </span>
                                <p>
                                    Proyeksi ini dihitung berdasarkan statistik pendaratan regional DKP Kabupaten Serang dan <strong>TIDAK BOLEH</strong> diartikan sebagai kelimpahan ikan lokal atau laju tangkapan spesifik di perairan sekitar Pulau Sangiang.
                                </p>
                            </div>

                            <div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-1.5">
                                <span class="font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-amber-500 text-sm notranslate" translate="no">anchor</span>
                                    Kualifikasi CPUE Nominal &amp; Derived Effort
                                </span>
                                <p>
                                    Metrik CPUE menggunakan estimasi trip turunan (derived effort 30%, 20%, 15%, 35%) dan mencerminkan laju tangkapan nominal, bukan biomassa ikan yang terstandarisasi melalui survei hidroakustik.
                                </p>
                            </div>

                            <div class="p-4 rounded-2xl bg-surface-container-low flex flex-col gap-1.5">
                                <span class="font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-amber-500 text-sm notranslate" translate="no">hourglass_empty</span>
                                    Absensi Komponen Musiman &amp; Penahanan Ketidakpastian
                                </span>
                                <p>
                                    Model tidak menangkap siklus musim penuh karena ketiadaan parameter sinusoidal musiman. Interval ketidakpastian parametrik dan klaim akurasi persentase ditiadakan secara ketat demi kepatuhan integritas statistik.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-outline-variant/15 flex items-center justify-between text-xs text-on-surface-variant">
                        <span class="font-medium text-amber-600 dark:text-amber-400">Status: Eksploratori Riset (Non-Operasional)</span>
                        <a href="{{ $hotspellUrl }}" class="font-semibold text-secondary hover:underline flex items-center gap-1">
                            Lihat Oseanografi <span class="material-symbols-outlined text-xs notranslate" translate="no">arrow_forward</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <!-- SECTION E: Methodology and Scientific Limitation Note -->
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-12">
            <div class="p-4 sm:p-6 rounded-3xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm flex flex-col md:flex-row items-center justify-between text-xs text-on-surface-variant gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-secondary-container/20 flex items-center justify-center text-secondary shrink-0">
                        <span class="material-symbols-outlined text-xl notranslate" translate="no">verified_user</span>
                    </div>
                    <div>
                        <div class="font-semibold text-on-surface">Integritas Data &amp; Sumber Otoritatif Terverifikasi</div>
                        <div class="text-[11px] text-on-surface-variant mt-0.5">
                            Sumber Data: DKP Kabupaten Serang (Buku Kerja Otoritatif SHA-256: 4332f786...) &bull; Evaluasi Rolling-Origin T=8 s/d T=18.
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4 shrink-0">
                    <span class="px-3 py-1 rounded-lg bg-surface-container font-mono text-[11px] text-on-surface-variant">
                        MARISEL Task 5.4 Active
                    </span>
                    <a href="{{ $petaUrl }}" class="px-4 py-2 rounded-xl bg-primary text-on-primary font-semibold hover:bg-secondary transition-colors text-xs flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm notranslate" translate="no">map</span>
                        Peta WebGIS
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js 4.4.7 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <!-- Client-Side Interactive Data Controller -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Raw JSON payloads from AI Engine
            const cardPayloadData = @json($cardPayload);
            const comparisonPayloadData = @json($comparisonPayload);
            const historicalPayloadData = @json($historicalPayload);
            const sensitivityPayloadData = @json($sensitivityPayload);
            const evaluationPayloadData = @json($evaluationPayload);

            let currentScenario = '{{ $selectedScenario }}';
            let currentHistoricalView = 'focused'; // 'focused' or 'full'

            // Chart instances
            let chartComparisonInstance = null;
            let chartHistoricalInstance = null;
            let chartSensitivityInstance = null;
            let chartEvaluationInstance = null;

            // Common Chart Typography & Styling
            const chartFont = {
                family: 'Plus Jakarta Sans, ui-sans-serif, system-ui, -apple-system, sans-serif',
                size: 11
            };

            // Format number helper (ID locale)
            function formatNumberID(val, decimals = 2) {
                if (val === null || val === undefined) return '—';
                return Number(val).toLocaleString('id-ID', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });
            }

            // -------------------------------------------------------------
            // 1. INITIALIZE CHART 1: Model Comparison Chart (Multi-line)
            // -------------------------------------------------------------
            const ctxComparison = document.getElementById('chart-model-comparison');
            if (ctxComparison && comparisonPayloadData) {
                const scenarioData = comparisonPayloadData.scenarios_data[currentScenario] || comparisonPayloadData.scenarios_data['Scenario_A'];

                const datasets = scenarioData.map(series => {
                    const isRobust = series.name === 'Robust_Damped_Trend';
                    return {
                        label: series.name.replace(/_/g, ' '),
                        data: series.data,
                        borderColor: series.color,
                        backgroundColor: series.color,
                        borderWidth: isRobust ? 3 : 2,
                        borderDash: isRobust ? [] : (series.name === 'Huber_Robust_AR1' ? [6, 4] : (series.name === 'Historical_Median' ? [3, 3] : [])),
                        pointRadius: isRobust ? 5 : 4,
                        pointHoverRadius: 7,
                        tension: 0.25,
                        fill: false
                    };
                });

                chartComparisonInstance = new Chart(ctxComparison, {
                    type: 'line',
                    data: {
                        labels: comparisonPayloadData.x_axis.categories,
                        datasets: datasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { font: chartFont, usePointStyle: true, padding: 15 }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        return ' ' + ctx.dataset.label + ': ' + formatNumberID(ctx.raw, 4) + ' kg/trip';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                title: { display: true, text: 'CPUE Nominal (kg/trip)', font: chartFont },
                                min: 0.0,
                                max: 3.0,
                                grid: { color: 'rgba(148, 163, 184, 0.15)' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: chartFont }
                            }
                        }
                    }
                });
            }

            // -------------------------------------------------------------
            // 2. INITIALIZE CHART 2: Historical and Forecast (Line with Bridge)
            // -------------------------------------------------------------
            const ctxHistorical = document.getElementById('chart-historical-forecast');
            if (ctxHistorical && historicalPayloadData) {
                function buildHistoricalData(viewType) {
                    const viewConfig = viewType === 'full' ? historicalPayloadData.full_view : historicalPayloadData.focused_view;
                    const labels = viewConfig.categories;

                    const datasets = [
                        {
                            label: viewConfig.series[0].name,
                            data: viewConfig.series[0].data,
                            borderColor: '#0284C7',
                            backgroundColor: '#0284C7',
                            borderWidth: 2,
                            pointRadius: 3.5,
                            pointHoverRadius: 6,
                            tension: 0.2,
                            fill: false
                        },
                        {
                            label: viewConfig.series[1].name,
                            data: viewConfig.series[1].data,
                            borderColor: '#F59E0B',
                            backgroundColor: '#F59E0B',
                            pointRadius: 6,
                            pointStyle: 'triangle',
                            showLine: false
                        },
                        {
                            label: viewConfig.series[2].name,
                            data: viewConfig.series[2].data,
                            borderColor: '#8B5CF6',
                            backgroundColor: '#8B5CF6',
                            borderWidth: 2.5,
                            borderDash: [5, 4],
                            pointRadius: 4.5,
                            tension: 0.2,
                            fill: false
                        }
                    ];

                    return { labels, datasets, yAxis: viewConfig.y_axis };
                }

                const initialHistorical = buildHistoricalData(currentHistoricalView);

                chartHistoricalInstance = new Chart(ctxHistorical, {
                    type: 'line',
                    data: {
                        labels: initialHistorical.labels,
                        datasets: initialHistorical.datasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { font: chartFont, usePointStyle: true, padding: 12 }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        if (ctx.raw === null || ctx.raw === undefined) return null;
                                        return ' ' + ctx.dataset.label + ': ' + formatNumberID(ctx.raw, 3) + ' kg/trip';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                title: { display: true, text: 'CPUE (kg/trip)', font: chartFont },
                                min: initialHistorical.yAxis.min,
                                max: initialHistorical.yAxis.max,
                                grid: { color: 'rgba(148, 163, 184, 0.15)' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 10 }, maxRotation: 45, minRotation: 45 }
                            }
                        }
                    }
                });

                // Toggle Full View vs Focused View
                const btnFocused = document.getElementById('btn-toggle-focused');
                const btnFull = document.getElementById('btn-toggle-full');
                const descText = document.getElementById('historical-chart-description');

                if (btnFocused && btnFull) {
                    btnFocused.addEventListener('click', function() {
                        if (currentHistoricalView === 'focused') return;
                        currentHistoricalView = 'focused';
                        btnFocused.className = 'px-3 py-1 rounded-lg bg-surface font-semibold text-secondary shadow-sm transition-all cursor-pointer';
                        btnFull.className = 'px-3 py-1 rounded-lg text-on-surface-variant font-medium hover:text-on-surface transition-all cursor-pointer';
                        if (descText) descText.textContent = 'Rangkaian waktu historis pasca-outlier (2022-Q2 s/d 2026-Q3), titik bridge rekursif model 2026-Q4 (1,10 kg/trip), dan prakiraan 2027.';

                        const updated = buildHistoricalData('focused');
                        chartHistoricalInstance.data.labels = updated.labels;
                        chartHistoricalInstance.data.datasets = updated.datasets;
                        chartHistoricalInstance.options.scales.y.max = updated.yAxis.max;
                        chartHistoricalInstance.update();
                    });

                    btnFull.addEventListener('click', function() {
                        if (currentHistoricalView === 'full') return;
                        currentHistoricalView = 'full';
                        btnFull.className = 'px-3 py-1 rounded-lg bg-surface font-semibold text-secondary shadow-sm transition-all cursor-pointer';
                        btnFocused.className = 'px-3 py-1 rounded-lg text-on-surface-variant font-medium hover:text-on-surface transition-all cursor-pointer';
                        if (descText) descText.textContent = 'Rangkaian waktu historis lengkap (2022-Q1 s/d 2026-Q3) termasuk lonjakan awal 130,31 kg/trip, titik bridge 2026-Q4, dan prakiraan 2027.';

                        const updated = buildHistoricalData('full');
                        chartHistoricalInstance.data.labels = updated.labels;
                        chartHistoricalInstance.data.datasets = updated.datasets;
                        chartHistoricalInstance.options.scales.y.max = updated.yAxis.max;
                        chartHistoricalInstance.update();
                    });
                }
            }

            // -------------------------------------------------------------
            // 3. INITIALIZE CHART 3: Scenario Sensitivity Chart (Grouped Bar)
            // -------------------------------------------------------------
            const ctxSensitivity = document.getElementById('chart-scenario-sensitivity');
            if (ctxSensitivity && sensitivityPayloadData) {
                const sensitivityDatasets = sensitivityPayloadData.series.map(s => {
                    return {
                        label: s.name,
                        data: s.data,
                        backgroundColor: s.color,
                        borderRadius: 6,
                        borderWidth: 0
                    };
                });

                chartSensitivityInstance = new Chart(ctxSensitivity, {
                    type: 'bar',
                    data: {
                        labels: sensitivityPayloadData.x_axis.categories,
                        datasets: sensitivityDatasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { font: chartFont, usePointStyle: true, padding: 12 }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        return ' ' + ctx.dataset.label + ': ' + formatNumberID(ctx.raw, 4) + ' kg/trip';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                title: { display: true, text: 'CPUE Terprediksi (kg/trip)', font: chartFont },
                                min: 0.0,
                                max: 2.5,
                                grid: { color: 'rgba(148, 163, 184, 0.15)' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: chartFont }
                            }
                        }
                    }
                });
            }

            // -------------------------------------------------------------
            // 4. INITIALIZE CHART 4: Model Evaluation Chart (Grouped Bar MAE/RMSE)
            // -------------------------------------------------------------
            const ctxEvaluation = document.getElementById('chart-model-evaluation');
            if (ctxEvaluation && evaluationPayloadData) {
                const evalDatasets = evaluationPayloadData.series.map(s => {
                    return {
                        label: s.name + ' (kg/trip)',
                        data: s.data,
                        backgroundColor: s.color,
                        borderRadius: 6,
                        borderWidth: 0
                    };
                });

                chartEvaluationInstance = new Chart(ctxEvaluation, {
                    type: 'bar',
                    data: {
                        labels: evaluationPayloadData.x_axis.categories.map(c => c.replace(/_/g, ' ')),
                        datasets: evalDatasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { font: chartFont, usePointStyle: true, padding: 15 }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(ctx) {
                                        return ' ' + ctx.dataset.label + ': ' + formatNumberID(ctx.raw, 3) + ' kg/trip';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                title: { display: true, text: 'Error Evaluasi (kg/trip)', font: chartFont },
                                min: 0.0,
                                max: 7.0,
                                grid: { color: 'rgba(148, 163, 184, 0.15)' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: chartFont }
                            }
                        }
                    }
                });
            }

            // -------------------------------------------------------------
            // DYNAMIC SCENARIO FILTER HANDLER
            // -------------------------------------------------------------
            const selectScenario = document.getElementById('filter-scenario');
            const activeScenarioText = document.getElementById('active-scenario-text');

            function updateDashboardForScenario(scenarioKey) {
                currentScenario = scenarioKey;

                // 1. Update text badge
                if (activeScenarioText) {
                    const labelMap = {
                        'Scenario_A': 'Skenario A Aktif',
                        'Scenario_B': 'Skenario B Aktif',
                        'Scenario_B2': 'Skenario B2 Aktif'
                    };
                    activeScenarioText.textContent = labelMap[scenarioKey] || scenarioKey;
                }

                // 2. Update 4 Quarterly Prediction Cards
                if (cardPayloadData && cardPayloadData.cards_by_scenario && cardPayloadData.cards_by_scenario[scenarioKey]) {
                    const scenarioCards = cardPayloadData.cards_by_scenario[scenarioKey];
                    scenarioCards.forEach((c, idx) => {
                        const cardElem = document.getElementById('card-q' + (idx + 1));
                        if (!cardElem) return;

                        const predElem = cardElem.querySelector('.card-predicted-value');
                        const refElem  = cardElem.querySelector('.card-reference-value');
                        const badgeElem = cardElem.querySelector('.card-pct-badge');
                        const iconElem  = cardElem.querySelector('.card-pct-icon');
                        const textElem  = cardElem.querySelector('.card-pct-text');
                        const noteElem  = cardElem.querySelector('.card-context-note');

                        if (predElem) predElem.textContent = formatNumberID(c.predicted_cpue, 2);
                        if (refElem) refElem.textContent = formatNumberID(c.reference_cpue, 2);

                        if (badgeElem && textElem && iconElem) {
                            const isPos = c.percentage_change >= 0;
                            textElem.textContent = (isPos ? '+' : '') + formatNumberID(c.percentage_change, 1) + '%';
                            iconElem.textContent = isPos ? 'arrow_upward' : 'arrow_downward';

                            if (isPos) {
                                badgeElem.className = 'card-pct-badge font-semibold px-2 py-0.5 rounded text-[11px] flex items-center gap-0.5 bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300';
                            } else {
                                badgeElem.className = 'card-pct-badge font-semibold px-2 py-0.5 rounded text-[11px] flex items-center gap-0.5 bg-rose-100 text-rose-800 dark:bg-rose-950/40 dark:text-rose-300';
                            }
                        }

                        if (noteElem && c.context_note) {
                            noteElem.textContent = c.context_note;
                        }
                    });
                }

                // 3. Update Chart 1 (Model Comparison)
                if (chartComparisonInstance && comparisonPayloadData && comparisonPayloadData.scenarios_data[scenarioKey]) {
                    const updatedScenarioData = comparisonPayloadData.scenarios_data[scenarioKey];
                    chartComparisonInstance.data.datasets.forEach((ds, i) => {
                        if (updatedScenarioData[i]) {
                            ds.data = updatedScenarioData[i].data;
                        }
                    });
                    chartComparisonInstance.update();
                }
            }

            if (selectScenario) {
                selectScenario.addEventListener('change', function(e) {
                    updateDashboardForScenario(e.target.value);
                });
            }
        });
    </script>
</x-layouts.marisel-user>

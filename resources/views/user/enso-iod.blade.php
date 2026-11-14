<x-layouts.marisel-user :title="__('ENSO & IOD — Variabilitas Iklim')">
<div class="min-h-screen bg-gradient-to-b from-sky-50/70 via-[#F4F9FC] to-surface py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-8">

        {{-- ── 1. HEADER & TEMPORAL CONTEXT ───────────────────────────────── --}}
        <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-outline-variant/20 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-secondary-container/30 text-secondary">
                        <span class="material-symbols-outlined notranslate text-sm" translate="no">air</span>
                        Modul Variabilitas Iklim Laut
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-primary-container/20 text-on-surface">
                        <span class="material-symbols-outlined notranslate text-xs text-primary" translate="no">verified</span>
                        Cakupan Riset: Jan 2022 – Sep 2026 (ASO)
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-700">
                        <span class="material-symbols-outlined notranslate text-xs" translate="no">info</span>
                        Okt–Des 2026: Tanpa Fabrikasi Data
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-headline font-extrabold text-on-surface tracking-tight">
                    ENSO &amp; IOD — Variabilitas Iklim Laut
                </h1>
                <p class="text-sm text-on-surface-variant max-w-3xl leading-relaxed">
                    Visualisasi terpadu dinamika anomali iklim global berbasis Oceanic Niño Index (ONI) ERSST.v5 NOAA CPC dan analisis keterkaitannya secara temporal dengan kondisi perairan sekitar Pulau Sangiang, Banten.
                </p>

                {{-- Evidence Levels & Temporal Governance Bar --}}
                <div class="flex items-center gap-2 flex-wrap pt-1 text-[11px]">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-800">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        LEVEL A: Observasi Rata-Rata Bergerak 3-Bulan ONI (NOAA)
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold bg-sky-100 text-sky-800">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-600"></span>
                        LEVEL B: Deteksi Episode Persistensi &amp; Korelasi MHW
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                        LEVEL D: IOD / DMI TIDAK TERSEDIA (Tanpa Fabrikasi)
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-semibold bg-surface-container-high text-on-surface-variant text-[10px]">
                        Fokus Riset: Jan 2022 – Sep 2026 (2020–2021 Konteks Kontinuitas)
                    </span>
                </div>
            </div>

            {{-- Period Filter Controls --}}
            <form method="GET" action="{{ route('user.enso-iod') }}" class="flex items-center gap-2 bg-surface-container-low p-2 rounded-xl border border-outline-variant/30 self-start md:self-auto">
                <div class="flex items-center gap-1 text-xs font-bold text-on-surface-variant px-2">
                    <span class="material-symbols-outlined notranslate text-sm" translate="no">calendar_month</span>
                    Periode:
                </div>
                <select name="start_year" onchange="this.form.submit()" class="bg-surface text-on-surface text-xs font-semibold rounded-lg px-2.5 py-1.5 border border-outline-variant/30 focus:outline-none focus:ring-1 focus:ring-primary">
                    @foreach([2020, 2021, 2022, 2023, 2024] as $yr)
                        <option value="{{ $yr }}" {{ $startYear == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
                <span class="text-xs text-on-surface-variant font-bold">s/d</span>
                <select name="end_year" onchange="this.form.submit()" class="bg-surface text-on-surface text-xs font-semibold rounded-lg px-2.5 py-1.5 border border-outline-variant/30 focus:outline-none focus:ring-1 focus:ring-primary">
                    @foreach([2022, 2023, 2024, 2025, 2026] as $yr)
                        <option value="{{ $yr }}" {{ $endYear == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- ── 2. SUMMARY KPI METRIC CARDS ─────────────────────────────────── --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            {{-- Card 1: El Nino Seasons --}}
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-red-200 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs font-bold text-red-600">
                    <span>Fase El Niño</span>
                    <span class="material-symbols-outlined notranslate text-base" translate="no">thermostat</span>
                </div>
                <div class="my-3">
                    <div class="text-2xl sm:text-3xl font-extrabold text-red-700 font-headline">
                        {{ $stats['el_nino_seasons'] }}
                    </div>
                    <div class="text-[11px] text-on-surface-variant">Musim Tumpang-Tindih</div>
                </div>
                <div class="text-[10px] text-red-600 font-medium bg-red-50 px-2 py-0.5 rounded">
                    ONI &ge; +0.5 &deg;C
                </div>
            </div>

            {{-- Card 2: La Nina Seasons --}}
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-sky-200 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs font-bold text-sky-700">
                    <span>Fase La Niña</span>
                    <span class="material-symbols-outlined notranslate text-base" translate="no">ac_unit</span>
                </div>
                <div class="my-3">
                    <div class="text-2xl sm:text-3xl font-extrabold text-sky-800 font-headline">
                        {{ $stats['la_nina_seasons'] }}
                    </div>
                    <div class="text-[11px] text-on-surface-variant">Musim Tumpang-Tindih</div>
                </div>
                <div class="text-[10px] text-sky-700 font-medium bg-sky-50 px-2 py-0.5 rounded">
                    ONI &le; -0.5 &deg;C
                </div>
            </div>

            {{-- Card 3: Neutral Seasons --}}
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-emerald-200 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs font-bold text-emerald-700">
                    <span>Fase Netral</span>
                    <span class="material-symbols-outlined notranslate text-base" translate="no">water</span>
                </div>
                <div class="my-3">
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-800 font-headline">
                        {{ $stats['netral_seasons'] }}
                    </div>
                    <div class="text-[11px] text-on-surface-variant">Musim Tumpang-Tindih</div>
                </div>
                <div class="text-[10px] text-emerald-700 font-medium bg-emerald-50 px-2 py-0.5 rounded">
                    -0.5 &lt; ONI &lt; +0.5 &deg;C
                </div>
            </div>

            {{-- Card 4: IOD Status (Verified from research workbook) --}}
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-emerald-200 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs font-bold text-on-surface-variant">
                    <span>Status Indeks IOD</span>
                    <span class="material-symbols-outlined notranslate text-base text-emerald-600" translate="no">task_alt</span>
                </div>
                <div class="my-3">
                    <div class="text-sm font-extrabold text-emerald-700 font-headline leading-tight">
                        Sudah Dihitung
                    </div>
                    <div class="text-[10px] text-on-surface-variant mt-1 leading-snug">DMI 2020–2026 · Lembar Kerja Riset (Internal)</div>
                </div>
                <div class="text-[10px] text-emerald-800 font-medium bg-emerald-50 px-2 py-0.5 rounded">
                    {{ $stats['iod_positif_count'] ?? 0 }} Positif · {{ $stats['iod_negatif_count'] ?? 0 }} Negatif · {{ $stats['iod_netral_count'] ?? 0 }} Netral
                </div>
            </div>

            {{-- Card 5: Last Observation --}}
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs font-bold text-on-surface-variant">
                    <span>Observasi Terakhir</span>
                    <span class="material-symbols-outlined notranslate text-base text-primary" translate="no">update</span>
                </div>
                <div class="my-3">
                    <div class="text-lg font-extrabold text-primary font-headline">
                        {{ $stats['last_observation'] }}
                    </div>
                    <div class="text-[11px] text-on-surface-variant">Batas Observasi Riset</div>
                </div>
                <div class="text-[10px] text-primary font-medium bg-primary-container/20 px-2 py-0.5 rounded">
                    Musim ASO 2026
                </div>
            </div>

            {{-- Card 6: Total Episodes --}}
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs font-bold text-on-surface-variant">
                    <span>Episode Iklim</span>
                    <span class="material-symbols-outlined notranslate text-base text-purple-600" translate="no">timeline</span>
                </div>
                <div class="my-3">
                    <div class="text-2xl sm:text-3xl font-extrabold text-purple-700 font-headline">
                        {{ count($stats['episodes']) }}
                    </div>
                    <div class="text-[11px] text-on-surface-variant">Episode Terhitung</div>
                </div>
                <div class="text-[10px] text-purple-700 font-medium bg-purple-50 px-2 py-0.5 rounded">
                    Kriteria NOAA CPC
                </div>
            </div>
        </div>

        {{-- ── 3. INTERACTIVE ENSO LINE CHART ──────────────────────────────── --}}
        <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-outline-variant/20 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-outline-variant/20">
                <div>
                    <h2 class="text-lg font-headline font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined notranslate text-primary" translate="no">show_chart</span>
                        Dinamika Indeks Anomali ENSO (Oceanic Niño Index — ONI)
                    </h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        Rata-rata bergerak 3-bulanan suhu permukaan laut (SST) di wilayah Niño 3.4 (5°N–5°S, 120°–170°W).
                    </p>
                </div>
                {{-- Legend Badges --}}
                <div class="flex items-center gap-3 text-xs flex-wrap">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-red-600">
                        <span class="w-3 h-3 rounded-full bg-red-500"></span> El Niño (&ge; +0.5 &deg;C)
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-600">
                        <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Netral
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-sky-600">
                        <span class="w-3 h-3 rounded-full bg-sky-500"></span> La Niña (&le; -0.5 &deg;C)
                    </span>
                </div>
            </div>

            {{-- SVG Interactive Line Chart Container --}}
            @php
                $records = $timeSeries['records'];
                $count = count($records);
                $svgWidth = 1000;
                $svgHeight = 320;
                $paddingLeft = 55;
                $paddingRight = 30;
                $paddingTop = 25;
                $paddingBottom = 45;
                $chartWidth = $svgWidth - $paddingLeft - $paddingRight;
                $chartHeight = $svgHeight - $paddingTop - $paddingBottom;

                // Value range: from -1.5 to +3.0
                $minY = -1.5;
                $maxY = 3.0;
                $rangeY = $maxY - $minY;

                $getY = function($val) use ($minY, $maxY, $rangeY, $chartHeight, $paddingTop) {
                    $clamped = max($minY, min($maxY, $val));
                    $ratio = ($clamped - $minY) / $rangeY;
                    return $paddingTop + $chartHeight - ($ratio * $chartHeight);
                };

                $zeroY = $getY(0.0);
                $elNinoWeakY = $getY(0.5);
                $elNinoModY = $getY(1.0);
                $elNinoStrongY = $getY(1.5);
                $elNinoVeryY = $getY(2.0);
                $laNinaWeakY = $getY(-0.5);
                $laNinaModY = $getY(-1.0);

                // Build polyline points
                $stepX = $count > 1 ? $chartWidth / ($count - 1) : $chartWidth;
                $points = [];
                foreach ($records as $idx => $r) {
                    $x = $paddingLeft + ($idx * $stepX);
                    if ($r['has_data'] && $r['oni_value'] !== null) {
                        $y = $getY($r['oni_value']);
                        $points[] = [$x, $y, $r];
                    }
                }
                $polyStr = implode(' ', array_map(fn($p) => "{$p[0]},{$p[1]}", $points));
            @endphp

            <div class="overflow-x-auto">
                <div class="min-w-[800px]">
                    <svg viewBox="0 0 {{ $svgWidth }} {{ $svgHeight }}" class="w-full h-auto select-none font-sans" id="enso-line-chart">
                        {{-- Background bands for thresholds --}}
                        {{-- El Nino zone (>= 0.5) --}}
                        <rect x="{{ $paddingLeft }}" y="{{ $getY(3.0) }}" width="{{ $chartWidth }}" height="{{ $elNinoWeakY - $getY(3.0) }}" fill="#fef2f2" fill-opacity="0.6" />
                        {{-- Neutral zone (-0.5 to 0.5) --}}
                        <rect x="{{ $paddingLeft }}" y="{{ $elNinoWeakY }}" width="{{ $chartWidth }}" height="{{ $laNinaWeakY - $elNinoWeakY }}" fill="#f0fdf4" fill-opacity="0.6" />
                        {{-- La Nina zone (<= -0.5) --}}
                        <rect x="{{ $paddingLeft }}" y="{{ $laNinaWeakY }}" width="{{ $chartWidth }}" height="{{ $getY(-1.5) - $laNinaWeakY }}" fill="#f0f9ff" fill-opacity="0.6" />

                        {{-- Threshold reference lines --}}
                        <line x1="{{ $paddingLeft }}" y1="{{ $elNinoWeakY }}" x2="{{ $paddingLeft + $chartWidth }}" y2="{{ $elNinoWeakY }}" stroke="#f87171" stroke-dasharray="4,4" stroke-width="1" />
                        <line x1="{{ $paddingLeft }}" y1="{{ $elNinoStrongY }}" x2="{{ $paddingLeft + $chartWidth }}" y2="{{ $elNinoStrongY }}" stroke="#dc2626" stroke-dasharray="2,2" stroke-width="1" />
                        <line x1="{{ $paddingLeft }}" y1="{{ $zeroY }}" x2="{{ $paddingLeft + $chartWidth }}" y2="{{ $zeroY }}" stroke="#64748b" stroke-width="1.2" />
                        <line x1="{{ $paddingLeft }}" y1="{{ $laNinaWeakY }}" x2="{{ $paddingLeft + $chartWidth }}" y2="{{ $laNinaWeakY }}" stroke="#38bdf8" stroke-dasharray="4,4" stroke-width="1" />

                        {{-- Axis Labels Y --}}
                        <text x="{{ $paddingLeft - 8 }}" y="{{ $getY(2.5) + 4 }}" font-size="10" font-weight="bold" fill="#dc2626" text-anchor="end">+2.5</text>
                        <text x="{{ $paddingLeft - 8 }}" y="{{ $elNinoStrongY + 4 }}" font-size="10" font-weight="bold" fill="#ef4444" text-anchor="end">+1.5 (Kuat)</text>
                        <text x="{{ $paddingLeft - 8 }}" y="{{ $elNinoWeakY + 4 }}" font-size="10" font-weight="bold" fill="#f87171" text-anchor="end">+0.5 (El Niño)</text>
                        <text x="{{ $paddingLeft - 8 }}" y="{{ $zeroY + 4 }}" font-size="10" font-weight="bold" fill="#475569" text-anchor="end">0.0 (Netral)</text>
                        <text x="{{ $paddingLeft - 8 }}" y="{{ $laNinaWeakY + 4 }}" font-size="10" font-weight="bold" fill="#0284c7" text-anchor="end">-0.5 (La Niña)</text>
                        <text x="{{ $paddingLeft - 8 }}" y="{{ $laNinaModY + 4 }}" font-size="10" font-weight="bold" fill="#0369a1" text-anchor="end">-1.0 (Sedang)</text>

                        {{-- Polyline Data Track --}}
                        <polyline points="{{ $polyStr }}" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" />

                        {{-- Data Points & Value Badges --}}
                        @foreach ($points as $pt)
                            @php
                                $px = $pt[0];
                                $py = $pt[1];
                                $rec = $pt[2];
                                $dotColor = $rec['color'];
                            @endphp
                            <g class="cursor-pointer group">
                                <circle cx="{{ $px }}" cy="{{ $py }}" r="4.5" fill="{{ $dotColor }}" stroke="#ffffff" stroke-width="2" />
                                <circle cx="{{ $px }}" cy="{{ $py }}" r="8" fill="{{ $dotColor }}" fill-opacity="0.15" class="opacity-0 group-hover:opacity-100 transition-opacity" />
                                {{-- Value on high / low points --}}
                                @if (in_array($rec['season_code'], ['NDJ', 'ASO', 'JAS', 'DJF']) || abs($rec['oni_value']) >= 1.5)
                                    <text x="{{ $px }}" y="{{ $py - 8 }}" font-size="9" font-weight="bold" fill="{{ $dotColor }}" text-anchor="middle">
                                        {{ $rec['oni_value'] > 0 ? '+'.$rec['oni_value'] : $rec['oni_value'] }}
                                    </text>
                                @endif
                            </g>
                        @endforeach

                        {{-- X-Axis Season Labels (sparse for readability) --}}
                        @foreach ($records as $idx => $r)
                            @php
                                $x = $paddingLeft + ($idx * $stepX);
                                $isYearStart = ($r['season_code'] === 'DJF' || $idx === 0);
                            @endphp
                            @if ($idx % 3 === 0 || $idx === $count - 1 || $isYearStart)
                                <line x1="{{ $x }}" y1="{{ $paddingTop + $chartHeight }}" x2="{{ $x }}" y2="{{ $paddingTop + $chartHeight + 4 }}" stroke="#94a3b8" stroke-width="1" />
                                <text x="{{ $x }}" y="{{ $paddingTop + $chartHeight + 16 }}" font-size="9" fill="{{ $isYearStart ? '#0f172a' : '#64748b' }}" font-weight="{{ $isYearStart ? 'bold' : 'normal' }}" text-anchor="middle">
                                    {{ $r['season_code'] }}
                                </text>
                                @if ($isYearStart)
                                    <text x="{{ $x }}" y="{{ $paddingTop + $chartHeight + 28 }}" font-size="10" font-weight="extrabold" fill="#1e293b" text-anchor="middle">
                                        {{ $r['year'] }}
                                    </text>
                                @endif
                            @endif
                        @endforeach

                        {{-- Missing boundary annotation for 2026 --}}
                        @php
                            $lastPoint = !empty($points) ? end($points) : null;
                            $lastDataX = $lastPoint ? ($lastPoint[0] ?? null) : null;
                        @endphp
                        @if ($lastDataX !== null)
                        <line x1="{{ $lastDataX }}" y1="{{ $paddingTop }}" x2="{{ $lastDataX }}" y2="{{ $paddingTop + $chartHeight }}" stroke="#ef4444" stroke-dasharray="3,3" stroke-width="1.5" />
                        <text x="{{ $lastDataX - 4 }}" y="{{ $paddingTop + 12 }}" font-size="9" font-weight="bold" fill="#ef4444" text-anchor="end">
                            Batas Akhir Data (Sep 2026)
                        </text>
                        @endif
                    </svg>
                </div>
            </div>

            <div class="p-3 bg-surface-container-low rounded-xl text-xs text-on-surface-variant flex items-center justify-between flex-wrap gap-2">
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined notranslate text-sm text-primary" translate="no">verified</span>
                    Sumber: ERSST.v5 NOAA Climate Prediction Center / Diproses untuk Riset MARISEL
                </span>
                <span class="text-on-surface-variant font-medium">
                    Catatan: Anomali &ge; +2.0 &deg;C diklasifikasikan sebagai Super El Niño Sangat Kuat.
                </span>
            </div>
        </div>

        {{-- ── 4. IOD DMI DATA SECTION ──────────────────────────────────────────── --}}
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-emerald-200/60 overflow-hidden">
            {{-- Section Header --}}
            <div class="p-6 border-b border-outline-variant/15 bg-gradient-to-r from-emerald-50/60 to-surface-container-lowest">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                DATA SUDAH DIHITUNG
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                Sumber: Lembar Kerja Riset (Provenance Eksternal Belum Diverifikasi)
                            </span>
                        </div>
                        <h2 class="text-xl font-headline font-bold text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined notranslate text-emerald-600" translate="no">waves</span>
                            Dipole Mode Index (DMI) — Indian Ocean Dipole
                        </h2>
                        <p class="text-xs text-on-surface-variant mt-1 leading-relaxed max-w-2xl">
                            Data DMI bulanan 2020–2026 dari lembar kerja riset resmi. Klasifikasi: IOD Positif ≥ +0.4°C, IOD Negatif ≤ -0.4°C, Netral: -0.4 s.d. +0.4°C. Data Sep–Des 2026 belum terobservasi.
                        </p>
                    </div>
                </div>
            </div>

            {{-- DMI Annual Summary Cards --}}
            <div class="p-6">
                <h3 class="text-sm font-bold text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined notranslate text-sm text-secondary" translate="no">summarize</span>
                    Ringkasan Rata-rata DMI Tahunan (2020–2026)
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 mb-8">
                    @foreach($iodAnnualSummary as $yr => $iodSum)
                    @php
                        $avgDmi = $iodSum['avg_dmi'];
                        $dom = $iodSum['dominant'];
                        $cardBg = match($dom) {
                            'Positif' => 'bg-orange-50 border-orange-200',
                            'Negatif' => 'bg-indigo-50 border-indigo-200',
                            default   => 'bg-slate-50 border-slate-200',
                        };
                        $textColor = match($dom) {
                            'Positif' => 'text-orange-700',
                            'Negatif' => 'text-indigo-700',
                            default   => 'text-slate-600',
                        };
                        $badge = match($dom) {
                            'Positif' => 'bg-orange-100 text-orange-800',
                            'Negatif' => 'bg-indigo-100 text-indigo-800',
                            default   => 'bg-slate-100 text-slate-700',
                        };
                    @endphp
                    <div class="p-3 rounded-xl border {{ $cardBg }} text-center">
                        <div class="text-xs font-bold text-on-surface-variant mb-1">{{ $yr }}</div>
                        <div class="text-lg font-extrabold {{ $textColor }} font-headline">
                            {{ $avgDmi !== null ? ($avgDmi > 0 ? '+' : '') . number_format($avgDmi, 2) : 'N/A' }}
                        </div>
                        <div class="text-[9px] text-on-surface-variant mb-1">°C (rata-rata)</div>
                        <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold {{ $badge }}">{{ $dom }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- DMI Bar Chart (SVG, inline) --}}
                <div class="mb-6">
                    <h3 class="text-sm font-bold text-on-surface mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined notranslate text-sm text-secondary" translate="no">bar_chart</span>
                        Profil DMI Bulanan 2022–2026
                        <span class="text-[11px] font-normal text-on-surface-variant ml-2">Garis nol sebagai ambang batas klasifikasi IOD</span>
                    </h3>
                    @php
                        // Flatten monthly IOD data for 2022-2026
                        $dmiYears = [2022, 2023, 2024, 2025, 2026];
                        $monthNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                        $allDmiPoints = [];
                        foreach ($dmiYears as $dYr) {
                            if (isset($iodAnnualSummary[$dYr])) {
                                foreach ($iodAnnualSummary[$dYr]['monthly'] as $mData) {
                                    $allDmiPoints[] = [
                                        'label'  => $monthNames[$mData['month']-1] . ' ' . $dYr,
                                        'value'  => $mData['dmi_value'],
                                        'phase'  => $mData['iod_phase'],
                                        'year'   => $dYr,
                                        'month'  => $mData['month'],
                                    ];
                                }
                            }
                        }
                        $dmiMax = 1.2; $dmiMin = -0.9; $dmiRange = $dmiMax - $dmiMin;
                        $svgW = 820; $svgH = 180; $padL = 36; $padR = 10; $padT = 16; $padB = 28;
                        $innerW = $svgW - $padL - $padR;
                        $innerH = $svgH - $padT - $padB;
                        $totalPoints = count($allDmiPoints);
                        $zeroY = $padT + $innerH * ($dmiMax / $dmiRange);
                    @endphp
                    <div class="w-full overflow-x-auto rounded-xl bg-surface border border-outline-variant/20 p-3">
                        <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full" style="min-width:600px;height:{{ $svgH }}px;" preserveAspectRatio="xMidYMid meet">
                            {{-- Zero line --}}
                            <line x1="{{ $padL }}" y1="{{ $zeroY }}" x2="{{ $svgW - $padR }}" y2="{{ $zeroY }}" stroke="#94a3b8" stroke-width="1" stroke-dasharray="4,3"/>
                            {{-- +0.4 threshold --}}
                            @php $posThreshY = $padT + $innerH * (($dmiMax - 0.4) / $dmiRange); @endphp
                            <line x1="{{ $padL }}" y1="{{ $posThreshY }}" x2="{{ $svgW - $padR }}" y2="{{ $posThreshY }}" stroke="#f97316" stroke-width="0.6" stroke-dasharray="3,4" opacity="0.5"/>
                            {{-- -0.4 threshold --}}
                            @php $negThreshY = $padT + $innerH * (($dmiMax + 0.4) / $dmiRange); @endphp
                            <line x1="{{ $padL }}" y1="{{ $negThreshY }}" x2="{{ $svgW - $padR }}" y2="{{ $negThreshY }}" stroke="#6366f1" stroke-width="0.6" stroke-dasharray="3,4" opacity="0.5"/>
                            {{-- Y-axis labels --}}
                            <text x="{{ $padL - 4 }}" y="{{ $padT + 4 }}" text-anchor="end" font-size="8" fill="#94a3b8">+1.2</text>
                            <text x="{{ $padL - 4 }}" y="{{ $zeroY + 3 }}" text-anchor="end" font-size="8" fill="#94a3b8">0</text>
                            <text x="{{ $padL - 4 }}" y="{{ $svgH - $padB + 4 }}" text-anchor="end" font-size="8" fill="#94a3b8">-0.9</text>
                            {{-- Bars --}}
                            @foreach($allDmiPoints as $i => $pt)
                            @php
                                $barW = max(2, ($innerW / $totalPoints) - 1.5);
                                $bx = $padL + ($i / $totalPoints) * $innerW + 0.75;
                                $val = $pt['value'];
                                if ($val === null) {
                                    $barH = 2; $by = $zeroY; $col = 'rgba(148,163,184,0.25)';
                                } elseif ($val >= 0) {
                                    $barH = $innerH * ($val / $dmiRange);
                                    $by = $zeroY - $barH;
                                    $col = $val >= 0.4 ? '#f97316' : '#94a3b8';
                                } else {
                                    $barH = $innerH * (abs($val) / $dmiRange);
                                    $by = $zeroY;
                                    $col = $val <= -0.4 ? '#6366f1' : '#94a3b8';
                                }
                            @endphp
                            <rect x="{{ $bx }}" y="{{ $by }}" width="{{ $barW }}" height="{{ max(1, $barH) }}" fill="{{ $col }}" rx="0.5" opacity="{{ $val === null ? '0.3' : '0.85' }}">
                                <title>{{ $pt['label'] }}: {{ $val !== null ? ($val > 0 ? '+' : '') . $val . '°C' : 'Belum terobservasi' }} — {{ str_replace('_', ' ', $pt['phase']) }}</title>
                            </rect>
                            @if(($pt['month'] === 1) && $i > 0)
                            <line x1="{{ $bx }}" y1="{{ $padT }}" x2="{{ $bx }}" y2="{{ $svgH - $padB }}" stroke="#e2e8f0" stroke-width="0.5"/>
                            <text x="{{ $bx + 1 }}" y="{{ $svgH - $padB + 10 }}" font-size="7" fill="#94a3b8">{{ $pt['year'] }}</text>
                            @endif
                            @endforeach
                            {{-- Legend --}}
                            <rect x="{{ $svgW - 120 }}" y="{{ $padT }}" width="8" height="8" fill="#f97316" rx="1"/>
                            <text x="{{ $svgW - 109 }}" y="{{ $padT + 7 }}" font-size="7.5" fill="#78716c">IOD Positif (DMI≥+0.4)</text>
                            <rect x="{{ $svgW - 120 }}" y="{{ $padT + 12 }}" width="8" height="8" fill="#6366f1" rx="1"/>
                            <text x="{{ $svgW - 109 }}" y="{{ $padT + 19 }}" font-size="7.5" fill="#78716c">IOD Negatif (DMI≤-0.4)</text>
                            <rect x="{{ $svgW - 120 }}" y="{{ $padT + 24 }}" width="8" height="8" fill="#94a3b8" rx="1"/>
                            <text x="{{ $svgW - 109 }}" y="{{ $padT + 31 }}" font-size="7.5" fill="#78716c">Netral / Belum Observasi</text>
                        </svg>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 mt-3 text-[11px] text-on-surface-variant">
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-orange-400 inline-block"></span>IOD Positif (Samudra Hindia Timur lebih hangat)</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-indigo-400 inline-block"></span>IOD Negatif (Samudra Hindia Barat lebih hangat)</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-slate-300 inline-block"></span>Netral / Data belum tersedia</span>
                        <span class="text-[10px] text-on-surface-variant/60 italic">Hover pada bar untuk nilai detail</span>
                    </div>
                </div>

                {{-- Governance notice --}}
                <div class="mt-4 p-4 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-900">
                    <div class="font-bold flex items-center gap-1 mb-1">
                        <span class="material-symbols-outlined notranslate text-sm text-emerald-700" translate="no">verified_user</span>
                        Tata Kelola Data IOD/DMI MARISEL:
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-[11px] text-emerald-800">
                        <li>Data DMI 2020–2026 diverifikasi dari <strong>lembar kerja riset resmi</strong> (Data Iod 2022-2026.xlsx). Tidak dilakukan fabrikasi atau interpolasi spekulatif.</li>
                        <li>Periode <strong>September–Desember 2026</strong> belum terobservasi dan ditampilkan sebagai tidak tersedia.</li>
                        <li>Klasifikasi fase mengikuti ambang batas ±0.4°C (standar BOM/JAMSTEC).</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── 5 (LAMA: 4). IOD HISTORICAL CONTEXT PANEL ───────────────────── --}}
        <div class="bg-amber-500/5 border border-amber-500/20 rounded-2xl p-6 shadow-sm">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-700 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined notranslate text-xl" translate="no">warning</span>
                </div>
                <div class="space-y-2">
                    <h3 class="text-base font-headline font-bold text-amber-900">
                        Status Analisis Indian Ocean Dipole (IOD / Dipole Mode Index - DMI)
                    </h3>
                    <p class="text-xs sm:text-sm text-amber-800 leading-relaxed">
                        Berdasarkan audit tata kelola data MARISEL, berkas riset primer yang diunggah hanya memuat indeks <strong>Oceanic Niño Index (ONI)</strong> untuk dinamika El Niño &amp; La Niña Pasifik. Lembar kerja riset tidak memuat kolom observasi <strong>Dipole Mode Index (DMI)</strong> untuk Samudra Hindia.
                    </p>
                    <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-900 space-y-1">
                        <div class="font-bold flex items-center gap-1">
                            <span class="material-symbols-outlined notranslate text-xs text-amber-700" translate="no">verified_user</span>
                            Prinsip Tata Kelola Ilmiah MARISEL:
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-[11px] text-amber-800">
                            <li>MARISEL <strong>tidak melakukan inferensi buatan</strong> atau memfabrikasi nilai IOD dari indeks ENSO tanpa data pengamatan DMI aktual.</li>
                            <li>Status modul IOD dinyatakan secara eksplisit sebagai <code class="bg-amber-100 px-1 py-0.5 rounded font-mono font-bold">NOT_AVAILABLE</code> hingga tersedianya berkas DMI resmi.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── 5. ANNUAL DISTRIBUTION & HISTORICAL EPISODES ───────────────── --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Left (5 cols): Annual Phase Distribution --}}
            <div class="lg:col-span-5 bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/20 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                    <h3 class="text-base font-headline font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined notranslate text-primary" translate="no">bar_chart</span>
                        Distribusi Fase per Tahun (2022–2026)
                    </h3>
                    <span class="text-xs text-on-surface-variant font-medium">Berdasarkan Musim</span>
                </div>

                <div class="space-y-4">
                    @foreach($distribution as $yr => $dist)
                        <div class="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/20 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold text-on-surface font-headline">{{ $yr }}</span>
                                <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $dist['dominant'] === 'El Nino' ? 'bg-red-100 text-red-700' : ($dist['dominant'] === 'La Nina' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700') }}">
                                    Dominan: {{ $dist['dominant'] }}
                                </span>
                            </div>

                            {{-- Multi-colored progress bar --}}
                            @php
                                $total = $dist['total_valid'] + $dist['missing'];
                                $pEl = $total > 0 ? ($dist['el_nino'] / $total) * 100 : 0;
                                $pLa = $total > 0 ? ($dist['la_nina'] / $total) * 100 : 0;
                                $pNe = $total > 0 ? ($dist['netral'] / $total) * 100 : 0;
                                $pMi = $total > 0 ? ($dist['missing'] / $total) * 100 : 0;
                            @endphp
                            <div class="h-3 w-full bg-surface-container rounded-full overflow-hidden flex">
                                @if($pEl > 0)<div style="width: {{ $pEl }}%" class="bg-red-500" title="El Nino: {{ $dist['el_nino'] }}"></div>@endif
                                @if($pNe > 0)<div style="width: {{ $pNe }}%" class="bg-emerald-500" title="Netral: {{ $dist['netral'] }}"></div>@endif
                                @if($pLa > 0)<div style="width: {{ $pLa }}%" class="bg-sky-500" title="La Nina: {{ $dist['la_nina'] }}"></div>@endif
                                @if($pMi > 0)<div style="width: {{ $pMi }}%" class="bg-gray-300" title="Tanpa Data: {{ $dist['missing'] }}"></div>@endif
                            </div>

                            <div class="flex items-center justify-between text-[11px] text-on-surface-variant font-medium pt-1">
                                <span class="text-red-600 font-semibold">El Niño: {{ $dist['el_nino'] }}</span>
                                <span class="text-emerald-600 font-semibold">Netral: {{ $dist['netral'] }}</span>
                                <span class="text-sky-600 font-semibold">La Niña: {{ $dist['la_nina'] }}</span>
                                @if($dist['missing'] > 0)
                                    <span class="text-gray-500 italic">Batas Data: {{ $dist['missing'] }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right (7 cols): Historical Episodes Table --}}
            <div class="lg:col-span-7 bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-outline-variant/20 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
                    <h3 class="text-base font-headline font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined notranslate text-primary" translate="no">history</span>
                        Daftar Episode Iklim Terhitung (Kriteria NOAA CPC)
                    </h3>
                    <span class="text-xs text-on-surface-variant font-medium">&ge; 5 Musim Tumpang-Tindih</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead>
                            <tr class="border-b border-outline-variant/30 text-on-surface-variant uppercase tracking-wider text-[10px]">
                                <th class="pb-2.5 font-bold">Fenomena</th>
                                <th class="pb-2.5 font-bold">Periode</th>
                                <th class="pb-2.5 font-bold text-center">Durasi</th>
                                <th class="pb-2.5 font-bold text-center">Puncak ONI</th>
                                <th class="pb-2.5 font-bold">Intensitas</th>
                                <th class="pb-2.5 font-bold text-center">Asosiasi MHW</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/10">
                            @foreach($stats['episodes'] as $ep)
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-3 font-bold flex items-center gap-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full {{ $ep->phenomenon === 'El Nino' ? 'bg-red-500' : 'bg-sky-500' }}"></span>
                                        {{ $ep->phenomenon }}
                                    </td>
                                    <td class="py-3 text-on-surface font-medium">
                                        {{ $ep->start_period }} &ndash; {{ $ep->end_period }}
                                    </td>
                                    <td class="py-3 text-center font-semibold text-on-surface">
                                        {{ $ep->duration_seasons }} musim
                                    </td>
                                    <td class="py-3 text-center font-bold {{ $ep->peak_value >= 0 ? 'text-red-600' : 'text-sky-600' }}">
                                        {{ $ep->peak_value > 0 ? '+'.$ep->peak_value : $ep->peak_value }} &deg;C
                                    </td>
                                    <td class="py-3 text-on-surface-variant font-medium">
                                        {{ $ep->intensity_category }}
                                    </td>
                                    <td class="py-3 text-center">
                                        @if($ep->coincided_with_mhw)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                                Koinsiden
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-600">
                                                Normal
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-[11px] text-on-surface-variant bg-surface-container-low p-3 rounded-xl border border-outline-variant/20 leading-relaxed">
                    <strong>Kriteria Definisi Episode NOAA:</strong> Sebuah episode El Niño atau La Niña didefinisikan secara resmi bila nilai ONI mencapai ambang batas &plusmn;0.5 &deg;C selama minimal 5 musim tumpang-tindih 3-bulanan berturut-turut.
                </div>
            </div>
        </div>

        {{-- ── 6. TEMPORAL RELATIONSHIP WITH MARINE HEATWAVES (MHW) ────────── --}}
        <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-outline-variant/20 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-outline-variant/20">
                <div>
                    <h2 class="text-lg font-headline font-bold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined notranslate text-amber-600" translate="no">waves</span>
                        Asosiasi Temporal Kejadian Marine Heatwave (MHW) &amp; Fase Iklim
                    </h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        Perbandingan temporal kondisi suhu lokal perairan Sangiang saat terjadi fenomena iklim berskala luas. (Catatan: Merefleksikan koinsidensi temporal, bukan pembuktian kausalitas mekanistik tunggal).
                    </p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-primary-container/20 text-on-surface self-start sm:self-auto">
                    Kajian Oseanografi Banten
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($mhwRelations as $rel)
                    <div class="p-5 rounded-xl border {{ $rel['status_badge'] === 'COINCIDED_WITH_MHW' ? 'border-amber-200 bg-amber-500/5' : 'border-outline-variant/20 bg-surface-container-lowest' }} space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-on-surface font-headline">{{ $rel['period'] }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $rel['status_badge'] === 'COINCIDED_WITH_MHW' ? 'bg-red-100 text-red-800' : 'bg-sky-100 text-sky-800' }}">
                                {{ $rel['enso_phase'] }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="p-2 rounded bg-surface-container-low">
                                <span class="text-[10px] text-on-surface-variant block">Rentang ONI:</span>
                                <span class="font-bold text-on-surface">{{ $rel['oni_range'] }}</span>
                            </div>
                            <div class="p-2 rounded bg-surface-container-low">
                                <span class="text-[10px] text-on-surface-variant block">Status Rezim Termal:</span>
                                <span class="font-bold text-on-surface truncate">{{ $rel['thermal_condition'] }}</span>
                            </div>
                        </div>

                        <div class="text-xs text-on-surface-variant leading-relaxed">
                            <span class="font-bold text-on-surface block mb-0.5">Koinsidensi MHW:</span>
                            {{ $rel['mhw_coincidence'] }}
                        </div>

                        <div class="text-[11px] text-on-surface-variant/90 border-t border-outline-variant/15 pt-2">
                            {{ $rel['relationship_summary'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ── 7. SCIENTIFIC INTERPRETATION & BOUNDARIES PANEL ──────────────── --}}
        <div class="bg-surface-container-lowest rounded-2xl p-6 sm:p-8 shadow-sm border border-outline-variant/20 space-y-6">
            <h2 class="text-lg font-headline font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined notranslate text-primary" translate="no">psychology</span>
                Interpretasi Ilmiah &amp; Batasan Analisis Data
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Interpretation Column 1 --}}
                <div class="space-y-2">
                    <h4 class="text-sm font-bold text-on-surface flex items-center gap-1.5 font-headline">
                        <span class="material-symbols-outlined notranslate text-primary text-base" translate="no">history_edu</span>
                        Dinamika Historis ENSO
                    </h4>
                    <p class="text-xs text-on-surface-variant leading-relaxed">
                        {{ $interpretation['historical_overview'] }}
                    </p>
                </div>

                {{-- Interpretation Column 2: Scientific Boundaries --}}
                <div class="space-y-2">
                    <h4 class="text-sm font-bold text-on-surface flex items-center gap-1.5 font-headline">
                        <span class="material-symbols-outlined notranslate text-amber-600 text-base" translate="no">gavel</span>
                        Batasan Metodologis &amp; Data
                    </h4>
                    <ul class="text-xs text-on-surface-variant space-y-1 list-disc list-inside leading-relaxed">
                        @foreach($interpretation['scientific_boundaries'] as $b)
                            <li>{{ $b }}</li>
                        @endforeach
                    </ul>
                </div>

                {{-- Interpretation Column 3: EAFM Relevance --}}
                <div class="space-y-2">
                    <h4 class="text-sm font-bold text-on-surface flex items-center gap-1.5 font-headline">
                        <span class="material-symbols-outlined notranslate text-emerald-600 text-base" translate="no">nest_eco_leaf</span>
                        Relevansi Pengelolaan EAFM
                    </h4>
                    <p class="text-xs text-on-surface-variant leading-relaxed">
                        {{ $interpretation['eafm_relevance'] }}
                    </p>
                    <div class="pt-2 text-[11px] text-on-surface-variant/80 font-medium">
                        Pembaruan Terakhir: {{ $interpretation['last_updated'] }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</x-layouts.marisel-user>

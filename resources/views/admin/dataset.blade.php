<x-layouts.marisel-admin :title="__('Manajemen Dataset')" breadcrumb="Manajemen Dataset">
    <div class="px-4 sm:px-6 py-6 flex flex-col gap-8">

        <!-- ═══════════════════════════════════════════════════════════
             1. HEADER & ACTION BUTTON
        ═══════════════════════════════════════════════════════════ -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-md bg-primary-container text-inverse-primary text-[11px] font-bold uppercase tracking-wider">
                        Modul Oseanografi Spasial
                    </span>
                    <span class="text-xs text-on-surface-variant font-medium">Periode 2022–2026</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-headline font-bold text-on-surface mt-1">
                    Manajemen Hasil Peta Lingkungan
                </h1>
                <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5 max-w-2xl">
                    Kelola, verifikasi, dan sinkronisasikan hasil pemodelan peta spasial ArcGIS (SPL, TSS, Klorofil-a) dan data statistik tahunan untuk portal pengguna MARISEL.
                </p>
            </div>
            <button type="button"
                    onclick="openAddDatasetModal()"
                    class="px-4 py-2.5 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm flex items-center gap-2 cursor-pointer w-fit shrink-0">
                <span class="material-symbols-outlined text-base notranslate" translate="no">add_photo_alternate</span>
                <span>+ Unggah Dataset Peta</span>
            </button>
        </div>

        <!-- Flash Status Message -->
        @if (session('status'))
            <div class="p-4 rounded-xl bg-secondary-container/30 border border-secondary/30 text-secondary-fixed-dim text-xs font-semibold flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-base notranslate" translate="no">check_circle</span>
                    <span>{{ session('status') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-on-surface-variant hover:text-on-surface">
                    <span class="material-symbols-outlined text-sm notranslate" translate="no">close</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-error-container/40 border border-error/30 text-error text-xs font-semibold flex flex-col gap-1">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-base notranslate" translate="no">error</span>
                    <span>Terdapat kesalahan pada isian form:</span>
                </div>
                <ul class="list-disc pl-6 font-normal">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ═══════════════════════════════════════════════════════════
             2. FIVE DYNAMIC ADMIN SUMMARY CARDS
        ═══════════════════════════════════════════════════════════ -->
        <div class="flex flex-col gap-4">
            <!-- Cards 1-4 Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Card 1: TOTAL DATASET -->
                <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-on-surface-variant font-semibold uppercase tracking-wider">Total Dataset Peta</span>
                        <div class="w-8 h-8 rounded-lg bg-primary-container/20 text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg notranslate" translate="no">map</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold font-headline text-on-surface">{{ $summaryCards['total_datasets'] }}</span>
                        <span class="text-xs text-on-surface-variant block mt-0.5">Citra spasial tersimpan (Draft &amp; Terbit)</span>
                    </div>
                </div>

                <!-- Card 2: TOTAL SPL -->
                <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-on-surface-variant font-semibold uppercase tracking-wider">Total SPL</span>
                        <div class="w-8 h-8 rounded-lg bg-secondary-container/40 text-secondary flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg notranslate" translate="no">device_thermostat</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold font-headline text-on-surface">{{ $summaryCards['total_spl'] }}</span>
                        <span class="text-xs text-secondary font-medium block mt-0.5">Suhu Permukaan Laut (&deg;C)</span>
                    </div>
                </div>

                <!-- Card 3: TOTAL TSS -->
                <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-on-surface-variant font-semibold uppercase tracking-wider">Total TSS</span>
                        <div class="w-8 h-8 rounded-lg bg-tertiary-container/30 text-[#00897B] flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg notranslate" translate="no">waves</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold font-headline text-on-surface">{{ $summaryCards['total_tss'] }}</span>
                        <span class="text-xs text-[#00897B] font-medium block mt-0.5">Padatan Tersuspensi (mg/L)</span>
                    </div>
                </div>

                <!-- Card 4: TOTAL KLOROFIL-A -->
                <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-on-surface-variant font-semibold uppercase tracking-wider">Total Klorofil-a</span>
                        <div class="w-8 h-8 rounded-lg bg-tertiary-container/40 text-tertiary flex items-center justify-center">
                            <span class="material-symbols-outlined text-lg notranslate" translate="no">eco</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold font-headline text-on-surface">{{ $summaryCards['total_chlorophyll_a'] }}</span>
                        <span class="text-xs text-tertiary font-medium block mt-0.5">Produktivitas Primer (mg/m&sup3;)</span>
                    </div>
                </div>
            </div>

            <!-- Card 5: PERSENTASE PERUBAHAN TAHUNAN (Wider Summary Card) -->
            <div class="bg-surface-container-lowest p-5 sm:p-6 rounded-2xl border border-outline-variant/20 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-outline-variant/15 pb-3 mb-4">
                    <div>
                        <span class="text-xs uppercase tracking-wider font-bold text-secondary">Card 5 &middot; Analisis Dinamis</span>
                        <h3 class="text-base font-bold font-headline text-on-surface">Persentase Perubahan Tahunan Antar-Parameter</h3>
                    </div>
                    <span class="text-[11px] text-on-surface-variant bg-surface-container px-2.5 py-1 rounded-lg">
                        Formula: ((Nilai Tahun N - Nilai Tahun N-1) / Nilai Tahun N-1) &times; 100
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($summaryCards['annual_changes'] as $paramKey => $paramData)
                        <div class="p-4 rounded-xl bg-surface-container/30 border border-outline-variant/15 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-bold text-xs text-on-surface">{{ $paramData['parameter_label'] }}</span>
                                    <span class="text-[10px] font-mono text-secondary px-1.5 py-0.5 bg-surface-container rounded">{{ $paramData['unit'] }}</span>
                                </div>
                                <div class="space-y-2 mt-3">
                                    @foreach ($paramData['comparisons'] as $periodKey => $cmp)
                                        <div class="flex items-center justify-between text-xs py-1 border-b border-outline-variant/10 last:border-none">
                                            <span class="text-on-surface-variant font-medium">{{ $cmp['from_year'] }} &rarr; {{ $cmp['to_year'] }}</span>
                                            <div class="flex items-center gap-1.5 font-bold">
                                                @if ($cmp['direction'] === 'increase')
                                                    <span class="text-emerald-600 flex items-center text-xs">
                                                        <span class="material-symbols-outlined text-sm notranslate" translate="no">trending_up</span>
                                                        {{ $cmp['formatted'] }}
                                                    </span>
                                                @elseif ($cmp['direction'] === 'decrease')
                                                    <span class="text-amber-600 flex items-center text-xs">
                                                        <span class="material-symbols-outlined text-sm notranslate" translate="no">trending_down</span>
                                                        {{ $cmp['formatted'] }}
                                                    </span>
                                                @elseif ($cmp['direction'] === 'neutral')
                                                    <span class="text-slate-600 text-xs">0.00%</span>
                                                @else
                                                    <span class="text-on-surface-variant/50 text-[11px] font-normal">Data belum lengkap</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mt-3 pt-2 text-[10px] text-on-surface-variant/80 border-t border-outline-variant/10">
                                2022 berfungsi sebagai baseline acuan awal.
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════════════
             3. SEARCH & ADVANCED FILTERS
        ═══════════════════════════════════════════════════════════ -->
        <form method="GET" action="{{ route('admin.dataset') }}" class="bg-surface-container-lowest p-4 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
            <!-- Search -->
            <div class="relative w-full md:w-80">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-lg notranslate" translate="no">search</span>
                <input type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       placeholder="Cari judul, sumber, atau metode..."
                       class="w-full pl-10 pr-4 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
            </div>

            <!-- Filters -->
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <!-- Parameter Filter -->
                <select name="parameter" onchange="this.form.submit()" class="px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface font-medium outline-none">
                    <option value="">Semua Parameter</option>
                    <option value="spl" {{ ($parameter ?? '') === 'spl' ? 'selected' : '' }}>SPL (Suhu Permukaan Laut)</option>
                    <option value="tss" {{ ($parameter ?? '') === 'tss' ? 'selected' : '' }}>TSS (Total Suspended Solids)</option>
                    <option value="chlorophyll_a" {{ ($parameter ?? '') === 'chlorophyll_a' ? 'selected' : '' }}>Klorofil-a</option>
                </select>

                <!-- Year Filter (2022-2026) -->
                <select name="year" onchange="this.form.submit()" class="px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface font-medium outline-none">
                    <option value="">Semua Tahun (2022–2026)</option>
                    <option value="2022" {{ ($year ?? null) === 2022 ? 'selected' : '' }}>2022</option>
                    <option value="2023" {{ ($year ?? null) === 2023 ? 'selected' : '' }}>2023</option>
                    <option value="2024" {{ ($year ?? null) === 2024 ? 'selected' : '' }}>2024</option>
                    <option value="2025" {{ ($year ?? null) === 2025 ? 'selected' : '' }}>2025</option>
                    <option value="2026" {{ ($year ?? null) === 2026 ? 'selected' : '' }}>2026</option>
                </select>

                <!-- Status Filter -->
                <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface font-medium outline-none">
                    <option value="">Semua Status</option>
                    <option value="published" {{ ($status ?? '') === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                    <option value="draft" {{ ($status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>

                @if(!empty($search) || !empty($parameter) || !empty($year) || !empty($status))
                    <a href="{{ route('admin.dataset') }}" class="px-3 py-2 rounded-xl text-xs font-semibold bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- ═══════════════════════════════════════════════════════════
             4. DATASET TABLE
        ═══════════════════════════════════════════════════════════ -->
        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-sm overflow-hidden flex flex-col">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant/20 text-on-surface-variant font-semibold">
                            <th class="py-3 px-4">Pratinjau Peta</th>
                            <th class="py-3 px-4">Judul Hasil Peta</th>
                            <th class="py-3 px-4">Parameter</th>
                            <th class="py-3 px-4">Tahun</th>
                            <th class="py-3 px-4">Status Publikasi</th>
                            <th class="py-3 px-4">Statistik Tahunan</th>
                            <th class="py-3 px-4">Pengunggah</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                        @forelse ($datasets as $item)
                            <tr class="hover:bg-surface-container/20 transition-colors">
                                <!-- Thumbnail -->
                                <td class="py-3 px-4">
                                    <div class="w-14 h-10 rounded-lg overflow-hidden bg-slate-900 border border-outline-variant/20 shrink-0 cursor-pointer"
                                         onclick="openPreviewModal('{{ addslashes($item->title) }}', '{{ $item->image_url }}', '{{ $item->parameter_label }}', '{{ $item->year }}', '{{ addslashes($item->study_area) }}', '{{ addslashes($item->description ?? '-') }}')">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover hover:scale-105 transition-transform" />
                                    </div>
                                </td>

                                <!-- Title -->
                                <td class="py-3 px-4 max-w-xs">
                                    <p class="font-bold text-on-surface truncate">{{ $item->title }}</p>
                                    <p class="text-[11px] text-on-surface-variant truncate">{{ $item->study_area }}</p>
                                </td>

                                <!-- Parameter -->
                                <td class="py-3 px-4">
                                    @if ($item->parameter === 'spl')
                                        <span class="px-2 py-0.5 rounded-full bg-secondary-container/40 text-secondary text-[10px] font-bold">SPL</span>
                                    @elseif ($item->parameter === 'tss')
                                        <span class="px-2 py-0.5 rounded-full bg-tertiary-container/30 text-[#00897B] text-[10px] font-bold">TSS</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-tertiary-container/40 text-tertiary text-[10px] font-bold">Klorofil-a</span>
                                    @endif
                                </td>

                                <!-- Year -->
                                <td class="py-3 px-4 font-bold text-on-surface font-mono">
                                    {{ $item->year }}
                                </td>

                                <!-- Status Toggle -->
                                <td class="py-3 px-4">
                                    <form method="POST" action="{{ route('admin.dataset.toggle-publish', $item->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                title="Klik untuk beralih status"
                                                class="px-2.5 py-1 rounded-full text-[10px] font-bold flex items-center gap-1 cursor-pointer transition-all {{ $item->status === 'published' ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $item->status === 'published' ? 'bg-emerald-600' : 'bg-slate-400' }}"></span>
                                            {{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                                        </button>
                                    </form>
                                </td>

                                <!-- Annual Statistic -->
                                <td class="py-3 px-4">
                                    @if ($item->annualStatistic)
                                        <div class="flex flex-col">
                                            <span class="font-bold text-on-surface text-xs font-mono">
                                                {{ number_format((float) $item->annualStatistic->value, 2) }} {{ $item->annualStatistic->unit }}
                                            </span>
                                            <span class="text-[10px] text-emerald-700 font-semibold">Terverifikasi</span>
                                        </div>
                                    @else
                                        <span class="text-[10px] text-on-surface-variant/60 italic">Hanya Peta</span>
                                    @endif
                                </td>

                                <!-- Uploader -->
                                <td class="py-3 px-4 text-on-surface-variant">
                                    <span class="block text-[11px] font-medium text-on-surface">{{ $item->uploader?->name ?? 'Admin' }}</span>
                                    <span class="block text-[10px] text-on-surface-variant/70">{{ $item->created_at?->format('d M Y, H:i') }}</span>
                                </td>

                                <!-- Actions -->
                                <td class="py-3 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <!-- View / Preview -->
                                        <button type="button"
                                                onclick="openPreviewModal('{{ addslashes($item->title) }}', '{{ $item->image_url }}', '{{ $item->parameter_label }}', '{{ $item->year }}', '{{ addslashes($item->study_area) }}', '{{ addslashes($item->description ?? '-') }}')"
                                                class="p-1.5 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container transition-colors"
                                                title="Lihat Pratinjau">
                                            <span class="material-symbols-outlined text-sm notranslate" translate="no">visibility</span>
                                        </button>

                                        <!-- Edit -->
                                        <button type="button"
                                                onclick="openEditDatasetModal({{ json_encode($item) }}, {{ json_encode($item->annualStatistic) }})"
                                                class="p-1.5 rounded-lg text-on-surface-variant hover:text-secondary hover:bg-surface-container transition-colors"
                                                title="Sunting Dataset">
                                            <span class="material-symbols-outlined text-sm notranslate" translate="no">edit</span>
                                        </button>

                                        <!-- Delete -->
                                        <button type="button"
                                                onclick="openDeleteModal('{{ route('admin.dataset.destroy', $item->id) }}', '{{ addslashes($item->title) }}')"
                                                class="p-1.5 rounded-lg text-on-surface-variant hover:text-error hover:bg-error-container/20 transition-colors"
                                                title="Hapus Dataset (Soft Delete)">
                                            <span class="material-symbols-outlined text-sm notranslate" translate="no">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-on-surface-variant">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-4xl text-outline notranslate" translate="no">folder_off</span>
                                        <span class="font-bold text-sm text-on-surface">Belum Ada Dataset Ditemukan</span>
                                        <p class="text-xs text-on-surface-variant max-w-sm">
                                            Tidak ada data yang sesuai dengan pencarian atau filter yang dipilih. Silakan klik tombol unggah untuk menambahkan dataset baru.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($datasets->hasPages())
                <div class="p-4 border-t border-outline-variant/15 flex items-center justify-between text-xs text-on-surface-variant">
                    <div>
                        Menampilkan {{ $datasets->firstItem() }}–{{ $datasets->lastItem() }} dari total {{ $datasets->total() }} dataset
                    </div>
                    <div>
                        {{ $datasets->links() }}
                    </div>
                </div>
            @endif
        </div>

        <!-- ═══════════════════════════════════════════════════════════
             5. DEDICATED SECTION: RIWAYAT DATASET (ACTIVITY LOGS)
        ═══════════════════════════════════════════════════════════ -->
        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/20 shadow-sm flex flex-col gap-4">
            <div class="flex items-center justify-between border-b border-outline-variant/15 pb-3">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary notranslate text-xl" translate="no">history</span>
                    <h3 class="text-base font-bold font-headline text-on-surface">Riwayat &amp; Audit Trail Dataset</h3>
                </div>
                <span class="text-xs text-on-surface-variant font-medium">15 Aktivitas Terbaru</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant/20 text-on-surface-variant font-semibold">
                            <th class="py-2.5 px-3">Waktu</th>
                            <th class="py-2.5 px-3">Aksi</th>
                            <th class="py-2.5 px-3">Dataset Terkait</th>
                            <th class="py-2.5 px-3">Pelaksana</th>
                            <th class="py-2.5 px-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                        @forelse ($activityLogs as $log)
                            <tr class="hover:bg-surface-container/20 transition-colors">
                                <td class="py-2.5 px-3 whitespace-nowrap text-on-surface-variant font-mono text-[11px]">
                                    {{ $log->created_at?->format('d M Y, H:i:s') }}
                                </td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                        {{ in_array($log->action, ['created', 'published'], true) ? 'bg-emerald-100 text-emerald-800' : '' }}
                                        {{ in_array($log->action, ['metadata_updated', 'image_replaced', 'statistic_updated'], true) ? 'bg-sky-100 text-sky-800' : '' }}
                                        {{ in_array($log->action, ['unpublished', 'soft_deleted'], true) ? 'bg-amber-100 text-amber-800' : '' }}">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 font-semibold text-on-surface max-w-xs truncate">
                                    {{ $log->dataset?->title ?? 'Dataset ID #' . $log->dataset_id }}
                                </td>
                                <td class="py-2.5 px-3 text-on-surface font-medium">
                                    {{ $log->user?->name ?? 'Sistem' }}
                                </td>
                                <td class="py-2.5 px-3 text-on-surface-variant text-[11px]">
                                    {{ $log->description ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-on-surface-variant italic">
                                    Belum ada catatan aktivitas administratif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- ═══════════════════════════════════════════════════════════
         MODAL 1: UNGGAH DATASET BARU
    ═══════════════════════════════════════════════════════════ -->
    <div id="add-dataset-modal" class="fixed inset-0 z-50 bg-primary/70 backdrop-blur-sm hidden items-center justify-center p-4 sm:p-6 overflow-y-auto">
        <div class="bg-surface-container-lowest max-w-3xl w-full max-h-[92vh] rounded-3xl shadow-2xl border border-outline-variant/20 flex flex-col overflow-hidden animate-in fade-in zoom-in duration-200">
            <!-- Modal Header -->
            <div class="p-5 border-b border-outline-variant/15 flex items-center justify-between bg-surface-container-low shrink-0">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary notranslate text-xl" translate="no">add_photo_alternate</span>
                    <h3 class="text-base font-bold font-headline text-on-surface">Tambah Dataset Peta Lingkungan</h3>
                </div>
                <button type="button" onclick="closeAddDatasetModal()" class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-base notranslate" translate="no">close</span>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form id="add-dataset-form" method="POST" action="{{ route('admin.dataset.store') }}" enctype="multipart/form-data" class="flex-1 overflow-y-auto p-6 flex flex-col gap-5">
                @csrf

                @if ($errors->any() && !old('_method'))
                    <div class="p-3.5 rounded-xl bg-error-container/40 border border-error/30 text-error text-xs font-semibold flex flex-col gap-1">
                        <div class="flex items-center gap-1.5 font-bold">
                            <span class="material-symbols-outlined text-sm notranslate" translate="no">error</span>
                            <span>Mohon perbaiki kesalahan berikut:</span>
                        </div>
                        <ul class="list-disc pl-5 font-normal">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Basic Metadata Section -->
                <div>
                    <h4 class="text-xs uppercase tracking-wider font-bold text-secondary mb-3">1. Informasi &amp; Parameter Spasial</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-on-surface mb-1">Judul Hasil Peta <span class="text-error">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Peta Sebaran Suhu Permukaan Laut Sangiang 2024" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Parameter Lingkungan <span class="text-error">*</span></label>
                            <select name="parameter" id="add-param-select" required onchange="handleParamChange(this.value, 'add')" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface font-medium outline-none">
                                <option value="spl" {{ old('parameter') === 'spl' ? 'selected' : '' }}>Suhu Permukaan Laut (SPL)</option>
                                <option value="tss" {{ old('parameter') === 'tss' ? 'selected' : '' }}>Total Suspended Solids (TSS)</option>
                                <option value="chlorophyll_a" {{ old('parameter') === 'chlorophyll_a' ? 'selected' : '' }}>Klorofil-a</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Tahun Pengamatan (2022–2026) <span class="text-error">*</span></label>
                            <select name="year" required class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface font-medium outline-none">
                                <option value="2022" {{ old('year') == 2022 ? 'selected' : '' }}>2022</option>
                                <option value="2023" {{ old('year', 2023) == 2023 ? 'selected' : '' }}>2023</option>
                                <option value="2024" {{ old('year') == 2024 ? 'selected' : '' }}>2024</option>
                                <option value="2025" {{ old('year') == 2025 ? 'selected' : '' }}>2025</option>
                                <option value="2026" {{ old('year') == 2026 ? 'selected' : '' }}>2026</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Wilayah Penelitian <span class="text-error">*</span></label>
                            <input type="text" name="study_area" required value="{{ old('study_area', 'Perairan sekitar Pulau Sangiang, Banten') }}" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Satuan Acuan</label>
                            <input type="text" name="unit" id="add-unit-input" value="{{ old('unit', '°C') }}" placeholder="°C / mg/L / mg/m³" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Sumber Data Citra</label>
                            <input type="text" name="source" value="{{ old('source') }}" placeholder="Contoh: Citra Satelit Sentinel-3 OLCI &amp; Copernicus" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Metode Pengolahan</label>
                            <input type="text" name="processing_method" value="{{ old('processing_method') }}" placeholder="Contoh: Interpolasi Spasial ArcGIS Raster / Citra Satelit" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-on-surface mb-1">Deskripsi Hasil Analisis</label>
                            <textarea name="description" rows="2" placeholder="Jelaskan karakteristik distribusi spasial parameter..." class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">{{ old('description') }}</textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-on-surface mb-1">Keterangan / Interpretasi Legenda</label>
                            <input type="text" name="legend_description" value="{{ old('legend_description') }}" placeholder="Contoh: Gradasi biru tua (suhu rendah) hingga merah (suhu ekstrem)" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>
                    </div>
                </div>

                <!-- File Upload & Preview Section -->
                <div class="pt-4 border-t border-outline-variant/15">
                    <h4 class="text-xs uppercase tracking-wider font-bold text-secondary mb-3">2. File Citra Peta ArcGIS (JPG / JPEG)</h4>
                    <div class="flex flex-col sm:flex-row gap-4 items-start">
                        <div class="flex-1 w-full">
                            <label class="block text-xs font-semibold text-on-surface mb-1">Pilih Citra Peta <span class="text-error">*</span></label>
                            <input type="file"
                                   name="image"
                                   id="add-image-input"
                                   required
                                   accept=".jpg,.jpeg,image/jpeg"
                                   onchange="previewUploadImage(this, 'add-image-preview')"
                                   class="w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary hover:file:bg-secondary cursor-pointer border border-outline-variant/40 rounded-xl p-1.5 bg-surface">
                            <span class="text-[11px] text-on-surface-variant/80 block mt-1">Format: JPG atau JPEG. Maksimal ukuran 15 MB. Aspek rasio asli akan dipertahankan.</span>
                        </div>
                        <div class="w-36 h-28 rounded-xl border border-outline-variant/30 bg-slate-900 overflow-hidden flex items-center justify-center shrink-0">
                            <img id="add-image-preview" src="#" alt="Preview" class="w-full h-full object-contain hidden" />
                            <span id="add-preview-placeholder" class="text-[10px] text-slate-400 text-center px-2">Pratinjau Citra</span>
                        </div>
                    </div>
                </div>

                <!-- Status Selection -->
                <div class="pt-4 border-t border-outline-variant/15">
                    <label class="block text-xs font-semibold text-on-surface mb-1">Status Publikasi <span class="text-error">*</span></label>
                    <div class="flex items-center gap-4">
                        <label class="flex items-center gap-2 text-xs text-on-surface cursor-pointer">
                            <input type="radio" name="status" value="published" {{ old('status', 'published') === 'published' ? 'checked' : '' }} class="text-primary focus:ring-secondary">
                            <span><strong>Dipublikasikan</strong> (Langsung tampil di portal pengguna)</span>
                        </label>
                        <label class="flex items-center gap-2 text-xs text-on-surface cursor-pointer">
                            <input type="radio" name="status" value="draft" {{ old('status') === 'draft' ? 'checked' : '' }} class="text-primary focus:ring-secondary">
                            <span><strong>Draft</strong> (Hanya terlihat oleh Administrator)</span>
                        </label>
                    </div>
                </div>

                <!-- Optional Annual Statistics Section -->
                <div class="pt-4 border-t border-outline-variant/15 p-4 rounded-2xl bg-surface-container/30 border border-outline-variant/20">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h4 class="text-xs uppercase tracking-wider font-bold text-secondary">3. Data Statistik untuk Grafik (Opsional)</h4>
                            <p class="text-[11px] text-on-surface-variant">Sertakan nilai numerik resmi jika tersedia dari laporan ArcGIS / analisis numerik.</p>
                        </div>
                        <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-primary">
                            <input type="checkbox" name="has_statistic" id="add-has-stat-checkbox" value="1" {{ old('has_statistic') ? 'checked' : '' }} onchange="toggleStatFields('add')" class="rounded text-primary">
                            <span>Input Statistik</span>
                        </label>
                    </div>

                    <div id="add-stat-fields" class="{{ old('has_statistic') ? 'grid' : 'hidden' }} grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                        <div>
                            <label class="block text-[11px] font-semibold text-on-surface mb-1">Nilai Rata-rata Tahunan</label>
                            <input type="number" step="any" name="statistic_value" value="{{ old('statistic_value') }}" placeholder="Contoh: 29.4" class="w-full px-3 py-1.5 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-on-surface mb-1">Satuan</label>
                            <input type="text" name="statistic_unit" id="add-stat-unit" value="{{ old('statistic_unit', '°C') }}" class="w-full px-3 py-1.5 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-on-surface mb-1">Metrik / Tipe</label>
                            <input type="text" name="statistic_type" value="mean" readonly class="w-full px-3 py-1.5 bg-surface-container border border-outline-variant/40 rounded-xl text-xs text-on-surface-variant font-mono">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-semibold text-on-surface mb-1">Catatan / Metodologi Perhitungan</label>
                            <input type="text" name="statistic_notes" value="{{ old('statistic_notes') }}" placeholder="Contoh: Rata-rata observasi spasial citra tahunan wilayah Pulau Sangiang" class="w-full px-3 py-1.5 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="pt-4 border-t border-outline-variant/15 flex items-center justify-end gap-3 shrink-0">
                    <button type="button" onclick="closeAddDatasetModal()" class="px-4 py-2 rounded-xl bg-surface-container text-on-surface text-xs font-semibold hover:bg-surface-container-high transition-colors">
                        Batal
                    </button>
                    <button type="submit" id="add-submit-btn" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold hover:bg-secondary transition-colors shadow-sm flex items-center gap-1.5 cursor-pointer">
                        <span class="material-symbols-outlined text-sm notranslate" translate="no">save</span>
                        <span id="add-submit-text">Simpan Dataset</span>
                    </button>
                </div>
            </form>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         MODAL 2: SUNTING DATASET
    ═══════════════════════════════════════════════════════════ -->
    <div id="edit-dataset-modal" class="fixed inset-0 z-50 bg-primary/70 backdrop-blur-sm hidden items-center justify-center p-4 sm:p-6 overflow-y-auto">
        <div class="bg-surface-container-lowest max-w-3xl w-full max-h-[92vh] rounded-3xl shadow-2xl border border-outline-variant/20 flex flex-col overflow-hidden animate-in fade-in zoom-in duration-200">
            <!-- Modal Header -->
            <div class="p-5 border-b border-outline-variant/15 flex items-center justify-between bg-surface-container-low shrink-0">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary notranslate text-xl" translate="no">edit</span>
                    <h3 class="text-base font-bold font-headline text-on-surface">Sunting Dataset Peta Lingkungan</h3>
                </div>
                <button type="button" onclick="closeEditDatasetModal()" class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-base notranslate" translate="no">close</span>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form id="edit-dataset-form" method="POST" action="#" enctype="multipart/form-data" class="flex-1 overflow-y-auto p-6 flex flex-col gap-5">
                @csrf
                @method('PUT')

                <div>
                    <h4 class="text-xs uppercase tracking-wider font-bold text-secondary mb-3">1. Informasi &amp; Parameter Spasial</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-on-surface mb-1">Judul Hasil Peta <span class="text-error">*</span></label>
                            <input type="text" name="title" id="edit-title" required class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Parameter Lingkungan <span class="text-error">*</span></label>
                            <select name="parameter" id="edit-param-select" required onchange="handleParamChange(this.value, 'edit')" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface font-medium outline-none">
                                <option value="spl">Suhu Permukaan Laut (SPL)</option>
                                <option value="tss">Total Suspended Solids (TSS)</option>
                                <option value="chlorophyll_a">Klorofil-a</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Tahun Pengamatan <span class="text-error">*</span></label>
                            <select name="year" id="edit-year" required class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface font-medium outline-none">
                                <option value="2022">2022</option>
                                <option value="2023">2023</option>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="2026">2026</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Wilayah Penelitian <span class="text-error">*</span></label>
                            <input type="text" name="study_area" id="edit-study-area" required class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Satuan Acuan</label>
                            <input type="text" name="unit" id="edit-unit-input" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Sumber Data Citra</label>
                            <input type="text" name="source" id="edit-source" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Metode Pengolahan</label>
                            <input type="text" name="processing_method" id="edit-processing-method" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-on-surface mb-1">Deskripsi Hasil Analisis</label>
                            <textarea name="description" id="edit-description" rows="2" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary"></textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-on-surface mb-1">Keterangan / Interpretasi Legenda</label>
                            <input type="text" name="legend_description" id="edit-legend-description" class="w-full px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Image Replacement Section -->
                <div class="pt-4 border-t border-outline-variant/15">
                    <h4 class="text-xs uppercase tracking-wider font-bold text-secondary mb-3">2. Penggantian Citra Peta (Opsional)</h4>
                    <div class="flex flex-col sm:flex-row gap-4 items-start">
                        <div class="flex-1 w-full">
                            <label class="block text-xs font-semibold text-on-surface mb-1">Pilih File Baru (Biarkan kosong jika tidak ingin mengubah citra)</label>
                            <input type="file"
                                   name="image"
                                   accept=".jpg,.jpeg,image/jpeg"
                                   onchange="previewUploadImage(this, 'edit-image-preview')"
                                   class="w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary hover:file:bg-secondary cursor-pointer border border-outline-variant/40 rounded-xl p-1.5 bg-surface">
                            <span class="text-[11px] text-on-surface-variant/80 block mt-1">Format: JPG atau JPEG. File lama hanya akan dihapus setelah perubahan berhasil disimpan.</span>
                        </div>
                        <div class="w-36 h-28 rounded-xl border border-outline-variant/30 bg-slate-900 overflow-hidden flex items-center justify-center shrink-0">
                            <img id="edit-image-preview" src="#" alt="Preview" class="w-full h-full object-contain" />
                        </div>
                    </div>
                </div>

                <!-- Status Selection -->
                <div class="pt-4 border-t border-outline-variant/15">
                    <label class="block text-xs font-semibold text-on-surface mb-1">Status Publikasi <span class="text-error">*</span></label>
                    <div class="flex items-center gap-4">
                        <label class="flex items-center gap-2 text-xs text-on-surface cursor-pointer">
                            <input type="radio" name="status" id="edit-status-published" value="published" class="text-primary focus:ring-secondary">
                            <span><strong>Dipublikasikan</strong></span>
                        </label>
                        <label class="flex items-center gap-2 text-xs text-on-surface cursor-pointer">
                            <input type="radio" name="status" id="edit-status-draft" value="draft" class="text-primary focus:ring-secondary">
                            <span><strong>Draft</strong></span>
                        </label>
                    </div>
                </div>

                <!-- Optional Annual Statistics Section -->
                <div class="pt-4 border-t border-outline-variant/15 p-4 rounded-2xl bg-surface-container/30 border border-outline-variant/20">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h4 class="text-xs uppercase tracking-wider font-bold text-secondary">3. Data Statistik Numerik Tahunan</h4>
                            <p class="text-[11px] text-on-surface-variant">Update nilai numerik resmi yang menghubungkan ke grafik tahunan.</p>
                        </div>
                        <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-primary">
                            <input type="checkbox" name="has_statistic" id="edit-has-stat-checkbox" value="1" onchange="toggleStatFields('edit')" class="rounded text-primary">
                            <span>Sertakan Statistik</span>
                        </label>
                    </div>

                    <div id="edit-stat-fields" class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                        <div>
                            <label class="block text-[11px] font-semibold text-on-surface mb-1">Nilai Rata-rata Tahunan</label>
                            <input type="number" step="any" name="statistic_value" id="edit-stat-value" class="w-full px-3 py-1.5 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-on-surface mb-1">Satuan</label>
                            <input type="text" name="statistic_unit" id="edit-stat-unit" class="w-full px-3 py-1.5 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-on-surface mb-1">Metrik / Tipe</label>
                            <input type="text" name="statistic_type" value="mean" readonly class="w-full px-3 py-1.5 bg-surface-container border border-outline-variant/40 rounded-xl text-xs text-on-surface-variant font-mono">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-semibold text-on-surface mb-1">Catatan Perhitungan</label>
                            <input type="text" name="statistic_notes" id="edit-stat-notes" class="w-full px-3 py-1.5 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                        </div>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="pt-4 border-t border-outline-variant/15 flex items-center justify-end gap-3 shrink-0">
                    <button type="button" onclick="closeEditDatasetModal()" class="px-4 py-2 rounded-xl bg-surface-container text-on-surface text-xs font-semibold hover:bg-surface-container-high transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold hover:bg-secondary transition-colors shadow-sm">
                        Perbarui Dataset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         MODAL 3: PRATINJAU PETA & DETAIL LENGKAP
    ═══════════════════════════════════════════════════════════ -->
    <div id="preview-modal" class="fixed inset-0 z-50 bg-primary/80 backdrop-blur-md hidden items-center justify-center p-4 sm:p-6" onclick="if(event.target === this) closePreviewModal()">
        <div class="bg-surface-container-lowest max-w-4xl w-full max-h-[92vh] rounded-3xl shadow-2xl border border-outline-variant/20 flex flex-col overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="p-4 border-b border-outline-variant/15 flex items-center justify-between bg-surface-container-low shrink-0">
                <div>
                    <h3 id="preview-title" class="text-base font-bold font-headline text-on-surface">Pratinjau Peta</h3>
                    <p id="preview-meta" class="text-xs text-secondary font-medium"></p>
                </div>
                <button type="button" onclick="closePreviewModal()" class="w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-base notranslate" translate="no">close</span>
                </button>
            </div>
            <div class="flex-1 overflow-auto p-4 bg-slate-950 flex items-center justify-center min-h-[380px]">
                <img id="preview-image" src="#" alt="Pratinjau Peta" class="max-w-full max-h-[65vh] object-contain rounded-lg shadow-lg" />
            </div>
            <div class="p-4 bg-surface-container-low border-t border-outline-variant/15 text-xs text-on-surface-variant flex items-center justify-between">
                <span id="preview-area">Wilayah: Perairan sekitar Pulau Sangiang</span>
                <button type="button" onclick="closePreviewModal()" class="px-4 py-1.5 rounded-xl bg-primary text-on-primary font-bold hover:bg-secondary transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         MODAL 4: KONFIRMASI HAPUS DATASET
    ═══════════════════════════════════════════════════════════ -->
    <div id="delete-modal" class="fixed inset-0 z-50 bg-primary/60 backdrop-blur-sm hidden items-center justify-center p-4">
        <div class="bg-surface-container-lowest max-w-sm w-full p-6 rounded-2xl shadow-2xl border border-outline-variant/20 flex flex-col gap-4">
            <div class="flex items-center gap-3 text-error">
                <div class="w-10 h-10 rounded-xl bg-error-container/30 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined notranslate text-xl" translate="no">delete_forever</span>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-on-surface">Konfirmasi Hapus</h3>
                    <span class="text-[11px] text-on-surface-variant">Soft Delete Database Record</span>
                </div>
            </div>
            <p class="text-xs text-on-surface-variant leading-relaxed">
                Apakah Anda yakin ingin menghapus dataset <strong id="delete-dataset-title" class="text-on-surface"></strong>? Data citra dan statistik tahunan tetap terlindungi di riwayat sistem.
            </p>
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-outline-variant/10">
                <button type="button" onclick="closeDeleteModal()" class="px-3.5 py-1.5 rounded-xl bg-surface-container text-on-surface text-xs font-semibold hover:bg-surface-container-high transition-colors">
                    Batal
                </button>
                <form id="delete-form" method="POST" action="#">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-1.5 rounded-xl bg-error text-on-error text-xs font-bold hover:bg-error/90 transition-colors shadow-sm">
                        Hapus Dataset
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         JAVASCRIPT MODAL & PREVIEW CONTROLS
    ═══════════════════════════════════════════════════════════ -->
    <script>
        function openAddDatasetModal() {
            const m = document.getElementById('add-dataset-modal');
            const btn = document.getElementById('add-submit-btn');
            const txt = document.getElementById('add-submit-text');
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-not-allowed');
                if (txt) txt.textContent = 'Simpan Dataset';
            }
            if (m) {
                m.classList.remove('hidden');
                m.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeAddDatasetModal() {
            const m = document.getElementById('add-dataset-modal');
            const btn = document.getElementById('add-submit-btn');
            const txt = document.getElementById('add-submit-text');
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-not-allowed');
                if (txt) txt.textContent = 'Simpan Dataset';
            }
            if (m) {
                m.classList.remove('flex');
                m.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function openEditDatasetModal(dataset, stat) {
            const m = document.getElementById('edit-dataset-modal');
            const form = document.getElementById('edit-dataset-form');
            if (!m || !form) return;

            form.action = `/admin/dataset/${dataset.id}`;

            document.getElementById('edit-title').value = dataset.title || '';
            document.getElementById('edit-param-select').value = dataset.parameter || 'spl';
            document.getElementById('edit-year').value = dataset.year || 2024;
            document.getElementById('edit-study-area').value = dataset.study_area || '';
            document.getElementById('edit-unit-input').value = dataset.unit || '°C';
            document.getElementById('edit-source').value = dataset.source || '';
            document.getElementById('edit-processing-method').value = dataset.processing_method || '';
            document.getElementById('edit-description').value = dataset.description || '';
            document.getElementById('edit-legend-description').value = dataset.legend_description || '';

            if (dataset.status === 'published') {
                document.getElementById('edit-status-published').checked = true;
            } else {
                document.getElementById('edit-status-draft').checked = true;
            }

            const imgPreview = document.getElementById('edit-image-preview');
            if (imgPreview && dataset.image_url) {
                imgPreview.src = dataset.image_url;
            }

            // Stat pre-population
            const hasStatCb = document.getElementById('edit-has-stat-checkbox');
            const statValue = document.getElementById('edit-stat-value');
            const statUnit  = document.getElementById('edit-stat-unit');
            const statNotes = document.getElementById('edit-stat-notes');

            if (stat && stat.value !== null && stat.value !== undefined) {
                hasStatCb.checked = true;
                statValue.value = stat.value;
                statUnit.value = stat.unit || dataset.unit || '°C';
                statNotes.value = stat.notes || '';
            } else {
                hasStatCb.checked = false;
                statValue.value = '';
                statUnit.value = dataset.unit || '°C';
                statNotes.value = '';
            }
            toggleStatFields('edit');

            m.classList.remove('hidden');
            m.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeEditDatasetModal() {
            const m = document.getElementById('edit-dataset-modal');
            if (m) {
                m.classList.remove('flex');
                m.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function openPreviewModal(title, imageUrl, paramLabel, year, studyArea, description) {
            const m = document.getElementById('preview-modal');
            if (!m) return;

            document.getElementById('preview-title').textContent = title;
            document.getElementById('preview-meta').textContent = `${paramLabel} · Tahun ${year}`;
            document.getElementById('preview-image').src = imageUrl;
            document.getElementById('preview-area').textContent = `Wilayah: ${studyArea} · Deskripsi: ${description}`;

            m.classList.remove('hidden');
            m.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closePreviewModal() {
            const m = document.getElementById('preview-modal');
            if (m) {
                m.classList.remove('flex');
                m.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function openDeleteModal(actionUrl, title) {
            const m = document.getElementById('delete-modal');
            const f = document.getElementById('delete-form');
            const t = document.getElementById('delete-dataset-title');
            if (!m || !f) return;

            f.action = actionUrl;
            if (t) t.textContent = title;

            m.classList.remove('hidden');
            m.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            const m = document.getElementById('delete-modal');
            if (m) {
                m.classList.remove('flex');
                m.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function previewUploadImage(input, previewElementId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById(previewElementId);
                    if (img) {
                        img.src = e.target.result;
                        img.classList.remove('hidden');
                    }
                    const ph = document.getElementById('add-preview-placeholder');
                    if (ph) ph.classList.add('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function handleParamChange(paramKey, mode) {
            const defaultUnits = {
                spl: '°C',
                tss: 'mg/L',
                chlorophyll_a: 'mg/m³'
            };

            const unitInput = document.getElementById(mode + '-unit-input');
            const statUnit = document.getElementById(mode + '-stat-unit');
            const u = defaultUnits[paramKey] || '';

            if (unitInput) unitInput.value = u;
            if (statUnit) statUnit.value = u;
        }

        function toggleStatFields(mode) {
            const cb = document.getElementById(mode + '-has-stat-checkbox');
            const container = document.getElementById(mode + '-stat-fields');
            if (!cb || !container) return;

            if (cb.checked) {
                container.classList.remove('hidden');
                container.classList.add('grid');
            } else {
                container.classList.add('hidden');
                container.classList.remove('grid');
            }
        }

        // Close on ESC
        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAddDatasetModal();
                closeEditDatasetModal();
                closePreviewModal();
                closeDeleteModal();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->any() && !old('_method'))
                openAddDatasetModal();
            @endif

            const addForm = document.getElementById('add-dataset-form');
            if (addForm) {
                addForm.addEventListener('submit', function() {
                    const btn = document.getElementById('add-submit-btn');
                    const txt = document.getElementById('add-submit-text');
                    if (btn && !btn.disabled) {
                        btn.disabled = true;
                        btn.classList.add('opacity-75', 'cursor-not-allowed');
                        if (txt) txt.textContent = 'Menyimpan...';
                    }
                });
            }
        });
    </script>
</x-layouts.marisel-admin>

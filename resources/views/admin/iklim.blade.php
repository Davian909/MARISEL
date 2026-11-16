<x-layouts.marisel-admin>
<div class="px-4 sm:px-6 py-6 space-y-6" x-data="{ activeTab: '{{ $activeTab ?? 'overview' }}' }">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-outline-variant/10">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-secondary-container/30 text-secondary">
                    <span class="material-symbols-outlined notranslate text-xs" translate="no">thermostat</span>
                    Administrasi Iklim &amp; Oseanografi
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                    <span class="material-symbols-outlined notranslate text-xs" translate="no">check_circle</span>
                    Terintegrasi ENSO
                </span>
            </div>
            <h1 class="text-2xl font-headline font-extrabold text-on-surface">Manajemen Data Iklim (ENSO &amp; IOD)</h1>
            <p class="text-xs text-on-surface-variant mt-0.5">
                Pengelolaan dataset variabilitas iklim global, verifikasi anomali suhu muka laut (ONI), episode El Niño / La Niña, serta jejak audit data riset.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('user.enso-iod') }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-surface-container-high hover:bg-surface-container-highest text-on-surface transition-all">
                <span class="material-symbols-outlined notranslate text-sm" translate="no">visibility</span>
                Lihat di Portal Publik
            </a>
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-900 text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined notranslate text-emerald-600 text-base" translate="no">check_circle</span>
                {{ session('success') }}
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">
                <span class="material-symbols-outlined notranslate text-sm" translate="no">close</span>
            </button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-900 text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined notranslate text-red-600 text-base" translate="no">error</span>
                {{ session('error') }}
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-red-700 hover:text-red-900">
                <span class="material-symbols-outlined notranslate text-sm" translate="no">close</span>
            </button>
        </div>
    @endif

    {{-- Navigation Tabs --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-outline-variant/10 text-xs font-bold">
        <button type="button" @click="activeTab = 'overview'"
                :class="activeTab === 'overview' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 whitespace-nowrap">
            <span class="material-symbols-outlined notranslate text-base" translate="no">dashboard</span>
            Tab A — Ringkasan &amp; KPI
        </button>
        <button type="button" @click="activeTab = 'datasets'"
                :class="activeTab === 'datasets' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 whitespace-nowrap">
            <span class="material-symbols-outlined notranslate text-base" translate="no">folder</span>
            Tab B — Dataset Iklim ENSO
        </button>
        <button type="button" @click="activeTab = 'records'"
                :class="activeTab === 'records' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 whitespace-nowrap">
            <span class="material-symbols-outlined notranslate text-base" translate="no">table_rows</span>
            Tab C — Rekam Musim (2022–2026)
        </button>
        <button type="button" @click="activeTab = 'episodes'"
                :class="activeTab === 'episodes' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 whitespace-nowrap">
            <span class="material-symbols-outlined notranslate text-base" translate="no">timeline</span>
            Tab D — Episode &amp; Asosiasi MHW
        </button>
        <button type="button" @click="activeTab = 'trash'"
                :class="activeTab === 'trash' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 whitespace-nowrap">
            <span class="material-symbols-outlined notranslate text-base" translate="no">delete</span>
            Tab E — Tempat Sampah ({{ count($deletedDatasets) }})
        </button>
        <button type="button" @click="activeTab = 'audit'"
                :class="activeTab === 'audit' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container'"
                class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 whitespace-nowrap">
            <span class="material-symbols-outlined notranslate text-base" translate="no">history</span>
            Tab F — Jejak Audit
        </button>
    </div>

    {{-- ── TAB A: RINGKASAN & KPI ────────────────────────────────────────── --}}
    <div x-show="activeTab === 'overview'" class="space-y-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm">
                <span class="text-xs font-bold text-on-surface-variant block mb-1">Total Rekam Musim Valid</span>
                <span class="text-2xl font-headline font-extrabold text-on-surface">{{ $overview['total_valid_seasons'] }}</span>
                <span class="text-[11px] text-emerald-600 font-semibold block mt-1">Cakupan Jan 2022 – Sep 2026</span>
            </div>
            <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm">
                <span class="text-xs font-bold text-red-600 block mb-1">Musim El Niño</span>
                <span class="text-2xl font-headline font-extrabold text-red-700">{{ $overview['el_nino_seasons'] }}</span>
                <span class="text-[11px] text-red-600 font-medium block mt-1">Puncak +2.5 °C (ASO 2026)</span>
            </div>
            <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm">
                <span class="text-xs font-bold text-sky-700 block mb-1">Musim La Niña</span>
                <span class="text-2xl font-headline font-extrabold text-sky-800">{{ $overview['la_nina_seasons'] }}</span>
                <span class="text-[11px] text-sky-700 font-medium block mt-1">Persisten 2022 &amp; Akhir 2025</span>
            </div>
            <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm">
                <span class="text-xs font-bold text-emerald-700 block mb-1">Musim Netral</span>
                <span class="text-2xl font-headline font-extrabold text-emerald-800">{{ $overview['netral_seasons'] }}</span>
                <span class="text-[11px] text-emerald-700 font-medium block mt-1">Kondisi Stabil Pertengahan 2024</span>
            </div>
        </div>

        {{-- Scientific Governance Notice --}}
        <div class="p-5 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 shadow-sm space-y-3">
            <h3 class="text-sm font-headline font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined notranslate text-primary text-base" translate="no">verified</span>
                Integritas &amp; Batasan Data Iklim MARISEL
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-on-surface-variant">
                <div class="p-3 bg-surface-container-low rounded-xl space-y-1">
                    <span class="font-bold text-on-surface block">Batas Akhir Data (September 2026):</span>
                    <p>Observasi resmi berakhir pada musim ASO 2026. Nilai untuk Oktober–Desember 2026 tercatat kosong (NaN) dan tidak difabrikasi demi menjaga integritas ilmiah.</p>
                </div>
                <div class="p-3 bg-surface-container-low rounded-xl space-y-1">
                    <span class="font-bold text-on-surface block">Transparansi Ketiadaan Indeks IOD/DMI:</span>
                    <p>Berkas riset tidak memuat kolom DMI. Status IOD dinyatakan sebagai <code>NOT_AVAILABLE</code> tanpa melakukan inferensi spekulatif dari data ENSO Pasifik.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── TAB B: DATASET IKLIM ENSO ─────────────────────────────────────── --}}
    <div x-show="activeTab === 'datasets'" class="space-y-4">
        <div class="bg-surface-container-lowest rounded-2xl p-5 border border-outline-variant/20 shadow-sm overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-outline-variant/30 text-on-surface-variant uppercase text-[10px] tracking-wider">
                        <th class="pb-3 font-bold">Nama Dataset</th>
                        <th class="pb-3 font-bold">Nama Berkas</th>
                        <th class="pb-3 font-bold text-center">Periode</th>
                        <th class="pb-3 font-bold text-center">Total Rekam</th>
                        <th class="pb-3 font-bold text-center">Status Validasi</th>
                        <th class="pb-3 font-bold text-center">Publikasi</th>
                        <th class="pb-3 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @foreach($datasets as $ds)
                        <tr class="hover:bg-surface-container-low transition-colors {{ $ds->trashed() ? 'opacity-60 bg-red-50/20' : '' }}">
                            <td class="py-3 font-bold text-on-surface">
                                {{ $ds->name }}
                                @if($ds->is_seeded)
                                    <span class="ml-1.5 px-2 py-0.5 rounded text-[10px] font-bold bg-secondary-container/20 text-secondary">Riset Primer</span>
                                @endif
                                @if($ds->trashed())
                                    <span class="ml-1.5 px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700">Terhapus</span>
                                @endif
                            </td>
                            <td class="py-3 text-on-surface-variant font-mono text-[11px]">{{ $ds->file_name }}</td>
                            <td class="py-3 text-center text-on-surface">{{ $ds->start_year }} – {{ $ds->end_period }}</td>
                            <td class="py-3 text-center font-bold text-on-surface">{{ $ds->monthly_records_count }}</td>
                            <td class="py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    {{ strtoupper($ds->validation_status) }}
                                </span>
                            </td>
                            <td class="py-3 text-center">
                                @if($ds->is_published)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">TERBIT</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700">DRAF</span>
                                @endif
                            </td>
                            <td class="py-3 text-right">
                                @if(!$ds->trashed())
                                    <div class="inline-flex items-center gap-1.5">
                                        <form method="POST" action="{{ route('admin.iklim.toggle-publish', $ds) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition-all {{ $ds->is_published ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' }}">
                                                {{ $ds->is_published ? 'Batal Terbit' : 'Terbitkan' }}
                                            </button>
                                        </form>

                                        @if(!$ds->is_seeded)
                                            <button type="button" onclick="confirmDeleteClimate({{ $ds->id }}, '{{ $ds->name }}')" class="p-1 rounded text-red-600 hover:bg-red-50" title="Hapus">
                                                <span class="material-symbols-outlined notranslate text-base" translate="no">delete</span>
                                            </button>
                                        @else
                                            <span class="p-1 text-gray-400 cursor-not-allowed" title="Dataset riset primer dilindungi">
                                                <span class="material-symbols-outlined notranslate text-base" translate="no">lock</span>
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('admin.iklim.restore', $ds->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-sky-100 text-sky-800 hover:bg-sky-200">
                                            Pulihkan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── TAB C: REKAM MUSIM / BULANAN ───────────────────────────────────── --}}
    <div x-show="activeTab === 'records'" class="space-y-4">
        {{-- Form Tambah Rekaman Bulanan --}}
        <div class="bg-surface-container-lowest rounded-2xl p-5 border border-outline-variant/20 shadow-sm">
            <h3 class="text-sm font-headline font-bold text-on-surface mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined notranslate text-primary text-base" translate="no">add_circle</span>
                Tambah Rekaman Iklim Bulanan
                <span class="text-[10px] font-normal text-on-surface-variant ml-2">(Hanya untuk data baru — tidak menimpa data riset)</span>
            </h3>
            @if(session('success'))
                <div class="mb-3 p-3 bg-tertiary-fixed/20 text-on-tertiary-container text-xs rounded-xl font-medium">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-3 p-3 bg-error-container/40 text-on-error-container text-xs rounded-xl font-medium">{{ session('error') }}</div>
            @endif
            <form method="POST" action="{{ route('admin.iklim.records.store') }}" class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @csrf
                <div>
                    <label class="block text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Dataset</label>
                    <select name="climate_dataset_id" required class="w-full text-xs rounded-lg border border-outline-variant/60 bg-surface px-3 py-2 focus:outline-none focus:border-primary">
                        @foreach($datasets->where('deleted_at', null) as $ds)
                            <option value="{{ $ds->id }}">{{ $ds->name ?? 'Dataset #'.$ds->id }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Tahun</label>
                    <select name="year" required class="w-full text-xs rounded-lg border border-outline-variant/60 bg-surface px-3 py-2 focus:outline-none focus:border-primary">
                        @foreach([2020,2021,2022,2023,2024,2025,2026] as $yr)
                            <option value="{{ $yr }}">{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Bulan</label>
                    <select name="month_center" required class="w-full text-xs rounded-lg border border-outline-variant/60 bg-surface px-3 py-2 focus:outline-none focus:border-primary">
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Nilai ONI (°C)</label>
                    <input type="number" name="oni_value" step="0.01" min="-4" max="4" placeholder="misal: 0.75" class="w-full text-xs rounded-lg border border-outline-variant/60 bg-surface px-3 py-2 focus:outline-none focus:border-primary">
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Nilai DMI / IOD (°C)</label>
                    <input type="number" name="iod_dmi_value" step="0.01" min="-4" max="4" placeholder="misal: 0.45" class="w-full text-xs rounded-lg border border-outline-variant/60 bg-surface px-3 py-2 focus:outline-none focus:border-primary">
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Fase ENSO</label>
                    <select name="enso_phase" class="w-full text-xs rounded-lg border border-outline-variant/60 bg-surface px-3 py-2 focus:outline-none focus:border-primary">
                        <option value="">— Pilih —</option>
                        <option value="El Niño">El Niño</option>
                        <option value="La Niña">La Niña</option>
                        <option value="Netral">Netral</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Fase IOD</label>
                    <select name="iod_phase" class="w-full text-xs rounded-lg border border-outline-variant/60 bg-surface px-3 py-2 focus:outline-none focus:border-primary">
                        <option value="">— Pilih —</option>
                        <option value="IOD Positif">IOD Positif</option>
                        <option value="IOD Negatif">IOD Negatif</option>
                        <option value="Netral">Netral</option>
                    </select>
                </div>
                <div class="col-span-2 md:col-span-3">
                    <label class="block text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider mb-1">Catatan</label>
                    <input type="text" name="notes" maxlength="500" placeholder="Catatan opsional..." class="w-full text-xs rounded-lg border border-outline-variant/60 bg-surface px-3 py-2 focus:outline-none focus:border-primary">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full py-2 px-4 bg-primary text-on-primary font-semibold text-xs rounded-lg hover:bg-primary/90 transition-all shadow-sm flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined notranslate text-sm" translate="no">save</span>
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl p-5 border border-outline-variant/20 shadow-sm overflow-x-auto space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-outline-variant/20">
                <span class="text-xs font-bold text-on-surface">Data Rekam Musim ONI (2022–2026)</span>
                <span class="text-xs text-on-surface-variant">Menampilkan {{ $monthlyRecords->firstItem() }} - {{ $monthlyRecords->lastItem() }} dari {{ $monthlyRecords->total() }} rekam</span>
            </div>

            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-outline-variant/30 text-on-surface-variant uppercase text-[10px] tracking-wider">
                        <th class="pb-2.5 font-bold">Tahun</th>
                        <th class="pb-2.5 font-bold">Kode Musim</th>
                        <th class="pb-2.5 font-bold">Nama Musim</th>
                        <th class="pb-2.5 font-bold text-center">Nilai ONI (°C)</th>
                        <th class="pb-2.5 font-bold text-center">Fase ENSO</th>
                        <th class="pb-2.5 font-bold text-center">Intensitas</th>
                        <th class="pb-2.5 font-bold">Status Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @foreach($monthlyRecords as $rec)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-2.5 font-bold text-on-surface">{{ $rec->year }}</td>
                            <td class="py-2.5 font-mono font-bold text-primary">{{ $rec->season_code }}</td>
                            <td class="py-2.5 text-on-surface-variant">{{ $rec->season_name }}</td>
                            <td class="py-2.5 text-center font-bold {{ $rec->oni_value >= 0.5 ? 'text-red-600' : ($rec->oni_value <= -0.5 ? 'text-sky-600' : 'text-emerald-600') }}">
                                @if($rec->has_data)
                                    {{ $rec->oni_value > 0 ? '+'.$rec->oni_value : $rec->oni_value }}
                                @else
                                    <span class="text-gray-400 font-normal italic">NaN (Batas Data)</span>
                                @endif
                            </td>
                            <td class="py-2.5 text-center">
                                @if(!$rec->has_data)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600">KOSONG</span>
                                @elseif($rec->enso_phase === 'El Nino')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700">El Niño</span>
                                @elseif($rec->enso_phase === 'La Nina')
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-100 text-sky-700">La Niña</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700">Netral</span>
                                @endif
                            </td>
                            <td class="py-2.5 text-center text-on-surface-variant font-medium">
                                {{ $rec->enso_intensity }}
                            </td>
                            <td class="py-2.5">
                                @if($rec->has_data)
                                    <span class="text-emerald-700 font-semibold flex items-center gap-1 text-[11px]">
                                        <span class="material-symbols-outlined notranslate text-xs" translate="no">verified</span>
                                        Terverifikasi
                                    </span>
                                @else
                                    <span class="text-amber-700 font-semibold flex items-center gap-1 text-[11px]">
                                        <span class="material-symbols-outlined notranslate text-xs" translate="no">block</span>
                                        Batas Akhir Riset
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pt-3 border-t border-outline-variant/15">
                {{ $monthlyRecords->appends(['tab' => 'records'])->links() }}
            </div>
        </div>
    </div>

    {{-- ── TAB D: EPISODE & ASOSIASI MHW ─────────────────────────────────── --}}
    <div x-show="activeTab === 'episodes'" class="space-y-4">
        <div class="bg-surface-container-lowest rounded-2xl p-5 border border-outline-variant/20 shadow-sm overflow-x-auto">
            <h3 class="text-sm font-headline font-bold text-on-surface mb-3 flex items-center gap-2">
                <span class="material-symbols-outlined notranslate text-primary text-base" translate="no">timeline</span>
                Episode ENSO Terhitung &amp; Catatan Kejadian MHW
            </h3>
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-outline-variant/30 text-on-surface-variant uppercase text-[10px] tracking-wider">
                        <th class="pb-2.5 font-bold">Fenomena</th>
                        <th class="pb-2.5 font-bold">Awal – Akhir</th>
                        <th class="pb-2.5 font-bold text-center">Durasi</th>
                        <th class="pb-2.5 font-bold text-center">Puncak</th>
                        <th class="pb-2.5 font-bold">Kategori</th>
                        <th class="pb-2.5 font-bold">Catatan Asosiasi MHW Sangiang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @foreach($overview['episodes'] as $ep)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-3 font-bold text-on-surface flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full {{ $ep->phenomenon === 'El Nino' ? 'bg-red-500' : 'bg-sky-500' }}"></span>
                                {{ $ep->phenomenon }}
                            </td>
                            <td class="py-3 text-on-surface font-medium">{{ $ep->start_period }} – {{ $ep->end_period }}</td>
                            <td class="py-3 text-center font-bold text-on-surface">{{ $ep->duration_seasons }} musim</td>
                            <td class="py-3 text-center font-bold {{ $ep->peak_value >= 0 ? 'text-red-600' : 'text-sky-600' }}">
                                {{ $ep->peak_value > 0 ? '+'.$ep->peak_value : $ep->peak_value }} °C
                            </td>
                            <td class="py-3 text-on-surface-variant font-medium">{{ $ep->intensity_category }}</td>
                            <td class="py-3 text-on-surface-variant leading-relaxed">{{ $ep->mhw_notes }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── TAB E: TEMPAT SAMPAH ─────────────────────────────────────────── --}}
    <div x-show="activeTab === 'trash'" class="space-y-4">
        <div class="bg-surface-container-lowest rounded-2xl p-5 border border-outline-variant/20 shadow-sm overflow-x-auto space-y-4">
            <h3 class="text-sm font-headline font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined notranslate text-red-600 text-base" translate="no">delete</span>
                Tempat Sampah Dataset Iklim (Soft-Deleted)
            </h3>
            @if(count($deletedDatasets) === 0)
                <div class="p-8 text-center text-on-surface-variant text-xs">
                    <span class="material-symbols-outlined notranslate text-3xl text-gray-400 block mb-2" translate="no">delete_sweep</span>
                    Tempat sampah kosong. Tidak ada dataset iklim yang dihapus.
                </div>
            @else
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="border-b border-outline-variant/30 text-on-surface-variant uppercase text-[10px] tracking-wider">
                            <th class="pb-2.5 font-bold">Nama Dataset</th>
                            <th class="pb-2.5 font-bold">Alasan Dihapus</th>
                            <th class="pb-2.5 font-bold">Waktu Dihapus</th>
                            <th class="pb-2.5 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10">
                        @foreach($deletedDatasets as $del)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="py-3 font-bold text-on-surface">{{ $del->name }}</td>
                                <td class="py-3 text-on-surface-variant">{{ $del->deletion_reason ?? 'Tidak tercatat' }}</td>
                                <td class="py-3 text-on-surface-variant">{{ $del->deleted_at?->diffForHumans() }}</td>
                                <td class="py-3 text-right">
                                    <form method="POST" action="{{ route('admin.iklim.restore', $del->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-lg text-xs font-bold bg-sky-100 text-sky-800 hover:bg-sky-200">
                                            Pulihkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- ── TAB F: JEJAK AUDIT ────────────────────────────────────────────── --}}
    <div x-show="activeTab === 'audit'" class="space-y-4">
        <div class="bg-surface-container-lowest rounded-2xl p-5 border border-outline-variant/20 shadow-sm overflow-x-auto space-y-4">
            <h3 class="text-sm font-headline font-bold text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined notranslate text-primary text-base" translate="no">history</span>
                Log Jejak Audit Data Iklim
            </h3>
            <div class="divide-y divide-outline-variant/10">
                @foreach($auditLogs as $log)
                    <div class="py-3 flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-surface-container text-on-surface">
                                    {{ strtoupper($log->action) }}
                                </span>
                                <span class="text-xs font-semibold text-on-surface">{{ $log->description }}</span>
                            </div>
                            <span class="text-[11px] text-on-surface-variant block">
                                Aktor: {{ $log->user?->name ?? 'Sistem / Seeder' }} &bull; IP: {{ $log->ip_address ?? '127.0.0.1' }}
                            </span>
                        </div>
                        <span class="text-[11px] text-on-surface-variant whitespace-nowrap">
                            {{ $log->created_at->diffForHumans() }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
</x-layouts.marisel-admin>

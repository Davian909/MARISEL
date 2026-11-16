<x-layouts.marisel-admin :title="__('Publikasi Data Admin')" breadcrumb="Publikasi Data">
    <div class="px-4 sm:px-6 py-6 flex flex-col gap-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-headline font-bold text-on-surface">Publikasi Data</h1>
                <p class="text-xs text-on-surface-variant">Kelola penerbitan laporan penelitian, buletin oseanografi, dan dokumen mitigasi kerentanan.</p>
            </div>
            <button type="button" class="px-4 py-2.5 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm flex items-center gap-2 cursor-pointer w-fit">
                <span class="material-symbols-outlined text-sm notranslate" translate="no">post_add</span>
                <span>+ Buat Publikasi Baru</span>
            </button>
        </div>

        <!-- 4 Summary KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm">
                <span class="text-xs text-on-surface-variant font-medium">Total Publikasi</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-on-surface">18</span>
                    <span class="text-xs text-secondary font-medium">Dokumen</span>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm">
                <span class="text-xs text-on-surface-variant font-medium">Terbit Aktif</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-on-surface">14</span>
                    <span class="text-xs text-on-tertiary-container font-medium">Dapat Diakses Publik</span>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm">
                <span class="text-xs text-on-surface-variant font-medium">Menunggu Verifikasi</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-on-surface">2</span>
                    <span class="text-xs text-selar-gold font-bold">Review Tim Pakar</span>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm">
                <span class="text-xs text-on-surface-variant font-medium">Draf Disimpan</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-on-surface">2</span>
                    <span class="text-xs text-outline font-medium">Belum Terbit</span>
                </div>
            </div>
        </div>

        <!-- Publication Table -->
        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-outline-variant/15 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="relative w-full sm:w-80">
                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-lg notranslate" translate="no">search</span>
                    <input type="text" placeholder="Cari judul publikasi..." class="w-full pl-10 pr-4 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface outline-none focus:border-secondary">
                </div>
                <div class="flex items-center gap-3">
                    <select class="px-3 py-2 bg-surface border border-outline-variant/40 rounded-xl text-xs text-on-surface font-medium outline-none">
                        <option value="">Semua Kategori</option>
                        <option value="Laporan Riset">Laporan Riset</option>
                        <option value="Panduan Teknis">Panduan Teknis</option>
                        <option value="Buletin Bulanan">Buletin Bulanan</option>
                    </select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant/20 text-on-surface-variant font-semibold">
                            <th class="py-3 px-4">Judul Publikasi</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Penulis / Unit</th>
                            <th class="py-3 px-4">Tanggal Rilis</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                        <tr class="hover:bg-surface-container/30 transition-colors">
                            <td class="py-3 px-4 font-bold text-on-surface">
                                Dinamika Hotspell &amp; Dampaknya terhadap Stok Selar Kuning di Selat Sunda
                            </td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded bg-secondary-container/30 text-on-secondary-container text-[10px] font-semibold">Laporan Riset</span></td>
                            <td class="py-3 px-4 text-on-surface-variant">Tim Peneliti MARISEL</td>
                            <td class="py-3 px-4 text-on-surface-variant">12 Okt 2026</td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded-full bg-tertiary-fixed/30 text-on-tertiary-container font-bold text-[10px]">Terbit</span></td>
                            <td class="py-3 px-4 text-right">
                                <button type="button" class="p-1 text-on-surface-variant hover:text-secondary"><span class="material-symbols-outlined text-sm notranslate" translate="no">visibility</span></button>
                                <button type="button" class="p-1 text-on-surface-variant hover:text-secondary"><span class="material-symbols-outlined text-sm notranslate" translate="no">edit</span></button>
                            </td>
                        </tr>
                        <tr class="hover:bg-surface-container/30 transition-colors">
                            <td class="py-3 px-4 font-bold text-on-surface">
                                Panduan Mitigasi Kerentanan Pesisir bagi Nelayan Tradisional Banten
                            </td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded bg-tertiary-container/30 text-on-tertiary-container text-[10px] font-semibold">Panduan Teknis</span></td>
                            <td class="py-3 px-4 text-on-surface-variant">DKP Prov. Banten &amp; MARISEL</td>
                            <td class="py-3 px-4 text-on-surface-variant">28 Sep 2026</td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded-full bg-tertiary-fixed/30 text-on-tertiary-container font-bold text-[10px]">Terbit</span></td>
                            <td class="py-3 px-4 text-right">
                                <button type="button" class="p-1 text-on-surface-variant hover:text-secondary"><span class="material-symbols-outlined text-sm notranslate" translate="no">visibility</span></button>
                                <button type="button" class="p-1 text-on-surface-variant hover:text-secondary"><span class="material-symbols-outlined text-sm notranslate" translate="no">edit</span></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.marisel-admin>

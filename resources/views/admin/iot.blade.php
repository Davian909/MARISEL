<x-layouts.marisel-admin :title="__('Pengukuran Lapangan & IoT')" breadcrumb="Pengukuran & IoT">
    <div class="px-4 sm:px-6 py-6 flex flex-col gap-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-headline font-bold text-on-surface">Pengukuran Lapangan &amp; IoT</h1>
                <p class="text-xs text-on-surface-variant">Monitoring status transmisi buoy, sensor perairan in-situ, dan kalibrasi parameter lingkungan.</p>
            </div>
            <button type="button" class="px-4 py-2.5 bg-primary text-on-primary text-xs font-semibold rounded-xl hover:bg-secondary transition-all shadow-sm flex items-center gap-2 cursor-pointer w-fit">
                <span class="material-symbols-outlined text-sm notranslate" translate="no">add_circle</span>
                <span>+ Daftarkan Perangkat Baru</span>
            </button>
        </div>

        <!-- 4 Device KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm">
                <span class="text-xs text-on-surface-variant font-medium">Total Buoy Aktif</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-on-surface">8 Unit</span>
                    <span class="text-xs text-on-tertiary-container font-bold">100% Online</span>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm">
                <span class="text-xs text-on-surface-variant font-medium">Suhu Rata-rata Buoy</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-on-surface">29.6 °C</span>
                    <span class="text-xs text-error font-semibold">Anomali +1.2°C</span>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm">
                <span class="text-xs text-on-surface-variant font-medium">Baterai Rata-rata</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-on-surface">94%</span>
                    <span class="text-xs text-on-tertiary-container font-medium">Solar Charging</span>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/20 shadow-sm">
                <span class="text-xs text-on-surface-variant font-medium">Transmisi Terakhir</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-on-surface">3 Menit</span>
                    <span class="text-xs text-secondary font-medium">Real-time</span>
                </div>
            </div>
        </div>

        <!-- Telemetry Table -->
        <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/20 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-outline-variant/15 flex items-center justify-between">
                <h2 class="text-sm font-bold text-on-surface">Status Perangkat Telemetri In-situ</h2>
                <span class="text-xs text-on-surface-variant">Update otomatis setiap 60 detik</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant/20 text-on-surface-variant font-semibold">
                            <th class="py-3 px-4">Nama Perangkat</th>
                            <th class="py-3 px-4">Lokasi / Grid</th>
                            <th class="py-3 px-4">Suhu Air</th>
                            <th class="py-3 px-4">Salinitas</th>
                            <th class="py-3 px-4">pH</th>
                            <th class="py-3 px-4">DO</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10 text-on-surface">
                        <tr class="hover:bg-surface-container/30 transition-colors">
                            <td class="py-3 px-4 font-bold">MARISEL-BUOY-01</td>
                            <td class="py-3 px-4 text-on-surface-variant">Sangiang Utara (Blok A-2)</td>
                            <td class="py-3 px-4 font-semibold text-error">29.8 °C</td>
                            <td class="py-3 px-4 text-on-surface-variant">33.4 PSU</td>
                            <td class="py-3 px-4 text-on-surface-variant">8.1</td>
                            <td class="py-3 px-4 text-on-surface-variant">6.4 mg/L</td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded-full bg-tertiary-fixed/30 text-on-tertiary-container font-bold text-[10px]">Aktif</span></td>
                        </tr>
                        <tr class="hover:bg-surface-container/30 transition-colors">
                            <td class="py-3 px-4 font-bold">MARISEL-BUOY-02</td>
                            <td class="py-3 px-4 text-on-surface-variant">Sangiang Timur (Blok B-3)</td>
                            <td class="py-3 px-4 font-semibold text-secondary">29.2 °C</td>
                            <td class="py-3 px-4 text-on-surface-variant">33.1 PSU</td>
                            <td class="py-3 px-4 text-on-surface-variant">8.2</td>
                            <td class="py-3 px-4 text-on-surface-variant">6.7 mg/L</td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 rounded-full bg-tertiary-fixed/30 text-on-tertiary-container font-bold text-[10px]">Aktif</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.marisel-admin>

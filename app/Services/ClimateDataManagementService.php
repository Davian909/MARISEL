<?php

namespace App\Services;

use App\Models\ClimateAuditLog;
use App\Models\ClimateDataset;
use App\Models\ClimateEnsoEpisode;
use App\Models\ClimateMonthlyRecord;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ClimateDataManagementService
{
    /**
     * Get summary KPI cards and overview for Climate Dashboard (User & Admin).
     */
    public function getOverviewStats(): array
    {
        $dataset = ClimateDataset::where('is_published', true)->latest()->first()
            ?? ClimateDataset::latest()->first();

        $query = ClimateMonthlyRecord::query();
        if ($dataset) {
            $query->where('climate_dataset_id', $dataset->id);
        }

        // Scope to 2022-2026
        $records2022_2026 = (clone $query)->whereBetween('year', [2022, 2026])->get();

        $validRecords = $records2022_2026->where('has_data', true);
        $elNinoCount = $validRecords->where('enso_phase', 'El Nino')->count();
        $laNinaCount = $validRecords->where('enso_phase', 'La Nina')->count();
        $netralCount = $validRecords->where('enso_phase', 'Netral')->count();
        $missingCount = $records2022_2026->where('has_data', false)->count();

        $episodes = ClimateEnsoEpisode::when($dataset, fn($q) => $q->where('climate_dataset_id', $dataset->id))
            ->orderBy('id')
            ->get();

        $lastRecord = $validRecords->sortByDesc(fn($r) => $r->year * 100 + $r->month_center)->first();

        $iodValid = $records2022_2026->whereNotNull('iod_dmi_value');
        $iodPositifCount = $iodValid->where('iod_phase', 'Positif')->count();
        $iodNegatifCount = $iodValid->where('iod_phase', 'Negatif')->count();
        $iodNetralCount  = $iodValid->where('iod_phase', 'Netral')->count();
        $avgDmi = $iodValid->count() > 0 ? round($iodValid->avg('iod_dmi_value'), 2) : 0;

        return [
            'dataset'               => $dataset,
            'total_valid_seasons'   => $validRecords->count(),
            'el_nino_seasons'       => $elNinoCount,
            'la_nina_seasons'       => $laNinaCount,
            'netral_seasons'        => $netralCount,
            'missing_seasons'       => $missingCount,
            'coverage_period'       => 'Januari 2022 – September 2026 (ASO)',
            'last_observation'      => $lastRecord ? ($lastRecord->season_code . ' ' . $lastRecord->year . ' (' . $lastRecord->oni_value . ' °C)') : 'N/A',
            'has_iod'               => (bool) ($dataset?->has_iod ?? true),
            'iod_status'            => $dataset?->iod_status ?? 'VERIFIED',
            'iod_notice'            => 'Data indeks Dipole Mode Index (DMI) / IOD 2020–2026 terverifikasi dari lembar kerja riset resmi. Batas observasi aktual berakhir Agustus 2026; September–Desember 2026 tidak difabrikasi.',
            'iod_positif_count'     => $iodPositifCount,
            'iod_negatif_count'     => $iodNegatifCount,
            'iod_netral_count'      => $iodNetralCount,
            'avg_dmi'               => $avgDmi,
            'episodes'              => $episodes,
        ];
    }

    /**
     * Time-series payload formatted for Chart.js / interactive line charts.
     */
    public function getTimeSeriesPayload(int $startYear = 2022, int $endYear = 2026): array
    {
        $dataset = ClimateDataset::where('is_published', true)->latest()->first()
            ?? ClimateDataset::latest()->first();

        $records = ClimateMonthlyRecord::when($dataset, fn($q) => $q->where('climate_dataset_id', $dataset->id))
            ->whereBetween('year', [$startYear, $endYear])
            ->orderBy('year')
            ->orderBy('month_center')
            ->get();

        $labels = [];
        $values = [];
        $phases = [];
        $colors = [];
        $items = [];

        foreach ($records as $r) {
            $label = $r->season_code . ' ' . $r->year;
            $labels[] = $label;
            $val = $r->has_data ? (float) $r->oni_value : null;
            $values[] = $val;
            $phases[] = $r->enso_phase;

            if (!$r->has_data) {
                $colors[] = 'rgba(156, 163, 175, 0.4)';
            } elseif ($r->oni_value >= 0.5) {
                $colors[] = '#ef4444'; // Red for El Nino
            } elseif ($r->oni_value <= -0.5) {
                $colors[] = '#0284c7'; // Blue for La Nina
            } else {
                $colors[] = '#10b981'; // Green/Neutral
            }

            $dmiVal = $r->iod_dmi_value !== null ? (float) $r->iod_dmi_value : null;
            $dmiColor = match(true) {
                $dmiVal === null       => 'rgba(156,163,175,0.4)',
                $dmiVal >= 0.4         => '#f97316',  // orange = positive IOD
                $dmiVal <= -0.4        => '#6366f1',  // indigo = negative IOD
                default                => '#94a3b8',  // slate = neutral
            };

            $items[] = [
                'year'         => $r->year,
                'season_code'  => $r->season_code,
                'label'        => $label,
                'season_name'  => $r->season_name,
                'oni_value'    => $val,
                'enso_phase'   => $r->enso_phase,
                'intensity'    => $r->enso_intensity,
                'has_data'     => $r->has_data,
                'color'        => end($colors),
                'dmi_value'    => $dmiVal,
                'iod_phase'    => $r->iod_phase ?? 'DATA_TIDAK_TERSEDIA',
                'dmi_color'    => $dmiColor,
                'month_center' => $r->month_center,
            ];
        }

        // Build IOD-specific arrays for DMI chart
        $iodLabels = [];
        $iodValues = [];
        $iodColors = [];
        $iodPhases = [];
        foreach ($items as $it) {
            $iodLabels[] = $it['label'];
            $iodValues[] = $it['dmi_value'];
            $iodColors[] = $it['dmi_color'];
            $iodPhases[] = $it['iod_phase'];
        }

        return [
            'labels'     => $labels,
            'values'     => $values,
            'phases'     => $phases,
            'colors'     => $colors,
            'records'    => $items,
            'iod_labels' => $iodLabels,
            'iod_values' => $iodValues,
            'iod_colors' => $iodColors,
            'iod_phases' => $iodPhases,
            'thresholds' => [
                'el_nino_weak'     => 0.5,
                'el_nino_moderate' => 1.0,
                'el_nino_strong'   => 1.5,
                'el_nino_very'     => 2.0,
                'la_nina_weak'     => -0.5,
                'la_nina_moderate' => -1.0,
                'la_nina_strong'   => -1.5,
                'neutral'          => 0.0,
            ],
        ];
    }

    /**
     * Annual phase distribution (counts of El Nino, La Nina, Neutral per year).
     */
    public function getAnnualPhaseDistribution(): array
    {
        $years = [2022, 2023, 2024, 2025, 2026];
        $distribution = [];
        $recordsByYear = ClimateMonthlyRecord::whereIn('year', $years)
            ->select('id', 'year', 'has_data', 'enso_phase')
            ->get()
            ->groupBy('year');

        foreach ($years as $yr) {
            $records = $recordsByYear->get($yr, collect());
            $elNino = $records->where('has_data', true)->where('enso_phase', 'El Nino')->count();
            $laNina = $records->where('has_data', true)->where('enso_phase', 'La Nina')->count();
            $netral = $records->where('has_data', true)->where('enso_phase', 'Netral')->count();
            $missing = $records->where('has_data', false)->count();

            $dominant = 'Netral';
            if ($elNino > $laNina && $elNino > $netral) {
                $dominant = 'El Nino';
            } elseif ($laNina > $elNino && $laNina > $netral) {
                $dominant = 'La Nina';
            }

            $distribution[$yr] = [
                'year'       => $yr,
                'el_nino'    => $elNino,
                'la_nina'    => $laNina,
                'netral'     => $netral,
                'missing'    => $missing,
                'total_valid'=> $elNino + $laNina + $netral,
                'dominant'   => $dominant,
            ];
        }

        return $distribution;
    }

    /**
     * Temporal cross-comparison between MHW occurrences and ENSO phases.
     * Uses strictly scientific associations without asserting causation.
     */
    public function getMhwRelationshipPayload(): array
    {
        return [
            [
                'period'               => 'Tahun 2022 (Sepanjang Tahun)',
                'enso_phase'           => 'La Nina Persisten (Multi-Year Triple Dip)',
                'oni_range'            => '-0.7 °C hingga -0.9 °C',
                'iod_phase'            => 'IOD Negatif (DMI rata-rata -0.36 s.d. -0.76 °C)',
                'thermal_condition'    => 'Suhu Permukaan Laut Dingin / Normal (28.7 °C)',
                'mhw_coincidence'      => 'Tidak Terdeteksi Kejadian Marine Heatwave Signifikan',
                'relationship_summary' => 'Kondisi La Nina + IOD Negatif secara bersamaan berasosiasi dengan upwelling aktif di Selat Sunda bagian selatan, menjaga suhu perairan tetap sejuk dan klorofil-a optimal.',
                'status_badge'         => 'TEMPORAL_ASSOCIATION',
            ],
            [
                'period'               => 'Mei 2023 – April 2024',
                'enso_phase'           => 'Super El Nino Kuat',
                'oni_range'            => '+0.5 °C hingga puncak +2.0 °C (NDJ 2023)',
                'iod_phase'            => 'IOD Positif Kuat (DMI puncak +0.65 s.d. +1.01 °C, Sep–Okt 2023)',
                'thermal_condition'    => 'Anomali Suhu Permukaan Laut Hangat Ekstrem (> 30.5 °C)',
                'mhw_coincidence'      => 'Koinsiden dengan Lonjakan Anomali Suhu & Stres Termal Perairan',
                'relationship_summary' => 'Fase puncak El Nino 2023/2024 bersamaan dengan IOD Positif kuat bertepatan secara temporal dengan periode anomali suhu hangat tertinggi dan penurunan drastis biomassa klorofil-a perairan Pulau Sangiang.',
                'status_badge'         => 'COINCIDED_WITH_MHW',
            ],
            [
                'period'               => 'Mei 2024 – Agustus 2025',
                'enso_phase'           => 'Fase Netral Berkelanjutan',
                'oni_range'            => '+0.4 °C hingga -0.4 °C',
                'iod_phase'            => 'IOD Campuran: Positif awal 2024 (+0.70°C Jan) → Netral–Negatif pertengahan 2024–2025',
                'thermal_condition'    => 'Normalisasi Rezim Termal (29.2 °C)',
                'mhw_coincidence'      => 'Meredanya Kondisi Anomali Termal Ekstrem',
                'relationship_summary' => 'Transisi menuju fase netral berasosiasi dengan pemulihan bertahap konsentrasi fitoplankton dan stabilisasi suhu rata-rata perairan. IOD mulai melemah mendukung pulihnya dinamika laut lokal.',
                'status_badge'         => 'TEMPORAL_ASSOCIATION',
            ],
            [
                'period'               => 'Mei 2026 – September 2026',
                'enso_phase'           => 'Pemanasan Cepat Menuju El Nino Kuat',
                'oni_range'            => '+0.5 °C hingga anomali tertinggi +2.5 °C (ASO 2026)',
                'iod_phase'            => 'IOD Campuran: Netral Jan–Jun (+0.29°C) → Positif Jul–Agu (+0.68°C); Sep–Des 2026 belum terobservasi',
                'thermal_condition'    => 'Stres Termal Sangat Tinggi pada Kuartal 3 2026',
                'mhw_coincidence'      => 'Lonjakan Indikator Suhu Global pada Batas Data Akhir',
                'relationship_summary' => 'Eskalasi anomali ENSO mencapai +2.5 °C pada ASO 2026 bersamaan dengan IOD berkembang menuju positif, menunjukkan tekanan pemanasan laut yang signifikan sebelum batas ketersediaan observasi September 2026.',
                'status_badge'         => 'COINCIDED_WITH_MHW',
            ],
        ];
    }

    /**
     * Generate scientific interpretation and limitation notices.
     */
    public function getScientificInterpretation(?int $selectedYear = null): array
    {
        return [
            'historical_overview' => 'Dinamika iklim 2022–September 2026 ditandai oleh fluktuasi tajam: peralihan dari La Nina persisten (2022), menuju Super El Nino kuat (2023–awal 2024), fase netral singkat (2024–2025), dan lonjakan pemanasan baru pada pertengahan 2026.',
            'scientific_boundaries' => [
                'Batas Data: Data observasi valid mencakup Januari 2022 hingga September 2026 (musim ASO). Nilai Oktober-Desember 2026 kosong dan tidak difabrikasi.',
                'Indeks IOD/DMI: Data Dipole Mode Index 2020–2026 telah diverifikasi dari lembar kerja riset resmi. Periode September–Desember 2026 belum terobservasi dan tidak difabrikasi.',
                'Hubungan Temporal vs Kausalitas: Asosiasi antara fase ENSO dan anomali termal lokal perairan Sangiang adalah korelasi temporal eksploratori, bukan bukti hubungan kausalitas tunggal.',
            ],
            'eafm_relevance' => 'Fluktuasi iklim ekstrem berdampak langsung pada stratifikasi kolom air dan upwelling, memengaruhi ketersediaan makanan bagi ikan Selar Kuning.',
            'last_updated'   => 'September 2026 (Batas Akhir Observasi)',
        ];
    }

    /**
     * Admin: Toggle publication status of a climate dataset.
     */
    public function togglePublish(ClimateDataset $dataset, User $actor): bool
    {
        $newStatus = !$dataset->is_published;
        $dataset->update([
            'is_published' => $newStatus,
            'published_at' => $newStatus ? now() : null,
            'published_by' => $newStatus ? $actor->id : null,
        ]);

        ClimateAuditLog::create([
            'climate_dataset_id' => $dataset->id,
            'user_id'            => $actor->id,
            'action'             => $newStatus ? 'publish' : 'unpublish',
            'description'        => 'Status publikasi dataset diubah menjadi ' . ($newStatus ? 'TERBIT (Published)' : 'DRAF (Unpublished)'),
            'metadata'           => ['dataset_id' => $dataset->id, 'new_status' => $newStatus],
            'ip_address'         => request()->ip() ?? '127.0.0.1',
        ]);

        return $newStatus;
    }

    /**
     * Admin: Soft-delete a climate dataset safely.
     */
    public function softDelete(ClimateDataset $dataset, string $reason, User $actor): bool
    {
        if ($dataset->is_seeded) {
            throw new \DomainException('Dataset riset primer (seeded) dilindungi dan tidak boleh dihapus.');
        }

        if ($dataset->is_published) {
            throw new \DomainException('Dataset yang sedang berstatus TERBIT harus dibatalkan publikasinya terlebih dahulu sebelum dihapus.');
        }

        $dataset->update([
            'deletion_reason' => $reason,
            'deleted_by'      => $actor->id,
        ]);

        $dataset->delete();

        ClimateAuditLog::create([
            'climate_dataset_id' => $dataset->id,
            'user_id'            => $actor->id,
            'action'             => 'soft_delete',
            'description'        => 'Dataset dipindahkan ke tempat sampah. Alasan: ' . $reason,
            'metadata'           => ['dataset_id' => $dataset->id, 'reason' => $reason],
            'ip_address'         => request()->ip() ?? '127.0.0.1',
        ]);

        return true;
    }

    /**
     * Admin: Restore a soft-deleted dataset.
     */
    public function restore(int $id, User $actor): ClimateDataset
    {
        $dataset = ClimateDataset::onlyTrashed()->findOrFail($id);
        $dataset->restore();

        $dataset->update([
            'deletion_reason' => null,
            'deleted_by'      => null,
            'is_published'    => false, // Restored datasets return as draft
        ]);

        ClimateAuditLog::create([
            'climate_dataset_id' => $dataset->id,
            'user_id'            => $actor->id,
            'action'             => 'restore',
            'description'        => 'Dataset berhasil dipulihkan dari tempat sampah sebagai DRAF (Unpublished).',
            'metadata'           => ['dataset_id' => $dataset->id],
            'ip_address'         => request()->ip() ?? '127.0.0.1',
        ]);

        return $dataset;
    }
}

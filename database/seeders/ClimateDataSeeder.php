<?php

namespace Database\Seeders;

use App\Models\ClimateAuditLog;
use App\Models\ClimateDataset;
use App\Models\ClimateEnsoEpisode;
use App\Models\ClimateMonthlyRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class ClimateDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $adminId = $admin?->id;

        $jsonRecordsPath = base_path('ai-engine/data/processed/climate_enso_records.json');
        $jsonEpisodesPath = base_path('ai-engine/data/processed/climate_enso_episodes.json');

        if (!File::exists($jsonRecordsPath)) {
            // Fallback or run script
            return;
        }

        $records = json_decode(File::get($jsonRecordsPath), true) ?? [];
        $episodes = File::exists($jsonEpisodesPath) ? json_decode(File::get($jsonEpisodesPath), true) : [];

        // 1. Create or update ClimateDataset
        $dataset = ClimateDataset::updateOrCreate(
            ['file_name' => 'Data El-nino La-nina 2022-2026.xlsx'],
            [
                'name'              => 'Data Variabilitas Iklim ENSO (El Nino / La Nina) 2022-2026',
                'file_path'         => 'ai-engine/data/raw/Data El-nino La-nina 2022-2026.xlsx',
                'climate_index'     => 'ONI',
                'data_source'       => 'NOAA CPC ERSST.v5 / Riset MARISEL',
                'start_year'        => 2022,
                'end_year'          => 2026,
                'end_period'        => 'ASO 2026 (September 2026)',
                'has_iod'           => true,
                'iod_status'        => 'VERIFIED',
                'iod_notes'         => 'Data indeks Dipole Mode Index (DMI) / IOD 2020-2026 telah diverifikasi dari lembar kerja riset Data Iod 2022-2026.xlsx. Periode Sep-Des 2026 berstatus unobserved/future.',
                'is_published'      => true,
                'is_validated'      => true,
                'validation_status' => 'verified',
                'validation_notes'  => 'Dataset telah diverifikasi: mencakup periode Januari 2022 hingga September 2026 (musim ASO). Nilai Oktober-Desember 2026 tercatat kosong/NaN sesuai batas observasi aktual.',
                'total_records'     => count($records),
                'is_seeded'         => true,
                'created_by'        => $adminId,
                'published_by'      => $adminId,
                'published_at'      => now(),
            ]
        );

        // 2. Insert monthly records
        ClimateMonthlyRecord::where('climate_dataset_id', $dataset->id)->delete();
        foreach ($records as $r) {
            ClimateMonthlyRecord::create([
                'climate_dataset_id' => $dataset->id,
                'year'               => $r['year'],
                'season_code'        => $r['season_code'],
                'raw_season_code'    => $r['raw_season_code'],
                'month_center'       => $r['month_center'],
                'season_name'        => $r['season_name'],
                'oni_value'          => $r['oni_value'],
                'oni_anomaly'        => $r['oni_anomaly'],
                'enso_phase'         => $r['enso_phase'],
                'enso_intensity'     => $r['enso_intensity'],
                'iod_dmi_value'      => $r['iod_dmi_value'],
                'iod_phase'          => $r['iod_phase'],
                'has_data'           => $r['has_data'],
                'is_verified'        => $r['is_verified'],
                'notes'              => $r['notes'],
            ]);
        }

        // 3. Insert episodes
        ClimateEnsoEpisode::where('climate_dataset_id', $dataset->id)->delete();
        foreach ($episodes as $ep) {
            ClimateEnsoEpisode::create([
                'climate_dataset_id'  => $dataset->id,
                'phenomenon'          => $ep['phenomenon'],
                'start_period'        => $ep['start_period'],
                'end_period'          => $ep['end_period'],
                'duration_seasons'    => $ep['duration_seasons'],
                'peak_value'          => $ep['peak_value'],
                'peak_period'         => $ep['peak_period'],
                'intensity_category'  => $ep['intensity_category'],
                'coincided_with_mhw'  => $ep['coincided_with_mhw'],
                'mhw_notes'           => $ep['mhw_notes'],
                'source'              => $ep['source'],
                'classification_rule' => $ep['classification_rule'],
            ]);
        }

        // 4. Log audit entry
        ClimateAuditLog::create([
            'climate_dataset_id' => $dataset->id,
            'user_id'            => $adminId,
            'action'             => 'seed_published',
            'description'        => 'Dataset ENSO 2022-2026 berhasil diinjeksi dan dipublikasikan secara otomatis dengan total ' . count($records) . ' rekam musim dan 4 episode.',
            'metadata'           => [
                'total_records'  => count($records),
                'total_episodes' => count($episodes),
                'iod_status'     => 'NOT_AVAILABLE',
                'boundary'       => 'September 2026',
            ],
            'ip_address'         => '127.0.0.1',
        ]);
    }
}

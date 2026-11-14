<?php

namespace Database\Seeders;

use App\Models\EafmManagementRecommendation;
use App\Models\FisheriesAnnualRecord;
use App\Models\FisheriesAuditLog;
use App\Models\FisheriesDataset;
use App\Models\FisheriesQuarterlyRecord;
use App\Models\FisheriesSpawningLocation;
use App\Models\FisheriesZone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class FisheriesDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $adminId = $admin?->id;

        $annualFile = base_path('ai-engine/data/processed/fisheries_annual_records.json');
        $quarterlyFile = base_path('ai-engine/data/processed/fisheries_quarterly_records.json');

        $annualRecords = File::exists($annualFile) ? json_decode(File::get($annualFile), true) : [];
        $quarterlyRecords = File::exists($quarterlyFile) ? json_decode(File::get($quarterlyFile), true) : [];

        // 1. Dataset entry
        $dataset = FisheriesDataset::updateOrCreate(
            ['file_name' => 'semua tahun (3).xlsx'],
            [
                'name'                      => 'Data Pemanfaatan Sumberdaya Ikan Selar Kuning 2022-2026',
                'file_path'                 => 'ai-engine/data/raw/semua tahun (3).xlsx',
                'source'                    => 'Dinas Kelautan dan Perikanan / Riset Penangkapan MARISEL',
                'study_area'                => 'Perairan sekitar Pulau Sangiang, Banten',
                'species'                   => 'Selar Kuning (Selaroides leptolepis)',
                'start_year'                => 2022,
                'end_year'                  => 2026,
                'is_published'              => true,
                'is_validated'              => true,
                'validation_status'         => 'verified',
                'validation_notes'          => 'Dataset pemanfaatan sumberdaya terverifikasi lengkap (2022-2026). Rekam triwulanan mencakup jumlah kapal dan produksi tangkapan. Indeks overfishing tercatat pada lembar kerja sumber.',
                'fish_size_status'          => 'INSUFFICIENT_EVIDENCE',
                'growth_overfishing_status' => 'INSUFFICIENT_EVIDENCE',
                'is_seeded'                 => true,
                'created_by'                => $adminId,
                'published_by'              => $adminId,
                'published_at'              => now(),
            ]
        );

        // 2. Annual records
        FisheriesAnnualRecord::where('fisheries_dataset_id', $dataset->id)->delete();
        foreach ($annualRecords as $ar) {
            FisheriesAnnualRecord::create([
                'fisheries_dataset_id'        => $dataset->id,
                'year'                        => $ar['year'],
                'total_catch_kg'              => $ar['total_catch_kg'],
                'total_trips'                 => $ar['total_trips'],
                // cpue_kg_per_trip = source-recorded value (backward compat with Smart Catch etc.)
                'cpue_kg_per_trip'            => $ar['cpue_kg_per_trip'],
                // CPUE reconciliation fields (added 2026-11-11)
                'cpue_source_recorded'        => $ar['cpue_source_recorded'] ?? $ar['cpue_kg_per_trip'],
                'cpue_calculated'             => $ar['cpue_calculated'] ?? null,
                'cpue_reconciliation_status'  => $ar['cpue_reconciliation_status'] ?? null,
                'cpue_method_note'            => $ar['cpue_method_note'] ?? null,
                'data_coverage_note'          => $ar['data_coverage_note'] ?? null,
                'dominant_gear'               => $ar['dominant_gear'],
                'dominant_gear_units'         => $ar['dominant_gear_units'],
                'utilization_index'           => $ar['utilization_index'],
                'utilization_status'          => $ar['utilization_status'],
                'status_label'                => $ar['status_label'],
                'evidence_quality'            => $ar['evidence_quality'],
                'growth_overfishing_evidence' => $ar['growth_overfishing_evidence'],
                'notes'                       => $ar['notes'],
            ]);
        }

        // 3. Quarterly records
        FisheriesQuarterlyRecord::where('fisheries_dataset_id', $dataset->id)->delete();
        foreach ($quarterlyRecords as $qr) {
            FisheriesQuarterlyRecord::create([
                'fisheries_dataset_id'     => $dataset->id,
                'year'                     => $qr['year'],
                'quarter'                  => $qr['quarter'],
                'quarter_label'            => $qr['quarter_label'],
                'vessel_count'             => $qr['vessel_count'],
                'catch_kg'                 => $qr['catch_kg'],
                'cpue_proxy_kg_per_vessel' => $qr['cpue_proxy_kg_per_vessel'],
                'notes'                    => $qr['notes'],
            ]);
        }

        // 4. Fishing zones around Pulau Sangiang
        $zones = [
            [
                'zone_code'              => 'ZONA-01',
                'zone_name'              => 'Zona Utara - Koridor Pelagis Selat Sunda',
                'description'            => 'Perairan terbuka bagian utara Pulau Sangiang dengan kedalaman 30-55m, merupakan koridor migrasi ikan pelagis kecil (Selaroides leptolepis) dari Laut Jawa menuju Selat Sunda.',
                'depth_range'            => '30 - 55 meter',
                'primary_gears'          => 'Pancing Bejoran, Pancing Ulur',
                'spawning_ground_status' => 'POTENTIAL',
                'spawning_evidence_type' => 'Kajian Oseanografi & Indeks Kesuburan Klorofil-a',
                'spawning_season'        => 'Mei - Agustus',
                'management_status'      => 'Zona Pemanfaatan Terbatas (Jalur II > 4 Mil)',
                'center_lat'             => -5.9320,
                'center_lon'             => 105.8450,
                'polygon_geojson'        => [
                    'type'        => 'Polygon',
                    'coordinates' => [[
                        [105.815, -5.923],
                        [105.885, -5.923],
                        [105.885, -5.942],
                        [105.815, -5.942],
                        [105.815, -5.923],
                    ]],
                ],
            ],
            [
                'zone_code'              => 'ZONA-02',
                'zone_name'              => 'Zona Timur - Tubir Karang & Alur Pelayaran',
                'description'            => 'Zona lereng terumbu karang curam (drop-off) timur Pulau Sangiang yang berbatasan langsung dengan alur pelayaran Selat Sunda. Karakteristik arus kuat dan upwelling periodik.',
                'depth_range'            => '20 - 70 meter',
                'primary_gears'          => 'Pancing Bejoran Tradisional',
                'spawning_ground_status' => 'POTENTIAL',
                'spawning_evidence_type' => 'Indikasi Pemijahan Alami Karang Tepi',
                'spawning_season'        => 'Juni - Agustus',
                'management_status'      => 'Zona Penangkapan Tradisional Ramah Lingkungan',
                'center_lat'             => -5.9520,
                'center_lon'             => 105.8750,
                'polygon_geojson'        => [
                    'type'        => 'Polygon',
                    'coordinates' => [[
                        [105.862, -5.942],
                        [105.893, -5.942],
                        [105.893, -5.970],
                        [105.862, -5.970],
                        [105.862, -5.942],
                    ]],
                ],
            ],
            [
                'zone_code'              => 'ZONA-03',
                'zone_name'              => 'Zona Selatan - Karang Cikoneng',
                'description'            => 'Perairan selatan dengan formasi batuan karang dangkal Karang Cikoneng hingga perairan dalam, kaya akan nutrien saat musim timur.',
                'depth_range'            => '15 - 45 meter',
                'primary_gears'          => 'Jaring Insang Hanyut, Pancing Ulur',
                'spawning_ground_status' => 'POTENTIAL',
                'spawning_evidence_type' => 'Data Lapangan Oseanografi Perikanan',
                'spawning_season'        => 'Juli - September',
                'management_status'      => 'Zona Pengawasan Penangkapan Ikan',
                'center_lat'             => -5.9780,
                'center_lon'             => 105.8480,
                'polygon_geojson'        => [
                    'type'        => 'Polygon',
                    'coordinates' => [[
                        [105.818, -5.970],
                        [105.885, -5.970],
                        [105.885, -5.989],
                        [105.818, -5.989],
                        [105.818, -5.970],
                    ]],
                ],
            ],
            [
                'zone_code'              => 'ZONA-04',
                'zone_name'              => 'Zona Barat - Perairan Karang & Teluk',
                'description'            => 'Perairan sisi barat pulau yang terlindung dari gelombang Samudra Hindia oleh gugusan karang barat, perairan tenang untuk operasional armada nelayan tradisional skala kecil.',
                'depth_range'            => '10 - 35 meter',
                'primary_gears'          => 'Jaring Insang Hanyut, Rawai Dasar',
                'spawning_ground_status' => 'NURSERY',
                'spawning_evidence_type' => 'Survei Habitat Ekosistem Pesisir Banten',
                'spawning_season'        => 'Sepanjang Tahun (Fase Asuhan)',
                'management_status'      => 'Zona Perlindungan Habitat Pesisir',
                'center_lat'             => -5.9550,
                'center_lon'             => 105.8230,
                'polygon_geojson'        => [
                    'type'        => 'Polygon',
                    'coordinates' => [[
                        [105.811, -5.942],
                        [105.838, -5.942],
                        [105.838, -5.970],
                        [105.811, -5.970],
                        [105.811, -5.942],
                    ]],
                ],
            ],
            [
                'zone_code'              => 'ZONA-05',
                'zone_name'              => 'Zona Konservasi Teluk Bajo & Terumbu Karang Sangiang',
                'description'            => 'Kawasan terumbu karang tepi (fringing reef) dan laguna mangrove Teluk Bajo di daratan Pulau Sangiang. Merupakan nursery ground krusial bagi juvenile ikan karang dan selar muda.',
                'depth_range'            => '1 - 18 meter',
                'primary_gears'          => 'Dilarang Penangkapan Komersial (Zona Konservasi)',
                'spawning_ground_status' => 'NURSERY',
                'spawning_evidence_type' => 'Kawasan Taman Wisata Alam (TWA) Pulau Sangiang / BKSDA Banten',
                'spawning_season'        => 'Maret - Oktober (Siklus Pengasuhan Juvenil)',
                'management_status'      => 'Zona Inti Perlindungan Ekosistem & TWA',
                'center_lat'             => -5.9550,
                'center_lon'             => 105.8500,
                'polygon_geojson'        => [
                    'type'        => 'Polygon',
                    'coordinates' => [[
                        [105.838, -5.942],
                        [105.862, -5.942],
                        [105.862, -5.970],
                        [105.838, -5.970],
                        [105.838, -5.942],
                    ]],
                ],
            ],
        ];

        foreach ($zones as $z) {
            FisheriesZone::updateOrCreate(
                ['zone_code' => $z['zone_code']],
                $z
            );
        }

        // 5. Spawning & Nursery locations
        $spawningLocations = [
            [
                'name'                      => 'Area Pemijahan Potensial Tubir Sangiang Timur',
                'zone_code'                 => 'ZONA-02',
                'latitude'                  => -5.9480,
                'longitude'                 => 105.8680,
                'location_type'             => 'POTENTIAL_SPAWNING',
                'species'                   => 'Selar Kuning (Selaroides leptolepis)',
                'verification_status'       => 'POTENTIAL',
                'evidence_source'           => 'Kajian Oseanografi Biologis Selat Sunda (BRPP / Riset Laut)',
                'evidence_details'          => 'Struktur massa air dengan gradien suhu optimal 28.5 - 29.5 C dan konsentrasi klorofil tinggi mendukung agregasi pemijahan musiman.',
                'spawning_period'           => 'Juni - Agustus',
                'management_recommendation' => 'Pengendalian intensitas penangkapan pada bulan Juni-Agustus untuk melindungi induk yang memijah.',
                'geojson_geometry'          => [
                    'type'        => 'Point',
                    'coordinates' => [105.8680, -5.9480],
                ],
            ],
            [
                'name'                      => 'Kawasan Asuhan (Nursery Ground) Teluk Bajo & Laguna Sangiang',
                'zone_code'                 => 'ZONA-05',
                'latitude'                  => -5.9540,
                'longitude'                 => 105.8520,
                'location_type'             => 'NURSERY_GROUND',
                'species'                   => 'Selar Kuning & Ikan Karang',
                'verification_status'       => 'NURSERY',
                'evidence_source'           => 'Survei Habitat Lamun & Mangrove TWA Pulau Sangiang',
                'evidence_details'          => 'Kelimpahan juvenil ikan selar muda (< 8 cm) tercatat pada vegetasi lamun Halodule pinifolia dan Enhalus acoroides.',
                'spawning_period'           => 'Sepanjang Tahun (Puncak April - Juli)',
                'management_recommendation' => 'Perlindungan ketat ekosistem padang lamun; larangan penuh terhadap alat tangkap aktif dan destruktif.',
                'geojson_geometry'          => [
                    'type'        => 'Point',
                    'coordinates' => [105.8520, -5.9540],
                ],
            ],
            [
                'name'                      => 'Area Agregasi Pemijahan Selatan Karang Cikoneng',
                'zone_code'                 => 'ZONA-03',
                'latitude'                  => -5.9810,
                'longitude'                 => 105.8500,
                'location_type'             => 'POTENTIAL_SPAWNING',
                'species'                   => 'Selar Kuning (Selaroides leptolepis)',
                'verification_status'       => 'POTENTIAL',
                'evidence_source'           => 'Laporan Oseanografi Perikanan Wilayah Banten',
                'evidence_details'          => 'Pertemuan arus Selat Sunda dan upwelling musiman menciptakan kondisi retensi larva ikan pelagis kecil.',
                'spawning_period'           => 'Juli - September',
                'management_recommendation' => 'Monitoring intensitas trip penangkapan jaring insang hanyut selama periode retensi larva ikan.',
                'geojson_geometry'          => [
                    'type'        => 'Point',
                    'coordinates' => [105.8500, -5.9810],
                ],
            ],
        ];

        FisheriesSpawningLocation::query()->delete();
        foreach ($spawningLocations as $sl) {
            FisheriesSpawningLocation::create($sl);
        }

        // 6. EAFM Management Recommendations
        $recommendations = [
            [
                'category'            => 'LOW_UTILIZATION',
                'title'               => 'Evaluasi Penyebab Tingkat Pemanfaatan Rendah (Underutilization)',
                'scope_label'         => 'RECOMMENDATIONS BASED ON AVAILABLE EAFM INDICATORS',
                'trigger_condition'   => 'Indeks pemanfaatan < 0.45 (tercatat pada 2023, 2025, 2026)',
                'indicators_used'     => ['Indeks Pemanfaatan (0.18 - 0.42)', 'Penurunan Jumlah Trip', 'Anomali Iklim El Nino'],
                'recommendation_text' => 'Mengidentifikasi akar penyebab penurunan pemanfaatan: kendala operasional armada, perubahan jalur ruaya pelagis akibat fluktuasi iklim, atau kelengkapan pencatatan logbook nelayan.',
                'action_steps'        => [
                    'Lakukan audit logbook pendaratan di TPI Cikoneng dan Anyer untuk memverifikasi pencatatan hasil tangkapan.',
                    'Evaluasi dampak kenaikan biaya operasional BBM terhadap penurunan frekuensi trip nelayan.',
                    'Hindari merekomendasikan penambahan armada penangkapan secara tergesa-gesa tanpa konfirmasi potensi lestari MSY.',
                ],
                'confidence_level'    => 'HIGH',
            ],
            [
                'category'            => 'CONTROLLED',
                'title'               => 'Pertahankan Praktik Penangkapan Berkelanjutan (Pemanfaatan Optimal)',
                'scope_label'         => 'RECOMMENDATIONS BASED ON AVAILABLE EAFM INDICATORS',
                'trigger_condition'   => 'Indeks pemanfaatan seimbang ~ 0.50 (tercatat pada tahun 2024)',
                'indicators_used'     => ['Indeks Pemanfaatan 0.50', 'Dominasi Jaring Insang Hanyut', 'Stabilitas CPUE'],
                'recommendation_text' => 'Mempertahankan kuota dan alokasi upaya penangkapan pada batas optimal saat ini, menjaga selektivitas alat tangkap ramah lingkungan.',
                'action_steps'        => [
                    'Pertahankan batasan ukuran mata jaring (mesh size) jaring insang hanyut minimal 2.0 inci.',
                    'Lanjutkan pemantauan bulanan CPUE dan indikator oseanografi perairan Sangiang.',
                    'Sosialisasikan kalender penangkapan berbasis parameter klorofil-a dan suhu permukaan laut.',
                ],
                'confidence_level'    => 'HIGH',
            ],
            [
                'category'            => 'ATTENTION_REQUIRED',
                'title'               => 'Kewaspadaan Terhadap Fluktuasi Ekstrem Hasil Tangkapan & Iklim',
                'scope_label'         => 'RECOMMENDATIONS BASED ON AVAILABLE EAFM INDICATORS',
                'trigger_condition'   => 'Penurunan drastis tangkapan > 80% dari tahun sebelumnya (e.g. 2022 -> 2023)',
                'indicators_used'     => ['Volatilitas Catch Tahunan', 'Pergeseran Musim Tangkap', 'Kejadian Anomali Suhu'],
                'recommendation_text' => 'Peningkatan frekuensi pemantauan biologi dan oseanografi untuk mengantisipasi kolaps stok lokal saat terjadi anomali iklim global.',
                'action_steps'        => [
                    'Bentuk pos pantau perikanan bersama kelompok nelayan tradisional Pulau Sangiang.',
                    'Integrasikan peringatan dini Hotspell & Lingkungan MARISEL dengan jadwal melaut nelayan.',
                    'Kaji diversifikasi target tangkapan alternatif non-pelagis saat musim paceklik selar.',
                ],
                'confidence_level'    => 'MEDIUM',
            ],
            [
                'category'            => 'OVERFISHING',
                'title'               => 'Pengendalian Upaya Penangkapan pada Indikasi Lebih Tangkap (Overfishing)',
                'scope_label'         => 'RECOMMENDATIONS BASED ON AVAILABLE EAFM INDICATORS',
                'trigger_condition'   => 'Indeks pemanfaatan > 0.60 (tercatat pada 2022 sebesar 0.65)',
                'indicators_used'     => ['Indeks Pemanfaatan 0.65', 'Tekanan Trip Tinggi (8.812 trip)', 'Konsentrasi Pancing Bejoran'],
                'recommendation_text' => 'Membatasi penambahan izin kapal baru dan mengatur rotasi daerah penangkapan untuk mencegah penurunan biomassa stok induk.',
                'action_steps'        => [
                    'Tetapkan moratorium sementara penambahan izin armada penangkapan skala menengah di perairan Sangiang.',
                    'Terapkan zonasi pembagian waktu operasional antara nelayan pancing bejoran dan jaring insang.',
                    'Kaji penetapan total allowable catch (TAC) berbasis indikator hasil pengkajian stok komprehensif.',
                ],
                'confidence_level'    => 'HIGH',
            ],
            [
                'category'            => 'GROWTH_OVERFISHING',
                'title'               => 'Verifikasi Data Ukuran Panjang Ikan & Pencegahan Growth Overfishing',
                'scope_label'         => 'RECOMMENDATIONS BASED ON AVAILABLE EAFM INDICATORS',
                'trigger_condition'   => 'Status bukti ukuran ikan: INSUFFICIENT_EVIDENCE (perlu survei panjang frekuensi)',
                'indicators_used'     => ['Data Panjang Ikan Belum Lengkap', 'Struktur Alat Tangkap', 'Kajian Biologi Referensi'],
                'recommendation_text' => 'Menginisiasi program sampling panjang frekuensi ikan selar kuning di TPI utama guna membandingkan panjang pertama kali tertangkap (Lc) terhadap panjang pertama kali matang gonad (Lm ~ 13.5 cm).',
                'action_steps'        => [
                    'Lakukan sampling biometrik ukuran panjang cagak (fork length) rutin setiap bulan.',
                    'Kaji selektivitas mata jaring insang untuk meloloskan ikan berukuran di bawah Lm (13.5 cm).',
                    'Tunda penetapan status definitif growth overfishing hingga tersedianya data time-series frekuensi panjang yang representatif.',
                ],
                'confidence_level'    => 'PROVISIONAL',
            ],
            [
                'category'            => 'SPAWNING_PROTECTION',
                'title'               => 'Perlindungan Area Pemijahan & Daerah Asuhan Juvenil (Nursery Ground)',
                'scope_label'         => 'RECOMMENDATIONS BASED ON AVAILABLE EAFM INDICATORS',
                'trigger_condition'   => 'Keberadaan ekosistem karang dan laguna Teluk Bajo / Tubir Sangiang Timur',
                'indicators_used'     => ['Peta Habitat Terumbu Karang', 'Laguna Padang Lamun', 'Musim Pemijahan (Mei - Agustus)'],
                'recommendation_text' => 'Memberlakukan penutupan musiman (seasonal closure) terbatas pada area teridentifikasi pemijahan saat puncak pemijahan dan melindungi padang lamun asuhan.',
                'action_steps'        => [
                    'Tegakkan status perlindungan ketat zona inti laguna Teluk Bajo dari segala aktivitas ekstraktif.',
                    'Sosialisasikan larangan jangkar kapal di atas terumbu karang hidup sekitar Pulau Sangiang.',
                    'Pasang mooring buoy ramah lingkungan di titik-titik labuh nelayan tradisional.',
                ],
                'confidence_level'    => 'HIGH',
            ],
        ];

        EafmManagementRecommendation::query()->delete();
        foreach ($recommendations as $rec) {
            EafmManagementRecommendation::create($rec);
        }

        // 7. Audit log
        FisheriesAuditLog::create([
            'fisheries_dataset_id' => $dataset->id,
            'user_id'              => $adminId,
            'action'               => 'seed_published',
            'description'          => 'Dataset pemanfaatan perikanan 2022-2026, 5 zona penangkapan, 3 lokasi pemijahan/asuhan, dan 6 rekomendasi EAFM berhasil diinjeksi ke basis data.',
            'metadata'             => [
                'years'            => [2022, 2023, 2024, 2025, 2026],
                'zones'            => 5,
                'spawning_points'  => 3,
                'recommendations'  => 6,
                'fish_size_status' => 'INSUFFICIENT_EVIDENCE',
            ],
            'ip_address'           => '127.0.0.1',
        ]);
    }
}

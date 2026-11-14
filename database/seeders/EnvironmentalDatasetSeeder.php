<?php

namespace Database\Seeders;

use App\Models\EnvironmentalAnnualStatistic;
use App\Models\EnvironmentalDataset;
use App\Models\EnvironmentalDatasetActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnvironmentalDatasetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN_MASTER)->first()
            ?? User::where('role', User::ROLE_ADMIN)->first()
            ?? User::first();

        if (!$admin) {
            $admin = User::create([
                'name'          => 'Admin Master MARISEL',
                'email'         => 'adminmaster@marisel.id',
                'password'      => bcrypt('AdminMaster123!'),
                'role'          => User::ROLE_ADMIN_MASTER,
                'user_category' => User::CATEGORY_ADMINISTRATOR,
                'status'        => User::STATUS_ACTIVE,
            ]);
        }

        $splMaps = [
            2022 => "https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q",
            2023 => "https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q",
            2024 => "https://lh3.googleusercontent.com/aida-public/AB6AXuCaTiRIRLPN_y5wqipX45F39u-8g6yaqwgTwxgvuX6LW-TGA-tZ6oWD5-OER3OoNqclCkp9wmL1EKOaJwEb7Wn6NsAy7LCmR_KrMZJ6AHBC7QC0dccq7vlqB1OHTUX2qU4F3xh8tZLt46tA_593UWky8R3ikJlnJheRISS2Crd1z2b_R1mL6UhY9NDCWuYgdkalwm4Hgv80DiPIEHX6fnfVSigNtUbjwuL6ktLx4Q",
            2025 => "https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg",
            2026 => "https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q",
        ];

        $klorofilMaps = [
            2022 => "https://lh3.googleusercontent.com/aida-public/AB6AXuCaTiRIRLPN_y5wqipX45F39u-8g6yaqwgTwxgvuX6LW-TGA-tZ6oWD5-OER3OoNqclCkp9wmL1EKOaJwEb7Wn6NsAy7LCmR_KrMZJ6AHBC7QC0dccq7vlqB1OHTUX2qU4F3xh8tZLt46tA_593UWky8R3ikJlnJheRISS2Crd1z2b_R1mL6UhY9NDCWuYgdkalwm4Hgv80DiPIEHX6fnfVSigNtUbjwuL6ktLx4Q",
            2023 => "https://lh3.googleusercontent.com/aida-public/AB6AXuCaTiRIRLPN_y5wqipX45F39u-8g6yaqwgTwxgvuX6LW-TGA-tZ6oWD5-OER3OoNqclCkp9wmL1EKOaJwEb7Wn6NsAy7LCmR_KrMZJ6AHBC7QC0dccq7vlqB1OHTUX2qU4F3xh8tZLt46tA_593UWky8R3ikJlnJheRISS2Crd1z2b_R1mL6UhY9NDCWuYgdkalwm4Hgv80DiPIEHX6fnfVSigNtUbjwuL6ktLx4Q",
            2024 => "https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q",
            2025 => "https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg",
            2026 => "https://lh3.googleusercontent.com/aida-public/AB6AXuCaTiRIRLPN_y5wqipX45F39u-8g6yaqwgTwxgvuX6LW-TGA-tZ6oWD5-OER3OoNqclCkp9wmL1EKOaJwEb7Wn6NsAy7LCmR_KrMZJ6AHBC7QC0dccq7vlqB1OHTUX2qU4F3xh8tZLt46tA_593UWky8R3ikJlnJheRISS2Crd1z2b_R1mL6UhY9NDCWuYgdkalwm4Hgv80DiPIEHX6fnfVSigNtUbjwuL6ktLx4Q",
        ];

        $tssMaps = [
            2022 => "https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg",
            2023 => "https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg",
            2024 => "https://lh3.googleusercontent.com/aida-public/AB6AXuCJJVSqmfvt5blYD97faoHXXccm_27gPCRxtJAQ7AJKpWfOUYKuFK-ZrAfIvJ1D4rCNEIvks7K6e5dkxGu8F7TasyUgcN5FsI3qRKo5TtfnzCju8IH3dFmV61N_Trs8Ct_0sscyWlOa3dLizVyUv8iNvbqjefHIRkixQy-ZTWSMsSeviTNYWynjFbvt8nm5Fkrdkx1ovZHAK47SQ4vxKlnmH052tPFZBs-WTnUY6Q",
            2025 => "https://lh3.googleusercontent.com/aida-public/AB6AXuCaTiRIRLPN_y5wqipX45F39u-8g6yaqwgTwxgvuX6LW-TGA-tZ6oWD5-OER3OoNqclCkp9wmL1EKOaJwEb7Wn6NsAy7LCmR_KrMZJ6AHBC7QC0dccq7vlqB1OHTUX2qU4F3xh8tZLt46tA_593UWky8R3ikJlnJheRISS2Crd1z2b_R1mL6UhY9NDCWuYgdkalwm4Hgv80DiPIEHX6fnfVSigNtUbjwuL6ktLx4Q",
            2026 => "https://lh3.googleusercontent.com/aida-public/AB6AXuDzlUwjTP_6qoxzlHiiMlxDzl2ZEb6zi3J3A-qjKvrte1VWKXpgjQnX-4HllOjy8NXig48IU5nZHNbb83QTIZDiK5YgtoxG-aXxU3o06NqvtIhKLoZCbByoafysr-3gPD89HfgEABtrk7hckB8YmNlNUzfqqCpkuI--DmqCB-ZYh34vc29DcAw9DnF5x8c8C_N5MYwwz9zUlUU1JbjwBF6liVQUrh7iOuUgJhIaEg",
        ];

        $statValues = [
            EnvironmentalDataset::PARAM_SPL => [
                2022 => ['val' => 28.60, 'notes' => 'Rata-rata tahunan baseline acuan SPL.'],
                2023 => ['val' => 28.95, 'notes' => 'Observasi harian in-situ dan citra satelit.'],
                2024 => ['val' => 29.20, 'notes' => 'Observasi rata-rata tahunan perairan Sangiang.'],
                2025 => ['val' => 29.78, 'notes' => 'Fase anomali suhu hangat teramati.'],
                2026 => ['val' => 29.45, 'notes' => 'Observasi spasial parsial s/d Oktober 2026.'],
            ],
            EnvironmentalDataset::PARAM_CHLOROPHYLL_A => [
                2022 => ['val' => 0.65, 'notes' => 'Baseline acuan konsentrasi klorofil-a.'],
                2023 => ['val' => 0.78, 'notes' => 'Konsentrasi klorofil-a rata-rata tahunan.'],
                2024 => ['val' => 1.05, 'notes' => 'Peningkatan produktivitas primer teramati.'],
                2025 => ['val' => 1.32, 'notes' => 'Puncak sebaran fitoplankton musiman.'],
                2026 => ['val' => 1.15, 'notes' => 'Observasi parsial s/d Oktober 2026.'],
            ],
            EnvironmentalDataset::PARAM_TSS => [
                2022 => ['val' => 10.40, 'notes' => 'Baseline acuan padatan tersuspensi.'],
                2023 => ['val' => 12.80, 'notes' => 'Distribusi material padatan tersuspensi rata-rata.'],
                2024 => ['val' => 22.10, 'notes' => 'Dinamika arus dan sedimentasi perairan.'],
                2025 => ['val' => 25.60, 'notes' => 'Akumulasi material tersuspensi tertinggi.'],
                2026 => ['val' => 23.40, 'notes' => 'Observasi parsial s/d Oktober 2026.'],
            ],
        ];

        $configs = [
            [
                'param'       => EnvironmentalDataset::PARAM_SPL,
                'title_pfx'   => 'Peta Suhu Permukaan Laut (SPL)',
                'unit'        => '°C',
                'maps'        => $splMaps,
                'source'      => 'Copernicus Marine Service & NOAA AVHRR',
                'proc'        => 'Pemodelan Spasial ArcGIS Raster & Validasi In-situ',
                'legend'      => 'Gradasi warna biru (26°C) hingga merah pekat (>31°C)',
                'desc'        => 'Menampilkan distribusi termal permukaan laut perairan Pulau Sangiang.',
            ],
            [
                'param'       => EnvironmentalDataset::PARAM_CHLOROPHYLL_A,
                'title_pfx'   => 'Peta Konsentrasi Klorofil-a',
                'unit'        => 'mg/m³',
                'maps'        => $klorofilMaps,
                'source'      => 'Sentinel-3 OLCI & Citra Satelit Oseanografi',
                'proc'        => 'Ekstraksi Algoritma Spektral OC4 & Pemodelan ArcGIS',
                'legend'      => 'Gradasi biru muda (konsentrasi rendah) hingga hijau pekat (tinggi)',
                'desc'        => 'Menampilkan sebaran pigmen fitoplankton sebagai indikator produktivitas primer.',
            ],
            [
                'param'       => EnvironmentalDataset::PARAM_TSS,
                'title_pfx'   => 'Peta Total Suspended Solids (TSS)',
                'unit'        => 'mg/L',
                'maps'        => $tssMaps,
                'source'      => 'Citra Satelit Landsat-8/9 OLI & Sentinel-2 MSI',
                'proc'        => 'Pemodelan Reflektansi Spektral Spasial ArcGIS',
                'legend'      => 'Gradasi biru muda (kejernihan tinggi) hingga cokelat kemerahan (kekeruhan tinggi)',
                'desc'        => 'Menampilkan distribusi material padatan tersuspensi di kolom perairan.',
            ],
        ];

        foreach ($configs as $cfg) {
            foreach ([2022, 2023, 2024, 2025, 2026] as $yr) {
                $dataset = EnvironmentalDataset::updateOrCreate(
                    [
                        'parameter' => $cfg['param'],
                        'year'      => $yr,
                    ],
                    [
                        'title'              => "{$cfg['title_pfx']} · {$yr}",
                        'period_type'        => 'annual',
                        'study_area'         => 'Perairan sekitar Pulau Sangiang, Banten',
                        'description'        => "{$cfg['desc']} Hasil pengolahan spasial tahun {$yr}.",
                        'source'             => $cfg['source'],
                        'processing_method'  => $cfg['proc'],
                        'unit'               => $cfg['unit'],
                        'legend_description' => $cfg['legend'],
                        'image_path'         => $cfg['maps'][$yr],
                        'original_filename'  => "arcgis_{$cfg['param']}_{$yr}.jpg",
                        'status'             => EnvironmentalDataset::STATUS_PUBLISHED,
                        'uploaded_by'        => $admin->id,
                        'updated_by'         => $admin->id,
                    ]
                );

                // Verified statistic
                $statInfo = $statValues[$cfg['param']][$yr];
                EnvironmentalAnnualStatistic::updateOrCreate(
                    [
                        'parameter'      => $cfg['param'],
                        'year'           => $yr,
                        'statistic_type' => 'mean',
                    ],
                    [
                        'value'             => $statInfo['val'],
                        'unit'              => $cfg['unit'],
                        'source_dataset_id' => $dataset->id,
                        'notes'             => $statInfo['notes'],
                        'verified_by'       => $admin->id,
                        'verified_at'       => now(),
                    ]
                );
            }
        }

        EnvironmentalDatasetActivityLog::create([
            'user_id'     => $admin->id,
            'action'      => 'created',
            'description' => 'Inisialisasi 15 dataset peta spasial lingkungan ArcGIS dan statistik tahunan 2022–2026.',
            'created_at'  => now(),
        ]);
    }
}

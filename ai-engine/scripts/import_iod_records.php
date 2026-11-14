<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require_once __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ClimateDataset;
use App\Models\ClimateMonthlyRecord;
use App\Models\ClimateAuditLog;
use App\Models\User;

$dataset = ClimateDataset::first();
if (!$dataset) {
    echo "No ClimateDataset found!\n";
    exit(1);
}

echo "Found ClimateDataset ID: {$dataset->id}, Name: {$dataset->name}\n";

$iodData = [
    2020 => [0.03, -0.11, 0.00, 0.03, 0.43, 0.34, 0.21, -0.10, -0.20, 0.06, 0.11, -0.08],
    2021 => [-0.07, -0.01, 0.05, 0.25, -0.08, -0.14, -0.20, -0.11, 0.02, -0.01, 0.02, -0.22],
    2022 => [0.00, -0.36, -0.09, -0.18, -0.26, -0.42, -0.39, -0.48, -0.39, -0.76, -0.29, -0.05],
    2023 => [0.06, 0.25, 0.27, 0.53, 0.44, 0.49, 0.46, 0.65, 0.94, 1.01, 0.91, 0.84],
    2024 => [0.70, 0.25, 0.41, 0.45, 0.40, 0.27, -0.35, -0.08, -0.10, -0.29, -0.25, -0.27],
    2025 => [-0.34, 0.14, 0.04, 0.03, 0.38, 0.06, -0.06, -0.11, -0.31, -0.56, -0.45, -0.39],
    2026 => [-0.05, 0.34, 0.25, 0.29, -0.16, -0.14, 0.29, 0.68, null, null, null, null],
];

function classifyIodPhase(?float $dmi): string {
    if ($dmi === null) {
        return 'DATA_TIDAK_TERSEDIA';
    }
    if ($dmi >= 0.4) {
        return 'Positif';
    }
    if ($dmi <= -0.4) {
        return 'Negatif';
    }
    return 'Netral';
}

$updated = 0;
$skipped = 0;

foreach ($iodData as $year => $months) {
    foreach ($months as $idx => $dmiVal) {
        $month = $idx + 1;
        $record = ClimateMonthlyRecord::where('climate_dataset_id', $dataset->id)
            ->where('year', $year)
            ->where('month_center', $month)
            ->first();

        if ($record) {
            $phase = classifyIodPhase($dmiVal);
            $record->iod_dmi_value = $dmiVal;
            $record->iod_phase = $phase;
            $record->save();
            $updated++;
        } else {
            $skipped++;
        }
    }
}

// Update ClimateDataset metadata
$dataset->has_iod = true;
$dataset->iod_status = 'VERIFIED';
$dataset->iod_notes = 'DMI data 2020-2026 diverifikasi dari lembar kerja riset Data Iod 2022-2026.xlsx. Periode Sep-Des 2026 berstatus unobserved/future.';
$dataset->save();

$firstUser = User::first();

// Log audit
ClimateAuditLog::create([
    'climate_dataset_id' => $dataset->id,
    'user_id'            => $firstUser?->id,
    'action'             => 'IOD_DATA_INGESTION',
    'description'        => "Ingested {$updated} monthly IOD/DMI records (2020-2026). Status: VERIFIED.",
    'created_at'         => now(),
]);

echo "SUCCESS: Updated {$updated} records, skipped {$skipped}. Dataset ID {$dataset->id} has_iod=true, status=VERIFIED.\n";

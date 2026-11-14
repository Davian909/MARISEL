<?php

namespace App\Services;

use App\Models\EnvironmentalAnnualStatistic;
use App\Models\EnvironmentalDataset;
use App\Models\EnvironmentalDatasetActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EnvironmentalAnnualStatisticsService
{
    /**
     * Get chart statistics payload for Hotspell Line and Bar Charts (2022–2026).
     *
     * @return array<string, array{
     *     has_data: bool,
     *     unit: string,
     *     statistic_type: string,
     *     years: array<int, array{
     *         value: float|null,
     *         formatted: string,
     *         available: bool,
     *         notes: string|null
     *     }>
     * }>
     */
    public function getChartData(): array
    {
        $years = [2022, 2023, 2024, 2025, 2026];
        $parameters = [
            'spl'         => [
                'db_param'     => EnvironmentalDataset::PARAM_SPL,
                'default_unit' => '°C',
            ],
            'klorofil'    => [
                'db_param'     => EnvironmentalDataset::PARAM_CHLOROPHYLL_A,
                'default_unit' => 'mg/m³',
            ],
            'tss'         => [
                'db_param'     => EnvironmentalDataset::PARAM_TSS,
                'default_unit' => 'mg/L',
            ],
        ];

        $result = [];
        $dbParams = array_column($parameters, 'db_param');
        $allStats = EnvironmentalAnnualStatistic::whereIn('parameter', $dbParams)
            ->whereIn('year', $years)
            ->where('statistic_type', 'mean')
            ->get()
            ->groupBy('parameter');

        foreach ($parameters as $alias => $meta) {
            $stats = $allStats->get($meta['db_param'], collect())->keyBy('year');

            $unit = $stats->first()?->unit ?? $meta['default_unit'];
            $hasData = $stats->isNotEmpty();

            $yearData = [];
            foreach ($years as $y) {
                $stat = $stats->get($y);
                if ($stat !== null) {
                    $val = (float) $stat->value;
                    $yearData[$y] = [
                        'value'     => $val,
                        'formatted' => number_format($val, 2) . ' ' . $unit,
                        'available' => true,
                        'notes'     => $stat->notes,
                    ];
                } else {
                    $yearData[$y] = [
                        'value'     => null,
                        'formatted' => '—',
                        'available' => false,
                        'notes'     => null,
                    ];
                }
            }

            $result[$alias] = [
                'has_data'       => $hasData,
                'unit'           => $unit,
                'statistic_type' => 'mean',
                'years'          => $yearData,
            ];
        }

        return $result;
    }

    /**
     * Store or update verified annual statistic safely with audit log.
     */
    public function saveStatistic(
        string $parameter,
        int $year,
        float $value,
        string $unit,
        ?int $sourceDatasetId = null,
        ?string $notes = null,
        ?User $user = null,
        string $statisticType = 'mean'
    ): EnvironmentalAnnualStatistic {
        return DB::transaction(function () use (
            $parameter,
            $year,
            $value,
            $unit,
            $sourceDatasetId,
            $notes,
            $user,
            $statisticType
        ) {
            $existing = EnvironmentalAnnualStatistic::where('parameter', $parameter)
                ->where('year', $year)
                ->where('statistic_type', $statisticType)
                ->first();

            $oldValues = $existing ? $existing->toArray() : null;

            $stat = EnvironmentalAnnualStatistic::updateOrCreate(
                [
                    'parameter'      => $parameter,
                    'year'           => $year,
                    'statistic_type' => $statisticType,
                ],
                [
                    'value'             => $value,
                    'unit'              => $unit,
                    'source_dataset_id' => $sourceDatasetId,
                    'notes'             => $notes,
                    'verified_by'       => $user?->id,
                    'verified_at'       => now(),
                ]
            );

            // Audit log
            EnvironmentalDatasetActivityLog::create([
                'dataset_id'  => $sourceDatasetId,
                'user_id'     => $user?->id,
                'action'      => 'statistic_updated',
                'description' => "Statistik tahunan {$parameter} tahun {$year} diperbarui menjadi {$value} {$unit}.",
                'old_values'  => $oldValues,
                'new_values'  => $stat->toArray(),
                'created_at'  => now(),
            ]);

            return $stat;
        });
    }
}

<?php

namespace App\Services;

use App\Models\EnvironmentalAnnualStatistic;
use App\Models\EnvironmentalDataset;

class EnvironmentalDatasetSummaryService
{
    /**
     * Calculate all five dynamic summary cards.
     *
     * @return array{
     *     total_datasets: int,
     *     total_spl: int,
     *     total_tss: int,
     *     total_chlorophyll_a: int,
     *     annual_changes: array<string, array{
     *         parameter_key: string,
     *         parameter_label: string,
     *         unit: string,
     *         comparisons: array<string, array{
     *             from_year: int,
     *             to_year: int,
     *             from_val: float|null,
     *             to_val: float|null,
     *             pct_change: float|null,
     *             direction: string,
     *             formatted: string
     *         }>
     *     }>
     * }
     */
    public function getSummaryCards(): array
    {
        // Cards 1-4: Actual database counts of non-deleted map datasets
        $totalDatasets = EnvironmentalDataset::count();
        $totalSpl = EnvironmentalDataset::where('parameter', EnvironmentalDataset::PARAM_SPL)->count();
        $totalTss = EnvironmentalDataset::where('parameter', EnvironmentalDataset::PARAM_TSS)->count();
        $totalChlorophyllA = EnvironmentalDataset::where('parameter', EnvironmentalDataset::PARAM_CHLOROPHYLL_A)->count();

        // Card 5: Annual Percentage Changes per parameter (SPL, TSS, Klorofil-a)
        $annualChanges = [
            EnvironmentalDataset::PARAM_SPL => $this->calculateParameterAnnualChange(
                EnvironmentalDataset::PARAM_SPL,
                'Suhu Permukaan Laut (SPL)',
                '°C'
            ),
            EnvironmentalDataset::PARAM_TSS => $this->calculateParameterAnnualChange(
                EnvironmentalDataset::PARAM_TSS,
                'Total Suspended Solids (TSS)',
                'mg/L'
            ),
            EnvironmentalDataset::PARAM_CHLOROPHYLL_A => $this->calculateParameterAnnualChange(
                EnvironmentalDataset::PARAM_CHLOROPHYLL_A,
                'Klorofil-a',
                'mg/m³'
            ),
        ];

        return [
            'total_datasets'      => $totalDatasets,
            'total_spl'           => $totalSpl,
            'total_tss'           => $totalTss,
            'total_chlorophyll_a' => $totalChlorophyllA,
            'annual_changes'      => $annualChanges,
        ];
    }

    /**
     * Calculate consecutive annual percentage comparisons for a specific parameter.
     */
    protected function calculateParameterAnnualChange(string $parameter, string $label, string $defaultUnit): array
    {
        // Load verified statistics for 2022-2026 ordered by year
        $stats = EnvironmentalAnnualStatistic::where('parameter', $parameter)
            ->whereIn('year', [2022, 2023, 2024, 2025, 2026])
            ->where('statistic_type', 'mean')
            ->get()
            ->keyBy('year');

        $unit = $stats->first()?->unit ?? $defaultUnit;

        // Consecutive periods: 2022->2023, 2023->2024, 2024->2025, 2025->2026
        $periods = [
            ['from' => 2022, 'to' => 2023],
            ['from' => 2023, 'to' => 2024],
            ['from' => 2024, 'to' => 2025],
            ['from' => 2025, 'to' => 2026],
        ];

        $comparisons = [];

        foreach ($periods as $p) {
            $fromStat = $stats->get($p['from']);
            $toStat   = $stats->get($p['to']);

            $fromVal = $fromStat ? (float) $fromStat->value : null;
            $toVal   = $toStat ? (float) $toStat->value : null;

            $pctChange = null;
            $direction = 'unavailable';
            $formatted = '—';

            if ($fromVal !== null && $toVal !== null) {
                // Ensure same unit before comparing
                if ($fromStat->unit === $toStat->unit) {
                    if (abs($fromVal) > 0.000001) {
                        $diff = $toVal - $fromVal;
                        $pctChange = round(($diff / abs($fromVal)) * 100, 2);

                        if ($pctChange > 0) {
                            $direction = 'increase';
                            $formatted = '+' . number_format($pctChange, 2) . '%';
                        } elseif ($pctChange < 0) {
                            $direction = 'decrease';
                            $formatted = number_format($pctChange, 2) . '%';
                        } else {
                            $direction = 'neutral';
                            $formatted = '0.00%';
                        }
                    }
                }
            }

            $key = $p['from'] . '-' . $p['to'];
            $comparisons[$key] = [
                'from_year'  => $p['from'],
                'to_year'    => $p['to'],
                'from_val'   => $fromVal,
                'to_val'     => $toVal,
                'pct_change' => $pctChange,
                'direction'  => $direction,
                'formatted'  => $formatted,
            ];
        }

        return [
            'parameter_key'   => $parameter,
            'parameter_label' => $label,
            'unit'            => $unit,
            'comparisons'     => $comparisons,
        ];
    }
}

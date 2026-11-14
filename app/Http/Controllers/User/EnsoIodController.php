<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ClimateMonthlyRecord;
use App\Services\ClimateDataManagementService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnsoIodController extends Controller
{
    public function __construct(
        protected ClimateDataManagementService $climateService = new ClimateDataManagementService()
    ) {}

    /**
     * Display User-facing ENSO & IOD Climate Variability page (/enso-iod).
     */
    public function index(Request $request): View
    {
        $startYear = (int) $request->input('start_year', 2022);
        $endYear   = (int) $request->input('end_year', 2026);

        // Clamp years to valid observation period
        $startYear = max(2020, min(2026, $startYear));
        $endYear   = max($startYear, min(2026, $endYear));

        $stats          = $this->climateService->getOverviewStats();
        $timeSeries     = $this->climateService->getTimeSeriesPayload($startYear, $endYear);
        $distribution   = $this->climateService->getAnnualPhaseDistribution();
        $mhwRelations   = $this->climateService->getMhwRelationshipPayload();
        $interpretation = $this->climateService->getScientificInterpretation();

        // IOD annual summary (2020-2026) for DMI chart - single batch query
        $iodAnnualSummary = [];
        $iodYears = [2020, 2021, 2022, 2023, 2024, 2025, 2026];
        $allIodRecords = ClimateMonthlyRecord::whereIn('year', $iodYears)
            ->select('id', 'year', 'month_center', 'iod_dmi_value', 'iod_phase')
            ->get()
            ->groupBy('year');

        foreach ($iodYears as $yr) {
            $records = $allIodRecords->get($yr, collect());
            $validDmiRecords = $records->whereNotNull('iod_dmi_value');
            $avgDmi = $validDmiRecords->isNotEmpty() ? round($validDmiRecords->avg('iod_dmi_value'), 2) : null;
            $dominant = 'Netral';
            if ($avgDmi !== null) {
                if ($avgDmi >= 0.4) {
                    $dominant = 'Positif';
                } elseif ($avgDmi <= -0.4) {
                    $dominant = 'Negatif';
                }
            }

            $byMonth = $records->keyBy('month_center');
            $monthlyDmi = [];
            for ($m = 1; $m <= 12; $m++) {
                $rec = $byMonth->get($m);
                $monthlyDmi[] = [
                    'month'     => $m,
                    'dmi_value' => $rec?->iod_dmi_value,
                    'iod_phase' => $rec?->iod_phase ?? 'DATA_TIDAK_TERSEDIA',
                ];
            }
            $iodAnnualSummary[$yr] = [
                'year'       => $yr,
                'avg_dmi'    => $avgDmi,
                'dominant'   => $dominant,
                'monthly'    => $monthlyDmi,
                'observed'   => $yr < 2026 || ($yr === 2026 && $validDmiRecords->isNotEmpty()),
            ];
        }

        return view('user.enso-iod', [
            'stats'            => $stats,
            'timeSeries'       => $timeSeries,
            'distribution'     => $distribution,
            'mhwRelations'     => $mhwRelations,
            'interpretation'   => $interpretation,
            'startYear'        => $startYear,
            'endYear'          => $endYear,
            'iodAnnualSummary' => $iodAnnualSummary,
        ]);
    }
}

<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\EnvironmentalAnnualStatisticsService;
use App\Services\EnvironmentalDatasetService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotspellController extends Controller
{
    public function __construct(
        protected EnvironmentalDatasetService $datasetService = new EnvironmentalDatasetService(),
        protected EnvironmentalAnnualStatisticsService $statsService = new EnvironmentalAnnualStatisticsService()
    ) {}

    /**
     * Display user-facing Hotspell & Lingkungan page with published ArcGIS maps
     * and verified annual statistics for Line and Bar Charts (2022–2026).
     */
    public function index(Request $request): View
    {
        $publishedMaps   = $this->datasetService->getPublishedExplorerMaps();
        $chartStatistics = $this->statsService->getChartData();

        return view('user.hotspell', [
            'publishedMaps'   => $publishedMaps,
            'chartStatistics' => $chartStatistics,
        ]);
    }
}

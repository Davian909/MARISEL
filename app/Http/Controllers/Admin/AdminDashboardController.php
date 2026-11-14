<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClimateMonthlyRecord;
use App\Models\EnvironmentalAnnualStatistic;
use App\Models\EnvironmentalDataset;
use App\Models\ForecastRun;
use App\Models\SpatialDataset;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the MARISEL administrator dashboard with real database metrics.
     */
    public function index(): View
    {
        $totalUsers = User::count();
        $totalDatasets = EnvironmentalDataset::count() + SpatialDataset::count();
        $climateRecords = ClimateMonthlyRecord::count();
        $forecastRuns = ForecastRun::count();

        // Real environmental annual statistics from database (2022-2026)
        $annualStats = EnvironmentalAnnualStatistic::orderBy('year')->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalDatasets',
            'climateRecords',
            'forecastRuns',
            'annualStats'
        ));
    }
}

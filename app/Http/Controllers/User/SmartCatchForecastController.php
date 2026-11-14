<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\SmartCatchForecastService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for the Smart Catch Forecast AI Analytical Dashboard.
 *
 * Provides structured analytical outputs, quarterly CPUE forecasts for 2027,
 * multi-model comparisons, scenario sensitivity evaluations, and empirical validation
 * metrics for yellowstripe scad (ikan selar kuning) fisheries.
 */
class SmartCatchForecastController extends Controller
{
    public function __construct(
        protected SmartCatchForecastService $forecastService = new SmartCatchForecastService()
    ) {}

    /**
     * Display the Smart Catch Forecast analytical dashboard.
     */
    public function index(Request $request): View
    {
        $selectedYear     = (string) $request->input('year', '2027');
        $selectedScenario = (string) $request->input('scenario', 'Scenario_A');

        $availableYears     = $this->forecastService->getAvailableForecastYears();
        $availableScenarios = $this->forecastService->getAvailableScenarios();

        // Validate selected scenario, fallback to Scenario_A if unknown
        if (! array_key_exists($selectedScenario, $availableScenarios)) {
            $selectedScenario = 'Scenario_A';
        }

        // Load AI payloads (preferring active published version, with fallback to Task 5.3.2 payloads)
        $forecastPayloads = $this->forecastService->getEffectivePayloads((int) $selectedYear);
        $selectedCards    = $this->forecastService->getQuarterlyCardsForScenario($selectedScenario);

        // Retain backward compatibility with previous interface parameters
        $period             = (string) $request->input('period', '30d');
        $location           = (string) $request->input('location', 'all');
        $availablePeriods   = $this->forecastService->getAvailablePeriods();
        $availableLocations = $this->forecastService->getAvailableLocations();
        $modelOutputs       = $this->forecastService->getModelOutputs($period, $location);

        return view('user.smart-catch', compact(
            'selectedYear',
            'selectedScenario',
            'availableYears',
            'availableScenarios',
            'forecastPayloads',
            'selectedCards',
            'period',
            'location',
            'availablePeriods',
            'availableLocations',
            'modelOutputs'
        ));
    }
}


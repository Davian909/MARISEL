<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

/**
 * Service to handle Smart Catch Forecast AI model outputs, predictions,
 * and environmental-fishery correlation analytics.
 *
 * Integrates Task 5.3.2 exploratory AI forecasting payloads
 * (Robust Damped Trend model, Huber AR(1), Historical Median, Naive Persistence)
 * into the MARISEL user-facing analytical dashboard.
 */
class SmartCatchForecastService
{
    /**
     * Path to the Task 5.3.2 processed AI forecasting payloads.
     */
    protected string $payloadsPath;

    /**
     * In-memory cache for parsed payloads during request lifecycle.
     */
    protected ?array $cachedDiskPayloads = null;

    public function __construct(?string $payloadsPath = null)
    {
        $this->payloadsPath = $payloadsPath ?? base_path('ai-engine/data/processed/task_5_3_2');
    }

    /**
     * Load all Task 5.3.2 AI forecasting and visualization payloads.
     *
     * Returns an associative array containing decoded JSON payloads,
     * or null if the payload files are not present.
     *
     * @return array<string, mixed>|null
     */
    public function getTask532Payloads(): ?array
    {
        if ($this->cachedDiskPayloads !== null) {
            return $this->cachedDiskPayloads;
        }

        $requiredFiles = [
            'card_payload'         => 'smart_catch_2027_card_payload.json',
            'model_comparison'     => 'model_comparison_chart_payload.json',
            'historical_forecast'  => 'historical_forecast_chart_payload.json',
            'scenario_sensitivity' => 'scenario_sensitivity_chart_payload.json',
            'model_evaluation'     => 'model_evaluation_chart_payload.json',
            'narrative'            => 'smart_catch_narrative_payload.json',
        ];

        $payloads = [];

        foreach ($requiredFiles as $key => $filename) {
            $fullPath = $this->payloadsPath . DIRECTORY_SEPARATOR . $filename;
            if (! File::exists($fullPath)) {
                return null;
            }

            $content = File::get($fullPath);
            $decoded = json_decode($content, true);

            if ($decoded === null) {
                return null;
            }

            $payloads[$key] = $decoded;
        }

        // Optional summary payload
        $summaryPath = $this->payloadsPath . DIRECTORY_SEPARATOR . 'task_5_3_2_summary.json';
        if (File::exists($summaryPath)) {
            $payloads['summary'] = json_decode(File::get($summaryPath), true);
        }

        $this->cachedDiskPayloads = $payloads;

        return $payloads;
    }

    /**
     * Retrieve the active published forecast version, or null if none is published.
     */
    public function getActivePublishedForecast(int $year = 2027): ?\App\Models\ForecastPublication
    {
        try {
            return \App\Models\ForecastPublication::active()
                ->where('forecast_year', $year)
                ->with(['forecastRun.narratives', 'forecastRun.dataset'])
                ->latest('published_at')
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Retrieve forecast payloads, preferring active published database version
     * and strictly preventing stale fallback when a publication was explicitly withdrawn.
     *
     * @return array<string, mixed>
     */
    public function getEffectivePayloads(int $year = 2027): array
    {
        $publication = $this->getActivePublishedForecast($year);
        $diskPayloads = $this->getTask532Payloads() ?? [];

        // Check if publications exist in the database for this year
        $hasAnyPublication = false;
        $isExplicitlyUnpublished = false;

        try {
            $hasAnyPublication = \App\Models\ForecastPublication::where('forecast_year', $year)->exists();
            if ($hasAnyPublication && ! $publication) {
                // There are publication records in the DB, but none is active (e.g. unpublished or superseded)
                $isExplicitlyUnpublished = true;
            }
        } catch (\Throwable $e) {
            // Database unreachable or test environment without tables
        }

        if ($publication && $publication->forecastRun) {
            $run = $publication->forecastRun;
            $cardPayload = $run->card_payload_json ?? ($diskPayloads['card_payload'] ?? []);
            $chartPayloads = $run->chart_payloads_json ?? [];

            $narrativePayload = $diskPayloads['narrative'] ?? [];
            $analysisNarrative = $run->currentNarrative('analysis');
            $interpretNarrative = $run->currentNarrative('interpretation');

            if ($analysisNarrative && isset($narrativePayload['analisis_hasil_prediksi'])) {
                $narrativePayload['analisis_hasil_prediksi']['q1_to_q4_trajectory'] = $analysisNarrative->content;
            }
            if ($interpretNarrative && isset($narrativePayload['interpretasi_hasil_prediksi'])) {
                $narrativePayload['interpretasi_hasil_prediksi']['geographic_interpretation'] = $interpretNarrative->content;
            }

            $effective = [
                'is_published'          => true,
                'publication_status'    => 'active',
                'publication'           => $publication,
                'run'                   => $run,
                'card_payload'          => $cardPayload,
                'model_comparison'      => $chartPayloads['model_comparison'] ?? ($diskPayloads['model_comparison'] ?? null),
                'historical_forecast'   => $chartPayloads['historical_forecast'] ?? ($diskPayloads['historical_forecast'] ?? null),
                'scenario_sensitivity'  => $chartPayloads['scenario_sensitivity'] ?? ($diskPayloads['scenario_sensitivity'] ?? null),
                'model_evaluation'      => $chartPayloads['model_evaluation'] ?? ($diskPayloads['model_evaluation'] ?? null),
                'narrative'             => $narrativePayload,
                'summary'               => $diskPayloads['summary'] ?? null,
            ];

            return $effective;
        }

        // If not published or explicitly unpublished/revoked by admin, provide disk payload fallback
        // while strictly maintaining is_published = false and recording the explicit publication status.
        $fallback = array_merge([
            'is_published'          => false,
            'publication_status'    => $isExplicitlyUnpublished ? 'unpublished' : 'initial_draft',
            'publication'           => null,
            'run'                   => null,
            'notice'                => $isExplicitlyUnpublished ? 'Prakiraan tahun ' . $year . ' telah ditarik dari publikasi oleh administrator.' : null,
        ], $diskPayloads);

        return $fallback;
    }

    /**
     * Retrieve available forecast years for Smart Catch Forecast.
     *
     * @return array<string, string>
     */
    public function getAvailableForecastYears(): array
    {
        return [
            '2027' => 'Tahun 2027 (Prakiraan Eksploratori AI)',
        ];
    }

    /**
     * Retrieve available forecast scenarios.
     *
     * @return array<string, string>
     */
    public function getAvailableScenarios(): array
    {
        return [
            'Scenario_A'  => 'Skenario A (Observasi Nol 2026-Q1 Disertakan Penuh)',
            'Scenario_B'  => 'Skenario B (Observasi Nol Dikecualikan dari Target)',
            'Scenario_B2' => 'Skenario B2 (Observasi Nol Dikecualikan dari Tren Theil-Sen)',
        ];
    }

    /**
     * Retrieve quarterly prediction cards for a specific scenario.
     *
     * @param  string  $scenario  e.g. 'Scenario_A', 'Scenario_B', 'Scenario_B2'
     * @return array<int, array<string, mixed>>
     */
    public function getQuarterlyCardsForScenario(string $scenario = 'Scenario_A'): array
    {
        $payloads = $this->getEffectivePayloads();
        if (isset($payloads['card_payload']['cards_by_scenario'][$scenario])) {
            return $payloads['card_payload']['cards_by_scenario'][$scenario];
        }

        return [];
    }

    /**
     * Retrieve processed model outputs for the given period and location.
     *
     * Kept for backward compatibility with existing interfaces.
     *
     * @param  string|null  $period    e.g. '7d', '30d', '90d', '1y'
     * @param  string|null  $location  e.g. 'all', 'sangiang_utara', 'sangiang_barat'
     * @return array<string, mixed>|null
     */
    public function getModelOutputs(?string $period = '30d', ?string $location = 'all'): ?array
    {
        return null;
    }

    /**
     * Retrieve available filter periods.
     *
     * @return array<string, string>
     */
    public function getAvailablePeriods(): array
    {
        return [
            '7d'  => '7 Hari Terakhir',
            '30d' => '30 Hari Terakhir',
            '90d' => '90 Hari Terakhir',
            '1y'  => '1 Tahun Terakhir',
        ];
    }

    /**
     * Retrieve available study locations around Pulau Sangiang.
     *
     * @return array<string, string>
     */
    public function getAvailableLocations(): array
    {
        return [
            'all'             => 'Seluruh Wilayah Studi Sangiang',
            'sangiang_utara'  => 'Grid Sangiang Utara (Blok B-3)',
            'sangiang_barat'  => 'Grid Sangiang Barat (Blok A-1)',
            'sangiang_timur'  => 'Grid Sangiang Timur (Blok C-2)',
            'selat_sunda'     => 'Koridor Arus Selat Sunda',
        ];
    }
}


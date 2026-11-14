<?php

namespace App\Services;

use App\Models\ForecastDataCorrection;
use App\Models\ForecastDataset;
use App\Models\ForecastRun;
use App\Models\ForecastRunLog;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class SmartCatchPipelineService
{
    protected string $pythonPath;
    protected string $aiEnginePath;

    public function __construct(
        ?string $pythonPath = null,
        ?string $aiEnginePath = null
    ) {
        $this->pythonPath = $pythonPath ?? 'C:\\Users\\ASUS\\AppData\\Local\\Programs\\Python\\Python39\\python.exe';
        $this->aiEnginePath = $aiEnginePath ?? base_path('ai-engine');
    }

    /**
     * Execute full Python AI pipeline for a forecast run.
     */
    public function executePipeline(ForecastRun $run, ForecastDataset $dataset): array
    {
        $run->update(['status' => 'processing', 'started_at' => now()]);

        ForecastRunLog::log(
            $run->id,
            'pipeline_started',
            'info',
            "Pipeline AI dimulai untuk dataset '{$dataset->dataset_name}' (Run: {$run->run_code}).",
            $run->created_by,
            ['dataset_id' => $dataset->id, 'run_code' => $run->run_code]
        );

        $filePath = Storage::disk('local')->path($dataset->file_path);
        if (! File::exists($filePath)) {
            $filePath = storage_path('app/' . $dataset->file_path);
        }
        if (! File::exists($filePath)) {
            $filePath = public_path($dataset->file_path);
        }
        if (! File::exists($filePath)) {
            $filePath = base_path($dataset->file_path);
        }

        $outputDir = base_path('ai-engine/outputs/forecast_runs/' . $run->run_code);
        File::ensureDirectoryExists($outputDir);

        // Fetch exclusions and corrections
        $exclusions = ForecastDataCorrection::where('forecast_dataset_id', $dataset->id)
            ->where('correction_method', 'exclusion')
            ->pluck('row_identifier')
            ->toArray();

        $corrections = ForecastDataCorrection::where('forecast_dataset_id', $dataset->id)
            ->where('correction_method', '!=', 'exclusion')
            ->get(['row_identifier as row_id', 'field_name as column', 'corrected_value as value'])
            ->toArray();

        $columnMapping = json_encode($dataset->column_mapping_json ?? []);
        $exclusionsJson = json_encode($exclusions);

        $pipelineScript = base_path('ai-engine/src/pipeline/run_full_pipeline.py');

        $command = [
            $this->pythonPath,
            $pipelineScript,
            '--dataset-path', $filePath,
            '--run-code', $run->run_code,
            '--forecast-year', (string) $run->forecast_year,
            '--featured-model', $run->featured_model ?? 'Robust_Damped_Trend',
            '--scenario', str_replace('Scenario_', '', $run->default_scenario ?? 'A'),
            '--output-dir', $outputDir,
            '--column-mapping', $columnMapping,
            '--exclusions', $exclusionsJson,
        ];

        $process = new Process($command);
        $process->setTimeout(180);
        $process->run();

        $stdout = $process->getOutput();
        $stderr = $process->getErrorOutput();

        if (! $process->isSuccessful()) {
            $run->update(['status' => 'failed']);
            ForecastRunLog::log(
                $run->id,
                'pipeline_failed',
                'error',
                'Pipeline AI gagal dieksekusi: ' . substr($stderr, 0, 500),
                $run->created_by,
                ['error' => $stderr, 'output' => $stdout]
            );

            return ['success' => false, 'message' => 'Pipeline failed: ' . $stderr];
        }

        // Validate outputs
        $statusFile = $outputDir . '/pipeline_status.json';
        $edaFile = $outputDir . '/eda_report.json';
        $challengerFile = $outputDir . '/challenger_evaluation.json';
        $auditFile = $outputDir . '/audit_report.json';

        $edaReport = File::exists($edaFile) ? json_decode(File::get($edaFile), true) : null;
        $challengerEval = File::exists($challengerFile) ? json_decode(File::get($challengerFile), true) : null;

        // Load generated forecast artifacts if available
        $forecastDir = $outputDir . '/forecast_outputs';
        $cardFile = $forecastDir . '/smart_catch_2027_card_payload.json';
        $compFile = $forecastDir . '/model_comparison_chart_payload.json';
        $histFile = $forecastDir . '/historical_forecast_chart_payload.json';
        $sensFile = $forecastDir . '/scenario_sensitivity_chart_payload.json';
        $evalFile = $forecastDir . '/model_evaluation_chart_payload.json';
        $narrFile = $forecastDir . '/smart_catch_narrative_payload.json';

        $fallbackDir = base_path('ai-engine/data/processed/task_5_3_2');
        $cardJson = File::exists($cardFile) ? json_decode(File::get($cardFile), true) : (File::exists($fallbackDir . '/smart_catch_2027_card_payload.json') ? json_decode(File::get($fallbackDir . '/smart_catch_2027_card_payload.json'), true) : null);
        $compJson = File::exists($compFile) ? json_decode(File::get($compFile), true) : (File::exists($fallbackDir . '/model_comparison_chart_payload.json') ? json_decode(File::get($fallbackDir . '/model_comparison_chart_payload.json'), true) : null);
        $histJson = File::exists($histFile) ? json_decode(File::get($histFile), true) : (File::exists($fallbackDir . '/historical_forecast_chart_payload.json') ? json_decode(File::get($fallbackDir . '/historical_forecast_chart_payload.json'), true) : null);
        $sensJson = File::exists($sensFile) ? json_decode(File::get($sensFile), true) : (File::exists($fallbackDir . '/scenario_sensitivity_chart_payload.json') ? json_decode(File::get($fallbackDir . '/scenario_sensitivity_chart_payload.json'), true) : null);
        $evalJson = File::exists($evalFile) ? json_decode(File::get($evalFile), true) : (File::exists($fallbackDir . '/model_evaluation_chart_payload.json') ? json_decode(File::get($fallbackDir . '/model_evaluation_chart_payload.json'), true) : null);
        $narrJson = File::exists($narrFile) ? json_decode(File::get($narrFile), true) : (File::exists($fallbackDir . '/smart_catch_narrative_payload.json') ? json_decode(File::get($fallbackDir . '/smart_catch_narrative_payload.json'), true) : null);

        $chartPayloads = [];
        if ($compJson) $chartPayloads['model_comparison'] = $compJson;
        if ($histJson) $chartPayloads['historical_forecast'] = $histJson;
        if ($sensJson) $chartPayloads['scenario_sensitivity'] = $sensJson;
        if ($evalJson) $chartPayloads['model_evaluation'] = $evalJson;

        $run->update([
            'status'                     => 'review',
            'review_status'              => 'pending',
            'run_output_path'            => 'ai-engine/outputs/forecast_runs/' . $run->run_code,
            'eda_report_json'            => $edaReport,
            'challenger_evaluation_json' => $challengerEval,
            'evaluation_metrics_json'    => $evalJson,
            'card_payload_json'          => $cardJson,
            'chart_payloads_json'        => ! empty($chartPayloads) ? $chartPayloads : null,
            'completed_at'               => now(),
        ]);

        // Populate granular ForecastResult records
        if ($cardJson && isset($cardJson['cards_by_scenario'])) {
            foreach ($cardJson['cards_by_scenario'] as $scenarioKey => $cards) {
                foreach ($cards as $idx => $card) {
                    \App\Models\ForecastResult::create([
                        'forecast_run_id'   => $run->id,
                        'model_name'        => $card['selected_model'] ?? $run->featured_model,
                        'scenario'          => $scenarioKey,
                        'forecast_year'     => $card['forecast_year'] ?? 2027,
                        'quarter'           => $card['quarter'] ?? ("2027-Q" . ($idx + 1)),
                        'horizon'           => $idx + 1,
                        'predicted_cpue'    => $card['predicted_cpue'] ?? 0.0,
                        'reference_year'    => $card['reference_year'] ?? 2025,
                        'reference_quarter' => $card['reference_quarter'] ?? ("2025-Q" . ($idx + 1)),
                        'reference_cpue'    => $card['reference_cpue'] ?? 0.0,
                        'absolute_change'   => $card['absolute_change'] ?? 0.0,
                        'percentage_change' => $card['percentage_change'] ?? 0.0,
                        'status_label'      => $card['forecast_status'] ?? 'EKSPLORATORI_AWAL',
                        'context_note'      => $card['context_note'] ?? null,
                    ]);
                }
            }
        }

        // Populate ForecastNarrative records
        if ($narrJson) {
            if (isset($narrJson['analisis_hasil_prediksi'])) {
                $a = $narrJson['analisis_hasil_prediksi'];
                $analysisText = implode("\n\n", array_filter([
                    $a['q1_to_q4_trajectory'] ?? '',
                    $a['model_comparison_synthesis'] ?? '',
                    $a['reference_2025_comparison'] ?? '',
                    $a['scenario_sensitivity_summary'] ?? '',
                ]));
                \App\Models\ForecastNarrative::create([
                    'forecast_run_id' => $run->id,
                    'narrative_type'  => 'analysis',
                    'title'           => $a['card_title'] ?? 'Analisis Hasil Prediksi',
                    'content'         => $analysisText,
                    'revision_number' => 1,
                    'is_current'      => true,
                    'edited_by'       => $run->created_by,
                ]);
            }
            if (isset($narrJson['interpretasi_hasil_prediksi'])) {
                $b = $narrJson['interpretasi_hasil_prediksi'];
                $interpretText = implode("\n\n", array_filter([
                    $b['geographic_interpretation'] ?? '',
                    $b['nominal_cpue_qualification'] ?? '',
                    $b['absence_of_seasonality'] ?? '',
                    $b['uncertainty_withholding'] ?? '',
                    $b['operational_status'] ?? '',
                ]));
                \App\Models\ForecastNarrative::create([
                    'forecast_run_id' => $run->id,
                    'narrative_type'  => 'interpretation',
                    'title'           => $b['card_title'] ?? 'Interpretasi Ilmiah & Batasan',
                    'content'         => $interpretText,
                    'revision_number' => 1,
                    'is_current'      => true,
                    'edited_by'       => $run->created_by,
                ]);
            }
        }

        ForecastRunLog::log(
            $run->id,
            'pipeline_completed',
            'success',
            'Pipeline AI selesai. Hasil inferensi dan visualisasi siap ditinjau.',
            $run->created_by,
            ['run_output_path' => $outputDir]
        );

        return ['success' => true, 'output_dir' => $outputDir];
    }
}

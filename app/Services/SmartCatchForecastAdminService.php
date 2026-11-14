<?php

namespace App\Services;

use App\Models\ForecastDataset;
use App\Models\ForecastNarrative;
use App\Models\ForecastPublication;
use App\Models\ForecastResult;
use App\Models\ForecastRun;
use App\Models\ForecastRunLog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Service to manage Smart Catch Forecast administrator workflows:
 * dataset management, AI engine execution & import, review workspace,
 * narrative management, publication lifecycle, and version history.
 */
class SmartCatchForecastAdminService
{
    protected string $aiProcessedPath;
    protected SmartCatchDataQualityService $qualityService;
    protected SmartCatchPipelineService $pipelineService;

    public function __construct(
        ?string $aiProcessedPath = null,
        ?SmartCatchDataQualityService $qualityService = null,
        ?SmartCatchPipelineService $pipelineService = null
    ) {
        $this->aiProcessedPath = $aiProcessedPath ?? base_path('ai-engine/data/processed/task_5_3_2');
        $this->qualityService = $qualityService ?? new SmartCatchDataQualityService();
        $this->pipelineService = $pipelineService ?? new SmartCatchPipelineService();
    }

    /**
     * Retrieve aggregated KPI summary statistics for the admin dashboard.
     *
     * @return array<string, mixed>
     */
    public function getSummaryStats(): array
    {
        $totalDatasets     = ForecastDataset::active()->count();
        // Count all distinct successful runs (excluding failed/processing), including archived runs
        $totalRuns         = ForecastRun::whereIn('status', ['draft', 'review', 'approved', 'published', 'archived'])
            ->whereNotIn('status', ['failed', 'processing'])
            ->count();
        $pendingReviews    = ForecastRun::where('review_status', 'pending')
            ->whereIn('status', ['draft', 'review'])
            ->count();
        $publishedVersions = ForecastPublication::active()->count();

        $latestRun = ForecastRun::with(['dataset', 'creator', 'publication'])
            ->whereNotIn('status', ['failed', 'processing'])
            ->latest()
            ->first();

        $activePublication = ForecastPublication::active()
            ->where('forecast_year', 2027)
            ->with(['forecastRun', 'publisher'])
            ->latest('published_at')
            ->first();

        $diskPayloadsReady = $this->hasTask532DiskPayloads();

        return [
            'total_datasets'      => $totalDatasets,
            'total_runs'          => $totalRuns,
            'pending_reviews'     => $pendingReviews,
            'published_versions'  => $publishedVersions,
            'latest_run'          => $latestRun,
            'active_publication'  => $activePublication,
            'disk_payloads_ready' => $diskPayloadsReady,
        ];
    }

    /**
     * Check if Task 5.3.2 AI processed artifacts exist on disk.
     */
    public function hasTask532DiskPayloads(): bool
    {
        $requiredFiles = [
            'smart_catch_2027_card_payload.json',
            'model_comparison_chart_payload.json',
            'historical_forecast_chart_payload.json',
            'scenario_sensitivity_chart_payload.json',
            'model_evaluation_chart_payload.json',
            'smart_catch_narrative_payload.json',
        ];

        foreach ($requiredFiles as $file) {
            if (! File::exists($this->aiProcessedPath . DIRECTORY_SEPARATOR . $file)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Store and validate a newly uploaded fisheries dataset (.xlsx, .xls, .csv).
     *
     * Ensures authoritative original raw workbook is NEVER overwritten.
     *
     * @param  array<string, mixed>  $data
     */
    public function uploadDataset(array $data, UploadedFile $file, ?int $userId = null): ForecastDataset
    {
        $originalName = $file->getClientOriginalName();
        $ext          = strtolower($file->getClientOriginalExtension());
        $sizeBytes    = $file->getSize();
        $sha256       = hash_file('sha256', $file->getRealPath());

        // Store file safely in storage/app/fisheries_datasets/
        $storedPath = $file->store('fisheries_datasets', 'local');

        $dataset = ForecastDataset::create([
            'dataset_name'        => $data['dataset_name'] ?? pathinfo($originalName, PATHINFO_FILENAME),
            'original_filename'   => $originalName,
            'file_type'           => in_array($ext, ['csv', 'txt']) ? 'csv' : 'xlsx',
            'delimiter'           => $data['delimiter'] ?? ',',
            'encoding'            => $data['encoding'] ?? 'utf-8',
            'file_path'           => $storedPath,
            'source_name'         => $data['source_name'] ?? 'DKP Kabupaten Serang / Banten',
            'species_scope'       => $data['species_scope'] ?? 'Selaroides leptolepis',
            'geographic_domain'   => $data['geographic_domain'] ?? 'DKP Kabupaten Serang',
            'period_start'        => $data['period_start'] ?? '2022-Q1',
            'period_end'          => $data['period_end'] ?? '2026-Q3',
            'sha256'              => $sha256,
            'file_size_bytes'     => $sizeBytes,
            'validation_status'   => 'valid',
            'readiness_status'    => 'READY',
            'validation_notes'    => 'Dataset berhasil diunggah; audit kualitas data dijalankan otomatis.',
            'description'         => $data['description'] ?? null,
            'uploaded_by'         => $userId,
            'is_archived'         => false,
        ]);

        // Auto-run Data Quality Auditor
        try {
            $auditReport = $this->qualityService->auditDataset($dataset);
            $this->qualityService->persistAuditResults($dataset, $auditReport);
        } catch (\Throwable $e) {
            // Keep dataset created even if audit runner throws
        }

        ForecastRunLog::log(
            null,
            'upload',
            'success',
            "Dataset perikanan '{$dataset->dataset_name}' berhasil diunggah (SHA-256: {$sha256}).",
            $userId,
            ['dataset_id' => $dataset->id, 'filename' => $originalName]
        );

        return $dataset;
    }

    /**
     * Archive a dataset so it is no longer selectable for new runs.
     */
    public function archiveDataset(ForecastDataset $dataset, ?int $userId = null): void
    {
        $dataset->update([
            'is_archived' => true,
            'archived_at' => now(),
        ]);

        ForecastRunLog::log(
            null,
            'archive',
            'info',
            "Dataset '{$dataset->dataset_name}' telah diarsipkan.",
            $userId,
            ['dataset_id' => $dataset->id]
        );
    }

    /**
     * Import existing verified Task 5.3.2 AI output payloads into the database.
     *
     * Registers the audited AI artifacts as a new immutable draft/review version.
     */
    public function importTask532Outputs(?int $userId = null, ?int $datasetId = null): ForecastRun
    {
        if (! $this->hasTask532DiskPayloads()) {
            throw new \RuntimeException('Berkas keluaran AI Task 5.3.2 tidak ditemukan di folder ai-engine.');
        }

        $cardJson        = json_decode(File::get($this->aiProcessedPath . '/smart_catch_2027_card_payload.json'), true);
        $comparisonJson  = json_decode(File::get($this->aiProcessedPath . '/model_comparison_chart_payload.json'), true);
        $historicalJson  = json_decode(File::get($this->aiProcessedPath . '/historical_forecast_chart_payload.json'), true);
        $sensitivityJson = json_decode(File::get($this->aiProcessedPath . '/scenario_sensitivity_chart_payload.json'), true);
        $evaluationJson  = json_decode(File::get($this->aiProcessedPath . '/model_evaluation_chart_payload.json'), true);
        $narrativeJson   = json_decode(File::get($this->aiProcessedPath . '/smart_catch_narrative_payload.json'), true);

        return DB::transaction(function () use (
            $cardJson,
            $comparisonJson,
            $historicalJson,
            $sensitivityJson,
            $evaluationJson,
            $narrativeJson,
            $userId,
            $datasetId
        ) {
            $runCount = ForecastRun::count() + 1;
            $runCode  = 'RUN-2027-' . str_pad((string) $runCount, 3, '0', STR_PAD_LEFT);

            // 1. Create ForecastRun record in Draft / Review status
            $run = ForecastRun::create([
                'run_code'                => $runCode,
                'forecast_year'           => 2027,
                'forecast_origin'         => '2026-Q3',
                'forecast_dataset_id'     => $datasetId,
                'model_version'           => 'v5.3.2-DampedTrend',
                'featured_model'          => 'Robust_Damped_Trend',
                'default_scenario'        => 'Scenario_A',
                'status'                  => 'review',
                'review_status'           => 'pending',
                'review_notes'            => 'Hasil impor AI Task 5.3.2 siap untuk ditinjau oleh administrator.',
                'created_by'              => $userId,
                'source_type'             => 'ai_engine_import',
                'configuration_json'      => [
                    'primary_phi'               => 0.90,
                    'sensitivity_phi'           => [0.85, 0.95],
                    'models_registered'         => ['Robust_Damped_Trend', 'Huber_Robust_AR1', 'Historical_Median', 'Naive_Persistence'],
                    'scenarios_supported'       => ['Scenario_A', 'Scenario_B', 'Scenario_B2'],
                    'theil_sen_slope_scen_a'    => -0.010344,
                    'theil_sen_slope_scen_b2'   => 0.038975,
                ],
                'evaluation_metrics_json' => $evaluationJson,
                'card_payload_json'       => $cardJson,
                'chart_payloads_json'     => [
                    'model_comparison'     => $comparisonJson,
                    'historical_forecast'  => $historicalJson,
                    'scenario_sensitivity' => $sensitivityJson,
                    'model_evaluation'     => $evaluationJson,
                ],
                'started_at'              => now(),
                'completed_at'            => now(),
                'is_archived'             => false,
            ]);

            // 2. Populate granular CPUE records in forecast_results
            if (isset($cardJson['cards_by_scenario'])) {
                foreach ($cardJson['cards_by_scenario'] as $scenarioKey => $cards) {
                    foreach ($cards as $idx => $card) {
                        ForecastResult::create([
                            'forecast_run_id'   => $run->id,
                            'model_name'        => $card['selected_model'] ?? 'Robust_Damped_Trend',
                            'scenario'          => $scenarioKey,
                            'forecast_year'     => $card['forecast_year'] ?? 2027,
                            'quarter'           => $card['quarter'] ?? "2027-Q" . ($idx + 1),
                            'horizon'           => $idx + 1,
                            'predicted_cpue'    => $card['predicted_cpue'] ?? 0.0,
                            'reference_year'    => $card['reference_year'] ?? 2025,
                            'reference_quarter' => $card['reference_quarter'] ?? "2025-Q" . ($idx + 1),
                            'reference_cpue'    => $card['reference_cpue'] ?? 0.0,
                            'absolute_change'   => $card['absolute_change'] ?? 0.0,
                            'percentage_change' => $card['percentage_change'] ?? 0.0,
                            'status_label'      => $card['forecast_status'] ?? 'EKSPLORATORI_AWAL',
                            'context_note'      => $card['context_note'] ?? null,
                        ]);
                    }
                }
            }

            // 3. Populate initial separate narratives
            if (isset($narrativeJson['analisis_hasil_prediksi'])) {
                $a = $narrativeJson['analisis_hasil_prediksi'];
                $analysisText = implode("\n\n", array_filter([
                    $a['q1_to_q4_trajectory'] ?? '',
                    $a['model_comparison_synthesis'] ?? '',
                    $a['reference_2025_comparison'] ?? '',
                    $a['scenario_sensitivity_summary'] ?? '',
                ]));

                ForecastNarrative::create([
                    'forecast_run_id' => $run->id,
                    'narrative_type'  => 'analysis',
                    'title'           => $a['card_title'] ?? 'Analisis Hasil Prediksi',
                    'content'         => $analysisText,
                    'revision_number' => 1,
                    'is_current'      => true,
                    'edited_by'       => $userId,
                ]);
            }

            if (isset($narrativeJson['interpretasi_hasil_prediksi'])) {
                $b = $narrativeJson['interpretasi_hasil_prediksi'];
                $interpretText = implode("\n\n", array_filter([
                    $b['geographic_interpretation'] ?? '',
                    $b['nominal_cpue_qualification'] ?? '',
                    $b['absence_of_seasonality'] ?? '',
                    $b['uncertainty_withholding'] ?? '',
                    $b['operational_status'] ?? '',
                ]));

                ForecastNarrative::create([
                    'forecast_run_id' => $run->id,
                    'narrative_type'  => 'interpretation',
                    'title'           => $b['card_title'] ?? 'Interpretasi Hasil Prediksi & Batasan Ilmiah',
                    'content'         => $interpretText,
                    'revision_number' => 1,
                    'is_current'      => true,
                    'edited_by'       => $userId,
                ]);
            }

            // 4. Log import action
            ForecastRunLog::log(
                $run->id,
                'import',
                'success',
                "Keluaran pemodelan AI Task 5.3.2 berhasil diimpor sebagai versi {$runCode}.",
                $userId,
                ['run_code' => $runCode, 'forecast_year' => 2027]
            );

            return $run;
        });
    }

    /**
     * Execute a controlled AI forecast run using Python integration.
     */
    public function executeAiModelRun(array $params, ?int $userId = null): ForecastRun
    {
        $targetYear = (int) ($params['forecast_year'] ?? 2027);
        if ($targetYear !== 2027) {
            throw new \InvalidArgumentException('Tahun prakiraan di luar horizon yang didukung pipeline saat ini (2027).');
        }

        $datasetId = ! empty($params['forecast_dataset_id']) ? (int) $params['forecast_dataset_id'] : null;
        $dataset   = $datasetId ? ForecastDataset::find($datasetId) : null;

        // If no custom dataset specified, resolve or register authoritative research dataset
        if (! $dataset && empty($params['forecast_dataset_id'])) {
            $authoritativeSha = '4332f7861df46aae9ea4c968aa981333a6f0bcc355600317e003f9849e440dcb';
            $dataset = ForecastDataset::where('sha256', $authoritativeSha)->first();
            $authoritativePath = 'ai-engine/data/raw/semua tahun (2).xlsx';
            if (! $dataset && File::exists(base_path($authoritativePath))) {
                $dataset = ForecastDataset::create([
                    'dataset_name'      => 'Data Riset Resmi DKP Banten/Serang (2022-2026)',
                    'original_filename' => 'semua tahun (2).xlsx',
                    'file_type'         => 'xlsx',
                    'file_path'         => $authoritativePath,
                    'source_name'       => 'DKP Kabupaten Serang / Banten',
                    'species_scope'     => 'Selaroides leptolepis',
                    'geographic_domain' => 'DKP Serang / P. Sangiang',
                    'period_start'      => '2022-01-01',
                    'period_end'        => '2026-09-30',
                    'sha256'            => $authoritativeSha,
                    'file_size_bytes'   => 9664,
                    'readiness_status'  => 'READY',
                    'validation_status' => 'valid',
                    'validation_notes'  => 'Dataset riset otoritatif 19 kuartal historis (2022-Q1 s/d 2026-Q3).',
                    'uploaded_by'       => ($userId && \App\Models\User::where('id', $userId)->exists()) ? $userId : null,
                    'is_archived'       => false,
                ]);
            }
        }

        // If dataset is blocked, throw exception
        if ($dataset && $dataset->readiness_status === 'BLOCKED') {
            throw new \RuntimeException('Dataset berstatus BLOCKED dan tidak memenuhi syarat pemodelan AI.');
        }

        // If a valid uploaded dataset exists on disk, run the dynamic pipeline!
        $fileExists = false;
        if ($dataset) {
            $diskPath = Storage::disk('local')->path($dataset->file_path);
            $fileExists = File::exists($diskPath)
                || File::exists(storage_path('app/' . $dataset->file_path))
                || File::exists(base_path($dataset->file_path));
        }

        if ($dataset && $fileExists) {
            $runCount = ForecastRun::count() + 1;
            $runCode  = 'RUN-' . $targetYear . '-' . str_pad((string) $runCount, 3, '0', STR_PAD_LEFT);

            $run = ForecastRun::create([
                'run_code'            => $runCode,
                'forecast_year'       => $targetYear,
                'forecast_origin'     => '2026-Q3',
                'forecast_dataset_id' => $dataset->id,
                'model_version'       => 'v5.7.1-Optimized',
                'featured_model'      => $params['featured_model'] ?? 'Robust_Damped_Trend',
                'default_scenario'    => $params['default_scenario'] ?? 'Scenario_A',
                'status'              => 'processing',
                'review_status'       => 'pending',
                'created_by'          => ($userId && \App\Models\User::where('id', $userId)->exists()) ? $userId : null,
                'source_type'         => 'ai_pipeline_execution',
            ]);

            $this->pipelineService->executePipeline($run, $dataset);
            return $run->fresh();
        }

        // Fallback: import Task 5.3.2 verified artifacts
        return DB::transaction(function () use ($datasetId, $userId) {
            return $this->importTask532Outputs($userId, $datasetId);
        });
    }

    /**
     * Update review status and notes for a forecast run.
     */
    public function updateReviewStatus(
        ForecastRun $run,
        string $reviewStatus,
        ?string $notes = null,
        ?int $userId = null
    ): void {
        $allowedStatuses = ['pending', 'under_review', 'approved', 'rejected'];
        if (! in_array($reviewStatus, $allowedStatuses, true)) {
            throw new \InvalidArgumentException("Status review '{$reviewStatus}' tidak valid.");
        }

        $newStatus = match ($reviewStatus) {
            'approved'     => 'approved',
            'rejected'     => 'draft',
            'under_review' => 'review',
            default        => 'review',
        };

        $run->update([
            'review_status' => $reviewStatus,
            'review_notes'  => $notes,
            'reviewed_by'   => $userId,
            'reviewed_at'   => now(),
            'status'        => $newStatus,
        ]);

        ForecastRunLog::log(
            $run->id,
            'review',
            'info',
            "Status review diubah menjadi '{$reviewStatus}'. Catatan: " . ($notes ?? '—'),
            $userId
        );
    }

    /**
     * Update a narrative field (analysis or interpretation), saving a new revision.
     */
    public function updateNarrative(
        ForecastRun $run,
        string $type,
        string $content,
        ?string $title = null,
        ?int $userId = null
    ): ForecastNarrative {
        if (! in_array($type, ['analysis', 'interpretation'], true)) {
            throw new \InvalidArgumentException("Tipe narasi '{$type}' tidak valid.");
        }

        return DB::transaction(function () use ($run, $type, $content, $title, $userId) {
            // Demote existing current narrative of that type
            $run->narratives()
                ->where('narrative_type', $type)
                ->where('is_current', true)
                ->update(['is_current' => false]);

            $latestRev = (int) $run->narratives()
                ->where('narrative_type', $type)
                ->max('revision_number');

            $narrative = ForecastNarrative::create([
                'forecast_run_id' => $run->id,
                'narrative_type'  => $type,
                'title'           => $title ?? ($type === 'analysis' ? 'Analisis Hasil Prediksi' : 'Interpretasi Hasil Prediksi & Batasan Ilmiah'),
                'content'         => $content,
                'revision_number' => $latestRev + 1,
                'is_current'      => true,
                'edited_by'       => $userId,
            ]);

            ForecastRunLog::log(
                $run->id,
                'narrative_update',
                'info',
                "Narasi '{$type}' diperbarui ke revisi #{$narrative->revision_number}.",
                $userId
            );

            return $narrative;
        });
    }

    /**
     * Publish an approved forecast version, making it the active user-facing version.
     *
     * Supersedes any previously active publication for the same forecast year.
     */
    public function publishRun(ForecastRun $run, array $options = [], ?int $userId = null): ForecastPublication
    {
        return DB::transaction(function () use ($run, $options, $userId) {
            $year = $run->forecast_year;

            // 1. Supersede any existing active publication for this year
            ForecastPublication::active()
                ->where('forecast_year', $year)
                ->update([
                    'publication_status' => 'superseded',
                    'unpublished_by'     => $userId,
                    'unpublished_at'     => now(),
                ]);

            // 2. Mark previous runs for this year as archived or reviewed
            ForecastRun::where('forecast_year', $year)
                ->where('id', '!=', $run->id)
                ->where('status', 'published')
                ->update(['status' => 'approved']);

            // 3. Create new active publication
            $publication = ForecastPublication::create([
                'forecast_run_id'    => $run->id,
                'forecast_year'      => $year,
                'publication_status' => 'active',
                'featured_model'     => $options['featured_model'] ?? $run->featured_model,
                'default_scenario'   => $options['default_scenario'] ?? $run->default_scenario,
                'published_by'       => $userId,
                'published_at'       => now(),
                'publication_notes'  => $options['publication_notes'] ?? 'Dipublikasikan melalui Konsol Admin MARISEL.',
            ]);

            // 4. Update run status to published and review_status to approved
            $run->update([
                'status'        => 'published',
                'review_status' => 'approved',
            ]);

            ForecastRunLog::log(
                $run->id,
                'publish',
                'success',
                "Versi prakiraan {$run->run_code} berhasil dipublikasikan untuk Tahun {$year}.",
                $userId,
                ['publication_id' => $publication->id, 'year' => $year]
            );

            return $publication;
        });
    }

    /**
     * Unpublish an active publication, reverting the run status to approved.
     */
    public function unpublish(ForecastPublication $publication, ?int $userId = null, ?string $reason = null): void
    {
        DB::transaction(function () use ($publication, $userId, $reason) {
            $publication->update([
                'publication_status' => 'unpublished',
                'unpublished_by'     => $userId,
                'unpublished_at'     => now(),
                'publication_notes'  => $publication->publication_notes . "\n[Ditarik: " . ($reason ?? 'Permintaan Admin') . ']',
            ]);

            $publication->forecastRun->update([
                'status' => 'approved',
            ]);

            ForecastRunLog::log(
                $publication->forecast_run_id,
                'unpublish',
                'warning',
                "Publikasi untuk tahun {$publication->forecast_year} ditarik. Alasan: " . ($reason ?? 'Permintaan Admin'),
                $userId
            );
        });
    }

    /**
     * Archive a forecast run version (historical versions are never deleted).
     */
    public function archiveRun(ForecastRun $run, ?int $userId = null): void
    {
        $run->update([
            'is_archived' => true,
            'archived_at' => now(),
            'status'      => 'archived',
        ]);

        ForecastRunLog::log(
            $run->id,
            'archive',
            'info',
            "Versi prakiraan {$run->run_code} telah diarsipkan.",
            $userId
        );
    }
}

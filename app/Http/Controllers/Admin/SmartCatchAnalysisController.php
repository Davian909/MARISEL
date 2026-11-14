<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForecastDataset;
use App\Models\ForecastPublication;
use App\Models\ForecastRun;
use App\Services\SmartCatchDataQualityService;
use App\Services\SmartCatchForecastAdminService;
use App\Services\SmartCatchRemediationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Smart Catch Forecast Administration in MARISEL Admin Console.
 *
 * Reuses the existing 'Pengelolaan Analisis' route (/admin/analisis) and sidebar
 * menu without adding new sidebar items or changing existing route names.
 */
class SmartCatchAnalysisController extends Controller
{
    public function __construct(
        protected SmartCatchForecastAdminService $adminService = new SmartCatchForecastAdminService(),
        protected SmartCatchDataQualityService $qualityService = new SmartCatchDataQualityService(),
        protected SmartCatchRemediationService $remediationService = new SmartCatchRemediationService()
    ) {}

    /**
     * Display the Smart Catch Forecast management dashboard.
     */
    public function index(Request $request): View
    {
        $activeTab = (string) $request->input('tab', 'overview');
        $allowedTabs = ['overview', 'datasets', 'modeling', 'review', 'narratives', 'publication', 'history'];
        if (! in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'overview';
        }

        // Summary KPI statistics
        $stats = $this->adminService->getSummaryStats();

        // Datasets with issues and corrections loaded
        $datasets = ForecastDataset::active()
            ->with(['issues', 'corrections', 'parent', 'derivedVersions'])
            ->latest()
            ->get();
        $archivedDatasets = ForecastDataset::where('is_archived', true)->latest()->get();

        // Forecast runs
        $allRuns = ForecastRun::active()
            ->with(['dataset', 'creator', 'publication', 'reviewer'])
            ->latest()
            ->get();

        // Selected run for Review / Narrative / Publication tabs
        $selectedRunId = $request->input('run_id');
        $selectedRun = null;

        if ($selectedRunId) {
            $selectedRun = ForecastRun::with(['dataset', 'creator', 'publication', 'reviewer', 'narratives', 'logs.actor'])
                ->find($selectedRunId);
        }

        if (! $selectedRun && $allRuns->isNotEmpty()) {
            $selectedRun = $allRuns->first();
            $selectedRun->load(['dataset', 'creator', 'publication', 'reviewer', 'narratives', 'logs.actor']);
        }

        // Active publications
        $activePublications = ForecastPublication::active()
            ->with(['forecastRun', 'publisher'])
            ->latest('published_at')
            ->get();

        $publicationHistory = ForecastPublication::with(['forecastRun', 'publisher', 'unpublisher'])
            ->latest('created_at')
            ->get();

        return view('admin.analisis', compact(
            'activeTab',
            'stats',
            'datasets',
            'archivedDatasets',
            'allRuns',
            'selectedRun',
            'activePublications',
            'publicationHistory'
        ));
    }

    /**
     * Upload and validate a new fisheries dataset (.xlsx, .csv).
     */
    public function uploadDataset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dataset_name' => 'required|string|max:255',
            'dataset_file' => 'required|file|mimes:xlsx,csv,txt|max:25600', // max 25MB (.xlsx and .csv genuinely supported)
            'source_name'  => 'nullable|string|max:255',
            'period_start' => 'nullable|string|max:50',
            'period_end'   => 'nullable|string|max:50',
            'delimiter'    => 'nullable|string|max:5',
            'encoding'     => 'nullable|string|max:20',
            'description'  => 'nullable|string|max:1000',
        ], [
            'dataset_file.required' => 'Berkas dataset pendaratan ikan wajib diunggah.',
            'dataset_file.mimes'    => 'Format berkas harus berupa Excel (.xlsx) atau CSV (.csv). Berkas biner .xls lama tidak didukung.',
            'dataset_file.max'      => 'Ukuran berkas tidak boleh melebihi 25 MB.',
        ]);

        try {
            $dataset = $this->adminService->uploadDataset(
                $validated,
                $request->file('dataset_file'),
                auth()->id()
            );

            return redirect()->route('admin.analisis', ['tab' => 'datasets'])
                ->with('status', "Dataset '{$dataset->dataset_name}' berhasil diunggah dan diaudit otomatis (Status: {$dataset->readiness_status}, SHA-256: {$dataset->sha256}).");
        } catch (\Throwable $e) {
            return redirect()->route('admin.analisis', ['tab' => 'datasets'])
                ->withErrors(['dataset_file' => 'Gagal memproses berkas dataset: ' . $e->getMessage()]);
        }
    }

    /**
     * Trigger re-audit for a dataset.
     */
    public function runAudit(ForecastDataset $dataset): RedirectResponse
    {
        try {
            $report = $this->qualityService->triggerReaudit($dataset);
            $status = $report['readiness_status'] ?? 'UNKNOWN';

            return redirect()->route('admin.analisis', ['tab' => 'datasets'])
                ->with('status', "Audit forensik data selesai untuk '{$dataset->dataset_name}'. Status Kesiapan: {$status}.");
        } catch (\Throwable $e) {
            return redirect()->route('admin.analisis', ['tab' => 'datasets'])
                ->withErrors(['audit_error' => 'Gagal menjalankan audit data: ' . $e->getMessage()]);
        }
    }

    /**
     * Update column mapping configuration and re-audit dataset.
     */
    public function updateColumnMapping(Request $request, ForecastDataset $dataset): RedirectResponse
    {
        $mapping = $request->input('column_mapping', []);
        if (is_string($mapping)) {
            $mapping = json_decode($mapping, true) ?? [];
        }

        $dataset->update(['column_mapping_json' => $mapping]);
        $this->qualityService->triggerReaudit($dataset);

        return redirect()->route('admin.analisis', ['tab' => 'datasets'])
            ->with('status', "Pemetaan kolom untuk '{$dataset->dataset_name}' berhasil diperbarui dan diaudit ulang.");
    }

    /**
     * Record a manual cell correction in the remediation workbench.
     */
    public function createManualCorrection(Request $request, ForecastDataset $dataset): RedirectResponse
    {
        $validated = $request->validate([
            'row_identifier'  => 'required|string|max:100',
            'field_name'      => 'required|string|max:100',
            'original_value'  => 'nullable|string',
            'corrected_value' => 'required|string',
            'reason'          => 'required|string|max:1000',
        ]);

        try {
            $this->remediationService->createManualCorrection($dataset, $validated, auth()->id());

            return redirect()->route('admin.analisis', ['tab' => 'datasets'])
                ->with('status', "Koreksi sel baris {$validated['row_identifier']} kolom {$validated['field_name']} berhasil dicatat dalam jejak audit.");
        } catch (\Throwable $e) {
            return redirect()->route('admin.analisis', ['tab' => 'datasets'])
                ->withErrors(['correction_error' => 'Gagal mencatat koreksi: ' . $e->getMessage()]);
        }
    }

    /**
     * Exclude an invalid row from modeling.
     */
    public function excludeRow(Request $request, ForecastDataset $dataset): RedirectResponse
    {
        $validated = $request->validate([
            'row_identifier' => 'required|string|max:100',
            'reason'         => 'required|string|max:1000',
        ]);

        try {
            $this->remediationService->excludeRow($dataset, $validated['row_identifier'], $validated['reason'], auth()->id());

            return redirect()->route('admin.analisis', ['tab' => 'datasets'])
                ->with('status', "Baris {$validated['row_identifier']} berhasil dikecualikan dari pemodelan.");
        } catch (\Throwable $e) {
            return redirect()->route('admin.analisis', ['tab' => 'datasets'])
                ->withErrors(['exclusion_error' => 'Gagal mengecualikan baris: ' . $e->getMessage()]);
        }
    }

    /**
     * Generate a new derived dataset version after remediation.
     */
    public function createDerivedVersion(ForecastDataset $dataset): RedirectResponse
    {
        try {
            $derived = $this->remediationService->createDerivedDatasetVersion($dataset, auth()->id());

            return redirect()->route('admin.analisis', ['tab' => 'datasets'])
                ->with('status', "Versi turunan '{$derived->dataset_name}' berhasil dibuat dari versi induk #{$dataset->id}.");
        } catch (\Throwable $e) {
            return redirect()->route('admin.analisis', ['tab' => 'datasets'])
                ->withErrors(['derive_error' => 'Gagal membuat versi turunan: ' . $e->getMessage()]);
        }
    }

    /**
     * Archive an inactive dataset.
     */
    public function archiveDataset(ForecastDataset $dataset): RedirectResponse
    {
        $this->adminService->archiveDataset($dataset, auth()->id());

        return redirect()->route('admin.analisis', ['tab' => 'datasets'])
            ->with('status', "Dataset '{$dataset->dataset_name}' berhasil diarsipkan.");
    }

    /**
     * Import existing verified Task 5.3.2 AI outputs into the database.
     */
    public function importAiOutputs(Request $request): RedirectResponse
    {
        $datasetId = $request->input('forecast_dataset_id') ? (int) $request->input('forecast_dataset_id') : null;

        try {
            $run = $this->adminService->importTask532Outputs(auth()->id(), $datasetId);

            return redirect()->route('admin.analisis', ['tab' => 'review', 'run_id' => $run->id])
                ->with('status', "Berhasil mengimpor keluaran AI Task 5.3.2 sebagai Versi {$run->run_code}. Status: Menunggu Review.");
        } catch (\Throwable $e) {
            return redirect()->route('admin.analisis', ['tab' => 'modeling'])
                ->withErrors(['import_error' => 'Gagal mengimpor keluaran AI: ' . $e->getMessage()]);
        }
    }

    /**
     * Trigger a new AI modeling execution.
     */
    public function executeAiRun(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'forecast_year'       => 'required|in:2027',
            'featured_model'      => 'required|string',
            'default_scenario'    => 'required|string',
            'forecast_dataset_id' => 'nullable|exists:forecast_datasets,id',
        ]);

        try {
            $run = $this->adminService->executeAiModelRun($validated, auth()->id());

            return redirect()->route('admin.analisis', ['tab' => 'review', 'run_id' => $run->id])
                ->with('status', "Pemodelan AI berhasil dieksekusi sebagai Versi {$run->run_code}.");
        } catch (\Throwable $e) {
            return redirect()->route('admin.analisis', ['tab' => 'modeling'])
                ->withErrors(['execution_error' => 'Gagal menjalankan pemodelan AI: ' . $e->getMessage()]);
        }
    }

    /**
     * Update review status and notes for a forecast run.
     */
    public function updateReview(Request $request, ForecastRun $run): RedirectResponse
    {
        $validated = $request->validate([
            'review_status' => 'required|in:under_review,approved,rejected',
            'review_notes'  => 'nullable|string|max:2000',
        ]);

        $this->adminService->updateReviewStatus(
            $run,
            $validated['review_status'],
            $validated['review_notes'] ?? null,
            auth()->id()
        );

        $statusLabels = [
            'approved'     => 'disetujui untuk dipublikasikan',
            'rejected'     => 'dikembalikan ke status draf',
            'under_review' => 'dalam proses peninjauan',
        ];

        return redirect()->route('admin.analisis', ['tab' => 'review', 'run_id' => $run->id])
            ->with('status', "Status review untuk {$run->run_code} berhasil diubah: " . ($statusLabels[$validated['review_status']] ?? $validated['review_status']) . '.');
    }

    /**
     * Update narrative content (analysis or interpretation).
     */
    public function updateNarrative(Request $request, ForecastRun $run): RedirectResponse
    {
        $validated = $request->validate([
            'narrative_type' => 'required|in:analysis,interpretation',
            'content'        => 'required|string',
            'title'          => 'nullable|string|max:255',
        ]);

        $this->adminService->updateNarrative(
            $run,
            $validated['narrative_type'],
            $validated['content'],
            $validated['title'] ?? null,
            auth()->id()
        );

        return redirect()->route('admin.analisis', ['tab' => 'narratives', 'run_id' => $run->id])
            ->with('status', 'Narasi prakiraan berhasil diperbarui dan disimpan sebagai revisi baru.');
    }

    /**
     * Publish an approved forecast run.
     */
    public function publish(Request $request, ForecastRun $run): RedirectResponse
    {
        $validated = $request->validate([
            'featured_model'    => 'nullable|string',
            'default_scenario'  => 'nullable|string',
            'publication_notes' => 'nullable|string|max:1000',
        ]);

        try {
            $publication = $this->adminService->publishRun($run, $validated, auth()->id());

            return redirect()->route('admin.analisis', ['tab' => 'publication', 'run_id' => $run->id])
                ->with('status', "Versi {$run->run_code} berhasil dipublikasikan untuk Tahun {$run->forecast_year} dan kini aktif pada dasbor user.");
        } catch (\Throwable $e) {
            return redirect()->route('admin.analisis', ['tab' => 'publication', 'run_id' => $run->id])
                ->withErrors(['publish_error' => 'Gagal mempublikasikan versi: ' . $e->getMessage()]);
        }
    }

    /**
     * Unpublish an active publication.
     */
    public function unpublish(Request $request, ForecastPublication $publication): RedirectResponse
    {
        $reason = (string) $request->input('reason', 'Penarikan oleh admin');

        $this->adminService->unpublish($publication, auth()->id(), $reason);

        return redirect()->route('admin.analisis', ['tab' => 'publication'])
            ->with('status', "Publikasi Tahun {$publication->forecast_year} berhasil ditarik.");
    }

    /**
     * Archive a historical forecast run version.
     */
    public function archiveRun(ForecastRun $run): RedirectResponse
    {
        $this->adminService->archiveRun($run, auth()->id());

        return redirect()->route('admin.analisis', ['tab' => 'history'])
            ->with('status', "Versi {$run->run_code} telah diarsipkan.");
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FisheriesDataset;
use App\Models\SpatialDataset;
use App\Models\SpatialLayerConfiguration;
use App\Models\SpatialStudyArea;
use App\Services\FisheriesSpatialIntegrationService;
use App\Services\SpatialDataManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SpatialDataManagementController extends Controller
{
    public function __construct(
        protected SpatialDataManagementService $spatialService = new SpatialDataManagementService(),
        protected FisheriesSpatialIntegrationService $fisheriesService = new FisheriesSpatialIntegrationService()
    ) {}

    /**
     * Display the Spatial Data Management admin console with 7 modular tabs.
     */
    public function index(Request $request): View
    {
        $allowedTabs = ['overview', 'datasets', 'regions', 'validation', 'layers', 'publication', 'fisheries'];
        $activeTab = (string) $request->query('tab', 'overview');
        if (!in_array($activeTab, $allowedTabs, true)) {
            $activeTab = 'overview';
        }

        $filters = [
            'q'                  => $request->query('q'),
            'parameter'          => $request->query('parameter'),
            'year'               => $request->query('year'),
            'validation_status'  => $request->query('validation_status'),
            'publication_status' => $request->query('publication_status'),
        ];

        $overviewStats = $this->spatialService->getOverviewStats();
        $datasets = $this->spatialService->getFilteredDatasets($filters);
        $studyAreas = $this->spatialService->getStudyAreas();
        $defaultStudyArea = $this->spatialService->getDefaultStudyArea();
        $auditLogs = $this->spatialService->getAuditLogs(30);
        $deletedDatasets = $this->spatialService->getDeletedDatasets();

        // Preload layer configurations for the layers tab
        $layerConfigs = SpatialLayerConfiguration::with('dataset')
            ->join('spatial_datasets', 'spatial_layer_configurations.spatial_dataset_id', '=', 'spatial_datasets.id')
            ->orderBy('spatial_datasets.observation_year', 'desc')
            ->orderBy('spatial_layer_configurations.display_order', 'asc')
            ->select('spatial_layer_configurations.*')
            ->get();

        // Preload fisheries overview for the fisheries tab
        $fisheriesOverview = $this->fisheriesService->getAdminFisheriesOverview();

        return view('admin.spasial', [
            'activeTab'         => $activeTab,
            'filters'           => $filters,
            'stats'             => $overviewStats,
            'datasets'          => $datasets,
            'deletedDatasets'   => $deletedDatasets,
            'studyAreas'        => $studyAreas,
            'defaultStudyArea'  => $defaultStudyArea,
            'layerConfigs'      => $layerConfigs,
            'auditLogs'         => $auditLogs,
            'fisheriesOverview' => $fisheriesOverview,
        ]);
    }

    /**
     * Upload and register a new GeoTIFF dataset into the spatial inventory.
     */
    public function upload(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dataset_name'      => ['required', 'string', 'max:255'],
            'parameter'         => ['required', 'in:spl,chlorophyll_a,tss,composite_pressure'],
            'observation_year'  => ['required', 'integer', 'between:2020,2030'],
            'temporal_coverage' => ['required', 'in:annual,seasonal,monthly,partial'],
            'raster_file'       => ['required', 'file', 'max:102400'], // 100 MB max
        ]);

        try {
            $dataset = $this->spatialService->storeUploadedDataset(
                file: $request->file('raster_file'),
                validated: $validated,
                userId: $request->user()?->id
            );

            return redirect()
                ->route('admin.spasial', ['tab' => 'datasets'])
                ->with('success', "Dataset spatial '{$dataset->dataset_name}' berhasil diunggah dan diaudit secara otomatis.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.spasial', ['tab' => 'datasets'])
                ->with('error', "Gagal mengunggah dataset: {$e->getMessage()}");
        }
    }

    /**
     * Run on-demand technical raster audit on a single dataset.
     */
    public function audit(SpatialDataset $dataset, Request $request): RedirectResponse
    {
        try {
            $this->spatialService->auditDataset($dataset, $request->user()?->id);

            return redirect()
                ->route('admin.spasial', ['tab' => 'validation'])
                ->with('success', "Audit teknis untuk '{$dataset->dataset_name}' selesai dengan status: {$dataset->validation_status}.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.spasial', ['tab' => 'validation'])
                ->with('error', "Audit gagal: {$e->getMessage()}");
        }
    }

    /**
     * Batch audit all active datasets.
     */
    public function batchAudit(Request $request): RedirectResponse
    {
        try {
            $results = $this->spatialService->auditAllDatasets($request->user()?->id);
            $total = count($results);
            $verified = 0;
            $needsReprojection = 0;
            $invalid = 0;

            foreach ($results as $res) {
                $st = $res['status'] ?? '';
                if ($st === 'verified') {
                    $verified++;
                } elseif ($st === 'needs_reprojection') {
                    $needsReprojection++;
                } else {
                    $invalid++;
                }
            }

            return redirect()
                ->route('admin.spasial', ['tab' => 'validation'])
                ->with('success', "Audit massal selesai: {$verified} terverifikasi, {$needsReprojection} perlu reproyeksi, {$invalid} invalid.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.spasial', ['tab' => 'validation'])
                ->with('error', "Audit massal gagal: {$e->getMessage()}");
        }
    }

    /**
     * Toggle publication status between published and draft.
     */
    public function togglePublish(SpatialDataset $dataset, Request $request): RedirectResponse
    {
        try {
            $this->spatialService->togglePublish($dataset, $request->user()?->id);

            return redirect()
                ->back()
                ->with('success', "Status publikasi '{$dataset->dataset_name}' berhasil diperbarui.");
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', "Gagal memperbarui status publikasi: {$e->getMessage()}");
        }
    }

    /**
     * Update visualization configuration for a layer.
     */
    public function updateLayer(SpatialLayerConfiguration $config, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'display_title'   => ['required', 'string', 'max:255'],
            'default_opacity' => ['required', 'numeric', 'between:0,1'],
            'display_order'   => ['required', 'integer', 'between:0,100'],
            'is_active_layer' => ['nullable'],
            'preset_palette'  => ['nullable', 'string', 'in:thermal,chlorophyll,turbidity,grayscale'],
        ]);

        try {
            $this->spatialService->updateLayerConfiguration($config, $validated, $request->user()?->id);

            return redirect()
                ->route('admin.spasial', ['tab' => 'layers'])
                ->with('success', "Konfigurasi layer '{$config->display_title}' berhasil diperbarui.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.spasial', ['tab' => 'layers'])
                ->with('error', "Gagal memperbarui layer: {$e->getMessage()}");
        }
    }

    /**
     * Update study area bounding box and center coordinates.
     */
    public function updateStudyArea(SpatialStudyArea $area, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'area_name'    => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string', 'max:1000'],
            'bbox_west'    => ['required', 'numeric', 'between:-180,180'],
            'bbox_east'    => ['required', 'numeric', 'between:-180,180'],
            'bbox_south'   => ['required', 'numeric', 'between:-90,90'],
            'bbox_north'   => ['required', 'numeric', 'between:-90,90'],
            'center_lat'   => ['nullable', 'numeric', 'between:-90,90'],
            'center_lon'   => ['nullable', 'numeric', 'between:-180,180'],
            'geojson_data' => ['nullable', 'string'],
        ]);

        try {
            $this->spatialService->updateStudyArea($area, $validated, $request->user()?->id);

            return redirect()
                ->route('admin.spasial', ['tab' => 'regions'])
                ->with('success', "Area studi '{$area->area_name}' berhasil diperbarui.");
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.spasial', ['tab' => 'regions'])
                ->with('error', "Gagal memperbarui area studi: {$e->getMessage()}");
        }
    }

    /**
     * Soft-delete an uploaded raster dataset.
     */
    public function destroy(SpatialDataset $dataset, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'deletion_reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'deletion_reason.required' => 'Alasan penghapusan wajib diisi untuk menjaga jejak audit.',
            'deletion_reason.min'      => 'Alasan penghapusan minimal 5 karakter.',
        ]);

        try {
            $res = $this->spatialService->deleteDataset(
                dataset: $dataset,
                reason: $validated['deletion_reason'],
                userId: $request->user()?->id
            );

            if (!($res['success'] ?? false)) {
                return redirect()
                    ->back()
                    ->with('error', $res['message']);
            }

            return redirect()
                ->route('admin.spasial', ['tab' => 'datasets'])
                ->with('success', $res['message']);
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', "Gagal menghapus dataset: {$e->getMessage()}");
        }
    }

    /**
     * Restore a soft-deleted dataset from trash.
     */
    public function restore(int $id, Request $request): RedirectResponse
    {
        try {
            $res = $this->spatialService->restoreDataset($id, $request->user()?->id);

            if (!($res['success'] ?? false)) {
                return redirect()
                    ->back()
                    ->with('error', $res['message']);
            }

            return redirect()
                ->route('admin.spasial', ['tab' => 'datasets'])
                ->with('success', $res['message']);
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', "Gagal memulihkan dataset: {$e->getMessage()}");
        }
    }

    // ── FISHERIES UTILIZATION MANAGEMENT ──────────────────────────────────────────

    /**
     * Toggle publication of a fisheries utilization dataset.
     */
    public function togglePublishFisheries(FisheriesDataset $dataset, Request $request): RedirectResponse
    {
        try {
            $isPublished = $this->fisheriesService->togglePublish($dataset, $request->user());
            $msg = $isPublished ? 'Dataset pemanfaatan perikanan berhasil diterbitkan.' : 'Publikasi dataset pemanfaatan perikanan dibatalkan (draf).';
            return redirect()->route('admin.spasial', ['tab' => 'fisheries'])->with('success', $msg);
        } catch (\Throwable $e) {
            return redirect()->route('admin.spasial', ['tab' => 'fisheries'])->with('error', 'Gagal mengubah status: ' . $e->getMessage());
        }
    }

    /**
     * Soft-delete fisheries dataset.
     */
    public function destroyFisheries(FisheriesDataset $dataset, Request $request): RedirectResponse
    {
        $reason = $request->input('deletion_reason', 'Dihapus oleh administrator dari konsol manajemen data spasial.');

        try {
            $this->fisheriesService->softDelete($dataset, $reason, $request->user());
            return redirect()->route('admin.spasial', ['tab' => 'fisheries'])->with('success', 'Dataset perikanan berhasil dipindahkan ke tempat sampah.');
        } catch (\DomainException $e) {
            return redirect()->route('admin.spasial', ['tab' => 'fisheries'])->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return redirect()->route('admin.spasial', ['tab' => 'fisheries'])->with('error', 'Gagal menghapus dataset.');
        }
    }

    /**
     * Restore soft-deleted fisheries dataset.
     */
    public function restoreFisheries(int $id, Request $request): RedirectResponse
    {
        try {
            $this->fisheriesService->restore($id, $request->user());
            return redirect()->route('admin.spasial', ['tab' => 'fisheries'])->with('success', 'Dataset perikanan berhasil dipulihkan dari tempat sampah sebagai draf.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.spasial', ['tab' => 'fisheries'])->with('error', 'Gagal memulihkan dataset: ' . $e->getMessage());
        }
    }
}

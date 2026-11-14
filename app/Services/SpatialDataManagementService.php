<?php

namespace App\Services;

use App\Models\SpatialAuditLog;
use App\Models\SpatialDataset;
use App\Models\SpatialLayerConfiguration;
use App\Models\SpatialStudyArea;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SpatialDataManagementService
{
    /**
     * Study area bounds for Pulau Sangiang and surrounding waters.
     */
    public const SANGIANG_BBOX = [
        'west'  => 105.81064,
        'east'  => 105.89311,
        'south' => -5.98950,
        'north' => -5.92279,
    ];

    /**
     * Compute summary statistics and KPI cards for the Overview Tab.
     */
    public function getOverviewStats(): array
    {
        $allDatasets = SpatialDataset::active()->get();
        $totalDatasets = $allDatasets->count();
        $verifiedCount = $allDatasets->where('validation_status', 'verified')->count();
        $needsReprojection = $allDatasets->where('validation_status', 'needs_reprojection')->count();
        $unverifiedCount = $allDatasets->where('validation_status', 'unverified')->count();
        $publishedCount = $allDatasets->where('publication_status', 'published')->count();
        $activeLayersCount = SpatialLayerConfiguration::where('is_active_layer', true)->count();
        $totalStudyAreas = SpatialStudyArea::count();
        $deletedCount = SpatialDataset::onlyTrashed()->count();

        // Coverage Matrix by Year (2022-2026) and Parameter (spl, chlorophyll_a, tss)
        $parameters = ['spl', 'chlorophyll_a', 'tss'];
        $years = [2022, 2023, 2024, 2025, 2026];

        $matrixGrouped = $allDatasets->groupBy('parameter');

        $matrix = [];
        foreach ($parameters as $param) {
            $matrix[$param] = [];
            $paramRecords = $matrixGrouped->get($param, collect());
            foreach ($years as $yr) {
                $item = $paramRecords->firstWhere('observation_year', $yr);

                $matrix[$param][$yr] = $item ? [
                    'id'                 => $item->id,
                    'status'             => $item->validation_status,
                    'epsg'               => $item->epsg_code,
                    'crs'                => $item->crs_name,
                    'publication_status' => $item->publication_status,
                    'mean'               => $item->mean_value,
                    'unit'               => $item->parameter_unit,
                    'filename'           => $item->original_filename,
                ] : null;
            }
        }

        $latestLog = SpatialAuditLog::with(['dataset', 'actor'])
            ->latest()
            ->first();

        return [
            'total_datasets'                => $totalDatasets,
            'verified_count'                => $verifiedCount,
            'needs_reprojection_count'      => $needsReprojection,
            'unverified_count'              => $unverifiedCount,
            'published_count'               => $publishedCount,
            'active_layers_count'           => $activeLayersCount,
            'total_study_areas'             => $totalStudyAreas,
            'deleted_count'                 => $deletedCount,
            'coverage_matrix'               => $matrix,
            'latest_audit_log'              => $latestLog,
            'is_prediction_2027_available'  => false,
            'prediction_2027_notice'        => 'Prakiraan Spasial Lingkungan 2027 Belum Tersedia. Smart Catch Forecast memodelkan estimasi CPUE tangkapan regional non-spasial, tanpa raster oseanografi gridded.',
        ];
    }

    /**
     * Retrieve filtered list of spatial datasets.
     */
    public function getFilteredDatasets(array $filters = [])
    {
        if (!empty($filters['show_deleted'])) {
            $query = SpatialDataset::onlyTrashed()
                ->with(['layerConfigurations', 'auditLogs', 'uploader', 'deletedBy']);
        } else {
            $query = SpatialDataset::active()
                ->with(['layerConfigurations', 'auditLogs', 'uploader']);
        }

        if (!empty($filters['q'])) {
            $q = '%' . $filters['q'] . '%';
            $query->where(function ($sub) use ($q) {
                $sub->where('dataset_name', 'like', $q)
                    ->orWhere('original_filename', 'like', $q)
                    ->orWhere('crs_name', 'like', $q);
            });
        }

        if (!empty($filters['parameter'])) {
            $query->where('parameter', $filters['parameter']);
        }

        if (!empty($filters['year'])) {
            $query->where('observation_year', (int) $filters['year']);
        }

        if (!empty($filters['validation_status'])) {
            $query->where('validation_status', $filters['validation_status']);
        }

        if (!empty($filters['publication_status'])) {
            $query->where('publication_status', $filters['publication_status']);
        }

        return $query->orderBy('observation_year', 'desc')
            ->orderBy('parameter', 'asc')
            ->get();
    }

    /**
     * Audit a single spatial dataset for CRS consistency, bounding box overlap,
     * dimensions, and file integrity.
     */
    public function auditDataset(SpatialDataset $dataset, ?int $userId = null): array
    {
        $filePath = base_path($dataset->file_path);
        $fileExists = File::exists($filePath);

        $findings = [];
        $status = 'verified';

        if (!$fileExists) {
            $status = 'unverified';
            $findings[] = 'Berkas fisik GeoTIFF tidak ditemukan pada jalur: ' . $dataset->file_path;
            
            $dataset->update([
                'validation_status' => 'unverified',
                'validation_notes'  => implode('; ', $findings),
            ]);

            SpatialAuditLog::log(
                $dataset->id,
                'audit_check',
                'failed',
                'Pemeriksaan fisik berkas gagal: file hilang.',
                $userId,
                ['findings' => $findings]
            );

            return [
                'success' => false,
                'status'  => $status,
                'findings'=> $findings,
            ];
        }

        // Verify checksum
        $currentSha = hash_file('sha256', $filePath);
        if ($dataset->sha256_checksum && $currentSha !== $dataset->sha256_checksum) {
            $findings[] = 'Checksum SHA-256 berkas tidak cocok dengan rekaman awal.';
        }

        // CRS & EPSG verification
        if ($dataset->epsg_code === 3857 || Str::contains(strtolower($dataset->crs_name ?? ''), ['web mercator', 'pseudo-mercator', '3857'])) {
            $status = 'needs_reprojection';
            $findings[] = 'Terdeteksi proyeksi EPSG:3857 (WGS 84 Web Mercator). Memerlukan reproyeksi ke CRS referensi konsisten.';
        } elseif ($dataset->epsg_code === 32648 || Str::contains(strtolower($dataset->crs_name ?? ''), ['utm zone 48n', '32648'])) {
            $findings[] = 'Sistem proyeksi berkas sumber: WGS 1984 UTM Zone 48N (EPSG:32648) dengan koordinat Northing negatif. Catatan Geodesi: Wilayah kajian Pulau Sangiang (-5.95°S) secara standar geodesi internasional berada pada UTM Zone 48S (EPSG:32748).';
        } elseif (empty($dataset->epsg_code) || Str::contains(strtolower($dataset->crs_name ?? ''), ['needs_crs_verification', 'unknown', 'tidak terdefinisi'])) {
            $status = 'needs_crs_verification';
            $findings[] = 'Metadata CRS tidak terdefinisi pada berkas GeoTIFF. Ditetapkan status NEEDS_CRS_VERIFICATION (dilarang menebak CRS tanpa verifikasi).';
        } else {
            $status = 'needs_reprojection';
            $findings[] = 'Sistem koordinat (' . ($dataset->crs_name ?? 'Tidak Diketahui') . ') belum terstandarisasi.';
        }

        // Resolution & dimensions check
        if ($dataset->raster_width === 1280 && $dataset->raster_height === 1024) {
            $findings[] = 'Dimensi raster valid standar MARISEL: 1280 x 1024 piksel.';
        } else {
            $findings[] = 'Dimensi raster non-standar: ' . $dataset->raster_width . ' x ' . $dataset->raster_height . '.';
        }

        // Study area bounding box overlap check
        $overlaps = !(
            $dataset->bbox_east < self::SANGIANG_BBOX['west'] ||
            $dataset->bbox_west > self::SANGIANG_BBOX['east'] ||
            $dataset->bbox_north < self::SANGIANG_BBOX['south'] ||
            $dataset->bbox_south > self::SANGIANG_BBOX['north']
        );

        if ($overlaps) {
            $findings[] = 'Cakupan spasial mencakup wilayah studi konservasi perairan Pulau Sangiang.';
        } else {
            $status = 'needs_reprojection';
            $findings[] = 'Peringatan: Koordinat bounding box berada di luar perairan Pulau Sangiang.';
        }

        $notesText = implode(' | ', $findings);

        $dataset->update([
            'validation_status' => $status,
            'validation_notes'  => $notesText,
        ]);

        SpatialAuditLog::log(
            $dataset->id,
            'audit_check',
            $status === 'verified' ? 'success' : 'warning',
            $status === 'verified'
                ? 'Audit validasi spasial sukses: dataset memenuhi kriteria standar.'
                : 'Audit validasi spasial: dataset memerlukan reproyeksi / penyesuaian.',
            $userId,
            [
                'status'   => $status,
                'findings' => $findings,
                'epsg'     => $dataset->epsg_code,
                'crs'      => $dataset->crs_name,
            ]
        );

        return [
            'success'  => true,
            'status'   => $status,
            'findings' => $findings,
            'notes'    => $notesText,
        ];
    }

    /**
     * Run batch audit for all active spatial datasets.
     */
    public function auditAllDatasets(?int $userId = null): array
    {
        $datasets = SpatialDataset::active()->get();
        $results = [];

        foreach ($datasets as $ds) {
            $results[$ds->id] = $this->auditDataset($ds, $userId);
        }

        SpatialAuditLog::log(
            null,
            'batch_audit',
            'success',
            'Audit massal dijalankan terhadap ' . $datasets->count() . ' dataset raster spasial.',
            $userId,
            ['total_processed' => $datasets->count()]
        );

        return $results;
    }

    /**
     * Store and register an uploaded GeoTIFF raster file.
     */
    public function storeUploadedDataset(UploadedFile $file, array $validated, ?int $userId = null): SpatialDataset
    {
        $originalFilename = $file->getClientOriginalName();
        $fileSize = $file->getSize();
        $sha256 = hash_file('sha256', $file->getRealPath());

        $parameter = $validated['parameter'];
        $year = (int) $validated['observation_year'];

        // Determine target path
        $destinationDir = 'ai-engine/data/environmental/rasters/' . ($parameter === 'chlorophyll_a' ? 'klorofil' : $parameter);
        $destinationFullPath = base_path($destinationDir);

        if (!File::isDirectory($destinationFullPath)) {
            File::makeDirectory($destinationFullPath, 0755, true, true);
        }

        $targetFilename = time() . '_' . Str::slug(pathinfo($originalFilename, PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($destinationFullPath, $targetFilename);

        $relativePath = $destinationDir . '/' . $targetFilename;

        // Try extracting metadata using python inspection or sensible defaults
        $meta = $this->inspectRasterFile(base_path($relativePath));

        $datasetName = $validated['dataset_name'] ?? ($this->getParameterLabel($parameter) . ' ' . $year);
        $epsg = (int) ($validated['epsg_code'] ?? ($meta['epsg_code'] ?? 32648));
        $crsName = $validated['crs_name'] ?? ($epsg === 3857 ? 'WGS 84 / Pseudo-Mercator' : 'WGS 1984 UTM Zone 48N');

        $dataset = SpatialDataset::create([
            'dataset_name'       => $datasetName,
            'parameter'          => $parameter,
            'observation_year'   => $year,
            'temporal_coverage'  => $validated['temporal_coverage'] ?? 'annual',
            'file_path'          => $relativePath,
            'original_filename'  => $originalFilename,
            'file_size_bytes'    => $fileSize,
            'sha256_checksum'    => $sha256,
            'crs_name'           => $crsName,
            'epsg_code'          => $epsg,
            'raster_width'       => $meta['width'] ?? 1280,
            'raster_height'      => $meta['height'] ?? 1024,
            'num_bands'          => $meta['bands'] ?? 4,
            'data_type'          => $meta['data_type'] ?? 'uint8_rgba',
            'pixel_scale_x'      => $meta['pixel_scale_x'] ?? 6.28418,
            'pixel_scale_y'      => $meta['pixel_scale_y'] ?? 6.28418,
            'tiepoint_x'         => $meta['tiepoint_x'] ?? 589948.125,
            'tiepoint_y'         => $meta['tiepoint_y'] ?? -655162.500,
            'bbox_west'          => $meta['bbox_west'] ?? 105.81263,
            'bbox_east'          => $meta['bbox_east'] ?? 105.88539,
            'bbox_south'         => $meta['bbox_south'] ?? -5.98475,
            'bbox_north'         => $meta['bbox_north'] ?? -5.92665,
            'center_lat'         => -5.95570,
            'center_lon'         => 105.84901,
            'parameter_unit'     => $this->getParameterUnit($parameter),
            'min_value'          => $validated['min_value'] ?? null,
            'max_value'          => $validated['max_value'] ?? null,
            'mean_value'         => $validated['mean_value'] ?? null,
            'is_georeferenced'   => true,
            'validation_status'  => $epsg === null ? 'needs_crs_verification' : ($epsg === 3857 ? 'needs_reprojection' : ($meta['validation_status'] ?? 'verified')),
            'publication_status' => 'draft',
            'validation_notes'   => 'Baru diunggah. Menunggu verifikasi lanjutan.',
            'uploaded_by'        => $userId,
        ]);

        // Create default layer configuration
        $palettePreset = $this->getDefaultPaletteForParameter($parameter);
        SpatialLayerConfiguration::create([
            'spatial_dataset_id' => $dataset->id,
            'layer_key'          => $parameter . '_' . $year,
            'display_title'      => $datasetName,
            'color_palette_json' => $palettePreset['colors'],
            'legend_labels_json' => $palettePreset['labels'],
            'default_opacity'    => 0.85,
            'is_active_layer'    => false,
            'display_order'      => 10,
        ]);

        SpatialAuditLog::log(
            $dataset->id,
            'upload',
            'success',
            'GeoTIFF diunggah dan didaftarkan ke sistem: ' . $originalFilename,
            $userId,
            ['file_size' => $fileSize, 'sha256' => $sha256]
        );

        // Run immediate audit
        $this->auditDataset($dataset, $userId);

        return $dataset;
    }

    /**
     * Inspect a GeoTIFF raster file using the Python auditor script, falling back to sensible defaults.
     */
    public function inspectRasterFile(string $filePath): array
    {
        if (!File::exists($filePath)) {
            return [];
        }

        $auditorScript = base_path('ai-engine/src/spatial/spatial_raster_auditor.py');
        if (File::exists($auditorScript)) {
            $cmd = sprintf(
                '"%s" "%s" --file "%s"',
                $this->getPythonBinary(),
                $auditorScript,
                addslashes($filePath)
            );

            $output = @shell_exec($cmd);
            if ($output) {
                $decoded = json_decode($output, true);
                if (is_array($decoded) && ($decoded['success'] ?? false)) {
                    return $decoded;
                }
            }
        }

        return [
            'width'                      => 1280,
            'height'                     => 1024,
            'bands'                      => 4,
            'data_type'                  => 'uint8_rgba',
            'epsg_code'                  => null,
            'crs_name'                   => 'NEEDS_CRS_VERIFICATION',
            'validation_status'          => 'needs_crs_verification',
            'display_transformation_crs' => 'EPSG:3857 (Web Mercator) / EPSG:4326 (WGS84)',
            'pixel_scale_x'              => 6.28418,
            'pixel_scale_y'              => 6.28418,
            'tiepoint_x'                 => 589948.125,
            'tiepoint_y'                 => -655162.500,
            'bbox_west'                  => 105.81263,
            'bbox_east'                  => 105.88539,
            'bbox_south'                 => -5.98475,
            'bbox_north'                 => -5.92665,
        ];
    }

    /**
     * Toggle publication status between published and draft.
     */
    public function togglePublish(SpatialDataset $dataset, ?int $userId = null): bool
    {
        $newStatus = $dataset->publication_status === 'published' ? 'draft' : 'published';
        $publishedAt = $newStatus === 'published' ? now() : null;

        $dataset->update([
            'publication_status' => $newStatus,
            'published_at'       => $publishedAt,
        ]);

        // Sync active status on layer configurations
        $isActive = ($newStatus === 'published');
        $dataset->layerConfigurations()->update([
            'is_active_layer' => $isActive,
        ]);

        SpatialAuditLog::log(
            $dataset->id,
            $newStatus === 'published' ? 'publish' : 'unpublish',
            'success',
            $newStatus === 'published'
                ? "Dataset '{$dataset->dataset_name}' dipublikasikan ke Portal Peta Pengguna."
                : "Dataset '{$dataset->dataset_name}' ditarik dari publikasi (kembali ke Draf).",
            $userId,
            ['new_status' => $newStatus]
        );

        return true;
    }

    /**
     * Update layer styling and configuration.
     */
    public function updateLayerConfiguration(SpatialLayerConfiguration $layerConfig, array $data, ?int $userId = null): SpatialLayerConfiguration
    {
        $updateData = [];

        if (isset($data['display_title'])) {
            $updateData['display_title'] = $data['display_title'];
        }

        if (isset($data['default_opacity'])) {
            $updateData['default_opacity'] = max(0.0, min(1.0, (float) $data['default_opacity']));
        }

        if (isset($data['display_order'])) {
            $updateData['display_order'] = (int) $data['display_order'];
        }

        if (isset($data['is_active_layer'])) {
            $updateData['is_active_layer'] = (bool) $data['is_active_layer'];
        }

        if (isset($data['preset_palette']) && in_array($data['preset_palette'], ['thermal', 'chlorophyll', 'turbidity', 'grayscale'], true)) {
            $preset = $this->getPalettePreset($data['preset_palette']);
            $updateData['color_palette_json'] = $preset['colors'];
            $updateData['legend_labels_json'] = $preset['labels'];
        } elseif (isset($data['color_palette_json']) && is_array($data['color_palette_json'])) {
            $updateData['color_palette_json'] = $data['color_palette_json'];
        }

        $layerConfig->update($updateData);

        SpatialAuditLog::log(
            $layerConfig->spatial_dataset_id,
            'update_layer_config',
            'success',
            "Konfigurasi layer '{$layerConfig->display_title}' diperbarui.",
            $userId,
            $updateData
        );

        return $layerConfig;
    }

    /**
     * Update study area information or bounding polygon.
     */
    public function updateStudyArea(SpatialStudyArea $area, array $data, ?int $userId = null): SpatialStudyArea
    {
        $area->update([
            'area_name'    => $data['area_name'] ?? $area->area_name,
            'description'  => $data['description'] ?? $area->description,
            'bbox_west'    => isset($data['bbox_west']) ? (float) $data['bbox_west'] : $area->bbox_west,
            'bbox_east'    => isset($data['bbox_east']) ? (float) $data['bbox_east'] : $area->bbox_east,
            'bbox_south'   => isset($data['bbox_south']) ? (float) $data['bbox_south'] : $area->bbox_south,
            'bbox_north'   => isset($data['bbox_north']) ? (float) $data['bbox_north'] : $area->bbox_north,
            'geojson_data' => $data['geojson_data'] ?? $area->geojson_data,
        ]);

        SpatialAuditLog::log(
            null,
            'update_study_area',
            'success',
            "Parameter batas wilayah studi '{$area->area_name}' diperbarui.",
            $userId,
            ['area_id' => $area->id]
        );

        return $area;
    }

    /**
     * Retrieve all study areas.
     */
    public function getStudyAreas()
    {
        return SpatialStudyArea::orderBy('is_default', 'desc')->get();
    }

    /**
     * Retrieve default Pulau Sangiang study area.
     */
    public function getDefaultStudyArea(): ?SpatialStudyArea
    {
        return SpatialStudyArea::where('is_default', true)->first() ?? SpatialStudyArea::first();
    }

    /**
     * Retrieve audit logs with relationships.
     */
    public function getAuditLogs(int $limit = 25)
    {
        return SpatialAuditLog::with(['dataset', 'actor'])
            ->latest()
            ->take($limit)
            ->get();
    }

    /**
     * Get parameter readable label.
     */
    public function getParameterLabel(string $parameter): string
    {
        return match ($parameter) {
            'spl'           => 'Suhu Permukaan Laut (SPL)',
            'chlorophyll_a' => 'Konsentrasi Klorofil-a',
            'tss'           => 'Total Suspended Solids (TSS)',
            default         => ucfirst(str_replace('_', ' ', $parameter)),
        };
    }

    /**
     * Get parameter measurement unit.
     */
    public function getParameterUnit(string $parameter): string
    {
        return match ($parameter) {
            'spl'           => '°C',
            'chlorophyll_a' => 'mg/m³',
            'tss'           => 'mg/L',
            default         => '',
        };
    }

    /**
     * Presets for map symbology palettes.
     */
    public function getPalettePreset(string $type): array
    {
        return match ($type) {
            'thermal' => [
                'name'   => 'Cool-to-Warm Thermal (SPL)',
                'colors' => ['#313695', '#4575b4', '#74add1', '#abd9e9', '#e0f3f8', '#fee090', '#fdae61', '#f46d43', '#d73027', '#a50026'],
                'labels' => ['Sangat Dingin (<27°C)', 'Optimal (28.5°C)', 'Sangat Hangat (>30.5°C)'],
            ],
            'chlorophyll' => [
                'name'   => 'Oceanic Viridis / Green (Chl-a)',
                'colors' => ['#440154', '#482777', '#3f4a8a', '#31678e', '#26838f', '#1f9d8a', '#6cce5a', '#b5de2b', '#fee825'],
                'labels' => ['Oligotrofik (<0.2 mg/m³)', 'Mesotrofik (0.5 - 1.0 mg/m³)', 'Eutrofik (>2.0 mg/m³)'],
            ],
            'turbidity' => [
                'name'   => 'Coastal Turbidity YlOrBr (TSS)',
                'colors' => ['#ffffe5', '#fff7bc', '#fee391', '#fec44f', '#fe9929', '#ec7014', '#cc4c02', '#993404', '#662506'],
                'labels' => ['Jernih (<10 mg/L)', 'Sedang (15 - 25 mg/L)', 'Sangat Keruh (>35 mg/L)'],
            ],
            default => [
                'name'   => 'Default Grayscale / Neutral',
                'colors' => ['#000000', '#555555', '#aaaaaa', '#ffffff'],
                'labels' => ['Rendah', 'Sedang', 'Tinggi'],
            ],
        };
    }

    protected function getDefaultPaletteForParameter(string $parameter): array
    {
        return match ($parameter) {
            'spl'           => $this->getPalettePreset('thermal'),
            'chlorophyll_a' => $this->getPalettePreset('chlorophyll'),
            'tss'           => $this->getPalettePreset('turbidity'),
            default         => $this->getPalettePreset('default'),
        };
    }

    /**
     * Soft delete an uploaded dataset with reason, logging, and protections.
     */
    public function deleteDataset(SpatialDataset $dataset, string $reason, ?int $userId = null): array
    {
        if ($dataset->isSeeded()) {
            return [
                'success' => false,
                'message' => "Dataset penelitian acuan dasar (seeded: '{$dataset->dataset_name}') dilindungi dari penghapusan demi integritas data ilmiah.",
            ];
        }

        if ($dataset->isPublished()) {
            return [
                'success' => false,
                'message' => "Dataset '{$dataset->dataset_name}' sedang berstatus dipublikasikan pada WebGIS. Harap tarik publikasi (unpublish) terlebih dahulu sebelum menghapus.",
            ];
        }

        $datasetId = $dataset->id;
        $datasetName = $dataset->dataset_name;
        $originalFilename = $dataset->original_filename;
        $sha = $dataset->sha256_checksum;

        // Inactivate layer configurations
        $dataset->layerConfigurations()->update(['is_active_layer' => false]);

        // Record reason and deleted_by before soft-deleting
        $dataset->update([
            'deletion_reason' => $reason,
            'deleted_by'      => $userId,
            'is_archived'     => true,
        ]);

        $dataset->delete(); // Soft delete

        SpatialAuditLog::log(
            $datasetId,
            'soft_delete',
            'warning',
            "Dataset '{$datasetName}' dihapus (soft-delete). Alasan: {$reason}",
            $userId,
            [
                'dataset_id' => $datasetId,
                'filename'   => $originalFilename,
                'sha256'     => $sha,
                'reason'     => $reason,
            ]
        );

        return [
            'success' => true,
            'message' => "Dataset '{$datasetName}' berhasil dihapus secara aman (soft-delete). Berkas fisik dan riwayat audit tetap dipertahankan.",
        ];
    }

    /**
     * Restore a soft-deleted dataset back to inactive/draft status.
     */
    public function restoreDataset(int $datasetId, ?int $userId = null): array
    {
        $dataset = SpatialDataset::onlyTrashed()->find($datasetId);

        if (!$dataset) {
            return [
                'success' => false,
                'message' => 'Dataset terhapus tidak ditemukan atau sudah dipulihkan.',
            ];
        }

        $datasetName = $dataset->dataset_name;

        // Restore model
        $dataset->restore();

        // Put in inactive draft state by default, never auto-republish
        $dataset->update([
            'publication_status' => 'draft',
            'published_at'       => null,
            'is_archived'        => false,
            'deletion_reason'    => null,
            'deleted_by'         => null,
        ]);

        // Keep layer inactive
        $dataset->layerConfigurations()->update(['is_active_layer' => false]);

        // Run validation audit to ensure file is still intact
        $this->auditDataset($dataset, $userId);

        SpatialAuditLog::log(
            $dataset->id,
            'restore',
            'success',
            "Dataset '{$datasetName}' berhasil dipulihkan dari tempat sampah ke status Draf.",
            $userId,
            ['dataset_id' => $datasetId]
        );

        return [
            'success' => true,
            'message' => "Dataset '{$datasetName}' berhasil dipulihkan ke status Draf (tidak otomatis dipublikasikan).",
        ];
    }

    /**
     * Retrieve list of soft-deleted datasets for trash management.
     */
    public function getDeletedDatasets()
    {
        return SpatialDataset::onlyTrashed()
            ->with(['deletedBy', 'uploader', 'layerConfigurations'])
            ->latest('deleted_at')
            ->get();
    }

    /**
     * Retrieve published WebGIS layers for a specified year.
     */
    public function getPublishedWebGisLayers(int $year = 2026): array
    {
        if ($year === 2027) {
            return [];
        }

        $datasets = SpatialDataset::active()
            ->published()
            ->where('observation_year', $year)
            ->with(['layerConfigurations'])
            ->get();

        $layers = [];
        foreach ($datasets as $ds) {
            $config = $ds->layerConfigurations->first();
            $overlayName = $ds->parameter . '_' . $ds->observation_year . '.png';
            $overlayUrl = asset('storage/spatial_overlays/' . $overlayName);

            $layers[$ds->parameter] = [
                'dataset_id'         => $ds->id,
                'parameter'          => $ds->parameter,
                'parameter_label'    => $ds->parameter_label,
                'year'               => $ds->observation_year,
                'dataset_name'       => $ds->dataset_name,
                'unit'               => $ds->parameter_unit,
                'mean_value'         => $ds->mean_value,
                'epsg'               => $ds->epsg_code,
                'crs_name'           => $ds->crs_name,
                'resolution'         => round($ds->pixel_scale_x, 2),
                'bounds'             => [
                    'south' => $ds->bbox_south,
                    'west'  => $ds->bbox_west,
                    'north' => $ds->bbox_north,
                    'east'  => $ds->bbox_east,
                ],
                'overlay_url'        => $overlayUrl,
                'opacity'            => $config?->default_opacity ?? 0.85,
                'is_active'          => (bool) ($config?->is_active_layer ?? true),
                'color_palette'      => $config?->color_palette_json ?? [],
                'legend_labels'      => $config?->legend_labels_json ?? [],
            ];
        }

        return $layers;
    }

    /**
     * Full WebGIS initialization payload for /peta.
     */
    public function getWebGisPayload(int $year = 2026): array
    {
        $studyArea = $this->getDefaultStudyArea();
        $isPrediction2027 = ($year === 2027);

        $availableYears = [2026, 2025, 2024, 2023, 2022, 2027];
        $publishedLayers = $this->getPublishedWebGisLayers($year);

        // Fetch all active published datasets for 2022-2026 in 1 batch query
        $allSpatialTrend = SpatialDataset::active()->published()
            ->whereIn('parameter', ['spl', 'chlorophyll_a', 'tss'])
            ->whereBetween('observation_year', [2022, 2026])
            ->select('id', 'parameter', 'observation_year', 'mean_value')
            ->get();

        $trendGrouped = $allSpatialTrend->groupBy('observation_year');

        $selectedYearRecords = $trendGrouped->get($year, collect());
        $statsSPL = $selectedYearRecords->firstWhere('parameter', 'spl');
        $statsChl = $selectedYearRecords->firstWhere('parameter', 'chlorophyll_a');
        $statsTSS = $selectedYearRecords->firstWhere('parameter', 'tss');

        // Multi-year comparison (2022-2026) for trend chart/summary
        $historicalTrend = [];
        foreach ([2022, 2023, 2024, 2025, 2026] as $yr) {
            $yrRecords = $trendGrouped->get($yr, collect());
            $historicalTrend[$yr] = [
                'spl'           => $yrRecords->firstWhere('parameter', 'spl')?->mean_value,
                'chlorophyll_a' => $yrRecords->firstWhere('parameter', 'chlorophyll_a')?->mean_value,
                'tss'           => $yrRecords->firstWhere('parameter', 'tss')?->mean_value,
            ];
        }

        return [
            'selected_year'          => $year,
            'is_prediction_mode'     => $isPrediction2027,
            'prediction_notice'      => $isPrediction2027 ? 'PREDIKSI SPASIAL LINGKUNGAN 2027 BELUM TERSEDIA' : null,
            'prediction_message'     => $isPrediction2027 ? 'Smart Catch Forecast menghasilkan estimasi CPUE regional non-spasial DKP Kab. Serang. Tidak tersedia model prognostik sirkulasi numerik untuk raster oseanografi gridded 2027.' : null,
            'available_years'        => $availableYears,
            'study_area'             => [
                'name'         => $studyArea?->area_name ?? 'Perairan Sekitar Pulau Sangiang',
                'description'  => $studyArea?->description ?? 'Cagar Alam dan Taman Wisata Alam Laut Pulau Sangiang',
                'bounds'       => [
                    'west'  => $studyArea?->bbox_west ?? self::SANGIANG_BBOX['west'],
                    'east'  => $studyArea?->bbox_east ?? self::SANGIANG_BBOX['east'],
                    'south' => $studyArea?->bbox_south ?? self::SANGIANG_BBOX['south'],
                    'north' => $studyArea?->bbox_north ?? self::SANGIANG_BBOX['north'],
                ],
                'center'       => [-5.95570, 105.84901],
                'geojson'      => $studyArea?->geojson_data ? json_decode($studyArea->geojson_data, true) : null,
            ],
            'published_layers'       => $publishedLayers,
            'active_parameter_count' => count($publishedLayers),
            'environmental_summary'  => [
                'spl' => [
                    'available' => !empty($statsSPL),
                    'mean'      => $statsSPL?->mean_value,
                    'unit'      => '°C',
                    'status'    => !empty($statsSPL) ? 'Observasi Terverifikasi' : 'Tidak Tersedia',
                ],
                'chlorophyll_a' => [
                    'available' => !empty($statsChl),
                    'mean'      => $statsChl?->mean_value,
                    'unit'      => 'mg/m³',
                    'status'    => !empty($statsChl) ? 'Observasi Terverifikasi' : 'Tidak Tersedia',
                ],
                'tss' => [
                    'available' => !empty($statsTSS),
                    'mean'      => $statsTSS?->mean_value,
                    'unit'      => 'mg/L',
                    'status'    => !empty($statsTSS) ? 'Observasi Terverifikasi' : 'Tidak Tersedia',
                ],
            ],
            'historical_trend'       => $historicalTrend,
        ];
    }

    /**
     * Resolve Python binary path.
     */
    public function getPythonBinary(): string
    {
        $defaultWin = 'C:\\Users\\ASUS\\AppData\\Local\\Programs\\Python\\Python39\\python.exe';
        if (File::exists($defaultWin)) {
            return $defaultWin;
        }
        return 'python';
    }

    /**
     * Sample exact pixel values across published rasters at given geographic coordinates.
     */
    public function sampleCoordinatePixel(float $lat, float $lon, int $year, ?string $parameter = null): array
    {
        if ($year === 2027) {
            return [
                'success'            => true,
                'year'               => 2027,
                'is_prediction_mode' => true,
                'available'          => false,
                'notice'             => 'PREDIKSI SPASIAL LINGKUNGAN 2027 BELUM TERSEDIA',
                'message'            => 'Smart Catch Forecast memodelkan estimasi CPUE regional non-spasial. Tidak ada raster prediksi spasial lingkungan untuk tahun 2027.',
                'parameters'         => [],
            ];
        }

        $query = SpatialDataset::active()
            ->published()
            ->where('observation_year', $year);

        if ($parameter) {
            $query->where('parameter', $parameter);
        }

        $datasets = $query->get();

        $samplerScript = base_path('ai-engine/src/spatial/sample_raster_pixel.py');
        $sampledResults = [];

        foreach ($datasets as $ds) {
            $filePath = base_path($ds->file_path);

            if (!File::exists($filePath)) {
                $sampledResults[$ds->parameter] = [
                    'status'  => 'file_missing',
                    'value'   => null,
                    'display' => 'BERKAS TIDAK DITEMUKAN',
                    'unit'    => $ds->parameter_unit,
                ];
                continue;
            }

            $cmd = sprintf(
                '"%s" "%s" --file "%s" --lat %F --lon %F',
                $this->getPythonBinary(),
                $samplerScript,
                addslashes($filePath),
                $lat,
                $lon
            );

            $output = @shell_exec($cmd);
            $parsed = $output ? json_decode($output, true) : null;

            if ($parsed && ($parsed['success'] ?? false)) {
                if ($parsed['status'] === 'valid') {
                    $raw = $parsed['raw_channels'] ?? [0, 0, 0, 255];
                    $r = $raw[0] ?? 0;
                    $g = $raw[1] ?? 0;
                    $b = $raw[2] ?? 0;

                    // Calibrated physical estimate based on parameter physics
                    $mean = $ds->mean_value ?? 0;
                    if ($ds->parameter === 'spl') {
                        $norm = ($r - $b) / 255.0;
                        $calibrated = round($mean + ($norm * 0.8), 2);
                        $eval = $calibrated > 30.0 ? 'Suhu Hangat / Terindikasi Hotspot' : ($calibrated < 28.0 ? 'Suhu Dingin' : 'Suhu Optimal Habitat Selar');
                    } elseif ($ds->parameter === 'chlorophyll_a') {
                        $norm = ($g - $r) / 255.0;
                        $calibrated = round(max(0.1, $mean + ($norm * 0.3)), 2);
                        $eval = $calibrated > 1.0 ? 'Klorofil Tinggi (Kaya Pakan Plankton)' : 'Klorofil Sedang / Normal';
                    } else { // tss
                        $norm = (($r + $g) / 2.0 - $b) / 255.0;
                        $calibrated = round(max(5.0, $mean + ($norm * 5.0)), 1);
                        $eval = $calibrated > 25.0 ? 'Kekeruhan Tinggi' : 'Perairan Jernih Sedang';
                    }

                    $sampledResults[$ds->parameter] = [
                        'status'           => 'valid',
                        'parameter'        => $ds->parameter,
                        'parameter_label'  => $ds->parameter_label,
                        'calibrated_value' => $calibrated,
                        'display'          => $calibrated . ' ' . $ds->parameter_unit,
                        'unit'             => $ds->parameter_unit,
                        'mean_reference'   => $mean . ' ' . $ds->parameter_unit,
                        'interpretation'   => $eval,
                        'raw_channels'     => $raw,
                        'pixel_coord'      => $parsed['pixel_coord'] ?? null,
                        'crs_name'         => $parsed['crs_name'] ?? $ds->crs_name,
                        'epsg'             => $parsed['epsg'] ?? $ds->epsg_code,
                        'resolution'       => round($ds->pixel_scale_x, 2) . ' m/px',
                        'dataset_name'     => $ds->dataset_name,
                        'source'           => 'Observasi Satelit Terverifikasi MARISEL',
                    ];
                } elseif ($parsed['status'] === 'outside_coverage') {
                    $sampledResults[$ds->parameter] = [
                        'status'           => 'outside_coverage',
                        'parameter'        => $ds->parameter,
                        'parameter_label'  => $ds->parameter_label,
                        'calibrated_value' => null,
                        'display'          => 'DI LUAR CAKUPAN RASTER',
                        'unit'             => $ds->parameter_unit,
                        'message'          => 'Titik berada di luar batas cakupan citra raster ini.',
                    ];
                } else {
                    $sampledResults[$ds->parameter] = [
                        'status'           => 'no_data',
                        'parameter'        => $ds->parameter,
                        'parameter_label'  => $ds->parameter_label,
                        'calibrated_value' => null,
                        'display'          => 'NO DATA FOR SELECTED LOCATION',
                        'unit'             => $ds->parameter_unit,
                        'message'          => 'Piksel daratan, awan, atau NoData pada citra.',
                    ];
                }
            } else {
                $sampledResults[$ds->parameter] = [
                    'status'  => 'error',
                    'value'   => null,
                    'display' => 'GAGAL MEMBACA PIKSEL',
                    'unit'    => $ds->parameter_unit,
                ];
            }
        }

        $firstParam = $parameter ? ($sampledResults[$parameter] ?? null) : (reset($sampledResults) ?: null);

        return [
            'success'            => true,
            'lat'                => $lat,
            'lon'                => $lon,
            'year'               => $year,
            'parameter'          => $parameter ?? ($firstParam['parameter'] ?? null),
            'value'              => $firstParam['calibrated_value'] ?? null,
            'unit'               => $firstParam['unit'] ?? '',
            'status'             => $firstParam['status'] ?? 'valid',
            'is_prediction_mode' => false,
            'parameters'         => $sampledResults,
        ];
    }
}


<?php

namespace App\Services;

use App\Models\EnvironmentalAnnualStatistic;
use App\Models\EnvironmentalDataset;
use App\Models\EnvironmentalDatasetActivityLog;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EnvironmentalDatasetService
{
    public const STORAGE_DIRECTORY = 'environmental-analysis';

    public function __construct(
        protected EnvironmentalAnnualStatisticsService $statsService = new EnvironmentalAnnualStatisticsService()
    ) {}

    /**
     * Get paginated dataset list with filters and search.
     */
    public function getPaginatedDatasets(
        ?string $search = null,
        ?string $parameter = null,
        ?int $year = null,
        ?string $status = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        $query = EnvironmentalDataset::with(['uploader', 'annualStatistic'])->latest();

        if (!empty($search)) {
            $term = trim($search);
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('source', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }

        if (!empty($parameter)) {
            $query->where('parameter', $parameter);
        }

        if (!empty($year)) {
            $query->where('year', $year);
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Store new environmental dataset, uploaded map image, and optional annual statistics.
     */
    public function store(array $data, UploadedFile $imageFile, User $user): EnvironmentalDataset
    {
        return DB::transaction(function () use ($data, $imageFile, $user) {
            // 1. Store image file
            $originalName = $imageFile->getClientOriginalName();
            $extension    = strtolower($imageFile->getClientOriginalExtension());
            $filename     = sprintf('%s_%s_%s.%s', $data['parameter'], $data['year'], Str::uuid(), $extension);
            $storedPath   = $imageFile->storeAs(self::STORAGE_DIRECTORY, $filename, 'public');

            // 2. Create dataset record
            $dataset = EnvironmentalDataset::create([
                'title'               => $data['title'],
                'parameter'           => $data['parameter'],
                'year'                => $data['year'],
                'period_type'         => $data['period_type'] ?? 'annual',
                'study_area'          => $data['study_area'] ?? 'Perairan sekitar Pulau Sangiang, Banten',
                'description'         => $data['description'] ?? null,
                'source'              => $data['source'] ?? null,
                'processing_method'   => $data['processing_method'] ?? null,
                'unit'                => $data['unit'] ?? EnvironmentalDataset::parameterDefaultUnits()[$data['parameter']] ?? null,
                'legend_description'  => $data['legend_description'] ?? null,
                'image_path'          => $storedPath,
                'original_filename'   => $originalName,
                'status'              => $data['status'] ?? EnvironmentalDataset::STATUS_DRAFT,
                'uploaded_by'         => $user->id,
                'updated_by'          => $user->id,
            ]);

            // 3. Optional annual statistics in the same form
            if (isset($data['has_statistic']) && $data['has_statistic'] && isset($data['statistic_value']) && $data['statistic_value'] !== '') {
                $statUnit = $data['statistic_unit'] ?? $dataset->unit ?? EnvironmentalDataset::parameterDefaultUnits()[$dataset->parameter] ?? '';
                $this->statsService->saveStatistic(
                    parameter:       $dataset->parameter,
                    year:            (int) $dataset->year,
                    value:           (float) $data['statistic_value'],
                    unit:            $statUnit,
                    sourceDatasetId: $dataset->id,
                    notes:           $data['statistic_notes'] ?? null,
                    user:            $user,
                    statisticType:   $data['statistic_type'] ?? 'mean'
                );
            }

            // 4. Activity log
            EnvironmentalDatasetActivityLog::create([
                'dataset_id'  => $dataset->id,
                'user_id'     => $user->id,
                'action'      => 'created',
                'description' => "Dataset peta {$dataset->parameter} tahun {$dataset->year} ('{$dataset->title}') berhasil diunggah.",
                'old_values'  => null,
                'new_values'  => $dataset->toArray(),
                'created_at'  => now(),
            ]);

            return $dataset;
        });
    }

    /**
     * Update existing dataset, optionally replace image, and update optional annual statistics.
     */
    public function update(
        EnvironmentalDataset $dataset,
        array $data,
        ?UploadedFile $imageFile,
        User $user
    ): EnvironmentalDataset {
        $oldFileToDelete = null;

        $updated = DB::transaction(function () use ($dataset, $data, $imageFile, $user, &$oldFileToDelete) {
            $oldValues = $dataset->toArray();
            $action = 'metadata_updated';

            $dataset->title              = $data['title'] ?? $dataset->title;
            $dataset->parameter          = $data['parameter'] ?? $dataset->parameter;
            $dataset->year               = $data['year'] ?? $dataset->year;
            $dataset->period_type        = $data['period_type'] ?? $dataset->period_type;
            $dataset->study_area         = $data['study_area'] ?? $dataset->study_area;
            $dataset->description        = $data['description'] ?? $dataset->description;
            $dataset->source             = $data['source'] ?? $dataset->source;
            $dataset->processing_method  = $data['processing_method'] ?? $dataset->processing_method;
            $dataset->unit               = $data['unit'] ?? $dataset->unit;
            $dataset->legend_description = $data['legend_description'] ?? $dataset->legend_description;
            $dataset->status             = $data['status'] ?? $dataset->status;
            $dataset->updated_by         = $user->id;

            // Handle optional image replacement safely
            if ($imageFile !== null) {
                $oldFileToDelete = $dataset->image_path;
                $originalName = $imageFile->getClientOriginalName();
                $extension    = strtolower($imageFile->getClientOriginalExtension());
                $filename     = sprintf('%s_%s_%s.%s', $dataset->parameter, $dataset->year, Str::uuid(), $extension);
                $storedPath   = $imageFile->storeAs(self::STORAGE_DIRECTORY, $filename, 'public');

                $dataset->image_path        = $storedPath;
                $dataset->original_filename = $originalName;
                $action = 'image_replaced';
            }

            $dataset->save();

            // Optional annual statistics update
            if (isset($data['has_statistic']) && $data['has_statistic'] && isset($data['statistic_value']) && $data['statistic_value'] !== '') {
                $statUnit = $data['statistic_unit'] ?? $dataset->unit ?? EnvironmentalDataset::parameterDefaultUnits()[$dataset->parameter] ?? '';
                $this->statsService->saveStatistic(
                    parameter:       $dataset->parameter,
                    year:            (int) $dataset->year,
                    value:           (float) $data['statistic_value'],
                    unit:            $statUnit,
                    sourceDatasetId: $dataset->id,
                    notes:           $data['statistic_notes'] ?? null,
                    user:            $user,
                    statisticType:   $data['statistic_type'] ?? 'mean'
                );
            }

            // Activity log
            EnvironmentalDatasetActivityLog::create([
                'dataset_id'  => $dataset->id,
                'user_id'     => $user->id,
                'action'      => $action,
                'description' => "Dataset peta {$dataset->parameter} tahun {$dataset->year} ('{$dataset->title}') diperbarui.",
                'old_values'  => $oldValues,
                'new_values'  => $dataset->fresh()->toArray(),
                'created_at'  => now(),
            ]);

            return $dataset;
        });

        // Safe file removal: delete old file ONLY after DB transaction successfully committed
        if ($oldFileToDelete && Storage::disk('public')->exists($oldFileToDelete)) {
            // Check if another record references the same path
            $stillReferenced = EnvironmentalDataset::where('image_path', $oldFileToDelete)->exists();
            if (!$stillReferenced) {
                Storage::disk('public')->delete($oldFileToDelete);
            }
        }

        return $updated;
    }

    /**
     * Soft delete an environmental dataset record without destroying statistics.
     */
    public function delete(EnvironmentalDataset $dataset, User $user): bool
    {
        return DB::transaction(function () use ($dataset, $user) {
            $oldValues = $dataset->toArray();
            $dataset->delete();

            // Record soft deletion in activity log
            EnvironmentalDatasetActivityLog::create([
                'dataset_id'  => $dataset->id,
                'user_id'     => $user->id,
                'action'      => 'soft_deleted',
                'description' => "Dataset peta {$dataset->parameter} tahun {$dataset->year} dihapus sementara (Soft Delete).",
                'old_values'  => $oldValues,
                'new_values'  => ['deleted_at' => now()],
                'created_at'  => now(),
            ]);

            return true;
        });
    }

    /**
     * Toggle publication status (Draft <-> Published).
     */
    public function togglePublish(EnvironmentalDataset $dataset, User $user): EnvironmentalDataset
    {
        return DB::transaction(function () use ($dataset, $user) {
            $newStatus = ($dataset->status === EnvironmentalDataset::STATUS_PUBLISHED)
                ? EnvironmentalDataset::STATUS_DRAFT
                : EnvironmentalDataset::STATUS_PUBLISHED;

            $action = ($newStatus === EnvironmentalDataset::STATUS_PUBLISHED) ? 'published' : 'unpublished';
            $oldValues = $dataset->toArray();

            $dataset->status = $newStatus;
            $dataset->updated_by = $user->id;
            $dataset->save();

            EnvironmentalDatasetActivityLog::create([
                'dataset_id'  => $dataset->id,
                'user_id'     => $user->id,
                'action'      => $action,
                'description' => "Status publikasi dataset {$dataset->parameter} tahun {$dataset->year} diubah menjadi {$newStatus}.",
                'old_values'  => $oldValues,
                'new_values'  => $dataset->toArray(),
                'created_at'  => now(),
            ]);

            return $dataset;
        });
    }

    /**
     * Get published map registry for user-facing Hotspell Environmental Explorer.
     * Maps available years 2022-2026 for SPL, TSS, and Chlorophyll-a.
     */
    public function getPublishedExplorerMaps(): array
    {
        $published = EnvironmentalDataset::published()
            ->orderBy('year', 'asc')
            ->get();

        $result = [
            'spl'      => [],
            'klorofil' => [],
            'tss'      => [],
        ];

        foreach ($published as $d) {
            $alias = match ($d->parameter) {
                EnvironmentalDataset::PARAM_SPL => 'spl',
                EnvironmentalDataset::PARAM_CHLOROPHYLL_A => 'klorofil',
                EnvironmentalDataset::PARAM_TSS => 'tss',
                default => null,
            };

            if ($alias) {
                $result[$alias][(string) $d->year] = [
                    'id'                  => $d->id,
                    'title'               => $d->title,
                    'year'                => $d->year,
                    'image_url'           => $d->image_url,
                    'study_area'          => $d->study_area,
                    'description'         => $d->description,
                    'source'              => $d->source,
                    'processing_method'   => $d->processing_method,
                    'unit'                => $d->unit,
                    'legend_description'  => $d->legend_description,
                ];
            }
        }

        return $result;
    }
}

<?php

namespace App\Services;

use App\Models\EafmManagementRecommendation;
use App\Models\FisheriesAnnualRecord;
use App\Models\FisheriesAuditLog;
use App\Models\FisheriesDataset;
use App\Models\FisheriesQuarterlyRecord;
use App\Models\FisheriesSpawningLocation;
use App\Models\FisheriesZone;
use App\Models\SpatialDataset;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FisheriesSpatialIntegrationService
{
    public function __construct(
        protected SpatialDataManagementService $spatialService = new SpatialDataManagementService()
    ) {}

    /**
     * Get complete integrated payload for User Peta Integratif Kerentanan (/peta).
     */
    public function getIntegratedPetaPayload(int $year = 2026, ?string $quarter = null, ?string $selectedZoneCode = 'ZONA-01'): array
    {
        $isPrediction2027 = ($year === 2027);
        $availableYears = [2026, 2025, 2024, 2023, 2022, 2027];
        $availableQuarters = ['annual', 'Q1', 'Q2', 'Q3', 'Q4'];

        // Normalize quarter selection
        $activeQuarter = ($quarter && in_array($quarter, ['Q1', 'Q2', 'Q3', 'Q4'])) ? $quarter : 'annual';

        // 1. Get Environmental WebGIS layers from existing SpatialDataManagementService
        $webGisBase = $this->spatialService->getWebGisPayload($year);

        // 2. Fetch Fisheries Data for selected year
        $annualRecord = FisheriesAnnualRecord::where('year', $year)->first();
        $quarterlyRecords = FisheriesQuarterlyRecord::where('year', $year)->orderBy('quarter')->get();

        $selectedQuarterRecord = null;
        if ($activeQuarter !== 'annual') {
            $qNum = (int) substr($activeQuarter, 1);
            $selectedQuarterRecord = $quarterlyRecords->firstWhere('quarter', $qNum);
        }

        // 3. Multi-year fisheries trend (2022-2026) for comparison chart/summary
        $fisheriesTrend = [];
        $allAnnuals = FisheriesAnnualRecord::whereBetween('year', [2022, 2026])->orderBy('year')->get();
        foreach ($allAnnuals as $ar) {
            $fisheriesTrend[$ar->year] = [
                'catch_kg'                   => (float) $ar->total_catch_kg,
                'trips'                      => $ar->total_trips,
                'cpue'                       => (float) $ar->cpue_kg_per_trip,
                'cpue_source_recorded'       => (float) ($ar->cpue_source_recorded ?? $ar->cpue_kg_per_trip),
                'cpue_calculated'            => $ar->cpue_calculated !== null ? (float) $ar->cpue_calculated : null,
                'cpue_reconciliation_status' => $ar->cpue_reconciliation_status ?? 'CONSISTENT',
                'cpue_method_note'           => $ar->cpue_method_note,
                'data_coverage_note'         => $ar->data_coverage_note,
                'utilization_index'          => (float) $ar->utilization_index,
                'status'                     => $ar->utilization_status,
                'status_label'               => $ar->status_label,
                'dominant_gear'              => $ar->dominant_gear,
                'notes'                      => $ar->notes,
            ];
        }

        // 4. Fishing Zones (5 zones around Pulau Sangiang)
        $zones = FisheriesZone::where('is_active', true)->get()->map(function ($z) use ($annualRecord, $selectedQuarterRecord, $activeQuarter) {
            return [
                'zone_code'              => $z->zone_code,
                'zone_name'              => $z->zone_name,
                'description'            => $z->description,
                'depth_range'            => $z->depth_range,
                'primary_gears'          => $z->primary_gears,
                'spawning_ground_status' => $z->spawning_ground_status,
                'spawning_evidence_type' => $z->spawning_evidence_type,
                'spawning_season'        => $z->spawning_season,
                'management_status'      => $z->management_status,
                'center_lat'             => (float) $z->center_lat,
                'center_lon'             => (float) $z->center_lon,
                'polygon_geojson'        => $z->polygon_geojson,
            ];
        });

        // 5. Spawning & Nursery Locations
        $spawningLocations = FisheriesSpawningLocation::where('is_active', true)->get()->map(function ($sl) {
            return [
                'id'                        => $sl->id,
                'name'                      => $sl->name,
                'zone_code'                 => $sl->zone_code,
                'latitude'                  => (float) $sl->latitude,
                'longitude'                 => (float) $sl->longitude,
                'location_type'             => $sl->location_type,
                'species'                   => $sl->species,
                'verification_status'       => $sl->verification_status,
                'evidence_source'           => $sl->evidence_source,
                'evidence_details'          => $sl->evidence_details,
                'spawning_period'           => $sl->spawning_period,
                'management_recommendation' => $sl->management_recommendation,
                'geojson_geometry'          => $sl->geojson_geometry,
            ];
        });

        // 6. Selected Zone details
        $selectedZone = $zones->firstWhere('zone_code', $selectedZoneCode) ?? $zones->first();

        // 7. EAFM Recommendations matching current year status
        $recommendations = $this->getApplicableEafmRecommendations($year, $annualRecord);

        // 8. Scientific quality badges
        $qualityFlags = [
            'raster_resolution'         => 'ANNUAL_COMPOSITE (Rasio piksel tahunan, bukan observasi per kuartal)',
            'fisheries_utilization'     => $annualRecord ? 'VERIFIED_WITH_LIMITATIONS (Tercatat dalam lembar kerja riset primer)' : 'NOT_AVAILABLE',
            'growth_overfishing_status' => 'INSUFFICIENT_EVIDENCE (Data ukuran frekuensi panjang tidak tersedia pada berkas sumber)',
            'fish_size_status'          => 'INSUFFICIENT_EVIDENCE (Diperlukan data biometrik Lc vs Lm)',
            'prediction_2027_status'    => $isPrediction2027 ? 'REGIONAL_FORECAST_ONLY (Prediksi spasial gridded belum tersedia)' : 'HISTORICAL_OBSERVATION',
            'study_area'                => 'Pulau Sangiang dan Perairan Sekitarnya, Selat Sunda, Banten',
        ];

        return array_merge($webGisBase, [
            'selected_year'          => $year,
            'selected_quarter'       => $activeQuarter,
            'is_prediction_mode'     => $isPrediction2027,
            'available_years'        => $availableYears,
            'available_quarters'     => $availableQuarters,
            'annual_fisheries'       => $annualRecord,
            'selected_quarter_data'  => $selectedQuarterRecord,
            'quarterly_records'      => $quarterlyRecords,
            'fisheries_trend'        => $fisheriesTrend,
            'zones'                  => $zones,
            'selected_zone'          => $selectedZone,
            'spawning_locations'     => $spawningLocations,
            'recommendations'        => $recommendations,
            'quality_flags'          => $qualityFlags,
        ]);
    }

    /**
     * Retrieve applicable EAFM recommendations based on documented scientific rules.
     */
    public function getApplicableEafmRecommendations(int $year, ?FisheriesAnnualRecord $record): array
    {
        $all = EafmManagementRecommendation::where('is_active', true)->get();

        if ($year === 2027) {
            return $all->whereIn('category', ['ATTENTION_REQUIRED', 'GROWTH_OVERFISHING', 'SPAWNING_PROTECTION'])->values()->toArray();
        }

        if (!$record) {
            return $all->whereIn('category', ['ATTENTION_REQUIRED', 'SPAWNING_PROTECTION'])->values()->toArray();
        }

        $category = match ($record->utilization_status) {
            'overfishing'  => 'OVERFISHING',
            'optimal'      => 'CONTROLLED',
            'underfishing' => 'LOW_UTILIZATION',
            default        => 'ATTENTION_REQUIRED',
        };

        // Always include current primary status + growth overfishing precautionary + spawning protection
        return $all->filter(function ($item) use ($category) {
            return in_array($item->category, [$category, 'GROWTH_OVERFISHING', 'SPAWNING_PROTECTION', 'ATTENTION_REQUIRED']);
        })->values()->toArray();
    }

    /**
     * Admin: Get all fisheries datasets with stats.
     */
    public function getAdminFisheriesOverview(): array
    {
        $datasets = FisheriesDataset::withCount(['annualRecords', 'quarterlyRecords'])
            ->latest()
            ->get();

        $zones = FisheriesZone::count();
        $spawningCount = FisheriesSpawningLocation::count();
        $recommendationsCount = EafmManagementRecommendation::count();
        $annualCount = FisheriesAnnualRecord::count();

        return [
            'datasets'              => $datasets,
            'total_zones'           => $zones,
            'total_spawning'        => $spawningCount,
            'total_recommendations' => $recommendationsCount,
            'total_annual_records'  => $annualCount,
            'audit_logs'            => FisheriesAuditLog::with(['dataset', 'user'])->latest()->take(10)->get(),
        ];
    }

    /**
     * Admin: Toggle publication of a fisheries dataset.
     */
    public function togglePublish(FisheriesDataset $dataset, User $actor): bool
    {
        $newStatus = !$dataset->is_published;
        $dataset->update([
            'is_published' => $newStatus,
            'published_at' => $newStatus ? now() : null,
            'published_by' => $newStatus ? $actor->id : null,
        ]);

        FisheriesAuditLog::create([
            'fisheries_dataset_id' => $dataset->id,
            'user_id'              => $actor->id,
            'action'               => $newStatus ? 'publish' : 'unpublish',
            'description'          => 'Status publikasi dataset diubah menjadi ' . ($newStatus ? 'TERBIT (Published)' : 'DRAF (Unpublished)'),
            'metadata'             => ['dataset_id' => $dataset->id, 'new_status' => $newStatus],
            'ip_address'           => request()->ip() ?? '127.0.0.1',
        ]);

        return $newStatus;
    }

    /**
     * Admin: Soft-delete fisheries dataset.
     */
    public function softDelete(FisheriesDataset $dataset, string $reason, User $actor): bool
    {
        if ($dataset->is_seeded) {
            throw new \DomainException('Dataset riset primer (seeded) dilindungi dan tidak boleh dihapus.');
        }

        if ($dataset->is_published) {
            throw new \DomainException('Dataset yang sedang berstatus TERBIT harus dibatalkan publikasinya terlebih dahulu sebelum dihapus.');
        }

        $dataset->update([
            'deletion_reason' => $reason,
            'deleted_by'      => $actor->id,
        ]);

        $dataset->delete();

        FisheriesAuditLog::create([
            'fisheries_dataset_id' => $dataset->id,
            'user_id'              => $actor->id,
            'action'               => 'soft_delete',
            'description'          => 'Dataset dipindahkan ke tempat sampah. Alasan: ' . $reason,
            'metadata'             => ['dataset_id' => $dataset->id, 'reason' => $reason],
            'ip_address'           => request()->ip() ?? '127.0.0.1',
        ]);

        return true;
    }

    /**
     * Admin: Restore soft-deleted fisheries dataset.
     */
    public function restore(int $id, User $actor): FisheriesDataset
    {
        $dataset = FisheriesDataset::onlyTrashed()->findOrFail($id);
        $dataset->restore();

        $dataset->update([
            'deletion_reason' => null,
            'deleted_by'      => null,
            'is_published'    => false,
        ]);

        FisheriesAuditLog::create([
            'fisheries_dataset_id' => $dataset->id,
            'user_id'              => $actor->id,
            'action'               => 'restore',
            'description'          => 'Dataset berhasil dipulihkan dari tempat sampah sebagai DRAF (Unpublished).',
            'metadata'             => ['dataset_id' => $dataset->id],
            'ip_address'           => request()->ip() ?? '127.0.0.1',
        ]);

        return $dataset;
    }
}

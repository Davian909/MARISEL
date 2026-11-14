<?php

namespace App\Services;

use App\Models\ForecastDataCorrection;
use App\Models\ForecastDataIssue;
use App\Models\ForecastDataset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SmartCatchRemediationService
{
    /**
     * Record a manual cell correction for a dataset.
     */
    public function createManualCorrection(ForecastDataset $dataset, array $data, int $userId): ForecastDataCorrection
    {
        return DB::transaction(function () use ($dataset, $data, $userId) {
            $correction = ForecastDataCorrection::create([
                'forecast_dataset_id' => $dataset->id,
                'derived_dataset_id'  => $data['derived_dataset_id'] ?? null,
                'row_identifier'      => (string) $data['row_identifier'],
                'field_name'          => (string) $data['field_name'],
                'original_value'      => $data['original_value'] ?? null,
                'corrected_value'     => (string) $data['corrected_value'],
                'correction_method'   => $data['correction_method'] ?? 'manual_source',
                'reason'              => (string) $data['reason'],
                'evidence_reference'  => $data['evidence_reference'] ?? null,
                'corrected_by'        => $userId,
            ]);

            // Mark any matching issue as resolved
            ForecastDataIssue::where('forecast_dataset_id', $dataset->id)
                ->where('row_identifier', (string) $data['row_identifier'])
                ->where('field_name', (string) $data['field_name'])
                ->update([
                    'resolution_status' => 'resolved',
                    'resolution_method' => 'manual_correction',
                    'resolution_notes'  => $data['reason'],
                    'resolved_by'       => $userId,
                    'resolved_at'       => now(),
                ]);

            return $correction;
        });
    }

    /**
     * Mark a row as excluded from modeling.
     */
    public function excludeRow(ForecastDataset $dataset, string $rowIdentifier, string $reason, int $userId): ForecastDataCorrection
    {
        return DB::transaction(function () use ($dataset, $rowIdentifier, $reason, $userId) {
            $correction = ForecastDataCorrection::create([
                'forecast_dataset_id' => $dataset->id,
                'row_identifier'      => $rowIdentifier,
                'field_name'          => 'row',
                'original_value'      => 'included',
                'corrected_value'     => 'excluded',
                'correction_method'   => 'exclusion',
                'reason'              => $reason,
                'corrected_by'        => $userId,
            ]);

            ForecastDataIssue::where('forecast_dataset_id', $dataset->id)
                ->where('row_identifier', $rowIdentifier)
                ->update([
                    'resolution_status' => 'excluded',
                    'resolution_method' => 'documented_exclusion',
                    'resolution_notes'  => $reason,
                    'resolved_by'       => $userId,
                    'resolved_at'       => now(),
                ]);

            return $correction;
        });
    }

    /**
     * Create a derived dataset version representing the remediated dataset.
     */
    public function createDerivedDatasetVersion(ForecastDataset $dataset, int $userId): ForecastDataset
    {
        return DB::transaction(function () use ($dataset, $userId) {
            $derivedCount = ForecastDataset::where('parent_dataset_id', $dataset->id)->count() + 1;
            $derivedName = $dataset->dataset_name . ' (Versi Remediasi ' . $derivedCount . ')';

            $derived = ForecastDataset::create([
                'dataset_name'        => $derivedName,
                'original_filename'   => $dataset->original_filename,
                'file_type'           => $dataset->file_type,
                'delimiter'           => $dataset->delimiter,
                'encoding'            => $dataset->encoding,
                'file_path'           => $dataset->file_path,
                'source_name'         => $dataset->source_name,
                'species_scope'       => $dataset->species_scope,
                'geographic_domain'   => $dataset->geographic_domain,
                'parent_dataset_id'   => $dataset->id,
                'period_start'        => $dataset->period_start,
                'period_end'          => $dataset->period_end,
                'sha256'              => $dataset->sha256,
                'file_size_bytes'     => $dataset->file_size_bytes,
                'validation_status'   => 'valid',
                'readiness_status'    => 'READY',
                'validation_notes'    => 'Derived remediated dataset from #' . $dataset->id,
                'column_mapping_json' => $dataset->column_mapping_json,
                'audit_report_json'   => $dataset->audit_report_json,
                'description'         => 'Versi turunan hasil remediasi data dari ' . $dataset->dataset_name,
                'uploaded_by'         => $userId,
                'is_archived'         => false,
            ]);

            // Associate existing corrections with this derived dataset
            ForecastDataCorrection::where('forecast_dataset_id', $dataset->id)
                ->whereNull('derived_dataset_id')
                ->update(['derived_dataset_id' => $derived->id]);

            return $derived;
        });
    }
}

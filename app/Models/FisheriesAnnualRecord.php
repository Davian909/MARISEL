<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FisheriesAnnualRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'fisheries_dataset_id',
        'year',
        'total_catch_kg',
        'total_trips',
        'cpue_kg_per_trip',
        // CPUE reconciliation columns (added 2026-11-11)
        // Source workbook (semua tahun (3).xlsx) contains internally inconsistent CPUE values
        // for 2024, 2025, 2026. Both the source-recorded (col 13) and arithmetic CPUE are preserved.
        'cpue_source_recorded',
        'cpue_calculated',
        'cpue_reconciliation_status',
        'cpue_method_note',
        'data_coverage_note',
        'dominant_gear',
        'dominant_gear_units',
        'utilization_index',
        'utilization_status',
        'status_label',
        'evidence_quality',
        'growth_overfishing_evidence',
        'notes',
    ];

    protected $casts = [
        'year'                      => 'integer',
        'total_catch_kg'            => 'float',
        'total_trips'               => 'integer',
        'cpue_kg_per_trip'          => 'float',
        'cpue_source_recorded'      => 'float',
        'cpue_calculated'           => 'float',
        'dominant_gear_units'       => 'integer',
        'utilization_index'         => 'float',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(FisheriesDataset::class, 'fisheries_dataset_id');
    }
}

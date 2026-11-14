<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForecastDataCorrection extends Model
{
    use HasFactory;

    protected $fillable = [
        'forecast_dataset_id',
        'derived_dataset_id',
        'row_identifier',
        'field_name',
        'original_value',
        'corrected_value',
        'correction_method',
        'reason',
        'evidence_reference',
        'corrected_by',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(ForecastDataset::class, 'forecast_dataset_id');
    }

    public function derivedDataset(): BelongsTo
    {
        return $this->belongsTo(ForecastDataset::class, 'derived_dataset_id');
    }

    public function corrector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'corrected_by');
    }
}

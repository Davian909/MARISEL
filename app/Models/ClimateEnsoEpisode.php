<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClimateEnsoEpisode extends Model
{
    use HasFactory;

    protected $fillable = [
        'climate_dataset_id',
        'phenomenon',
        'start_period',
        'end_period',
        'duration_seasons',
        'peak_value',
        'peak_period',
        'intensity_category',
        'coincided_with_mhw',
        'mhw_notes',
        'source',
        'classification_rule',
    ];

    protected $casts = [
        'duration_seasons'   => 'integer',
        'peak_value'         => 'float',
        'coincided_with_mhw' => 'boolean',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(ClimateDataset::class, 'climate_dataset_id');
    }
}

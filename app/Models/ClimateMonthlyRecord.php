<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClimateMonthlyRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'climate_dataset_id',
        'year',
        'season_code',
        'raw_season_code',
        'month_center',
        'season_name',
        'oni_value',
        'oni_anomaly',
        'enso_phase',
        'enso_intensity',
        'iod_dmi_value',
        'iod_phase',
        'has_data',
        'is_verified',
        'notes',
    ];

    protected $casts = [
        'year'          => 'integer',
        'month_center'  => 'integer',
        'oni_value'     => 'float',
        'oni_anomaly'   => 'float',
        'iod_dmi_value' => 'float',
        'has_data'      => 'boolean',
        'is_verified'   => 'boolean',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(ClimateDataset::class, 'climate_dataset_id');
    }
}

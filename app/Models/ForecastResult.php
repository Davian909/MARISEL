<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForecastResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'forecast_run_id',
        'model_name',
        'scenario',
        'forecast_year',
        'quarter',
        'horizon',
        'predicted_cpue',
        'reference_year',
        'reference_quarter',
        'reference_cpue',
        'absolute_change',
        'percentage_change',
        'status_label',
        'context_note',
    ];

    protected $casts = [
        'forecast_year'     => 'integer',
        'horizon'           => 'integer',
        'predicted_cpue'    => 'float',
        'reference_year'    => 'integer',
        'reference_cpue'    => 'float',
        'absolute_change'   => 'float',
        'percentage_change' => 'float',
    ];

    public function forecastRun(): BelongsTo
    {
        return $this->belongsTo(ForecastRun::class, 'forecast_run_id');
    }
}

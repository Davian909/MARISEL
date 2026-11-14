<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForecastNarrative extends Model
{
    use HasFactory;

    protected $fillable = [
        'forecast_run_id',
        'narrative_type',
        'title',
        'content',
        'revision_number',
        'is_current',
        'edited_by',
    ];

    protected $casts = [
        'revision_number' => 'integer',
        'is_current'      => 'boolean',
    ];

    public function forecastRun(): BelongsTo
    {
        return $this->belongsTo(ForecastRun::class, 'forecast_run_id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}

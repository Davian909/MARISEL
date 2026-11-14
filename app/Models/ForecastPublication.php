<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForecastPublication extends Model
{
    use HasFactory;

    protected $fillable = [
        'forecast_run_id',
        'forecast_year',
        'publication_status',
        'featured_model',
        'default_scenario',
        'published_by',
        'published_at',
        'unpublished_by',
        'unpublished_at',
        'publication_notes',
    ];

    protected $casts = [
        'forecast_year'  => 'integer',
        'published_at'   => 'datetime',
        'unpublished_at' => 'datetime',
    ];

    public function forecastRun(): BelongsTo
    {
        return $this->belongsTo(ForecastRun::class, 'forecast_run_id');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function unpublisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'unpublished_by');
    }

    public function scopeActive($query)
    {
        return $query->where('publication_status', 'active');
    }
}

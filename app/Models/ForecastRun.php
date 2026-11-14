<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ForecastRun extends Model
{
    use HasFactory;

    protected $fillable = [
        'run_code',
        'forecast_year',
        'forecast_origin',
        'forecast_dataset_id',
        'model_version',
        'featured_model',
        'default_scenario',
        'status',
        'review_status',
        'review_notes',
        'reviewed_by',
        'reviewed_at',
        'created_by',
        'source_type',
        'run_output_path',
        'configuration_json',
        'evaluation_metrics_json',
        'eda_report_json',
        'challenger_evaluation_json',
        'card_payload_json',
        'chart_payloads_json',
        'started_at',
        'completed_at',
        'is_archived',
        'archived_at',
    ];

    protected $casts = [
        'forecast_year'              => 'integer',
        'configuration_json'         => 'array',
        'evaluation_metrics_json'    => 'array',
        'eda_report_json'            => 'array',
        'challenger_evaluation_json' => 'array',
        'card_payload_json'          => 'array',
        'chart_payloads_json'        => 'array',
        'is_archived'                => 'boolean',
        'started_at'                 => 'datetime',
        'completed_at'               => 'datetime',
        'reviewed_at'                => 'datetime',
        'archived_at'                => 'datetime',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(ForecastDataset::class, 'forecast_dataset_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function results(): HasMany
    {
        return $this->hasMany(ForecastResult::class, 'forecast_run_id');
    }

    public function narratives(): HasMany
    {
        return $this->hasMany(ForecastNarrative::class, 'forecast_run_id');
    }

    public function currentNarrative(string $type = 'analysis'): ?ForecastNarrative
    {
        return $this->narratives()
            ->where('narrative_type', $type)
            ->where('is_current', true)
            ->latest('revision_number')
            ->first();
    }

    public function publication(): HasOne
    {
        return $this->hasOne(ForecastPublication::class, 'forecast_run_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ForecastRunLog::class, 'forecast_run_id')->latest();
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' &&
            $this->publication()->where('publication_status', 'active')->exists();
    }

    public function scopeActive($query)
    {
        return $query->where('is_archived', false);
    }
}

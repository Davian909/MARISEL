<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ForecastDataset extends Model
{
    use HasFactory;

    protected $fillable = [
        'dataset_name',
        'original_filename',
        'file_type',
        'delimiter',
        'encoding',
        'file_path',
        'source_name',
        'species_scope',
        'geographic_domain',
        'parent_dataset_id',
        'period_start',
        'period_end',
        'sha256',
        'file_size_bytes',
        'validation_status',
        'readiness_status',
        'validation_notes',
        'column_mapping_json',
        'audit_report_json',
        'description',
        'uploaded_by',
        'is_archived',
        'archived_at',
    ];

    protected $casts = [
        'file_size_bytes'     => 'integer',
        'column_mapping_json' => 'array',
        'audit_report_json'   => 'array',
        'is_archived'         => 'boolean',
        'archived_at'         => 'datetime',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_dataset_id');
    }

    public function derivedVersions(): HasMany
    {
        return $this->hasMany(self::class, 'parent_dataset_id');
    }

    public function issues(): HasMany
    {
        return $this->hasMany(ForecastDataIssue::class, 'forecast_dataset_id');
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(ForecastDataCorrection::class, 'forecast_dataset_id');
    }

    public function forecastRuns(): HasMany
    {
        return $this->hasMany(ForecastRun::class, 'forecast_dataset_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_archived', false);
    }

    public function scopeValid($query)
    {
        return $query->where('validation_status', 'valid');
    }

    public function scopeReadyForModeling($query)
    {
        return $query->whereIn('readiness_status', ['READY', 'READY_WITH_WARNINGS']);
    }

    public function formattedFileSize(): string
    {
        $bytes = $this->file_size_bytes;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}

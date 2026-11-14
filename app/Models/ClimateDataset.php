<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClimateDataset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'file_name',
        'file_path',
        'climate_index',
        'data_source',
        'start_year',
        'end_year',
        'end_period',
        'has_iod',
        'iod_status',
        'iod_notes',
        'is_published',
        'is_validated',
        'validation_status',
        'validation_notes',
        'total_records',
        'is_seeded',
        'created_by',
        'published_by',
        'published_at',
        'deletion_reason',
        'deleted_by',
    ];

    protected $casts = [
        'start_year'    => 'integer',
        'end_year'      => 'integer',
        'has_iod'       => 'boolean',
        'is_published'  => 'boolean',
        'is_validated'  => 'boolean',
        'is_seeded'     => 'boolean',
        'total_records' => 'integer',
        'published_at'  => 'datetime',
    ];

    public function monthlyRecords(): HasMany
    {
        return $this->hasMany(ClimateMonthlyRecord::class);
    }

    public function episodes(): HasMany
    {
        return $this->hasMany(ClimateEnsoEpisode::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(ClimateAuditLog::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function canBeDeleted(): bool
    {
        return !$this->is_seeded && !$this->is_published;
    }
}

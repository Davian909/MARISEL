<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpatialDataset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'dataset_name',
        'parameter',
        'observation_year',
        'temporal_coverage',
        'file_path',
        'original_filename',
        'file_size_bytes',
        'sha256_checksum',
        'crs_name',
        'epsg_code',
        'raster_width',
        'raster_height',
        'num_bands',
        'data_type',
        'pixel_scale_x',
        'pixel_scale_y',
        'tiepoint_x',
        'tiepoint_y',
        'bbox_west',
        'bbox_east',
        'bbox_south',
        'bbox_north',
        'center_lat',
        'center_lon',
        'parameter_unit',
        'min_value',
        'max_value',
        'mean_value',
        'is_georeferenced',
        'validation_status',
        'publication_status',
        'validation_notes',
        'uploaded_by',
        'published_at',
        'is_archived',
        'is_seeded',
        'deletion_reason',
        'deleted_by',
    ];

    protected $casts = [
        'observation_year' => 'integer',
        'file_size_bytes'  => 'integer',
        'epsg_code'        => 'integer',
        'raster_width'     => 'integer',
        'raster_height'    => 'integer',
        'num_bands'        => 'integer',
        'pixel_scale_x'    => 'double',
        'pixel_scale_y'    => 'double',
        'tiepoint_x'       => 'double',
        'tiepoint_y'       => 'double',
        'bbox_west'        => 'double',
        'bbox_east'        => 'double',
        'bbox_south'       => 'double',
        'bbox_north'       => 'double',
        'center_lat'       => 'double',
        'center_lon'       => 'double',
        'min_value'        => 'double',
        'max_value'        => 'double',
        'mean_value'       => 'double',
        'is_georeferenced' => 'boolean',
        'is_archived'      => 'boolean',
        'is_seeded'        => 'boolean',
        'published_at'     => 'datetime',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function layerConfigurations(): HasMany
    {
        return $this->hasMany(SpatialLayerConfiguration::class, 'spatial_dataset_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(SpatialAuditLog::class, 'spatial_dataset_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_archived', false);
    }

    public function scopePublished($query)
    {
        return $query->where('publication_status', 'published');
    }

    public function isPublished(): bool
    {
        return $this->publication_status === 'published';
    }

    public function isSeeded(): bool
    {
        return (bool) $this->is_seeded;
    }

    public function canBeDeleted(): bool
    {
        // Seeded baseline research datasets cannot be deleted
        if ($this->isSeeded()) {
            return false;
        }

        // Published datasets cannot be deleted directly (must be unpublished first)
        if ($this->isPublished()) {
            return false;
        }

        return true;
    }

    public function getParameterLabelAttribute(): string
    {
        return match ($this->parameter) {
            'spl'                => 'Suhu Permukaan Laut (SPL)',
            'chlorophyll_a'      => 'Konsentrasi Klorofil-a',
            'tss'                => 'Total Suspended Solids (TSS)',
            'composite_pressure' => 'Indeks Tekanan Gabungan',
            default              => ucfirst(str_replace('_', ' ', $this->parameter)),
        };
    }
}

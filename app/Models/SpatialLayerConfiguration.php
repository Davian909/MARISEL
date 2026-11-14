<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpatialLayerConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'spatial_dataset_id',
        'layer_key',
        'display_title',
        'color_palette_json',
        'legend_labels_json',
        'default_opacity',
        'is_active_layer',
        'display_order',
    ];

    protected $casts = [
        'color_palette_json' => 'array',
        'legend_labels_json' => 'array',
        'default_opacity'    => 'float',
        'is_active_layer'    => 'boolean',
        'display_order'      => 'integer',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(SpatialDataset::class, 'spatial_dataset_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpatialStudyArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'area_name',
        'description',
        'geojson_data',
        'bbox_west',
        'bbox_east',
        'bbox_south',
        'bbox_north',
        'is_default',
    ];

    protected $casts = [
        'bbox_west'  => 'double',
        'bbox_east'  => 'double',
        'bbox_south' => 'double',
        'bbox_north' => 'double',
        'is_default' => 'boolean',
    ];
}

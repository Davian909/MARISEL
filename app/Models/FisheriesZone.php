<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FisheriesZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'zone_code',
        'zone_name',
        'description',
        'depth_range',
        'primary_gears',
        'spawning_ground_status',
        'spawning_evidence_type',
        'spawning_season',
        'management_status',
        'polygon_geojson',
        'center_lat',
        'center_lon',
        'is_active',
    ];

    protected $casts = [
        'polygon_geojson' => 'array',
        'center_lat'      => 'float',
        'center_lon'      => 'float',
        'is_active'       => 'boolean',
    ];

    public function spawningLocations(): HasMany
    {
        return $this->hasMany(FisheriesSpawningLocation::class, 'zone_code', 'zone_code');
    }
}

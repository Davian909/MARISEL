<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FisheriesSpawningLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'zone_code',
        'latitude',
        'longitude',
        'location_type',
        'species',
        'verification_status',
        'evidence_source',
        'evidence_details',
        'spawning_period',
        'management_recommendation',
        'geojson_geometry',
        'is_active',
    ];

    protected $casts = [
        'latitude'         => 'float',
        'longitude'        => 'float',
        'geojson_geometry' => 'array',
        'is_active'        => 'boolean',
    ];

    public function zone(): BelongsTo
    {
        return $this->belongsTo(FisheriesZone::class, 'zone_code', 'zone_code');
    }
}

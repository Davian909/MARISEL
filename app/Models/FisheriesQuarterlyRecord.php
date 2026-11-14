<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FisheriesQuarterlyRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'fisheries_dataset_id',
        'year',
        'quarter',
        'quarter_label',
        'vessel_count',
        'catch_kg',
        'cpue_proxy_kg_per_vessel',
        'notes',
    ];

    protected $casts = [
        'year'                     => 'integer',
        'quarter'                  => 'integer',
        'vessel_count'             => 'integer',
        'catch_kg'                 => 'float',
        'cpue_proxy_kg_per_vessel' => 'float',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(FisheriesDataset::class, 'fisheries_dataset_id');
    }
}

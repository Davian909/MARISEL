<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClimateAuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'climate_dataset_id',
        'user_id',
        'action',
        'description',
        'metadata',
        'ip_address',
        'created_at',
    ];

    protected $casts = [
        'metadata'   => 'array',
        'created_at' => 'datetime',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(ClimateDataset::class, 'climate_dataset_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

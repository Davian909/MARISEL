<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FisheriesAuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'fisheries_dataset_id',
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
        return $this->belongsTo(FisheriesDataset::class, 'fisheries_dataset_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

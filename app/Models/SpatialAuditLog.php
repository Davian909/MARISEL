<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpatialAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'spatial_dataset_id',
        'action',
        'status',
        'message',
        'details_json',
        'user_id',
    ];

    protected $casts = [
        'details_json' => 'array',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(SpatialDataset::class, 'spatial_dataset_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function log(
        ?int $datasetId,
        string $action,
        string $status,
        string $message,
        ?int $userId = null,
        ?array $details = null
    ): self {
        return self::create([
            'spatial_dataset_id' => $datasetId,
            'action'             => $action,
            'status'             => $status,
            'message'            => $message,
            'user_id'            => $userId,
            'details_json'       => $details,
        ]);
    }
}

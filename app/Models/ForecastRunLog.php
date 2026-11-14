<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForecastRunLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'forecast_run_id',
        'action',
        'status',
        'message',
        'actor_id',
        'metadata_json',
        'created_at',
    ];

    protected $casts = [
        'metadata_json' => 'array',
        'created_at'    => 'datetime',
    ];

    public function forecastRun(): BelongsTo
    {
        return $this->belongsTo(ForecastRun::class, 'forecast_run_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public static function log(
        ?int $runId,
        string $action,
        string $status,
        string $message,
        ?int $actorId = null,
        ?array $metadata = null
    ): self {
        return self::create([
            'forecast_run_id' => $runId,
            'action'          => $action,
            'status'          => $status,
            'message'         => $message,
            'actor_id'        => $actorId ?? auth()->id(),
            'metadata_json'   => $metadata,
            'created_at'      => now(),
        ]);
    }
}

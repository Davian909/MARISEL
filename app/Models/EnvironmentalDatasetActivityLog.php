<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int                     $id
 * @property int|null                $dataset_id
 * @property int|null                $user_id
 * @property string                  $action
 * @property string|null             $description
 * @property array|null              $old_values
 * @property array|null              $new_values
 * @property Carbon                  $created_at
 */
class EnvironmentalDatasetActivityLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'dataset_id',
        'user_id',
        'action',
        'description',
        'old_values',
        'new_values',
        'created_at',
    ];

    protected $casts = [
        'dataset_id' => 'integer',
        'user_id'    => 'integer',
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(EnvironmentalDataset::class, 'dataset_id')->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }
}

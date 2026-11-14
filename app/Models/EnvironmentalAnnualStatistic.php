<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int                     $id
 * @property string                  $parameter
 * @property int                     $year
 * @property string                  $statistic_type
 * @property float                   $value
 * @property string                  $unit
 * @property int|null                $source_dataset_id
 * @property string|null             $notes
 * @property int|null                $verified_by
 * @property Carbon|null             $verified_at
 * @property Carbon|null             $created_at
 * @property Carbon|null             $updated_at
 */
class EnvironmentalAnnualStatistic extends Model
{
    use HasFactory;

    protected $fillable = [
        'parameter',
        'year',
        'statistic_type',
        'value',
        'unit',
        'source_dataset_id',
        'notes',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'year'              => 'integer',
        'value'             => 'float',
        'source_dataset_id' => 'integer',
        'verified_by'       => 'integer',
        'verified_at'       => 'datetime',
    ];

    public function sourceDataset(): BelongsTo
    {
        return $this->belongsTo(EnvironmentalDataset::class, 'source_dataset_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeParameter($query, string $param)
    {
        return $query->where('parameter', $param);
    }

    public function scopeYear($query, int $year)
    {
        return $query->where('year', $year);
    }

    public function scopeOfficial($query)
    {
        return $query->where('statistic_type', 'mean');
    }
}

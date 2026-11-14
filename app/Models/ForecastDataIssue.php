<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForecastDataIssue extends Model
{
    use HasFactory;

    protected $fillable = [
        'forecast_dataset_id',
        'row_identifier',
        'year',
        'quarter',
        'field_name',
        'current_value',
        'issue_type',
        'severity',
        'recommended_action',
        'resolution_status',
        'resolution_method',
        'resolution_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'year'        => 'integer',
        'resolved_at' => 'datetime',
    ];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(ForecastDataset::class, 'forecast_dataset_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}

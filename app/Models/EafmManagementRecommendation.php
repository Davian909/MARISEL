<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EafmManagementRecommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'title',
        'scope_label',
        'trigger_condition',
        'indicators_used',
        'recommendation_text',
        'action_steps',
        'confidence_level',
        'is_active',
    ];

    protected $casts = [
        'indicators_used' => 'array',
        'action_steps'    => 'array',
        'is_active'       => 'boolean',
    ];
}

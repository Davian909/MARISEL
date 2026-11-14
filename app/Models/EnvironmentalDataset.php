<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int              $id
 * @property string           $title
 * @property string           $parameter
 * @property int              $year
 * @property string           $period_type
 * @property string           $study_area
 * @property string|null      $description
 * @property string|null      $source
 * @property string|null      $processing_method
 * @property string|null      $unit
 * @property string|null      $legend_description
 * @property string           $image_path
 * @property string|null      $original_filename
 * @property string           $status
 * @property int              $uploaded_by
 * @property int|null         $updated_by
 * @property Carbon|null      $created_at
 * @property Carbon|null      $updated_at
 * @property Carbon|null      $deleted_at
 */
class EnvironmentalDataset extends Model
{
    use HasFactory, SoftDeletes;

    public const PARAM_SPL           = 'spl';
    public const PARAM_TSS           = 'tss';
    public const PARAM_CHLOROPHYLL_A = 'chlorophyll_a';

    public const STATUS_DRAFT     = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'title',
        'parameter',
        'year',
        'period_type',
        'study_area',
        'description',
        'source',
        'processing_method',
        'unit',
        'legend_description',
        'image_path',
        'original_filename',
        'status',
        'uploaded_by',
        'updated_by',
    ];

    protected $casts = [
        'year'        => 'integer',
        'uploaded_by' => 'integer',
        'updated_by'  => 'integer',
    ];

    /**
     * Map parameter key to human-readable Indonesian label.
     */
    public static function parameterLabels(): array
    {
        return [
            self::PARAM_SPL           => 'Suhu Permukaan Laut (SPL)',
            self::PARAM_TSS           => 'Total Suspended Solids (TSS)',
            self::PARAM_CHLOROPHYLL_A => 'Konsentrasi Klorofil-a',
        ];
    }

    /**
     * Map parameter key to standard scientific measurement unit.
     */
    public static function parameterDefaultUnits(): array
    {
        return [
            self::PARAM_SPL           => '°C',
            self::PARAM_TSS           => 'mg/L',
            self::PARAM_CHLOROPHYLL_A => 'mg/m³',
        ];
    }

    public function getParameterLabelAttribute(): string
    {
        return self::parameterLabels()[$this->parameter] ?? strtoupper($this->parameter);
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image_path)) {
            return '';
        }

        // Support external URL or local storage disk
        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function annualStatistics(): HasMany
    {
        return $this->hasMany(EnvironmentalAnnualStatistic::class, 'source_dataset_id');
    }

    public function annualStatistic(): HasOne
    {
        return $this->hasOne(EnvironmentalAnnualStatistic::class, 'source_dataset_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(EnvironmentalDatasetActivityLog::class, 'dataset_id')->latest();
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeParameter($query, string $param)
    {
        return $query->where('parameter', $param);
    }

    public function scopeYear($query, int $year)
    {
        return $query->where('year', $year);
    }
}

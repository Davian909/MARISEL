<?php

namespace App\Http\Requests\Admin;

use App\Models\EnvironmentalDataset;
use Illuminate\Foundation\Http\FormRequest;

class StoreEnvironmentalDatasetRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Allow both 'admin' and 'admin_master' roles
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title'               => ['required', 'string', 'max:255'],
            'parameter'           => ['required', 'string', 'in:' . implode(',', [
                EnvironmentalDataset::PARAM_SPL,
                EnvironmentalDataset::PARAM_TSS,
                EnvironmentalDataset::PARAM_CHLOROPHYLL_A,
            ])],
            'year'                => ['required', 'integer', 'between:2022,2026'],
            'period_type'         => ['nullable', 'string', 'max:50'],
            'study_area'          => ['required', 'string', 'max:255'],
            'description'         => ['nullable', 'string'],
            'source'              => ['nullable', 'string', 'max:255'],
            'processing_method'   => ['nullable', 'string'],
            'unit'                => ['nullable', 'string', 'max:50'],
            'legend_description'  => ['nullable', 'string'],
            'image'               => ['required', 'file', 'mimes:jpg,jpeg', 'max:15360'],
            'status'              => ['required', 'string', 'in:' . implode(',', [
                EnvironmentalDataset::STATUS_DRAFT,
                EnvironmentalDataset::STATUS_PUBLISHED,
            ])],
            'has_statistic'       => ['nullable', 'boolean'],
            'statistic_value'     => ['nullable', 'numeric'],
            'statistic_unit'      => ['nullable', 'string', 'max:50'],
            'statistic_type'      => ['nullable', 'string', 'max:50'],
            'statistic_notes'     => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'File citra peta ArcGIS wajib diunggah.',
            'image.mimes'    => 'File peta harus berformat JPG atau JPEG.',
            'image.max'      => 'Ukuran file peta maksimal 15 MB.',
            'year.between'   => 'Tahun harus berada pada rentang periode 2022–2026.',
        ];
    }
}

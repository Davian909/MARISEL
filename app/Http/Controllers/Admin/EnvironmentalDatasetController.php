<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEnvironmentalDatasetRequest;
use App\Http\Requests\Admin\UpdateEnvironmentalDatasetRequest;
use App\Models\EnvironmentalDataset;
use App\Models\EnvironmentalDatasetActivityLog;
use App\Services\EnvironmentalDatasetService;
use App\Services\EnvironmentalDatasetSummaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnvironmentalDatasetController extends Controller
{
    public function __construct(
        protected EnvironmentalDatasetService $datasetService = new EnvironmentalDatasetService(),
        protected EnvironmentalDatasetSummaryService $summaryService = new EnvironmentalDatasetSummaryService()
    ) {}

    /**
     * Display the central Environmental Dataset Management page with 5 summary cards,
     * search, filters, pagination, and activity history.
     */
    public function index(Request $request): View
    {
        $search    = $request->query('q');
        $parameter = $request->query('parameter');
        $year      = $request->query('year') ? (int) $request->query('year') : null;
        $status    = $request->query('status');

        $summaryCards = $this->summaryService->getSummaryCards();
        $datasets     = $this->datasetService->getPaginatedDatasets(
            search:    $search,
            parameter: $parameter,
            year:      $year,
            status:    $status,
            perPage:   10
        );

        $activityLogs = EnvironmentalDatasetActivityLog::with(['user', 'dataset'])
            ->latest('created_at')
            ->take(15)
            ->get();

        return view('admin.dataset', [
            'summaryCards' => $summaryCards,
            'datasets'     => $datasets,
            'activityLogs' => $activityLogs,
            'search'       => $search,
            'parameter'    => $parameter,
            'year'         => $year,
            'status'       => $status,
        ]);
    }

    /**
     * Store new ArcGIS map dataset, metadata, and optional annual statistics.
     */
    public function store(StoreEnvironmentalDatasetRequest $request): RedirectResponse
    {
        $dataset = $this->datasetService->store(
            data:      $request->validated(),
            imageFile: $request->file('image'),
            user:      $request->user()
        );

        return redirect()->route('admin.dataset')
            ->with('status', "Dataset peta {$dataset->parameterLabel} ({$dataset->year}) berhasil diunggah.");
    }

    /**
     * Update existing dataset metadata, optionally replace image, and update statistics.
     */
    public function update(UpdateEnvironmentalDatasetRequest $request, EnvironmentalDataset $dataset): RedirectResponse
    {
        $this->datasetService->update(
            dataset:   $dataset,
            data:      $request->validated(),
            imageFile: $request->file('image'),
            user:      $request->user()
        );

        return redirect()->route('admin.dataset')
            ->with('status', "Dataset peta {$dataset->parameterLabel} ({$dataset->year}) berhasil diperbarui.");
    }

    /**
     * Soft delete dataset record without removing verified annual statistics.
     */
    public function destroy(Request $request, EnvironmentalDataset $dataset): RedirectResponse
    {
        $label = $dataset->parameterLabel . ' (' . $dataset->year . ')';
        $this->datasetService->delete($dataset, $request->user());

        return redirect()->route('admin.dataset')
            ->with('status', "Dataset peta {$label} berhasil dihapus sementara.");
    }

    /**
     * Toggle status between Draft and Published.
     */
    public function togglePublish(Request $request, EnvironmentalDataset $dataset): RedirectResponse
    {
        $updated = $this->datasetService->togglePublish($dataset, $request->user());
        $statusText = ($updated->status === EnvironmentalDataset::STATUS_PUBLISHED) ? 'dipublikasikan' : 'diarsipkan (draft)';

        return redirect()->route('admin.dataset')
            ->with('status', "Status dataset {$updated->parameterLabel} ({$updated->year}) berhasil diubah menjadi {$statusText}.");
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClimateAuditLog;
use App\Models\ClimateDataset;
use App\Models\ClimateMonthlyRecord;
use App\Services\ClimateDataManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IklimDataManagementController extends Controller
{
    public function __construct(
        protected ClimateDataManagementService $climateService = new ClimateDataManagementService()
    ) {}

    /**
     * Admin Climate Data Management Hub (/admin/iklim).
     */
    public function index(Request $request): View
    {
        $overviewStats = $this->climateService->getOverviewStats();
        $datasets = ClimateDataset::withTrashed()->withCount(['monthlyRecords', 'episodes'])->latest()->get();
        $deletedDatasets = ClimateDataset::onlyTrashed()->get();
        $auditLogs = ClimateAuditLog::with(['dataset', 'user'])->latest()->take(20)->get();

        // Active tab
        $activeTab = $request->input('tab', 'overview');

        // Detailed monthly records preview for Tab C
        $monthlyRecords = ClimateMonthlyRecord::whereBetween('year', [2022, 2026])
            ->orderBy('year')
            ->orderBy('month_center')
            ->paginate(15, ['*'], 'record_page');

        return view('admin.iklim', [
            'overview'        => $overviewStats,
            'datasets'        => $datasets,
            'deletedDatasets' => $deletedDatasets,
            'auditLogs'       => $auditLogs,
            'monthlyRecords'  => $monthlyRecords,
            'activeTab'       => $activeTab,
        ]);
    }

    /**
     * Store a new manually-entered climate monthly record.
     * Does NOT overwrite original research data — only allows additions.
     */
    public function storeRecord(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'climate_dataset_id' => 'required|exists:climate_datasets,id',
            'year'               => 'required|integer|min:2020|max:2026',
            'month_center'       => 'required|integer|min:1|max:12',
            'oni_value'          => 'nullable|numeric|between:-4,4',
            'iod_dmi_value'      => 'nullable|numeric|between:-4,4',
            'enso_phase'         => 'nullable|in:El Niño,La Niña,Netral,El Nino,La Nina',
            'iod_phase'          => 'nullable|in:IOD Positif,IOD Negatif,Netral',
            'notes'              => 'nullable|string|max:500',
        ]);

        // Prevent duplicate: same dataset, year, month
        $exists = ClimateMonthlyRecord::where('climate_dataset_id', $validated['climate_dataset_id'])
            ->where('year', $validated['year'])
            ->where('month_center', $validated['month_center'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Rekaman iklim untuk tahun/bulan tersebut sudah ada pada dataset ini.');
        }

        $seasonCodes = [
            1 => 'DJF', 2 => 'JFM', 3 => 'FMA', 4 => 'MAM',
            5 => 'AMJ', 6 => 'MJJ', 7 => 'JJA', 8 => 'JAS',
            9 => 'ASO', 10 => 'SON', 11 => 'OND', 12 => 'NDJ',
        ];
        $seasonNames = [
            1 => 'Desember–Januari–Februari',
            2 => 'Januari–Februari–Maret',
            3 => 'Februari–Maret–April',
            4 => 'Maret–April–Mei',
            5 => 'April–Mei–Juni',
            6 => 'Mei–Juni–Juli',
            7 => 'Juni–Juli–Agustus',
            8 => 'Juli–Agustus–September',
            9 => 'Agustus–September–Oktober',
            10 => 'September–Oktober–November',
            11 => 'Oktober–November–Desember',
            12 => 'November–Desember–Januari',
        ];

        $month = (int) $validated['month_center'];
        $code = $seasonCodes[$month] ?? 'UNK';
        $name = $seasonNames[$month] ?? 'Unknown';

        ClimateMonthlyRecord::create(array_merge($validated, [
            'season_code'     => $code,
            'raw_season_code' => $code,
            'season_name'     => $name,
            'has_data'        => true,
        ]));

        return back()->with('success', 'Rekaman iklim bulanan berhasil ditambahkan.');
    }

    /**
     * Toggle publication status.
     */
    public function togglePublish(ClimateDataset $dataset): RedirectResponse
    {
        try {
            $isPublished = $this->climateService->togglePublish($dataset, auth()->user());
            $msg = $isPublished ? 'Dataset iklim berhasil dipublikasikan ke portal publik.' : 'Publikasi dataset iklim berhasil dibatalkan (draf).';
            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengubah status publikasi: ' . $e->getMessage());
        }
    }

    /**
     * Soft-delete dataset.
     */
    public function destroy(Request $request, ClimateDataset $dataset): RedirectResponse
    {
        $reason = $request->input('deletion_reason', 'Dihapus oleh administrator dari konsol manajemen data iklim.');

        try {
            $this->climateService->softDelete($dataset, $reason, auth()->user());
            return back()->with('success', 'Dataset iklim berhasil dipindahkan ke tempat sampah.');
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->with('error', 'Terjadi kesalahan sistem saat menghapus dataset.');
        }
    }

    /**
     * Restore soft-deleted dataset.
     */
    public function restore(int $id): RedirectResponse
    {
        try {
            $this->climateService->restore($id, auth()->user());
            return back()->with('success', 'Dataset iklim berhasil dipulihkan dari tempat sampah sebagai draf.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memulihkan dataset: ' . $e->getMessage());
        }
    }
}

<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ClimateMonthlyRecord;
use App\Models\EnvironmentalAnnualStatistic;
use App\Models\FisheriesAnnualRecord;
use App\Models\SpatialDataset;
use App\Services\EnvironmentalDatasetService;
use App\Services\FisheriesSpatialIntegrationService;
use App\Services\SpatialDataManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PetaIntegratifController extends Controller
{
    public function __construct(
        protected SpatialDataManagementService $spatialService = new SpatialDataManagementService(),
        protected FisheriesSpatialIntegrationService $fisheriesService = new FisheriesSpatialIntegrationService(),
        protected EnvironmentalDatasetService $envDatasetService = new EnvironmentalDatasetService()
    ) {}

    /**
     * Display the interactive Peta Integratif Kerentanan WebGIS page.
     */
    public function index(Request $request): View
    {
        $selectedYear = (int) $request->query('year', 2026);
        if (!in_array($selectedYear, [2022, 2023, 2024, 2025, 2026, 2027], true)) {
            $selectedYear = 2026;
        }

        $selectedQuarter = (string) $request->query('quarter', 'annual');
        $selectedZone    = (string) $request->query('zone', 'ZONA-01');

        $petaData = $this->fisheriesService->getIntegratedPetaPayload($selectedYear, $selectedQuarter, $selectedZone);

        // ── Environmental Annual Statistics (from EnvironmentalDatasetSeeder verified values) ──
        $envStats = $this->buildEnvironmentalStats();

        // ── Published ArcGIS Layout Maps (EnvironmentalDataset records) ──
        $publishedMaps = $this->envDatasetService->getPublishedExplorerMaps();

        // ── ENSO climate context for selected year period ──
        $ensoContext = $this->buildEnsoContext($selectedYear);

        // ── All-year fisheries trend data (reused directly from integrated payload without redundant query) ──
        $fisheriesTrend = $petaData['fisheries_trend'] ?? [];

        return view('user.peta', [
            'webGisData'      => $petaData,
            'petaData'        => $petaData,
            'selectedYear'    => $selectedYear,
            'selectedQuarter' => $selectedQuarter,
            'selectedZone'    => $selectedZone,
            'envStats'        => $envStats,
            'publishedMaps'   => $publishedMaps,
            'ensoContext'     => $ensoContext,
            'fisheriesTrend'  => $fisheriesTrend,
        ]);
    }

    /**
     * Build environmental statistics keyed by [year][param] from verified DB records.
     * Falls back to seeder-known values if DB not yet populated.
     */
    private function buildEnvironmentalStats(): array
    {
        $years = [2022, 2023, 2024, 2025, 2026];
        $params = ['spl', 'chlorophyll_a', 'tss'];

        // Fallback values from EnvironmentalDatasetSeeder (verified research values)
        $fallback = [
            'spl' => [
                2022 => ['val' => 28.60, 'unit' => '°C'],
                2023 => ['val' => 28.95, 'unit' => '°C'],
                2024 => ['val' => 29.20, 'unit' => '°C'],
                2025 => ['val' => 29.78, 'unit' => '°C'],
                2026 => ['val' => 29.45, 'unit' => '°C'],
            ],
            'chlorophyll_a' => [
                2022 => ['val' => 0.65,  'unit' => 'mg/m³'],
                2023 => ['val' => 0.78,  'unit' => 'mg/m³'],
                2024 => ['val' => 1.05,  'unit' => 'mg/m³'],
                2025 => ['val' => 1.32,  'unit' => 'mg/m³'],
                2026 => ['val' => 1.15,  'unit' => 'mg/m³'],
            ],
            'tss' => [
                2022 => ['val' => 10.40, 'unit' => 'mg/L'],
                2023 => ['val' => 12.80, 'unit' => 'mg/L'],
                2024 => ['val' => 22.10, 'unit' => 'mg/L'],
                2025 => ['val' => 25.60, 'unit' => 'mg/L'],
                2026 => ['val' => 23.40, 'unit' => 'mg/L'],
            ],
        ];

        $result = [];
        try {
            $dbStats = EnvironmentalAnnualStatistic::where('statistic_type', 'mean')
                ->whereIn('year', $years)
                ->get()
                ->groupBy('year');

            foreach ($years as $year) {
                $result[$year] = [];
                $yearStats = $dbStats->get($year, collect());
                foreach ($params as $param) {
                    $stat = $yearStats->firstWhere('parameter', $param);
                    if ($stat) {
                        $result[$year][$param] = [
                            'value'     => (float) $stat->value,
                            'unit'      => $stat->unit,
                            'formatted' => number_format((float) $stat->value, 2) . ' ' . $stat->unit,
                            'source'    => 'DB_VERIFIED',
                        ];
                    } else {
                        $fb = $fallback[$param][$year] ?? null;
                        $result[$year][$param] = $fb ? [
                            'value'     => $fb['val'],
                            'unit'      => $fb['unit'],
                            'formatted' => number_format($fb['val'], 2) . ' ' . $fb['unit'],
                            'source'    => 'SEEDER_FALLBACK',
                        ] : null;
                    }
                }
            }
        } catch (\Throwable) {
            // If DB unavailable, return fallback for all years
            foreach ($years as $year) {
                $result[$year] = [];
                foreach ($params as $param) {
                    $fb = $fallback[$param][$year] ?? null;
                    $result[$year][$param] = $fb ? [
                        'value'     => $fb['val'],
                        'unit'      => $fb['unit'],
                        'formatted' => number_format($fb['val'], 2) . ' ' . $fb['unit'],
                        'source'    => 'SEEDER_FALLBACK',
                    ] : null;
                }
            }
        }

        return $result;
    }

    /**
     * Build ENSO/ONI climate context for the selected year.
     */
    private function buildEnsoContext(int $year): array
    {
        // ENSO ONI phase labels for each research year (from NOAA ONI v5 data in ClimateDataSeeder)
        $knownPhases = [
            2022 => ['phase' => 'La Niña', 'intensity' => 'MODERATE', 'oni_range' => '-0.9 s/d -1.5'],
            2023 => ['phase' => 'El Niño', 'intensity' => 'STRONG', 'oni_range' => '+0.5 s/d +2.0'],
            2024 => ['phase' => 'Netral',  'intensity' => 'NEUTRAL', 'oni_range' => '-0.1 s/d +0.3'],
            2025 => ['phase' => 'Netral',  'intensity' => 'NEUTRAL', 'oni_range' => '+0.1 s/d +0.3'],
            2026 => ['phase' => 'Netral',  'intensity' => 'NEUTRAL', 'oni_range' => '+0.0 s/d +0.2'],
        ];

        $defaultContext = [
            'year'      => $year,
            'phase'     => 'Tidak Tersedia',
            'intensity' => 'NOT_AVAILABLE',
            'oni_range' => 'N/A',
            'note'      => 'Data iklim ONI belum tersedia untuk tahun ini.',
            'source'    => 'NOAA ONI v5 (Operational Niño Index)',
        ];

        if ($year === 2027) {
            return array_merge($defaultContext, [
                'phase' => 'PREDIKSI',
                'note'  => 'Data ONI 2027 belum tersedia. Lihat halaman ENSO & IOD untuk konteks iklim terkini.',
            ]);
        }

        try {
            // Try database first
            $records = ClimateMonthlyRecord::where('year', $year)
                ->whereNotNull('oni_value')
                ->orderBy('month_center')
                ->get();

            if ($records->isNotEmpty()) {
                $latestRecord = $records->last();
                $oniValues = $records->pluck('oni_value')->filter()->values();
                $oniMin = $oniValues->min();
                $oniMax = $oniValues->max();

                return [
                    'year'      => $year,
                    'phase'     => $latestRecord->enso_phase ?? ($knownPhases[$year]['phase'] ?? 'Netral'),
                    'intensity' => $latestRecord->enso_intensity ?? ($knownPhases[$year]['intensity'] ?? 'NEUTRAL'),
                    'oni_range' => number_format($oniMin, 1) . ' s/d ' . number_format($oniMax, 1),
                    'note'      => 'Berdasarkan data ONI tahunan NOAA v5 (' . $records->count() . ' musim).',
                    'source'    => 'NOAA ONI v5 (Operational Niño Index)',
                ];
            }
        } catch (\Throwable) {
            // fall through to static fallback
        }

        // Static fallback from known research data
        if (isset($knownPhases[$year])) {
            $kp = $knownPhases[$year];
            return [
                'year'      => $year,
                'phase'     => $kp['phase'],
                'intensity' => $kp['intensity'],
                'oni_range' => $kp['oni_range'],
                'note'      => 'Konteks iklim ONI berdasarkan arsip riset MARISEL. Lihat halaman ENSO & IOD untuk detail.',
                'source'    => 'NOAA ONI v5 (Operational Niño Index)',
            ];
        }

        return $defaultContext;
    }

    /**
     * API endpoint to sample raster pixel value at specific geographic coordinates.
     */
    public function samplePoint(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat'       => ['required', 'numeric', 'min:-90', 'max:90'],
            'lon'       => ['required', 'numeric', 'min:-180', 'max:180'],
            'year'      => ['required', 'integer', 'min:2020', 'max:2030'],
            'parameter' => ['nullable', 'string', 'in:spl,chlorophyll_a,tss'],
        ]);

        $result = $this->spatialService->sampleCoordinatePixel(
            (float) $validated['lat'],
            (float) $validated['lon'],
            (int) $validated['year'],
            $validated['parameter'] ?? null
        );

        return response()->json($result);
    }

    /**
     * Securely deliver transparent PNG overlay for a published spatial dataset.
     */
    public function overlay(SpatialDataset $dataset): BinaryFileResponse|JsonResponse
    {
        // Enforce published-only and non-deleted access control
        if (!$dataset->isPublished() || $dataset->trashed() || $dataset->is_archived) {
            return response()->json([
                'error'   => 'Unauthorized or layer unavailable',
                'message' => 'Layer spasial tidak dipublikasikan atau telah diarsipkan.'
            ], 403);
        }

        $overlayFilename = $dataset->parameter . '_' . $dataset->observation_year . '.png';
        $overlayPath = public_path('storage/spatial_overlays/' . $overlayFilename);

        if (!File::exists($overlayPath)) {
            $cmd = sprintf(
                'python "%s"',
                base_path('ai-engine/src/spatial/generate_webgis_overlays.py')
            );
            @shell_exec($cmd);
        }

        if (!File::exists($overlayPath)) {
            return response()->json([
                'error'   => 'Overlay image not found',
                'message' => 'Berkas overlay visual belum siap.'
            ], 404);
        }

        return response()->file($overlayPath, [
            'Content-Type'  => 'image/png',
            'Cache-Control' => 'public, max-age=86400, must-revalidate',
        ]);
    }
}

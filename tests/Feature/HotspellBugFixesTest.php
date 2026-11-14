<?php

use App\Models\User;

test('hotspell page renders cleanly without redundant badges or raw code leakage', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('user.hotspell'));

    $response->assertOk();

    // Stage A: Hero period 2022 hingga 2026 and 5 annual periods
    $response->assertSee('dari tahun 2022 hingga 2026');
    $response->assertDontSee('dari tahun 2023 hingga 2026');
    $response->assertSee('05 Periode Tahunan');
    $response->assertSee('Tahun 2022, 2023, 2024, 2025, 2026');

    // Stage B: Parameter cards
    $response->assertSee('param-card-spl');
    $response->assertSee('param-card-klorofil');
    $response->assertSee('param-card-tss');

    // Stage C: Year filter buttons (2022–2026)
    $response->assertSee('year-btn-2022');
    $response->assertSee('year-btn-2023');
    $response->assertSee('year-btn-2024');
    $response->assertSee('year-btn-2025');
    $response->assertSee('year-btn-2026');
    $response->assertSee("selectYear('2022')", false);
    $response->assertSee("selectYear('2026')", false);

    // Stage D: Lightbox modal
    $response->assertSee('id="map-lightbox-modal"', false);
    $response->assertSee('openMapLightbox()', false);
    $response->assertSee('closeMapLightbox()', false);

    // Stage E: Removed map overlay badges
    $response->assertDontSee('Resolusi 1 km');
    $response->assertDontSee('id="explorer-year-badge"', false);
    $response->assertDontSee('Status: Terverifikasi & Terpublikasi');

    // Stage F: Clean dropdowns, no raw text code leakage
    $response->assertDontSee('</select>' . "\n" . '                                            onchange="updateLineChart', false);
    $response->assertDontSee('</select>' . "\r\n" . '                                            onchange="updateLineChart', false);
    $response->assertDontSee('</select>' . "\n" . '                                            onchange="updateBarChart', false);
    $response->assertDontSee('</select>' . "\r\n" . '                                            onchange="updateBarChart', false);

    // Stage G: Removed placeholder illustration notice
    $response->assertDontSee('Data ilustrasi – belum terhubung dengan data penelitian');

    // Stage H: 2022 present in charts
    $response->assertSee('data-year="2022"', false);
    $response->assertSee('id="bar-2022"', false);
    $response->assertSee('id="bar-xlabel-2022"', false);
    $response->assertSee('Periode pengamatan 2022–2026');
    $response->assertSee('Perbandingan nilai 5 periode tahunan');
});

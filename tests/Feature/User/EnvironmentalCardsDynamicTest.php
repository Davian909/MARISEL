<?php

use App\Models\EnvironmentalDataset;
use App\Models\User;

test('environmental cards container and headings are present on hotspell page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('user.hotspell'));

    $response->assertOk();
    $response->assertSee('id="explorer-cards-container"', false);
    $response->assertSee('id="explorer-card-1"', false);
    $response->assertSee('id="explorer-card-2"', false);
    $response->assertSee('Deskripsi Hasil Analisis');
    $response->assertSee('Keterangan / Interpretasi Legenda');
    $response->assertSee('id="about-param-text"', false);
    $response->assertSee('id="guide-param-text"', false);
});

test('published datasets description and legend_description are passed to view for all parameters and years', function () {
    $admin = User::factory()->create(['role' => 'admin_master']);

    // Seed published datasets for all 3 parameters across multiple years
    $spl2022 = EnvironmentalDataset::create([
        'title'              => 'Peta SPL 2022',
        'parameter'          => 'spl',
        'year'               => 2022,
        'study_area'         => 'Perairan sekitar Pulau Sangiang, Banten',
        'description'        => 'Analisis suhu permukaan laut tahun 2022 menunjukkan kondisi baseline.',
        'legend_description' => 'Gradasi warna biru (26 C) hingga merah (31 C).',
        'image_path'         => 'environmental-analysis/spl_2022.jpg',
        'status'             => 'published',
        'uploaded_by'        => $admin->id,
        'updated_by'         => $admin->id,
    ]);

    $tss2024 = EnvironmentalDataset::create([
        'title'              => 'Peta TSS 2024',
        'parameter'          => 'tss',
        'year'               => 2024,
        'study_area'         => 'Perairan sekitar Pulau Sangiang, Banten',
        'description'        => 'Distribusi TSS tahun 2024 mengalami peningkatan pada area pesisir barat.',
        'legend_description' => 'Gradasi hijau kekuningan hingga cokelat sedimen pekat.',
        'image_path'         => 'environmental-analysis/tss_2024.jpg',
        'status'             => 'published',
        'uploaded_by'        => $admin->id,
        'updated_by'         => $admin->id,
    ]);

    $klorofil2025 = EnvironmentalDataset::create([
        'title'              => 'Peta Klorofil-a 2025',
        'parameter'          => 'chlorophyll_a',
        'year'               => 2025,
        'study_area'         => 'Perairan sekitar Pulau Sangiang, Banten',
        'description'        => 'Konsentrasi klorofil-a 2025 memuncak pada kuartal ketiga di utara Sangiang.',
        'legend_description' => 'Warna biru laut (rendah) hingga hijau tua zamrud (tinggi).',
        'image_path'         => 'environmental-analysis/klorofil_2025.jpg',
        'status'             => 'published',
        'uploaded_by'        => $admin->id,
        'updated_by'         => $admin->id,
    ]);

    $user = User::factory()->create();
    $response = $this->actingAs($user)->get(route('user.hotspell'));

    $response->assertOk();

    // Verify view has publishedMaps data containing exact descriptions and legend interpretations
    $publishedMaps = $response->viewData('publishedMaps');

    expect($publishedMaps)->toHaveKeys(['spl', 'klorofil', 'tss']);
    expect($publishedMaps['spl']['2022']['description'])->toBe($spl2022->description);
    expect($publishedMaps['spl']['2022']['legend_description'])->toBe($spl2022->legend_description);

    expect($publishedMaps['tss']['2024']['description'])->toBe($tss2024->description);
    expect($publishedMaps['tss']['2024']['legend_description'])->toBe($tss2024->legend_description);

    expect($publishedMaps['klorofil']['2025']['description'])->toBe($klorofil2025->description);
    expect($publishedMaps['klorofil']['2025']['legend_description'])->toBe($klorofil2025->legend_description);
});

test('draft datasets description is not exposed to public publishedMaps', function () {
    $admin = User::factory()->create(['role' => 'admin_master']);

    EnvironmentalDataset::create([
        'title'              => 'Peta Rahasia Draft 2026',
        'parameter'          => 'spl',
        'year'               => 2026,
        'study_area'         => 'Perairan sekitar Pulau Sangiang, Banten',
        'description'        => 'Deskripsi rahasia draft belum dipublikasi.',
        'legend_description' => 'Legenda draft.',
        'image_path'         => 'environmental-analysis/spl_2026_draft.jpg',
        'status'             => 'draft',
        'uploaded_by'        => $admin->id,
        'updated_by'         => $admin->id,
    ]);

    $user = User::factory()->create();
    $response = $this->actingAs($user)->get(route('user.hotspell'));

    $publishedMaps = $response->viewData('publishedMaps');
    expect($publishedMaps['spl'])->not->toHaveKey('2026');
    $response->assertDontSee('Deskripsi rahasia draft belum dipublikasi.');
});

test('javascript updateExplorerDisplay logic handles Card 1 and Card 2 dynamically', function () {
    $user = User::factory()->create();
    $response = $this->actingAs($user)->get(route('user.hotspell'));

    $response->assertOk();
    // Verify script contains Card 1 & Card 2 dynamic update logic
    $response->assertSee('Card 1 — Deskripsi Hasil Analisis', false);
    $response->assertSee('Card 2 — Keterangan / Interpretasi Legenda', false);
    $response->assertSee('selectedDataset.description', false);
    $response->assertSee('selectedDataset.legend_description', false);
    $response->assertSee('explorer-card-1', false);
    $response->assertSee('explorer-card-2', false);
});

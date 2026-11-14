<?php

use App\Models\User;
use Database\Seeders\FisheriesDataSeeder;
use Database\Seeders\SpatialDatasetSeeder;

beforeEach(function () {
    $this->user = User::factory()->create([
        'role'              => 'user',
        'email_verified_at' => now(),
    ]);

    $this->seed(SpatialDatasetSeeder::class);
    $this->seed(FisheriesDataSeeder::class);
});

test('unauthenticated guest is redirected to login from peta page', function () {
    $response = $this->get(route('user.peta'));

    $response->assertRedirect(route('login'));
});

test('authenticated user can access peta page', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta'));

    $response->assertStatus(200);
    $response->assertSee('Peta Integratif Kerentanan');
    $response->assertSee('Pulau Sangiang &amp; Sekitarnya', false);
});

test('peta page displays 5 fishing zones and spawning locations in payload', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2026]));

    $response->assertStatus(200);
    $response->assertSee('ZONA-01');
    $response->assertSee('Zonasi Penangkapan (5 Zona)');
    $response->assertSee('Daerah Pemijahan &amp; Asuhan', false);
    $response->assertSee('Area Pemijahan Potensial');
});

test('peta page displays EAFM recommendations based on available indicators', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2026]));

    $response->assertStatus(200);
    $response->assertSee('Mitigasi &amp; Rekomendasi Berbasis Indikator EAFM', false);
    $response->assertSee('RECOMMENDATIONS BASED ON AVAILABLE EAFM INDICATORS');
    $response->assertSee('Batasan Ruang Lingkup EAFM');
});

test('peta page clearly distinguishes 2027 prediction mode with scientific notice', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2027]));

    $response->assertStatus(200);
    $response->assertSee('PREDIKSI SPASIAL LINGKUNGAN 2027 BELUM TERSEDIA');
    $response->assertSee('RESTRIKSI ILMIAH MARISEL');
    $response->assertSee('Mode Prediksi 2027');
});

test('quarterly filter displays temporal resolution governance notice', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2026, 'quarter' => 'Q2']));

    $response->assertStatus(200);
    $response->assertSee('KOMPOSIT TAHUNAN');
    $response->assertSee('Kaidah Resolusi Temporal');
});

test('growth overfishing status is labeled INSUFFICIENT_EVIDENCE', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2026]));

    $response->assertStatus(200);
    $response->assertSee('INSUFFICIENT_EVIDENCE');
    $response->assertSee('Memerlukan data sebaran frekuensi panjang biologis');
});

test('peta page displays environmental annual statistics from seeder values', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2026]));

    $response->assertStatus(200);
    // Environmental stats cards should appear (not hardcoded legacy values)
    $response->assertSee('Rata-rata 2026');
    $response->assertSee('LEVEL A');
    $response->assertSee('Raster Komposit Tahunan');
});

test('peta page does not duplicate arcgis processed map gallery from hotspell', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2024]));

    $response->assertStatus(200);
    $response->assertDontSee('Hasil Peta Spasial Lingkungan Terproses');
    $response->assertDontSee('Metadata Peta Olahan');
});

test('peta page shows multi-year fisheries trend charts', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2024]));

    $response->assertStatus(200);
    $response->assertSee('Tren Perikanan Selar Kuning 2022');
    $response->assertSee('Total Tangkapan');
    $response->assertSee('CPUE');
    $response->assertSee('Status Pemanfaatan');
    $response->assertSee('LEVEL A');
});

test('peta page shows enso climate context for historical years', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2023]));

    $response->assertStatus(200);
    $response->assertSee('Konteks Iklim ENSO');
    $response->assertSee('NOAA ONI v5');
});

test('peta page does not show hardcoded static environmental values', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2026]));

    $response->assertStatus(200);
    // The old hardcoded values must NOT appear
    $response->assertDontSee('29.1 °C');
    $response->assertDontSee('0.95 mg/m³');
    $response->assertDontSee('14.2 mg/L');
});

test('peta page shows utilization index progress bar for years with data', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2022]));

    $response->assertStatus(200);
    $response->assertSee('Indeks Pemanfaatan');
});

test('sample-point endpoint returns coordinate pixel value', function () {
    $response = $this->actingAs($this->user)
        ->getJson(route('user.peta.sample-point', [
            'lat'       => -5.9557,
            'lon'       => 105.8490,
            'year'      => 2026,
            'parameter' => 'spl',
        ]));

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'success',
        'lat',
        'lon',
        'year',
        'parameter',
        'value',
        'unit',
        'status',
        'is_prediction_mode',
        'parameters',
    ]);
});

test('peta page displays both source-recorded and calculated CPUE with reconciliation warning for discrepant years', function () {
    // 2024 has discrepancy: source 0.85 vs arithmetic 0.55
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2024]));

    $response->assertStatus(200);
    $response->assertSee('CPUE (Tercatat di Sumber)');
    $response->assertSee('CPUE (Kalkulasi catch/trip)');
    $response->assertSee('Inkonsistensi Lembar Kerja Sumber');
    $response->assertSee('Nilai asli sumber dipertahankan');
});

test('peta page displays 2026 partial period notice and fisheries trend quality notes', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2026]));

    $response->assertStatus(200);
    $response->assertSee('DATA PARSIAL');
    $response->assertSee('Catatan Kualitas &amp; Rekonsiliasi Data Tren Perikanan', false);
    $response->assertSee('2026 (Parsial)*');
});

test('peta page displays research question alignment as partial contextual visualization', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.peta', ['year' => 2026]));

    $response->assertStatus(200);
    $response->assertSee('PARTIAL — VISUALISASI KONTEKSTUAL');
    $response->assertSee('Kesesuaian Pertanyaan Riset Proposal MARISEL');
    $response->assertSee('Hotspell &amp; Lingkungan', false);
});

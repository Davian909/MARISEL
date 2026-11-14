<?php

use App\Models\ClimateDataset;
use App\Models\User;
use Database\Seeders\ClimateDataSeeder;

beforeEach(function () {
    $this->user = User::factory()->create([
        'role'              => 'user',
        'email_verified_at' => now(),
    ]);

    $this->seed(ClimateDataSeeder::class);
});

test('unauthenticated guest is redirected to login from enso-iod page', function () {
    $response = $this->get(route('user.enso-iod'));

    $response->assertRedirect(route('login'));
});

test('authenticated user can access enso-iod page', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.enso-iod'));

    $response->assertStatus(200);
    $response->assertSee('ENSO &amp; IOD — Variabilitas Iklim Laut', false);
    $response->assertSee('Oceanic Niño Index', false);
    $response->assertSee('Jan 2022 – Sep 2026 (ASO)', false);
});

test('page displays KPI summary cards for El Nino, La Nina, and Neutral', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.enso-iod'));

    $response->assertStatus(200);
    $response->assertSee('Fase El Niño', false);
    $response->assertSee('Fase La Niña', false);
    $response->assertSee('Fase Netral', false);
    $response->assertSee('Musim Tumpang-Tindih');
});

test('page clearly indicates IOD status is verified when dataset has IOD data', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.enso-iod'));

    $response->assertStatus(200);
    $response->assertSee('Sudah Dihitung');
    $response->assertSee('Dipole Mode Index');
    $response->assertSee('DMI 2020–2026');
});

test('page shows September 2026 boundary and no fabricated Oct-Dec 2026 data', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.enso-iod'));

    $response->assertStatus(200);
    $response->assertSee('Batas Akhir Data (Sep 2026)');
    $response->assertSee('Okt–Des 2026: Tanpa Fabrikasi Data', false);
});

test('user can filter start and end years', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.enso-iod', ['start_year' => 2023, 'end_year' => 2025]));

    $response->assertStatus(200);
});

test('page displays computed historical episodes table', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.enso-iod'));

    $response->assertStatus(200);
    $response->assertSee('Daftar Episode Iklim Terhitung');
    $response->assertSee('Super El Nino');
    $response->assertSee('Kriteria Definisi Episode NOAA');
});

test('temporal association with MHW is presented without claiming causal mechanism', function () {
    $response = $this->actingAs($this->user)
        ->get(route('user.enso-iod'));

    $response->assertStatus(200);
    $response->assertSee('Asosiasi Temporal Kejadian Marine Heatwave (MHW)');
    $response->assertSee('Merefleksikan koinsidensi temporal, bukan pembuktian kausalitas mekanistik tunggal', false);
});

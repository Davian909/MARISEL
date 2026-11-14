<?php

use App\Models\ClimateDataset;
use App\Models\User;
use Database\Seeders\ClimateDataSeeder;

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role'              => 'admin',
        'email_verified_at' => now(),
    ]);

    $this->user = User::factory()->create([
        'role'              => 'user',
        'email_verified_at' => now(),
    ]);

    $this->seed(ClimateDataSeeder::class);
});

test('unauthenticated guest is redirected to login from iklim admin', function () {
    $response = $this->get(route('admin.iklim'));

    $response->assertRedirect(route('login'));
});

test('regular user is forbidden from accessing iklim admin', function () {
    $response = $this->actingAs($this->user)
        ->get(route('admin.iklim'));

    $response->assertStatus(403);
});

test('admin can access iklim data management hub', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.iklim'));

    $response->assertStatus(200);
    $response->assertSee('Manajemen Data Iklim (ENSO &amp; IOD)', false);
    $response->assertSee('Tab A — Ringkasan &amp; KPI', false);
    $response->assertSee('Tab B — Dataset Iklim ENSO', false);
    $response->assertSee('Tab C — Rekam Musim (2022–2026)', false);
    $response->assertSee('Tab D — Episode &amp; Asosiasi MHW', false);
});

test('admin can toggle publication status of climate dataset', function () {
    $dataset = ClimateDataset::first();
    $this->assertTrue($dataset->is_published);

    $response = $this->actingAs($this->admin)
        ->patch(route('admin.iklim.toggle-publish', $dataset));

    $response->assertRedirect();
    $dataset->refresh();
    $this->assertFalse($dataset->is_published);
});

test('seeded climate dataset cannot be deleted', function () {
    $dataset = ClimateDataset::where('is_seeded', true)->first();

    // First unpublish so only the is_seeded constraint triggers
    $dataset->update(['is_published' => false]);

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.iklim.destroy', $dataset), [
            'deletion_reason' => 'Uji coba hapus data seeded',
        ]);

    $response->assertSessionHas('error', 'Dataset riset primer (seeded) dilindungi dan tidak boleh dihapus.');
    $this->assertNull($dataset->fresh()->deleted_at);
});

test('admin can view monthly records in Tab C', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.iklim', ['tab' => 'records']));

    $response->assertStatus(200);
    $response->assertSee('Data Rekam Musim ONI');
    $response->assertSee('DJF');
    $response->assertSee('JFM');
});

test('admin can view calculated episodes and MHW associations in Tab D', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.iklim', ['tab' => 'episodes']));

    $response->assertStatus(200);
    $response->assertSee('Episode ENSO Terhitung');
    $response->assertSee('Super El Nino');
});

test('admin can store new monthly climate record', function () {
    $dataset = ClimateDataset::create([
        'name'          => 'Test Climate Dataset',
        'data_source'   => 'NOAA / BOM Test',
        'file_name'     => 'test_climate.xlsx',
        'file_path'     => 'climate/test_climate.xlsx',
        'is_published'  => true,
        'is_seeded'     => false,
    ]);

    $response = $this->actingAs($this->admin)
        ->post(route('admin.iklim.records.store'), [
            'climate_dataset_id' => $dataset->id,
            'year'               => 2025,
            'month_center'       => 1,
            'oni_value'          => -0.3,
            'iod_dmi_value'      => 0.15,
            'enso_phase'         => 'Netral',
            'iod_phase'          => 'Netral',
            'notes'              => 'Verifikasi CRUD Iklim otomatis',
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'Rekaman iklim bulanan berhasil ditambahkan.');

    $this->assertDatabaseHas('climate_monthly_records', [
        'climate_dataset_id' => $dataset->id,
        'year'               => 2025,
        'month_center'       => 1,
        'has_data'           => true,
    ]);
});

test('admin cannot store duplicate monthly record', function () {
    $dataset = ClimateDataset::create([
        'name'          => 'Test Climate Dataset Duplicate',
        'data_source'   => 'NOAA / BOM Test',
        'file_name'     => 'test_climate_dup.xlsx',
        'file_path'     => 'climate/test_climate_dup.xlsx',
        'is_published'  => true,
        'is_seeded'     => false,
    ]);

    // First create record
    $this->actingAs($this->admin)
        ->post(route('admin.iklim.records.store'), [
            'climate_dataset_id' => $dataset->id,
            'year'               => 2025,
            'month_center'       => 2,
            'oni_value'          => -0.2,
            'iod_dmi_value'      => 0.10,
        ]);

    // Second create with same dataset, year, month must fail
    $response = $this->actingAs($this->admin)
        ->post(route('admin.iklim.records.store'), [
            'climate_dataset_id' => $dataset->id,
            'year'               => 2025,
            'month_center'       => 2,
            'oni_value'          => 0.5,
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('error', 'Rekaman iklim untuk tahun/bulan tersebut sudah ada pada dataset ini.');
});

test('store monthly record validates invalid ranges', function () {
    $dataset = ClimateDataset::first();

    $response = $this->actingAs($this->admin)
        ->post(route('admin.iklim.records.store'), [
            'climate_dataset_id' => $dataset->id,
            'year'               => 2035, // invalid year > 2026
            'month_center'       => 15,   // invalid month > 12
            'oni_value'          => 99,   // invalid > 4
        ]);

    $response->assertSessionHasErrors(['year', 'month_center', 'oni_value']);
});

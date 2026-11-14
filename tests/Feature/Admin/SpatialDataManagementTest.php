<?php

use App\Models\FisheriesDataset;
use App\Models\SpatialDataset;
use App\Models\SpatialLayerConfiguration;
use App\Models\SpatialStudyArea;
use App\Models\User;
use Database\Seeders\FisheriesDataSeeder;
use Database\Seeders\SpatialDatasetSeeder;

beforeEach(function () {
    $this->admin = User::factory()->create([
        'role'              => 'admin',
        'email_verified_at' => now(),
    ]);

    $this->regularUser = User::factory()->create([
        'role'              => 'user',
        'email_verified_at' => now(),
    ]);

    // Seed spatial and fisheries data for tests
    $this->seed(SpatialDatasetSeeder::class);
    $this->seed(FisheriesDataSeeder::class);
});

test('unauthenticated guest is redirected to login from spatial admin', function () {
    $response = $this->get(route('admin.spasial'));

    $response->assertRedirect(route('login'));
});

test('regular user is forbidden from accessing spatial admin', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.spasial'));

    $response->assertStatus(403);
});

test('admin can access spatial management overview tab', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.spasial', ['tab' => 'overview']));

    $response->assertStatus(200);
    $response->assertSee('Manajemen Data Spasial &amp; Oseanografi', false);
    $response->assertSee('Total Dataset Raster');
    $response->assertSee('Status Prakiraan Spasial Lingkungan 2027: BELUM TERSEDIA');
});

test('admin can access all 7 spatial management tabs', function () {
    $tabs = ['overview', 'datasets', 'regions', 'validation', 'layers', 'publication', 'fisheries'];

    foreach ($tabs as $tab) {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.spasial', ['tab' => $tab]));

        $response->assertStatus(200);
    }
});

test('admin can filter datasets by parameter and year', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.spasial', [
            'tab'       => 'datasets',
            'parameter' => 'spl',
            'year'      => 2024,
        ]));

    $response->assertStatus(200);
    $response->assertSee('Suhu Permukaan Laut (SPL) 2024');
});

test('admin can toggle publication status on a spatial dataset', function () {
    $dataset = SpatialDataset::first();
    expect($dataset)->not->toBeNull();

    $initialStatus = $dataset->publication_status;

    $response = $this->actingAs($this->admin)
        ->patch(route('admin.spasial.toggle-publish', $dataset->id));

    $response->assertRedirect();
    $dataset->refresh();

    if ($initialStatus === 'published') {
        expect($dataset->publication_status)->toBe('draft');
    } else {
        expect($dataset->publication_status)->toBe('published');
    }
});

test('admin can update study area boundaries', function () {
    $studyArea = SpatialStudyArea::first();
    expect($studyArea)->not->toBeNull();

    $response = $this->actingAs($this->admin)
        ->put(route('admin.spasial.study-area.update', $studyArea->id), [
            'area_name'    => 'Kawasan Konservasi Perairan Sangiang (Updated)',
            'description'  => 'Deskripsi diperbarui untuk pengujian',
            'bbox_west'    => 105.80,
            'bbox_east'    => 105.90,
            'bbox_south'   => -6.00,
            'bbox_north'   => -5.91,
            'geojson_data' => json_encode(['type' => 'FeatureCollection', 'features' => []]),
        ]);

    $response->assertRedirect(route('admin.spasial', ['tab' => 'regions']));
    $response->assertSessionHas('success');

    $studyArea->refresh();
    expect($studyArea->area_name)->toBe('Kawasan Konservasi Perairan Sangiang (Updated)');
    expect($studyArea->bbox_west)->toEqual(105.80);
});

test('admin can update layer configuration symbology', function () {
    $layer = SpatialLayerConfiguration::first();
    expect($layer)->not->toBeNull();

    $response = $this->actingAs($this->admin)
        ->put(route('admin.spasial.layer.update', $layer->id), [
            'display_title'   => 'Layer Uji SPL Custom',
            'default_opacity' => 0.75,
            'display_order'   => 5,
            'is_active_layer' => '1',
            'preset_palette'  => 'thermal',
        ]);

    $response->assertRedirect(route('admin.spasial', ['tab' => 'layers']));
    $response->assertSessionHas('success');

    $layer->refresh();
    expect($layer->display_title)->toBe('Layer Uji SPL Custom');
    expect($layer->default_opacity)->toEqual(0.75);
    expect($layer->display_order)->toBe(5);
    expect($layer->is_active_layer)->toBeTrue();
});

test('admin can trigger audit on single dataset and batch audit', function () {
    $dataset = SpatialDataset::first();
    expect($dataset)->not->toBeNull();

    // Single audit
    $response = $this->actingAs($this->admin)
        ->post(route('admin.spasial.audit', $dataset->id));

    $response->assertRedirect(route('admin.spasial', ['tab' => 'validation']));

    // Batch audit
    $batchResponse = $this->actingAs($this->admin)
        ->post(route('admin.spasial.audit-all'));

    $batchResponse->assertRedirect(route('admin.spasial', ['tab' => 'validation']));
    $batchResponse->assertSessionHas('success');
});

test('admin can access Tab G fisheries management and view zones and spawning data', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('admin.spasial', ['tab' => 'fisheries']));

    $response->assertStatus(200);
    $response->assertSee('Zonasi Penangkapan Ikan Sekitar Pulau Sangiang');
    $response->assertSee('ZONA-01');
    $response->assertSee('Katalog Dataset Pemanfaatan Sumberdaya Ikan');
    $response->assertSee('INSUFFICIENT_EVIDENCE');
});

test('admin can toggle publication status of fisheries dataset', function () {
    $dataset = FisheriesDataset::first();
    $this->assertTrue($dataset->is_published);

    $response = $this->actingAs($this->admin)
        ->patch(route('admin.spasial.fisheries.toggle-publish', $dataset));

    $response->assertRedirect(route('admin.spasial', ['tab' => 'fisheries']));
    $dataset->refresh();
    $this->assertFalse($dataset->is_published);
});

test('seeded fisheries dataset cannot be deleted', function () {
    $dataset = FisheriesDataset::where('is_seeded', true)->first();
    $dataset->update(['is_published' => false]);

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.spasial.fisheries.destroy', $dataset), [
            'deletion_reason' => 'Uji coba hapus data perikanan seeded',
        ]);

    $response->assertRedirect(route('admin.spasial', ['tab' => 'fisheries']));
    $response->assertSessionHas('error', 'Dataset riset primer (seeded) dilindungi dan tidak boleh dihapus.');
    $this->assertNull($dataset->fresh()->deleted_at);
});

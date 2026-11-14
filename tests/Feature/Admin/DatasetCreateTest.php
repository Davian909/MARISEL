<?php

use App\Models\EnvironmentalAnnualStatistic;
use App\Models\EnvironmentalDataset;
use App\Models\EnvironmentalDatasetActivityLog;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

// ─────────────────────────────────────────────────────────────────────────────
// Helper: create an admin or admin_master user
// ─────────────────────────────────────────────────────────────────────────────
function makeAdmin(string $role = 'admin'): User
{
    return User::factory()->create([
        'role'          => $role,
        'user_category' => 'administrator',
        'status'        => 'active',
    ]);
}

function makeRegularUser(): User
{
    return User::factory()->create([
        'role'          => 'user',
        'user_category' => 'user',
        'status'        => 'active',
    ]);
}

function fakeJpg(string $name = 'map.jpg'): UploadedFile
{
    return UploadedFile::fake()->create($name, 100, 'image/jpeg');
}

// ─────────────────────────────────────────────────────────────────────────────
// TEST A – Authorization: admin_master MUST be authorized (the core bug)
// ─────────────────────────────────────────────────────────────────────────────
test('admin_master can submit create dataset form without 403', function () {
    $user = makeAdmin('admin_master');
    $file = fakeJpg('spl_2022.jpg');

    $response = $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta SPL Sangiang 2022',
        'parameter'  => 'spl',
        'year'       => 2022,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
    ]);

    $response->assertStatus(302); // redirect on success, NOT 403
    $response->assertRedirect(route('admin.dataset'));
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST B – Authorization: regular admin can also submit
// ─────────────────────────────────────────────────────────────────────────────
test('regular admin can submit create dataset form', function () {
    $user = makeAdmin('admin');
    $file = fakeJpg('spl_2023.jpg');

    $response = $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta SPL Sangiang 2023',
        'parameter'  => 'spl',
        'year'       => 2023,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
    ]);

    $response->assertStatus(302);
    $response->assertRedirect(route('admin.dataset'));
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST C – Regular user is denied (403)
// ─────────────────────────────────────────────────────────────────────────────
test('regular user cannot access admin dataset store route', function () {
    $user = makeRegularUser();
    $file = fakeJpg();

    $response = $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta SPL Sangiang 2022',
        'parameter'  => 'spl',
        'year'       => 2022,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
    ]);

    $response->assertStatus(403);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST D – Database record is created (admin_master)
// ─────────────────────────────────────────────────────────────────────────────
test('dataset record is created in database after successful store', function () {
    $user = makeAdmin('admin_master');
    $file = fakeJpg('tss_2024.jpg');

    $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta TSS Sangiang 2024',
        'parameter'  => 'tss',
        'year'       => 2024,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
    ]);

    $this->assertDatabaseHas('environmental_datasets', [
        'title'     => 'Peta TSS Sangiang 2024',
        'parameter' => 'tss',
        'year'      => 2024,
        'status'    => 'draft',
    ]);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST E – Image file is stored in public disk after create
// ─────────────────────────────────────────────────────────────────────────────
test('uploaded jpg image is stored in public environmental-analysis directory', function () {
    $user = makeAdmin('admin_master');
    $file = fakeJpg('chlorophyll_2022.jpg');

    $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta Klorofil-a Sangiang 2022',
        'parameter'  => 'chlorophyll_a',
        'year'       => 2022,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
    ]);

    $dataset = EnvironmentalDataset::where('parameter', 'chlorophyll_a')
        ->where('year', 2022)
        ->first();

    expect($dataset)->not->toBeNull();
    expect($dataset->image_path)->not->toBeEmpty();
    Storage::disk('public')->assertExists($dataset->image_path);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST F – Activity log recorded after create
// ─────────────────────────────────────────────────────────────────────────────
test('activity log is recorded after dataset creation', function () {
    $user = makeAdmin('admin_master');
    $file = fakeJpg();

    $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta SPL Sangiang 2025',
        'parameter'  => 'spl',
        'year'       => 2025,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
    ]);

    $dataset = EnvironmentalDataset::where('parameter', 'spl')->where('year', 2025)->first();
    expect($dataset)->not->toBeNull();

    $this->assertDatabaseHas('environmental_dataset_activity_logs', [
        'dataset_id' => $dataset->id,
        'user_id'    => $user->id,
        'action'     => 'created',
    ]);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST G – published dataset is NOT visible to public if status=draft
// ─────────────────────────────────────────────────────────────────────────────
test('draft dataset does not appear in published explorer maps', function () {
    $user = makeAdmin('admin_master');
    $file = fakeJpg();

    $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta TSS Draft 2026',
        'parameter'  => 'tss',
        'year'       => 2026,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
    ]);

    $service = new \App\Services\EnvironmentalDatasetService();
    $maps = $service->getPublishedExplorerMaps();

    expect($maps['tss'])->not->toHaveKey('2026');
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST H – published dataset DOES appear in published explorer maps
// ─────────────────────────────────────────────────────────────────────────────
test('published dataset appears in explorer maps for the correct parameter and year', function () {
    $user = makeAdmin('admin_master');
    $file = fakeJpg();

    $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta SPL Published 2022',
        'parameter'  => 'spl',
        'year'       => 2022,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'published',
        'image'      => $file,
    ]);

    $service = new \App\Services\EnvironmentalDatasetService();
    $maps = $service->getPublishedExplorerMaps();

    expect($maps['spl'])->toHaveKey('2022');
    expect($maps['spl']['2022']['title'])->toBe('Peta SPL Published 2022');
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST I – Optional statistic saved when has_statistic=1 and value provided
// ─────────────────────────────────────────────────────────────────────────────
test('annual statistic is saved when has_statistic flag and value are provided', function () {
    $user = makeAdmin('admin_master');
    $file = fakeJpg();

    $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'           => 'Peta SPL Statistic 2023',
        'parameter'       => 'spl',
        'year'            => 2023,
        'study_area'      => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'          => 'published',
        'image'           => $file,
        'has_statistic'   => '1',
        'statistic_value' => '29.4',
        'statistic_unit'  => '°C',
        'statistic_type'  => 'mean',
        'statistic_notes' => 'Rata-rata observasi tahunan',
    ]);

    $this->assertDatabaseHas('environmental_annual_statistics', [
        'parameter'      => 'spl',
        'year'           => 2023,
        'statistic_type' => 'mean',
    ]);

    $stat = EnvironmentalAnnualStatistic::where('parameter', 'spl')
        ->where('year', 2023)->first();
    expect((float) $stat->value)->toBe(29.4);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST J – No statistic saved when has_statistic is not set
// ─────────────────────────────────────────────────────────────────────────────
test('no statistic is saved when has_statistic flag is not set', function () {
    $user = makeAdmin('admin_master');
    $file = fakeJpg();

    $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta TSS No Stats 2022',
        'parameter'  => 'tss',
        'year'       => 2022,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
        // no has_statistic or statistic_value
    ]);

    $this->assertDatabaseMissing('environmental_annual_statistics', [
        'parameter' => 'tss',
        'year'      => 2022,
    ]);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST K – Validation rejects missing required fields
// ─────────────────────────────────────────────────────────────────────────────
test('create fails validation when required fields are missing', function () {
    $user = makeAdmin('admin_master');

    $response = $this->actingAs($user)->post(route('admin.dataset.store'), [
        // No title, no image, no parameter
        'year'       => 2022,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
    ]);

    $response->assertSessionHasErrors(['title', 'image', 'parameter']);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST L – Validation rejects year outside 2022–2026
// ─────────────────────────────────────────────────────────────────────────────
test('create fails validation for year outside allowed range', function () {
    $user = makeAdmin('admin_master');
    $file = fakeJpg();

    $response = $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta SPL 2010',
        'parameter'  => 'spl',
        'year'       => 2010,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
    ]);

    $response->assertSessionHasErrors(['year']);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST M – Validation rejects invalid parameter value
// ─────────────────────────────────────────────────────────────────────────────
test('create fails validation for invalid parameter value', function () {
    $user = makeAdmin('admin_master');
    $file = fakeJpg();

    $response = $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta Invalid',
        'parameter'  => 'invalid_param',
        'year'       => 2023,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
    ]);

    $response->assertSessionHasErrors(['parameter']);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST N – Upload with JPEG extension also accepted
// ─────────────────────────────────────────────────────────────────────────────
test('create accepts jpeg extension file', function () {
    $user = makeAdmin('admin_master');
    $file = UploadedFile::fake()->create('map.jpeg', 100, 'image/jpeg');

    $response = $this->actingAs($user)->post(route('admin.dataset.store'), [
        'title'      => 'Peta Klorofil JPEG 2023',
        'parameter'  => 'chlorophyll_a',
        'year'       => 2023,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'draft',
        'image'      => $file,
    ]);

    $response->assertStatus(302);
    $response->assertRedirect(route('admin.dataset'));
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST O – Update request also works for admin_master (regression fix)
// ─────────────────────────────────────────────────────────────────────────────
test('admin_master can update existing dataset without 403', function () {
    $user = makeAdmin('admin_master');

    $dataset = EnvironmentalDataset::create([
        'title'       => 'Peta SPL 2022 Old',
        'parameter'   => 'spl',
        'year'        => 2022,
        'study_area'  => 'Perairan sekitar Pulau Sangiang, Banten',
        'image_path'  => 'environmental-analysis/spl_2022_old.jpg',
        'status'      => 'draft',
        'uploaded_by' => $user->id,
        'updated_by'  => $user->id,
    ]);

    $response = $this->actingAs($user)->put(route('admin.dataset.update', $dataset->id), [
        'title'      => 'Peta SPL 2022 Updated',
        'parameter'  => 'spl',
        'year'       => 2022,
        'study_area' => 'Perairan sekitar Pulau Sangiang, Banten',
        'status'     => 'published',
    ]);

    $response->assertStatus(302);
    $this->assertDatabaseHas('environmental_datasets', [
        'id'     => $dataset->id,
        'title'  => 'Peta SPL 2022 Updated',
        'status' => 'published',
    ]);
});

// ─────────────────────────────────────────────────────────────────────────────
// TEST P – Admin dataset index page loads for admin_master
// ─────────────────────────────────────────────────────────────────────────────
test('admin dataset index page loads successfully for admin_master', function () {
    $user = makeAdmin('admin_master');
    $response = $this->actingAs($user)->get(route('admin.dataset'));

    $response->assertOk();
    $response->assertSee('Manajemen Hasil Peta Lingkungan');
});

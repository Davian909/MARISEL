<?php

use App\Models\ForecastDataset;
use App\Models\ForecastPublication;
use App\Models\ForecastRun;
use App\Models\User;
use App\Services\SmartCatchForecastAdminService;
use App\Services\SmartCatchForecastService;
use Illuminate\Http\UploadedFile;

test('unauthenticated users and regular users cannot access smart catch admin management', function () {
    // 1. Guest redirected to login
    $response = $this->get(route('admin.analisis'));
    $response->assertRedirect(route('login'));

    // 2. Regular user (role = 'user') gets 403 Forbidden
    $regularUser = User::factory()->create(['role' => 'user']);
    $response = $this->actingAs($regularUser)->get(route('admin.analisis'));
    $response->assertForbidden();
});

test('admin can access smart catch admin management and see all internal tabs', function () {
    $admin = User::factory()->create(['role' => 'admin_master']);

    $tabs = ['overview', 'datasets', 'modeling', 'review', 'narratives', 'publication', 'history'];

    foreach ($tabs as $tab) {
        $response = $this->actingAs($admin)->get(route('admin.analisis', ['tab' => $tab]));
        $response->assertOk();
        $response->assertSee('Manajemen Smart Catch Forecast');
        $response->assertSee('Pengelolaan Analisis');
    }
});

test('admin can upload a fisheries dataset and sha256 checksum is calculated', function () {
    $admin = User::factory()->create(['role' => 'admin_master']);

    $fakeFile = UploadedFile::fake()->create('landing_data_serang_2026.xlsx', 120, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    $response = $this->actingAs($admin)->post(route('admin.analisis.dataset.upload'), [
        'dataset_name' => 'Data Pendaratan Nelayan Serang 2026',
        'source_name'  => 'DKP Serang',
        'period_start' => '2022-Q1',
        'period_end'   => '2026-Q3',
        'description'  => 'Dataset uji coba pendaratan ikan selar kuning.',
        'dataset_file' => $fakeFile,
    ]);

    $response->assertRedirect(route('admin.analisis', ['tab' => 'datasets']));
    $response->assertSessionHas('status');

    $dataset = ForecastDataset::where('dataset_name', 'Data Pendaratan Nelayan Serang 2026')->first();
    expect($dataset)->not->toBeNull();
    expect($dataset->sha256)->toHaveLength(64);
    expect($dataset->uploaded_by)->toBe($admin->id);
    expect($dataset->is_archived)->toBeFalse();
});

test('admin can import verified task 5.3.2 ai payloads into database as draft version', function () {
    $admin = User::factory()->create(['role' => 'admin_master']);

    $response = $this->actingAs($admin)->post(route('admin.analisis.import'));

    $response->assertRedirect();
    $response->assertSessionHas('status');

    $run = ForecastRun::latest()->first();
    expect($run)->not->toBeNull();
    expect($run->forecast_year)->toBe(2027);
    expect($run->featured_model)->toBe('Robust_Damped_Trend');
    expect($run->status)->toBe('review');
    expect($run->review_status)->toBe('pending');

    // Granular CPUE predictions populated in database
    expect($run->results()->count())->toBe(12); // 3 scenarios * 4 quarters = 12

    // Both separate narratives populated in database
    expect($run->narratives()->count())->toBe(2);
    expect($run->currentNarrative('analysis'))->not->toBeNull();
    expect($run->currentNarrative('interpretation'))->not->toBeNull();
});

test('admin can update review status and approve a forecast run', function () {
    $admin = User::factory()->create(['role' => 'admin_master']);
    $adminService = new SmartCatchForecastAdminService();
    $run = $adminService->importTask532Outputs($admin->id);

    $response = $this->actingAs($admin)->patch(route('admin.analisis.review', $run), [
        'review_status' => 'approved',
        'review_notes'  => 'Evaluasi metrik MAE 3.16 kg/trip dan kohor N=11 disetujui.',
    ]);

    $response->assertRedirect(route('admin.analisis', ['tab' => 'review', 'run_id' => $run->id]));
    $run->refresh();
    expect($run->review_status)->toBe('approved');
    expect($run->status)->toBe('approved');
    expect($run->reviewed_by)->toBe($admin->id);
});

test('admin can edit narratives and preserve prior revisions', function () {
    $admin = User::factory()->create(['role' => 'admin_master']);
    $adminService = new SmartCatchForecastAdminService();
    $run = $adminService->importTask532Outputs($admin->id);

    $originalAnalysis = $run->currentNarrative('analysis');
    expect($originalAnalysis->revision_number)->toBe(1);

    // Update narrative
    $response = $this->actingAs($admin)->post(route('admin.analisis.narrative', $run), [
        'narrative_type' => 'analysis',
        'title'          => 'Analisis Hasil Prediksi Kuartalan (Revisi)',
        'content'        => 'Analisis numerik disesuaikan dengan temuan dinamika pendaratan terkini.',
    ]);

    $response->assertRedirect(route('admin.analisis', ['tab' => 'narratives', 'run_id' => $run->id]));

    $currentAnalysis = $run->currentNarrative('analysis');
    expect($currentAnalysis->revision_number)->toBe(2);
    expect($currentAnalysis->content)->toBe('Analisis numerik disesuaikan dengan temuan dinamika pendaratan terkini.');
    expect($currentAnalysis->is_current)->toBeTrue();

    // Prior revision preserved
    $originalAnalysis->refresh();
    expect($originalAnalysis->is_current)->toBeFalse();
});

test('admin can publish approved forecast run and user dashboard reflects active publication', function () {
    $admin = User::factory()->create(['role' => 'admin_master']);
    $adminService = new SmartCatchForecastAdminService();
    $run = $adminService->importTask532Outputs($admin->id);
    $adminService->updateReviewStatus($run, 'approved', 'Disetujui', $admin->id);

    // Publish run
    $response = $this->actingAs($admin)->post(route('admin.analisis.publish', $run), [
        'featured_model'    => 'Robust_Damped_Trend',
        'default_scenario'  => 'Scenario_A',
        'publication_notes' => 'Publikasi resmi evaluasi 2027.',
    ]);

    $response->assertRedirect(route('admin.analisis', ['tab' => 'publication', 'run_id' => $run->id]));

    $publication = ForecastPublication::where('forecast_run_id', $run->id)->first();
    expect($publication)->not->toBeNull();
    expect($publication->publication_status)->toBe('active');
    expect($publication->forecast_year)->toBe(2027);

    // Verify user dashboard receives published data
    $userService = new SmartCatchForecastService();
    $effectivePayloads = $userService->getEffectivePayloads(2027);

    expect($effectivePayloads['is_published'])->toBeTrue();
    expect($effectivePayloads['publication']->id)->toBe($publication->id);

    // Verify user page displays active publication correctly
    $userResponse = $this->actingAs($admin)->get(route('user.smart-catch'));
    $userResponse->assertOk();
    $userResponse->assertSee('Smart Catch Forecast');
    $userResponse->assertSee('Robust Damped Trend');
});

test('publishing a new run supersedes previous active publication for the same year', function () {
    $admin = User::factory()->create(['role' => 'admin_master']);
    $adminService = new SmartCatchForecastAdminService();

    // Run 1 published
    $run1 = $adminService->importTask532Outputs($admin->id);
    $pub1 = $adminService->publishRun($run1, [], $admin->id);
    expect($pub1->publication_status)->toBe('active');

    // Run 2 published
    $run2 = $adminService->importTask532Outputs($admin->id);
    $pub2 = $adminService->publishRun($run2, [], $admin->id);
    expect($pub2->publication_status)->toBe('active');

    // Previous publication superseded
    $pub1->refresh();
    expect($pub1->publication_status)->toBe('superseded');
    expect($pub1->unpublished_at)->not->toBeNull();
});

test('unpublishing reverts forecast run and user service falls back safely', function () {
    $admin = User::factory()->create(['role' => 'admin_master']);
    $adminService = new SmartCatchForecastAdminService();
    $run = $adminService->importTask532Outputs($admin->id);
    $pub = $adminService->publishRun($run, [], $admin->id);

    // Unpublish
    $response = $this->actingAs($admin)->post(route('admin.analisis.unpublish', $pub), [
        'reason' => 'Perbaikan data sementara',
    ]);

    $response->assertRedirect(route('admin.analisis', ['tab' => 'publication']));
    $pub->refresh();
    expect($pub->publication_status)->toBe('unpublished');

    // User dashboard falls back cleanly to Task 5.3.2 disk payloads (never blank!)
    $userService = new SmartCatchForecastService();
    $effectivePayloads = $userService->getEffectivePayloads(2027);
    expect($effectivePayloads['is_published'])->toBeFalse();
    expect($effectivePayloads['card_payload'])->not->toBeEmpty();
});

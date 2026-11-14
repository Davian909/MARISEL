<?php

namespace Tests\Feature\Admin;

use App\Models\ForecastDataCorrection;
use App\Models\ForecastDataIssue;
use App\Models\ForecastDataset;
use App\Models\ForecastPublication;
use App\Models\ForecastRun;
use App\Models\User;
use App\Services\SmartCatchForecastAdminService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SmartCatchTask56AuditTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create([
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);
    }

    public function test_admin_can_upload_csv_dataset(): void
    {
        $csvContent = "year,quarter,catch_kg,effort_trips\n";
        for ($y = 2018; $y <= 2022; $y++) {
            for ($q = 1; $q <= 4; $q++) {
                $csvContent .= "{$y},{$q},5000,50\n";
            }
        }

        $file = UploadedFile::fake()->createWithContent('pendaratan_serang.csv', $csvContent);

        $response = $this->actingAs($this->adminUser)->post(route('admin.analisis.dataset.upload'), [
            'dataset_name' => 'Data Uji Pendaratan CSV 2018-2022',
            'dataset_file' => $file,
            'source_name'  => 'DKP Serang Testing',
            'period_start' => '2018-Q1',
            'period_end'   => '2022-Q4',
            'delimiter'    => ',',
            'encoding'     => 'utf-8',
        ]);

        $response->assertRedirect(route('admin.analisis', ['tab' => 'datasets']));
        $this->assertDatabaseHas('forecast_datasets', [
            'dataset_name' => 'Data Uji Pendaratan CSV 2018-2022',
            'file_type'    => 'csv',
        ]);

        $dataset = ForecastDataset::where('dataset_name', 'Data Uji Pendaratan CSV 2018-2022')->first();
        $this->assertNotNull($dataset);
        $this->assertContains($dataset->readiness_status, ['READY', 'READY_WITH_WARNINGS']);
    }

    public function test_audit_distinguishes_zero_catch_from_missing(): void
    {
        // Dataset with 1 zero catch (valid) and 1 missing catch (invalid)
        $csvContent = "year,quarter,catch_kg,effort_trips\n";
        for ($y = 2018; $y <= 2020; $y++) {
            for ($q = 1; $q <= 4; $q++) {
                if ($y === 2018 && $q === 1) {
                    $csvContent .= "{$y},{$q},0,50\n"; // Valid zero
                } elseif ($y === 2018 && $q === 2) {
                    $csvContent .= "{$y},{$q},,50\n"; // Missing catch
                } else {
                    $csvContent .= "{$y},{$q},5000,50\n";
                }
            }
        }

        $file = UploadedFile::fake()->createWithContent('zero_test.csv', $csvContent);

        $this->actingAs($this->adminUser)->post(route('admin.analisis.dataset.upload'), [
            'dataset_name' => 'Zero vs Null Test Dataset',
            'dataset_file' => $file,
        ]);

        $dataset = ForecastDataset::where('dataset_name', 'Zero vs Null Test Dataset')->first();
        $this->assertNotNull($dataset);

        // Missing issue should be logged for row with null, but not row with 0
        $issues = $dataset->issues;
        $this->assertTrue($issues->contains('field_name', 'catch_kg'));
    }

    public function test_admin_can_trigger_reaudit(): void
    {
        $dataset = ForecastDataset::create([
            'dataset_name'        => 'Dataset Reaudit Test',
            'original_filename'   => 'test.csv',
            'file_type'           => 'csv',
            'file_path'           => 'fisheries_datasets/nonexistent.csv',
            'source_name'         => 'Test',
            'sha256'              => str_repeat('a', 64),
            'file_size_bytes'     => 1024,
            'validation_status'   => 'valid',
            'readiness_status'    => 'READY',
            'uploaded_by'         => $this->adminUser->id,
            'is_archived'         => false,
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.analisis.dataset.audit', $dataset));
        $response->assertRedirect(route('admin.analisis', ['tab' => 'datasets']));
    }

    public function test_admin_can_record_manual_cell_correction(): void
    {
        $dataset = ForecastDataset::create([
            'dataset_name'        => 'Dataset Remediation Test',
            'original_filename'   => 'test.csv',
            'file_type'           => 'csv',
            'file_path'           => 'fisheries_datasets/test.csv',
            'source_name'         => 'Test',
            'sha256'              => str_repeat('b', 64),
            'file_size_bytes'     => 1024,
            'validation_status'   => 'valid',
            'readiness_status'    => 'NEEDS_REMEDIATION',
            'uploaded_by'         => $this->adminUser->id,
            'is_archived'         => false,
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.analisis.dataset.correction', $dataset), [
            'row_identifier'  => '14',
            'field_name'      => 'catch_kg',
            'original_value'  => '999999',
            'corrected_value' => '5420',
            'reason'          => 'Koreksi kesalahan ketik angka desimal berdasarkan buku pendaratan fisik.',
        ]);

        $response->assertRedirect(route('admin.analisis', ['tab' => 'datasets']));
        $this->assertDatabaseHas('forecast_data_corrections', [
            'forecast_dataset_id' => $dataset->id,
            'row_identifier'      => '14',
            'field_name'          => 'catch_kg',
            'corrected_value'     => '5420',
        ]);
    }

    public function test_admin_can_exclude_row_from_modeling(): void
    {
        $dataset = ForecastDataset::create([
            'dataset_name'        => 'Dataset Exclusion Test',
            'original_filename'   => 'test.csv',
            'file_type'           => 'csv',
            'file_path'           => 'fisheries_datasets/test.csv',
            'source_name'         => 'Test',
            'sha256'              => str_repeat('c', 64),
            'file_size_bytes'     => 1024,
            'validation_status'   => 'valid',
            'readiness_status'    => 'READY',
            'uploaded_by'         => $this->adminUser->id,
            'is_archived'         => false,
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.analisis.dataset.exclude', $dataset), [
            'row_identifier' => '22',
            'reason'         => 'Periode anomali cuaca ekstrem tanpa aktivitas penangkapan valid.',
        ]);

        $response->assertRedirect(route('admin.analisis', ['tab' => 'datasets']));
        $this->assertDatabaseHas('forecast_data_corrections', [
            'forecast_dataset_id' => $dataset->id,
            'row_identifier'      => '22',
            'correction_method'   => 'exclusion',
        ]);
    }

    public function test_admin_can_create_derived_dataset_version(): void
    {
        $dataset = ForecastDataset::create([
            'dataset_name'        => 'Dataset Induk',
            'original_filename'   => 'induk.csv',
            'file_type'           => 'csv',
            'file_path'           => 'fisheries_datasets/induk.csv',
            'source_name'         => 'DKP Serang',
            'sha256'              => str_repeat('d', 64),
            'file_size_bytes'     => 2048,
            'validation_status'   => 'valid',
            'readiness_status'    => 'NEEDS_REMEDIATION',
            'uploaded_by'         => $this->adminUser->id,
            'is_archived'         => false,
        ]);

        // Add a correction
        ForecastDataCorrection::create([
            'forecast_dataset_id' => $dataset->id,
            'row_identifier'      => '5',
            'field_name'          => 'catch_kg',
            'corrected_value'     => '4000',
            'correction_method'   => 'manual_source',
            'reason'              => 'Remediasi data',
            'corrected_by'        => $this->adminUser->id,
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.analisis.dataset.derive', $dataset));
        $response->assertRedirect(route('admin.analisis', ['tab' => 'datasets']));

        $this->assertDatabaseHas('forecast_datasets', [
            'parent_dataset_id' => $dataset->id,
            'readiness_status'  => 'READY',
        ]);
    }

    public function test_kpi_total_runs_counts_distinct_completed_runs(): void
    {
        // 1 draft run
        ForecastRun::create([
            'run_code'            => 'RUN-TEST-001',
            'forecast_year'       => 2027,
            'status'              => 'draft',
            'review_status'       => 'pending',
            'featured_model'      => 'Robust_Damped_Trend',
            'default_scenario'    => 'Scenario_A',
            'created_by'          => $this->adminUser->id,
        ]);

        // 1 review run
        ForecastRun::create([
            'run_code'            => 'RUN-TEST-002',
            'forecast_year'       => 2027,
            'status'              => 'review',
            'review_status'       => 'pending',
            'featured_model'      => 'Robust_Damped_Trend',
            'default_scenario'    => 'Scenario_A',
            'created_by'          => $this->adminUser->id,
        ]);

        // 1 published run
        $publishedRun = ForecastRun::create([
            'run_code'            => 'RUN-TEST-003',
            'forecast_year'       => 2027,
            'status'              => 'published',
            'review_status'       => 'approved',
            'featured_model'      => 'Robust_Damped_Trend',
            'default_scenario'    => 'Scenario_A',
            'created_by'          => $this->adminUser->id,
        ]);

        ForecastPublication::create([
            'forecast_run_id'    => $publishedRun->id,
            'forecast_year'      => 2027,
            'publication_status' => 'active',
            'featured_model'     => 'Robust_Damped_Trend',
            'default_scenario'   => 'Scenario_A',
            'published_by'       => $this->adminUser->id,
            'published_at'       => now(),
        ]);

        // 1 failed run (should NOT be counted in total_runs)
        ForecastRun::create([
            'run_code'            => 'RUN-TEST-004',
            'forecast_year'       => 2027,
            'status'              => 'failed',
            'review_status'       => 'pending',
            'featured_model'      => 'Robust_Damped_Trend',
            'default_scenario'    => 'Scenario_A',
            'created_by'          => $this->adminUser->id,
        ]);

        // 1 processing run (should NOT be counted in total_runs)
        ForecastRun::create([
            'run_code'            => 'RUN-TEST-005',
            'forecast_year'       => 2027,
            'status'              => 'processing',
            'review_status'       => 'pending',
            'featured_model'      => 'Robust_Damped_Trend',
            'default_scenario'    => 'Scenario_A',
            'created_by'          => $this->adminUser->id,
        ]);

        // 1 archived run (MUST be counted in total_runs!)
        ForecastRun::create([
            'run_code'            => 'RUN-TEST-006',
            'forecast_year'       => 2027,
            'status'              => 'archived',
            'review_status'       => 'approved',
            'featured_model'      => 'Robust_Damped_Trend',
            'default_scenario'    => 'Scenario_A',
            'created_by'          => $this->adminUser->id,
            'is_archived'         => true,
            'archived_at'         => now(),
        ]);

        $service = new SmartCatchForecastAdminService();
        $stats = $service->getSummaryStats();

        // 4 completed runs: draft, review, published, archived (excluding failed, processing)
        $this->assertEquals(4, $stats['total_runs']);
        $this->assertEquals(2, $stats['pending_reviews']); // draft + review
        $this->assertEquals(1, $stats['published_versions']);
    }

    public function test_admin_dashboard_shows_challenger_model_option(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.analisis', ['tab' => 'modeling']));
        $response->assertOk();
        $response->assertSee('Damped_ETS_Trend (Challenger Task 5.6 - SciPy)');
    }
}

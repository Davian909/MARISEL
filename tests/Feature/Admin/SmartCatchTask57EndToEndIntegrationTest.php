<?php

namespace Tests\Feature\Admin;

use App\Models\ForecastDataCorrection;
use App\Models\ForecastDataset;
use App\Models\ForecastPublication;
use App\Models\ForecastResult;
use App\Models\ForecastRun;
use App\Models\User;
use App\Services\SmartCatchForecastService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SmartCatchTask57EndToEndIntegrationTest extends TestCase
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

    /**
     * Phase J — Complete End-to-End Acceptance Scenario.
     */
    public function test_complete_end_to_end_smart_catch_workflow(): void
    {
        // 1. Upload a test CSV dataset
        $csvContent = "year,quarter,catch_kg,effort_trips\n";
        for ($y = 2020; $y <= 2023; $y++) {
            for ($q = 1; $q <= 4; $q++) {
                $catch = 5000 + ($y - 2020) * 100;
                $csvContent .= "{$y},{$q},{$catch},50\n";
            }
        }

        $file = UploadedFile::fake()->createWithContent('selar_testing_2020_2023.csv', $csvContent);

        $uploadResponse = $this->actingAs($this->adminUser)->post(route('admin.analisis.dataset.upload'), [
            'dataset_name' => 'Dataset Uji Integrasi 2020-2023',
            'dataset_file' => $file,
            'source_name'  => 'DKP Serang Integration Test',
            'period_start' => '2020-Q1',
            'period_end'   => '2023-Q4',
        ]);

        $uploadResponse->assertRedirect(route('admin.analisis', ['tab' => 'datasets']));
        $dataset = ForecastDataset::where('dataset_name', 'Dataset Uji Integrasi 2020-2023')->first();
        $this->assertNotNull($dataset);
        $this->assertContains($dataset->readiness_status, ['READY', 'READY_WITH_WARNINGS']);

        // 2. Perform manual correction on a cell
        $correctionResponse = $this->actingAs($this->adminUser)->post(route('admin.analisis.dataset.correction', $dataset), [
            'row_identifier'  => '2',
            'field_name'      => 'catch_kg',
            'original_value'  => '5000',
            'corrected_value' => '5200',
            'reason'          => 'Koreksi verifikasi logbook pendaratan fisik.',
        ]);
        $correctionResponse->assertRedirect(route('admin.analisis', ['tab' => 'datasets']));
        $this->assertDatabaseHas('forecast_data_corrections', [
            'forecast_dataset_id' => $dataset->id,
            'row_identifier'      => '2',
            'corrected_value'     => '5200',
        ]);

        // 3. Exclude an anomalous row
        $excludeResponse = $this->actingAs($this->adminUser)->post(route('admin.analisis.dataset.exclude', $dataset), [
            'row_identifier' => '16',
            'reason'         => 'Anomali cuaca ekstrem akhir 2023.',
        ]);
        $excludeResponse->assertRedirect(route('admin.analisis', ['tab' => 'datasets']));
        $this->assertDatabaseHas('forecast_data_corrections', [
            'forecast_dataset_id' => $dataset->id,
            'row_identifier'      => '16',
            'correction_method'   => 'exclusion',
        ]);

        // 4. Create derived dataset version
        $deriveResponse = $this->actingAs($this->adminUser)->post(route('admin.analisis.dataset.derive', $dataset));
        $deriveResponse->assertRedirect(route('admin.analisis', ['tab' => 'datasets']));
        $derived = ForecastDataset::where('parent_dataset_id', $dataset->id)->first();
        $this->assertNotNull($derived);
        $this->assertEquals('READY', $derived->readiness_status);

        // 5. Execute real AI Pipeline for the dataset
        $runResponse = $this->actingAs($this->adminUser)->post(route('admin.analisis.run'), [
            'forecast_year'       => '2027',
            'featured_model'      => 'Robust_Damped_Trend',
            'default_scenario'    => 'Scenario_A',
            'forecast_dataset_id' => $derived->id,
        ]);
        $runResponse->assertRedirect();

        $run = ForecastRun::where('forecast_dataset_id', $derived->id)->latest()->first();
        $this->assertNotNull($run);
        $this->assertEquals('review', $run->status);
        $this->assertEquals('pending', $run->review_status);
        $this->assertNotNull($run->card_payload_json);
        $this->assertNotNull($run->chart_payloads_json);

        // Granular results created
        $this->assertGreaterThan(0, ForecastResult::where('forecast_run_id', $run->id)->count());

        // 6. Review Workflow: Approve the run
        $reviewResponse = $this->actingAs($this->adminUser)->patch(route('admin.analisis.review', $run), [
            'review_status' => 'approved',
            'review_notes'  => 'Hasil proyeksi diverifikasi dan disetujui untuk publikasi.',
        ]);
        $reviewResponse->assertRedirect();
        $run->refresh();
        $this->assertEquals('approved', $run->status);
        $this->assertEquals('approved', $run->review_status);

        // 7. Publication Workflow: Publish the approved forecast
        $publishResponse = $this->actingAs($this->adminUser)->post(route('admin.analisis.publish', $run), [
            'featured_model'    => 'Robust_Damped_Trend',
            'default_scenario'  => 'Scenario_A',
            'publication_notes' => 'Publikasi resmi versi terverifikasi Task 5.7',
        ]);
        $publishResponse->assertRedirect();
        $run->refresh();
        $this->assertEquals('published', $run->status);

        $publication = ForecastPublication::active()->where('forecast_run_id', $run->id)->first();
        $this->assertNotNull($publication);
        $this->assertEquals('active', $publication->publication_status);

        // 8. User Dashboard Access Test: verify active published forecast appears
        $userResponse = $this->get(route('user.smart-catch'));
        $userResponse->assertOk();
        $userResponse->assertSee('Smart Catch Forecast');

        // Service returns is_published = true
        $service = new SmartCatchForecastService();
        $payloads = $service->getEffectivePayloads(2027);
        $this->assertTrue($payloads['is_published']);
        $this->assertEquals('active', $payloads['publication_status']);

        // 9. Unpublication Workflow: Unpublish the forecast
        $unpublishResponse = $this->actingAs($this->adminUser)->post(route('admin.analisis.unpublish', $publication), [
            'reason' => 'Pengujian pencabutan publikasi resmi.',
        ]);
        $unpublishResponse->assertRedirect();
        $publication->refresh();
        $this->assertEquals('unpublished', $publication->publication_status);

        // 10. Dashboard Fallback Protection Test: must NOT expose stale static fallback
        $payloadsAfterUnpublish = $service->getEffectivePayloads(2027);
        $this->assertFalse($payloadsAfterUnpublish['is_published']);
        $this->assertEquals('unpublished', $payloadsAfterUnpublish['publication_status']);

        // User view displays unpublication notice banner
        $userAfterResponse = $this->get(route('user.smart-catch'));
        $userAfterResponse->assertOk();
        $userAfterResponse->assertSee('Prakiraan tahun 2027 telah ditarik');
    }
}

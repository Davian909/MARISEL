<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for Smart Catch Forecast Admin Management,
     * Versioning, Results, Narratives, Publications, and Logs.
     */
    public function up(): void
    {
        Schema::dropIfExists('forecast_run_logs');
        Schema::dropIfExists('forecast_publications');
        Schema::dropIfExists('forecast_narratives');
        Schema::dropIfExists('forecast_results');
        Schema::dropIfExists('forecast_runs');
        Schema::dropIfExists('forecast_datasets');

        // 1. Forecast Datasets
        Schema::create('forecast_datasets', function (Blueprint $table) {
            $table->id();
            $table->string('dataset_name');
            $table->string('original_filename');
            $table->string('file_path');
            $table->string('source_name')->default('DKP Kabupaten Serang');
            $table->string('period_start')->nullable()->default('2022-Q1');
            $table->string('period_end')->nullable()->default('2026-Q3');
            $table->string('sha256', 64);
            $table->unsignedBigInteger('file_size_bytes')->default(0);
            $table->string('validation_status', 30)->default('valid'); // pending, valid, invalid
            $table->text('validation_notes')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_archived')->default(false);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->index(['validation_status', 'is_archived'], 'idx_dataset_status');
        });

        // 2. Forecast Runs
        Schema::create('forecast_runs', function (Blueprint $table) {
            $table->id();
            $table->string('run_code', 50)->unique();
            $table->unsignedSmallInteger('forecast_year')->default(2027);
            $table->string('forecast_origin', 20)->default('2026-Q3');
            $table->foreignId('forecast_dataset_id')->nullable()->constrained('forecast_datasets')->nullOnDelete();
            $table->string('model_version', 30)->default('v5.3.2');
            $table->string('featured_model', 50)->default('Robust_Damped_Trend');
            $table->string('default_scenario', 30)->default('Scenario_A');
            $table->string('status', 30)->default('draft'); // draft, processing, review, approved, published, archived, failed
            $table->string('review_status', 30)->default('pending'); // pending, under_review, approved, rejected
            $table->text('review_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source_type', 40)->default('ai_engine_import'); // ai_engine_import, ai_pipeline_execution
            $table->json('configuration_json')->nullable();
            $table->json('evaluation_metrics_json')->nullable();
            $table->json('card_payload_json')->nullable();
            $table->json('chart_payloads_json')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->boolean('is_archived')->default(false);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->index(['forecast_year', 'status', 'review_status'], 'idx_forecast_runs_status');
        });

        // 3. Forecast Results (Granular CPUE Predictions)
        Schema::create('forecast_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forecast_run_id')->constrained('forecast_runs')->cascadeOnDelete();
            $table->string('model_name', 50); // Robust_Damped_Trend, Huber_Robust_AR1, Historical_Median, Naive_Persistence
            $table->string('scenario', 30);   // Scenario_A, Scenario_B, Scenario_B2
            $table->unsignedSmallInteger('forecast_year')->default(2027);
            $table->string('quarter', 10);    // 2027-Q1 .. 2027-Q4
            $table->unsignedTinyInteger('horizon'); // 1, 2, 3, 4
            $table->decimal('predicted_cpue', 10, 4);
            $table->unsignedSmallInteger('reference_year')->nullable()->default(2025);
            $table->string('reference_quarter', 10)->nullable();
            $table->decimal('reference_cpue', 10, 4)->nullable();
            $table->decimal('absolute_change', 10, 4)->nullable();
            $table->decimal('percentage_change', 8, 2)->nullable();
            $table->string('status_label', 50)->nullable();
            $table->string('context_note')->nullable();
            $table->timestamps();

            $table->index(['forecast_run_id', 'model_name', 'scenario', 'quarter'], 'idx_forecast_run_lookup');
        });

        // 4. Forecast Narratives (Analysis & Interpretation with Revision History)
        Schema::create('forecast_narratives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forecast_run_id')->constrained('forecast_runs')->cascadeOnDelete();
            $table->string('narrative_type', 30); // analysis, interpretation
            $table->string('title')->nullable();
            $table->longText('content');
            $table->unsignedInteger('revision_number')->default(1);
            $table->boolean('is_current')->default(true);
            $table->foreignId('edited_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['forecast_run_id', 'narrative_type', 'is_current'], 'idx_narrative_lookup');
        });

        // 5. Forecast Publications (Active and Historical Publications)
        Schema::create('forecast_publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forecast_run_id')->constrained('forecast_runs')->cascadeOnDelete();
            $table->unsignedSmallInteger('forecast_year')->default(2027);
            $table->string('publication_status', 30)->default('active'); // active, superseded, unpublished
            $table->string('featured_model', 50)->default('Robust_Damped_Trend');
            $table->string('default_scenario', 30)->default('Scenario_A');
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at');
            $table->foreignId('unpublished_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('unpublished_at')->nullable();
            $table->text('publication_notes')->nullable();
            $table->timestamps();

            $table->index(['forecast_year', 'publication_status'], 'idx_pub_status');
        });

        // 6. Forecast Run Activity Logs
        Schema::create('forecast_run_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forecast_run_id')->nullable()->constrained('forecast_runs')->nullOnDelete();
            $table->string('action', 50); // upload, import, run, review, approve, publish, unpublish, archive
            $table->string('status', 20)->default('info'); // info, success, warning, error
            $table->text('message');
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('metadata_json')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['forecast_run_id', 'action'], 'idx_log_action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forecast_run_logs');
        Schema::dropIfExists('forecast_publications');
        Schema::dropIfExists('forecast_narratives');
        Schema::dropIfExists('forecast_results');
        Schema::dropIfExists('forecast_runs');
        Schema::dropIfExists('forecast_datasets');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for Task 5.6: Data Quality Audit, Controlled Remediation,
     * Dataset Versioning Lineage, and Adaptive Challenger Metadata.
     */
    public function up(): void
    {
        // 1. Add audit & lineage columns to forecast_datasets
        Schema::table('forecast_datasets', function (Blueprint $table) {
            $table->string('file_type', 20)->default('xlsx')->after('original_filename');
            $table->string('delimiter', 10)->nullable()->default(',')->after('file_type');
            $table->string('encoding', 20)->nullable()->default('utf-8')->after('delimiter');
            $table->foreignId('parent_dataset_id')->nullable()->after('id')->constrained('forecast_datasets')->nullOnDelete();
            $table->string('readiness_status', 30)->default('READY')->after('validation_status'); // BLOCKED, NEEDS_REMEDIATION, READY_WITH_WARNINGS, READY
            $table->string('species_scope')->default('Selaroides leptolepis')->after('source_name');
            $table->string('geographic_domain')->default('DKP Kabupaten Serang')->after('species_scope');
            $table->json('column_mapping_json')->nullable()->after('validation_notes');
            $table->json('audit_report_json')->nullable()->after('column_mapping_json');
        });

        // 2. Add challenger and EDA metadata to forecast_runs
        Schema::table('forecast_runs', function (Blueprint $table) {
            $table->string('run_output_path')->nullable()->after('source_type');
            $table->json('eda_report_json')->nullable()->after('evaluation_metrics_json');
            $table->json('challenger_evaluation_json')->nullable()->after('eda_report_json');
        });

        // 3. Create forecast_data_issues table (Tracking audit issues)
        Schema::create('forecast_data_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forecast_dataset_id')->constrained('forecast_datasets')->cascadeOnDelete();
            $table->string('row_identifier', 100);
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('quarter', 20)->nullable();
            $table->string('field_name', 100);
            $table->text('current_value')->nullable();
            $table->string('issue_type', 50); // missing_value, duplicate_period, conflicting_value, chronological_gap, numerical_anomaly, partial_period, zero_effort, annual_quarterly_discrepancy
            $table->string('severity', 20)->default('warning'); // critical, warning, info
            $table->text('recommended_action')->nullable();
            $table->string('resolution_status', 30)->default('unresolved'); // unresolved, resolved, excluded
            $table->string('resolution_method', 50)->nullable(); // supplementary_source, manual_correction, approved_derivation, documented_exclusion
            $table->text('resolution_notes')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['forecast_dataset_id', 'issue_type', 'resolution_status'], 'idx_issue_lookup');
        });

        // 4. Create forecast_data_corrections table (Audit trail for data remediation)
        Schema::create('forecast_data_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forecast_dataset_id')->constrained('forecast_datasets')->cascadeOnDelete();
            $table->foreignId('derived_dataset_id')->nullable()->constrained('forecast_datasets')->nullOnDelete();
            $table->string('row_identifier', 100);
            $table->string('field_name', 100);
            $table->text('original_value')->nullable();
            $table->text('corrected_value');
            $table->string('correction_method', 50); // manual_source, supplementary, approved_derivation, exclusion
            $table->text('reason');
            $table->text('evidence_reference')->nullable();
            $table->foreignId('corrected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['forecast_dataset_id', 'derived_dataset_id'], 'idx_correction_dataset');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forecast_data_corrections');
        Schema::dropIfExists('forecast_data_issues');

        Schema::table('forecast_runs', function (Blueprint $table) {
            $table->dropColumn(['run_output_path', 'eda_report_json', 'challenger_evaluation_json']);
        });

        Schema::table('forecast_datasets', function (Blueprint $table) {
            $table->dropForeign(['parent_dataset_id']);
            $table->dropColumn([
                'file_type',
                'delimiter',
                'encoding',
                'parent_dataset_id',
                'readiness_status',
                'species_scope',
                'geographic_domain',
                'column_mapping_json',
                'audit_report_json',
            ]);
        });
    }
};

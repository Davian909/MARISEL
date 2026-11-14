<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Fisheries datasets catalog
        Schema::create('fisheries_datasets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('file_name');
            $table->string('file_path', 500);
            $table->string('source')->default('Dinas Kelautan dan Perikanan / Riset MARISEL');
            $table->string('study_area')->default('Perairan sekitar Pulau Sangiang, Banten');
            $table->string('species')->default('Selar Kuning (Selaroides leptolepis)');
            $table->unsignedSmallInteger('start_year')->default(2022);
            $table->unsignedSmallInteger('end_year')->default(2026);
            $table->boolean('is_published')->default(true);
            $table->boolean('is_validated')->default(true);
            $table->string('validation_status', 50)->default('verified')->comment('verified, pending, rejected');
            $table->text('validation_notes')->nullable();
            $table->string('fish_size_status', 50)->default('INSUFFICIENT_EVIDENCE')->comment('INSUFFICIENT_EVIDENCE, VERIFIED, NOT_AVAILABLE');
            $table->string('growth_overfishing_status', 50)->default('INSUFFICIENT_EVIDENCE')->comment('INSUFFICIENT_EVIDENCE, VERIFIED, NOT_AVAILABLE');
            $table->boolean('is_seeded')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->text('deletion_reason')->nullable();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Annual fisheries records
        Schema::create('fisheries_annual_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fisheries_dataset_id')->constrained('fisheries_datasets')->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->decimal('total_catch_kg', 14, 2);
            $table->unsignedInteger('total_trips')->default(0);
            $table->decimal('cpue_kg_per_trip', 10, 2)->default(0);
            $table->string('dominant_gear', 100)->nullable();
            $table->unsignedInteger('dominant_gear_units')->nullable();
            $table->decimal('utilization_index', 6, 2)->nullable();
            $table->string('utilization_status', 50)->default('underfishing')->comment('overfishing, underfishing, optimal');
            $table->string('status_label', 100)->nullable();
            $table->string('evidence_quality', 50)->default('VERIFIED_WITH_LIMITATIONS');
            $table->string('growth_overfishing_evidence', 50)->default('INSUFFICIENT_EVIDENCE');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['year']);
        });

        // 3. Quarterly fisheries records
        Schema::create('fisheries_quarterly_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fisheries_dataset_id')->constrained('fisheries_datasets')->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('quarter')->comment('1, 2, 3, 4');
            $table->string('quarter_label', 50);
            $table->unsignedInteger('vessel_count')->default(0);
            $table->decimal('catch_kg', 14, 2)->default(0);
            $table->decimal('cpue_proxy_kg_per_vessel', 12, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['year', 'quarter']);
        });

        // 4. Fishing zones (5 zones around Pulau Sangiang)
        Schema::create('fisheries_zones', function (Blueprint $table) {
            $table->id();
            $table->string('zone_code', 50)->unique();
            $table->string('zone_name');
            $table->text('description');
            $table->string('depth_range', 100)->default('10 - 60 meter');
            $table->string('primary_gears', 200)->default('Pancing Bejoran, Pancing Ulur, Jaring Insang Hanyut');
            $table->string('spawning_ground_status', 50)->default('POTENTIAL')->comment('POTENTIAL, NURSERY, VERIFIED, UNVERIFIED');
            $table->string('spawning_evidence_type', 150)->default('Kajian Habitat Karang Sangiang');
            $table->string('spawning_season', 100)->default('Mei - Agustus');
            $table->string('management_status', 150)->default('Zona Penangkapan Terbatas');
            $table->json('polygon_geojson');
            $table->decimal('center_lat', 10, 7);
            $table->decimal('center_lon', 10, 7);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 5. Spawning and nursery locations
        Schema::create('fisheries_spawning_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('zone_code', 50);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('location_type', 50)->comment('POTENTIAL_SPAWNING, NURSERY_GROUND, VERIFIED_SPAWNING, UNVERIFIED');
            $table->string('species', 100)->default('Selar Kuning (Selaroides leptolepis)');
            $table->string('verification_status', 50)->default('POTENTIAL')->comment('POTENTIAL, NURSERY, VERIFIED, UNVERIFIED');
            $table->string('evidence_source', 200);
            $table->text('evidence_details');
            $table->string('spawning_period', 100)->default('Juni - Agustus');
            $table->text('management_recommendation')->nullable();
            $table->json('geojson_geometry')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 6. EAFM Management Recommendations
        Schema::create('eafm_management_recommendations', function (Blueprint $table) {
            $table->id();
            $table->string('category', 50)->comment('LOW_UTILIZATION, CONTROLLED, ATTENTION_REQUIRED, OVERFISHING, GROWTH_OVERFISHING, SPAWNING_PROTECTION');
            $table->string('title');
            $table->string('scope_label')->default('RECOMMENDATIONS BASED ON AVAILABLE EAFM INDICATORS');
            $table->string('trigger_condition', 255);
            $table->json('indicators_used');
            $table->text('recommendation_text');
            $table->json('action_steps');
            $table->string('confidence_level', 50)->default('MEDIUM')->comment('HIGH, MEDIUM, PROVISIONAL');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 7. Fisheries audit logs
        Schema::create('fisheries_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fisheries_dataset_id')->nullable()->constrained('fisheries_datasets')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 50)->comment('upload, validate, publish, unpublish, restore, delete');
            $table->text('description');
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fisheries_audit_logs');
        Schema::dropIfExists('eafm_management_recommendations');
        Schema::dropIfExists('fisheries_spawning_locations');
        Schema::dropIfExists('fisheries_zones');
        Schema::dropIfExists('fisheries_quarterly_records');
        Schema::dropIfExists('fisheries_annual_records');
        Schema::dropIfExists('fisheries_datasets');
    }
};

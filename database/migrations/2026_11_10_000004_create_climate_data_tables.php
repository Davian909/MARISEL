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
        // 1. Climate datasets catalog
        Schema::create('climate_datasets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('file_name');
            $table->string('file_path', 500);
            $table->string('climate_index', 50)->default('ONI')->comment('ONI (Oceanic Nino Index), DMI');
            $table->string('data_source')->default('NOAA CPC / Riset MARISEL');
            $table->unsignedSmallInteger('start_year')->default(2022);
            $table->unsignedSmallInteger('end_year')->default(2026);
            $table->string('end_period', 50)->default('ASO 2026')->comment('Coverage through September 2026');
            $table->boolean('has_iod')->default(false)->comment('Whether IOD/DMI data is available');
            $table->string('iod_status', 50)->default('NOT_AVAILABLE')->comment('NOT_AVAILABLE, VERIFIED, INSUFFICIENT_EVIDENCE');
            $table->text('iod_notes')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_validated')->default(true);
            $table->string('validation_status', 50)->default('verified')->comment('verified, pending, rejected');
            $table->text('validation_notes')->nullable();
            $table->unsignedInteger('total_records')->default(0);
            $table->boolean('is_seeded')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->text('deletion_reason')->nullable();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Climate monthly / 3-month running mean records
        Schema::create('climate_monthly_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('climate_dataset_id')->constrained('climate_datasets')->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->string('season_code', 10)->comment('DJF, JFM, FMA, MAM, AMJ, MJJ, JJA, JAS, ASO, SON, OND, NDJ');
            $table->string('raw_season_code', 20)->nullable()->comment('Original column header, e.g. PUTRA for SON');
            $table->unsignedTinyInteger('month_center')->comment('1 to 12 center/end month index');
            $table->string('season_name', 100);
            $table->decimal('oni_value', 5, 2)->nullable();
            $table->decimal('oni_anomaly', 5, 2)->nullable();
            $table->string('enso_phase', 50)->default('Netral')->comment('El Nino, La Nina, Netral, DATA_TIDAK_TERSEDIA');
            $table->string('enso_intensity', 50)->default('Netral')->comment('Sangat Kuat, Kuat, Sedang, Lemah, Netral, N/A');
            $table->decimal('iod_dmi_value', 5, 2)->nullable()->comment('Dipole Mode Index if present');
            $table->string('iod_phase', 50)->default('NOT_AVAILABLE');
            $table->boolean('has_data')->default(true);
            $table->boolean('is_verified')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['year', 'season_code']);
            $table->index(['year', 'month_center']);
        });

        // 3. Computed ENSO Episodes
        Schema::create('climate_enso_episodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('climate_dataset_id')->constrained('climate_datasets')->cascadeOnDelete();
            $table->string('phenomenon', 50)->comment('El Nino, La Nina, Netral');
            $table->string('start_period', 50);
            $table->string('end_period', 50);
            $table->unsignedSmallInteger('duration_seasons')->default(1);
            $table->decimal('peak_value', 5, 2);
            $table->string('peak_period', 50);
            $table->string('intensity_category', 50);
            $table->boolean('coincided_with_mhw')->default(false);
            $table->text('mhw_notes')->nullable();
            $table->string('source', 100)->default('NOAA CPC ERSST.v5');
            $table->string('classification_rule', 200)->default('>= 5 musim tumpang-tindih berturut-turut ONI >= +0.5 / <= -0.5');
            $table->timestamps();
        });

        // 4. Climate audit logs
        Schema::create('climate_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('climate_dataset_id')->nullable()->constrained('climate_datasets')->nullOnDelete();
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
        Schema::dropIfExists('climate_audit_logs');
        Schema::dropIfExists('climate_enso_episodes');
        Schema::dropIfExists('climate_monthly_records');
        Schema::dropIfExists('climate_datasets');
    }
};

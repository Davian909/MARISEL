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
        // 1. Primary spatial datasets table
        Schema::create('spatial_datasets', function (Blueprint $table) {
            $table->id();
            $table->string('dataset_name');
            $table->string('parameter', 50)->comment('spl, chlorophyll_a, tss, composite_pressure');
            $table->unsignedSmallInteger('observation_year')->comment('2022-2026');
            $table->string('temporal_coverage', 50)->default('annual')->comment('annual, seasonal, monthly, partial');
            $table->string('file_path', 500);
            $table->string('original_filename');
            $table->unsignedBigInteger('file_size_bytes');
            $table->char('sha256_checksum', 64);
            $table->string('crs_name', 100);
            $table->unsignedInteger('epsg_code')->nullable();
            $table->unsignedInteger('raster_width')->default(1280);
            $table->unsignedInteger('raster_height')->default(1024);
            $table->unsignedTinyInteger('num_bands')->default(3);
            $table->string('data_type', 50)->default('uint8_rgb');
            $table->double('pixel_scale_x')->nullable();
            $table->double('pixel_scale_y')->nullable();
            $table->double('tiepoint_x')->nullable();
            $table->double('tiepoint_y')->nullable();
            $table->double('bbox_west')->nullable();
            $table->double('bbox_east')->nullable();
            $table->double('bbox_south')->nullable();
            $table->double('bbox_north')->nullable();
            $table->double('center_lat')->nullable();
            $table->double('center_lon')->nullable();
            $table->string('parameter_unit', 50)->nullable();
            $table->double('min_value')->nullable();
            $table->double('max_value')->nullable();
            $table->double('mean_value')->nullable();
            $table->boolean('is_georeferenced')->default(true);
            $table->string('validation_status', 50)->default('verified')->comment('verified, needs_reprojection, invalid, pending');
            $table->string('publication_status', 50)->default('draft')->comment('draft, review, published, archived');
            $table->text('validation_notes')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_archived')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['parameter', 'observation_year']);
            $table->index('publication_status');
            $table->index('validation_status');
        });

        // 2. WebGIS layer configurations
        Schema::create('spatial_layer_configurations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spatial_dataset_id')->constrained('spatial_datasets')->cascadeOnDelete();
            $table->string('layer_key', 50);
            $table->string('display_title');
            $table->json('color_palette_json')->nullable();
            $table->json('legend_labels_json')->nullable();
            $table->decimal('default_opacity', 3, 2)->default(0.80);
            $table->boolean('is_active_layer')->default(false);
            $table->unsignedInteger('display_order')->default(1);
            $table->timestamps();

            $table->index(['layer_key', 'is_active_layer']);
        });

        // 3. Study area vector representations
        Schema::create('spatial_study_areas', function (Blueprint $table) {
            $table->id();
            $table->string('area_name');
            $table->text('description')->nullable();
            $table->longText('geojson_data')->nullable();
            $table->double('bbox_west')->default(105.8106);
            $table->double('bbox_east')->default(105.8931);
            $table->double('bbox_south')->default(-5.9895);
            $table->double('bbox_north')->default(-5.9228);
            $table->boolean('is_default')->default(true);
            $table->timestamps();
        });

        // 4. Spatial audit & activity logs
        Schema::create('spatial_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spatial_dataset_id')->nullable()->constrained('spatial_datasets')->nullOnDelete();
            $table->string('action', 50)->comment('upload, audit, reproject, publish, unpublish, archive');
            $table->string('status', 20)->default('info')->comment('info, success, warning, error');
            $table->string('message', 500);
            $table->json('details_json')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['action', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spatial_audit_logs');
        Schema::dropIfExists('spatial_study_areas');
        Schema::dropIfExists('spatial_layer_configurations');
        Schema::dropIfExists('spatial_datasets');
    }
};

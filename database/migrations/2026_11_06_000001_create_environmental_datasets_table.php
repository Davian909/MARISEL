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
        Schema::create('environmental_datasets', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('parameter', 50)->comment('spl, tss, chlorophyll_a');
            $table->unsignedSmallInteger('year')->comment('2022-2026');
            $table->string('period_type', 50)->default('annual');
            $table->string('study_area')->default('Perairan sekitar Pulau Sangiang, Banten');
            $table->text('description')->nullable();
            $table->string('source')->nullable();
            $table->text('processing_method')->nullable();
            $table->string('unit', 50)->nullable();
            $table->text('legend_description')->nullable();
            $table->string('image_path');
            $table->string('original_filename')->nullable();
            $table->string('status', 20)->default('draft')->comment('draft, published');

            // CRITICAL FK RULE: RESTRICT on delete for uploaded_by (permanent user deletion must NEVER cascade to datasets)
            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->onDelete('restrict');

            // Set null on delete for updated_by
            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for fast searching and filtering
            $table->index(['parameter', 'year']);
            $table->index('status');
            $table->index(['parameter', 'status']);
            $table->index('title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('environmental_datasets');
    }
};

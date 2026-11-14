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
        Schema::create('environmental_annual_statistics', function (Blueprint $table) {
            $table->id();
            $table->string('parameter', 50)->comment('spl, tss, chlorophyll_a');
            $table->unsignedSmallInteger('year')->comment('2022-2026');
            $table->string('statistic_type', 50)->default('mean')->comment('mean, median, etc.');
            $table->decimal('value', 18, 6);
            $table->string('unit', 50);

            // Optional link to source dataset map record (set null on delete)
            $table->foreignId('source_dataset_id')
                ->nullable()
                ->constrained('environmental_datasets')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            // Verifier reference (set null on delete)
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            // Unique constraint: one official statistic value per parameter, year, and statistic_type
            $table->unique(['parameter', 'year', 'statistic_type'], 'env_stats_param_year_type_unique');
            $table->index(['parameter', 'year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('environmental_annual_statistics');
    }
};

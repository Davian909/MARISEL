<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add CPUE reconciliation columns to fisheries_annual_records.
     *
     * Context: The source workbook (semua tahun (3).xlsx) contains internally
     * inconsistent CPUE values for 2024, 2025, and 2026. Both the source-recorded
     * value (from workbook col 13) and the arithmetic CPUE (catch/trips) are
     * preserved for scientific transparency. The reconciliation_status flag
     * distinguishes CONSISTENT years from REQUIRES_RECONCILIATION years.
     */
    public function up(): void
    {
        Schema::table('fisheries_annual_records', function (Blueprint $table) {
            // Source-recorded CPUE as typed by researcher in the workbook (col 13)
            $table->decimal('cpue_source_recorded', 10, 4)->nullable()->after('cpue_kg_per_trip')
                ->comment('CPUE as recorded in source workbook col 13 (researcher-entered)');

            // Arithmetic CPUE calculated as total_catch_kg / total_trips
            $table->decimal('cpue_calculated', 10, 4)->nullable()->after('cpue_source_recorded')
                ->comment('CPUE computed as total_catch_kg / total_trips from same workbook');

            // Reconciliation status flag
            $table->string('cpue_reconciliation_status', 50)->nullable()->after('cpue_calculated')
                ->comment('CONSISTENT | REQUIRES_RECONCILIATION | NOT_APPLICABLE');

            // Human-readable note explaining any discrepancy
            $table->text('cpue_method_note')->nullable()->after('cpue_reconciliation_status')
                ->comment('Documents source of discrepancy or confirms consistency');

            // Data coverage note (complete vs partial year)
            $table->string('data_coverage_note', 200)->nullable()->after('cpue_method_note')
                ->comment('Documents temporal coverage of the annual record');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fisheries_annual_records', function (Blueprint $table) {
            $table->dropColumn([
                'cpue_source_recorded',
                'cpue_calculated',
                'cpue_reconciliation_status',
                'cpue_method_note',
                'data_coverage_note',
            ]);
        });
    }
};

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
        Schema::table('spatial_datasets', function (Blueprint $table) {
            if (!Schema::hasColumn('spatial_datasets', 'is_seeded')) {
                $table->boolean('is_seeded')->default(false)->after('is_archived');
            }
            if (!Schema::hasColumn('spatial_datasets', 'deletion_reason')) {
                $table->text('deletion_reason')->nullable()->after('validation_notes');
            }
            if (!Schema::hasColumn('spatial_datasets', 'deleted_by')) {
                $table->foreignId('deleted_by')->nullable()->after('uploaded_by')->constrained('users')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spatial_datasets', function (Blueprint $table) {
            if (Schema::hasColumn('spatial_datasets', 'deleted_by')) {
                $table->dropForeign(['deleted_by']);
                $table->dropColumn('deleted_by');
            }
            if (Schema::hasColumn('spatial_datasets', 'deletion_reason')) {
                $table->dropColumn('deletion_reason');
            }
            if (Schema::hasColumn('spatial_datasets', 'is_seeded')) {
                $table->dropColumn('is_seeded');
            }
        });
    }
};

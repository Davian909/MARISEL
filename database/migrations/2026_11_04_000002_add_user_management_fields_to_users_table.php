<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Non-destructive migration adding user classification, institution,
     * account status, and soft-delete capabilities to the users table.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // User classification (mandatory separate attribute from authorization role)
            if (! Schema::hasColumn('users', 'user_category')) {
                $table->string('user_category', 30)->notNull()->default('user')->after('role');
                $table->index('user_category');
            }

            // Institution / organizational affiliation (nullable)
            if (! Schema::hasColumn('users', 'institution')) {
                $table->string('institution', 255)->nullable()->after('user_category');
                $table->index('institution');
            }

            // Account status (active / inactive)
            if (! Schema::hasColumn('users', 'status')) {
                $table->string('status', 20)->notNull()->default('active')->after('institution');
                $table->index('status');
            }

            // Soft-deletes timestamp
            if (! Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
        });

        // Set appropriate user_category for existing accounts
        // If an account already has role = 'admin', align its initial user_category to 'administrator'
        DB::table('users')
            ->whereIn('role', ['admin', 'admin_master'])
            ->where('user_category', 'user')
            ->update(['user_category' => 'administrator']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
            if (Schema::hasColumn('users', 'status')) {
                $table->dropIndex(['status']);
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('users', 'institution')) {
                $table->dropIndex(['institution']);
                $table->dropColumn('institution');
            }
            if (Schema::hasColumn('users', 'user_category')) {
                $table->dropIndex(['user_category']);
                $table->dropColumn('user_category');
            }
        });
    }
};

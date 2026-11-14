<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add a non-destructive role column to the existing users table.
     *
     * - Existing accounts receive role='user' via the column DEFAULT.
     * - Only 'user' and 'admin' values are permitted (enforced at the
     *   application layer by validation, not by a DB ENUM, to allow
     *   future role additions without a schema migration).
     * - This migration is non-destructive: no data is deleted.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Place the role column right after the email column.
            $table->string('role', 20)->notNull()->default('user')->after('email');
        });
    }

    /**
     * Reverse the migration by dropping the role column.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};

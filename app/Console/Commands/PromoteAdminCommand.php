<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/**
 * Artisan command: marisel:promote-admin {email} {--master} {--force}
 *
 * Promotes an existing account to Administrator or AdminMaster.
 *
 * Security requirements:
 * - Finds existing account by email (never creates hardcoded credentials).
 * - Requires explicit operator confirmation.
 * - Updates role and user_category without touching passwords or other data.
 * - Enforces exactly one designated AdminMaster in the system.
 * - Console-only, never exposed via web routes.
 */
class PromoteAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marisel:promote-admin
                            {email : The email address of the account to promote}
                            {--master : Promote to AdminMaster (Super Administrator) role}
                            {--force : Force the operation without asking for interactive confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Promote an existing MARISEL account to Administrator or AdminMaster';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->argument('email');
        $isMaster = $this->option('master');

        // Locate target account
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("Akun dengan email [{$email}] tidak ditemukan di database.");

            return self::FAILURE;
        }

        // Show current account information
        $this->table(
            ['ID', 'Nama', 'Email', 'Role Saat Ini', 'Klasifikasi', 'Status'],
            [[$user->id, $user->name, $user->email, $user->role, $user->user_category, $user->status]]
        );

        if ($isMaster) {
            // Target is already AdminMaster
            if ($user->isAdminMaster()) {
                $this->warn("Akun ini sudah berstatus AdminMaster. Tidak ada perubahan yang dilakukan.");

                return self::SUCCESS;
            }

            // Check if another AdminMaster already exists
            $existingMaster = User::where('role', User::ROLE_ADMIN_MASTER)->where('id', '!=', $user->id)->first();

            if ($existingMaster) {
                $this->warn("PERHATIAN: Akun [{$existingMaster->email}] saat ini memegang hak AdminMaster.");
                $this->warn("Sistem MARISEL hanya mengizinkan tepat SATU akun AdminMaster.");

                if (! $this->option('force') && ! $this->confirm("Pindahkan hak AdminMaster ke [{$user->email}] dan demosi [{$existingMaster->email}] menjadi Administrator reguler?")) {
                    $this->info("Operasi promosi dibatalkan.");

                    return self::SUCCESS;
                }

                // Demote previous master to regular admin
                $existingMaster->role = User::ROLE_ADMIN;
                $existingMaster->save();
                $this->info("Akun sebelumnya [{$existingMaster->email}] telah disesuaikan menjadi Administrator reguler.");
            } else {
                if (! $this->option('force') && ! $this->confirm("Jadikan akun \"{$user->name}\" ({$user->email}) sebagai AdminMaster permanen MARISEL?")) {
                    $this->info("Promosi AdminMaster dibatalkan.");

                    return self::SUCCESS;
                }
            }

            $user->role = User::ROLE_ADMIN_MASTER;
            $user->user_category = User::CATEGORY_ADMINISTRATOR;
            $user->status = User::STATUS_ACTIVE;
            $user->save();

            $this->info("✓ Akun \"{$user->name}\" ({$user->email}) BERHASIL dipromosikan sebagai AdminMaster (Super Administrator)!");

            return self::SUCCESS;
        }

        // Promoting to regular Administrator
        if ($user->isRegularAdmin()) {
            $this->warn("Akun ini sudah berstatus Administrator reguler. Tidak ada perubahan.");

            return self::SUCCESS;
        }

        if ($user->isAdminMaster()) {
            $this->warn("Akun ini saat ini adalah AdminMaster. Gunakan operasi demosi terkontrol jika bermaksud mengubahnya.");

            return self::SUCCESS;
        }

        if (! $this->option('force') && ! $this->confirm("Promosikan \"{$user->name}\" ({$user->email}) menjadi Administrator reguler?")) {
            $this->info("Promosi dibatalkan.");

            return self::SUCCESS;
        }

        $user->role = User::ROLE_ADMIN;
        $user->user_category = User::CATEGORY_ADMINISTRATOR;
        $user->save();

        $this->info("✓ Akun \"{$user->name}\" ({$user->email}) BERHASIL dipromosikan sebagai Administrator reguler.");

        return self::SUCCESS;
    }
}

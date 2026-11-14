<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ensure default test admin and user exist
        if (!User::where('email', 'adminmaster@marisel.id')->exists()) {
            User::create([
                'name'              => 'Admin Master MARISEL',
                'email'             => 'adminmaster@marisel.id',
                'password'          => bcrypt('AdminMaster123!'),
                'role'              => User::ROLE_ADMIN_MASTER,
                'user_category'     => User::CATEGORY_ADMINISTRATOR,
                'status'            => User::STATUS_ACTIVE,
                'email_verified_at' => now(),
            ]);
        }

        if (!User::where('email', 'test@example.com')->exists()) {
            User::create([
                'name'              => 'Test User',
                'email'             => 'test@example.com',
                'password'          => bcrypt('password'),
                'role'              => User::ROLE_USER,
                'user_category'     => User::CATEGORY_USER,
                'status'            => User::STATUS_ACTIVE,
                'email_verified_at' => now(),
            ]);
        }

        // Call specialized domain seeders
        $this->call([
            EnvironmentalDatasetSeeder::class,
            SpatialDatasetSeeder::class,
            ClimateDataSeeder::class,
            FisheriesDataSeeder::class,
        ]);
    }
}

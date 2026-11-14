<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| MARISEL Local-Only Visual Preview Routes
|--------------------------------------------------------------------------
|
| These routes provide a temporary visual preview mode for in-browser inspection
| of User and Admin pages with static demonstration data.
|
| - Strictly available only when APP_ENV === 'local'.
| - No auth middleware required.
| - Uses in-memory demonstration identities; no database records are created or read.
| - Production application routes remain strictly protected under ['auth', 'verified'].
|
*/

if (app()->environment('local')) {
    Route::prefix('_preview')->name('preview.')->group(function () {

        // Preview Portal Index
        Route::get('/', function () {
            return view('preview.index');
        })->name('index');

        // Helper to bind in-memory user
        $bindUser = function (string $role = 'user') {
            if ($role === 'admin') {
                $demo = new User([
                    'name' => 'Admin MARISEL',
                    'email' => 'admin@marisel.id',
                ]);
                $demo->id = 1;
                $demo->role = 'admin';
            } else {
                $demo = new User([
                    'name' => 'Dr. Rian Hidayat',
                    'email' => 'rian.hidayat@marisel.id',
                ]);
                $demo->id = 101;
                $demo->role = 'user';
            }
            Auth::setUser($demo);
        };

        // --- User Module Previews (Redirect dashboard to unified main dashboard) ---
        Route::prefix('user')->name('user.')->group(function () use ($bindUser) {
            Route::get('dashboard', function () {
                return redirect()->route('dashboard');
            })->name('dashboard');

            Route::get('hotspell', function () use ($bindUser) {
                $bindUser('user');
                return app(\App\Http\Controllers\User\HotspellController::class)->index(request());
            })->name('hotspell');

            Route::get('smart-catch', function () use ($bindUser) {
                $bindUser('user');
                return app(\App\Http\Controllers\User\SmartCatchForecastController::class)->index(request());
            })->name('smart-catch');

            Route::get('peta', function () use ($bindUser) {
                $bindUser('user');
                return app(\App\Http\Controllers\User\PetaIntegratifController::class)->index(request());
            })->name('peta');

            Route::get('enso-iod', function () use ($bindUser) {
                $bindUser('user');
                return app(\App\Http\Controllers\User\EnsoIodController::class)->index(request());
            })->name('enso-iod');
        });

        // Also alias /_preview/dashboard to unified main dashboard
        Route::get('dashboard', function () {
            return redirect()->route('dashboard');
        });

        // --- Admin Module Previews (6 Screens) ---
        Route::prefix('admin')->name('admin.')->group(function () use ($bindUser) {
            Route::get('dashboard', function () use ($bindUser) {
                $bindUser('admin');
                return view('admin.dashboard');
            })->name('dashboard');

            Route::get('pengguna', function () use ($bindUser) {
                $bindUser('admin');
                $mockUsers = collect([
                    new User([
                        'name' => 'Admin Master MARISEL',
                        'email' => 'adminmaster@marisel.id',
                        'institution' => 'MARISEL Core Team',
                    ]),
                    new User([
                        'name' => 'Dr. Rian Hidayat',
                        'email' => 'rian.hidayat@marisel.id',
                        'institution' => 'Pusat Riset Kelautan (BRIN)',
                    ]),
                    new User([
                        'name' => 'Suryadi Kusuma',
                        'email' => 'suryadi.k@nelayan-sangiang.org',
                        'institution' => 'KUB Nelayan Sangiang',
                    ]),
                    new User([
                        'name' => 'Budi Santoso',
                        'email' => 'budi.santoso@gmail.com',
                        'institution' => null,
                    ]),
                ]);
                $mockUsers[0]->id = 1;
                $mockUsers[0]->role = 'admin_master';
                $mockUsers[0]->user_category = 'administrator';
                $mockUsers[0]->status = 'active';
                $mockUsers[0]->created_at = now()->subMonths(6);

                $mockUsers[1]->id = 2;
                $mockUsers[1]->role = 'user';
                $mockUsers[1]->user_category = 'instansi_terkait';
                $mockUsers[1]->status = 'active';
                $mockUsers[1]->created_at = now()->subMonths(2);

                $mockUsers[2]->id = 3;
                $mockUsers[2]->role = 'user';
                $mockUsers[2]->user_category = 'nelayan';
                $mockUsers[2]->status = 'active';
                $mockUsers[2]->created_at = now()->subMonth();

                $mockUsers[3]->id = 4;
                $mockUsers[3]->role = 'user';
                $mockUsers[3]->user_category = 'user';
                $mockUsers[3]->status = 'active';
                $mockUsers[3]->created_at = now()->subDays(5);

                return view('admin.pengguna', [
                    'users' => $mockUsers,
                    'totalUsers' => 4,
                    'totalAdmins' => 1,
                    'totalUmum' => 1,
                    'totalNelayan' => 1,
                    'totalInstansi' => 1,
                    'q' => '',
                    'category' => '',
                    'status' => '',
                ]);
            })->name('pengguna');

            Route::get('dataset', function () use ($bindUser) {
                $bindUser('admin');
                return app(\App\Http\Controllers\Admin\EnvironmentalDatasetController::class)->index(request());
            })->name('dataset');

            Route::get('iot', function () use ($bindUser) {
                $bindUser('admin');
                return view('admin.iot');
            })->name('iot');

            Route::get('iklim', function () use ($bindUser) {
                $bindUser('admin');
                return app(\App\Http\Controllers\Admin\IklimDataManagementController::class)->index(request());
            })->name('iklim');

            Route::get('analisis', function () use ($bindUser) {
                $bindUser('admin');
                return view('admin.analisis');
            })->name('analisis');

            Route::get('spasial', function () use ($bindUser) {
                $bindUser('admin');
                return app(\App\Http\Controllers\Admin\SpatialDataManagementController::class)->index(request());
            })->name('spasial');

            Route::get('publikasi', function () use ($bindUser) {
                $bindUser('admin');
                return view('admin.publikasi');
            })->name('publikasi');
        });
    });
}

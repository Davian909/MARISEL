<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\EnvironmentalDatasetController;
use App\Http\Controllers\Admin\IklimDataManagementController;
use App\Http\Controllers\Admin\SmartCatchAnalysisController;
use App\Http\Controllers\Admin\SpatialDataManagementController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\EnsoIodController;
use App\Http\Controllers\User\HotspellController;
use App\Http\Controllers\User\PetaIntegratifController;
use App\Http\Controllers\User\SmartCatchForecastController;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────────────────────────────────────
// Public Routes — accessible by both guests and authenticated users
// ─────────────────────────────────────────────────────────────────────────────

// Unified main dashboard — the same view for guests and authenticated users.
// Guests see Login/Daftar buttons in navbar; authenticated users see profile dropdown.
Route::view('/', 'dashboard')->name('home');
Route::view('dashboard', 'dashboard')->name('dashboard');

// ─────────────────────────────────────────────────────────────────────────────
// Authenticated User Routes  (role='user' OR role='admin')
// ─────────────────────────────────────────────────────────────────────────────
// The 'auth' + 'verified' middleware allows any authenticated account to reach
// the user-facing analytical pages.  Admin accounts may also visit these pages.
// ─────────────────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'verified'])->group(function () {
    // MARISEL User analytical screens
    Route::get('hotspell', [HotspellController::class, 'index'])->name('user.hotspell');
    Route::get('smart-catch', [SmartCatchForecastController::class, 'index'])->name('user.smart-catch');
    Route::get('peta', [PetaIntegratifController::class, 'index'])->name('user.peta');
    Route::get('peta/sample-point', [PetaIntegratifController::class, 'samplePoint'])->name('user.peta.sample-point');
    Route::get('peta/overlay/{dataset}', [PetaIntegratifController::class, 'overlay'])->name('user.peta.overlay');
    Route::get('enso-iod', [EnsoIodController::class, 'index'])->name('user.enso-iod');
});

// ─────────────────────────────────────────────────────────────────────────────
// Admin-Only Routes  (role='admin' required)
// ─────────────────────────────────────────────────────────────────────────────
// 'auth'    → must be authenticated (guests → /login)
// 'verified'→ email verified
// 'admin'   → role must equal 'admin' (users → HTTP 403)
// ─────────────────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('dashboard', [AdminDashboardController::class, 'index']);
        Route::get('pengguna', [UserController::class, 'index'])->name('pengguna');
        Route::post('pengguna', [UserController::class, 'store'])->name('pengguna.store');
        Route::put('pengguna/{user}', [UserController::class, 'update'])->name('pengguna.update');
        Route::delete('pengguna/{user}', [UserController::class, 'destroy'])->name('pengguna.destroy');
        Route::patch('pengguna/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('pengguna.toggle-status');
        
        // Environmental Dataset Management CRUD & Publication
        Route::get('dataset', [EnvironmentalDatasetController::class, 'index'])->name('dataset');
        Route::post('dataset', [EnvironmentalDatasetController::class, 'store'])->name('dataset.store');
        Route::put('dataset/{dataset}', [EnvironmentalDatasetController::class, 'update'])->name('dataset.update');
        Route::delete('dataset/{dataset}', [EnvironmentalDatasetController::class, 'destroy'])->name('dataset.destroy');
        Route::patch('dataset/{dataset}/toggle-publish', [EnvironmentalDatasetController::class, 'togglePublish'])->name('dataset.toggle-publish');

        Route::view('iot', 'admin.iot')->name('iot');

        // Climate Data Management (Manajemen Data Iklim — Repurposed from IoT nav)
        Route::get('iklim', [IklimDataManagementController::class, 'index'])->name('iklim');
        Route::post('iklim/records', [IklimDataManagementController::class, 'storeRecord'])->name('iklim.records.store');
        Route::patch('iklim/{dataset}/toggle-publish', [IklimDataManagementController::class, 'togglePublish'])->name('iklim.toggle-publish');
        Route::delete('iklim/{dataset}', [IklimDataManagementController::class, 'destroy'])->name('iklim.destroy');
        Route::post('iklim/{id}/restore', [IklimDataManagementController::class, 'restore'])->name('iklim.restore');
        
        // Smart Catch Forecast / Pengelolaan Analisis Administration
        Route::get('analisis', [SmartCatchAnalysisController::class, 'index'])->name('analisis');
        Route::post('analisis/dataset', [SmartCatchAnalysisController::class, 'uploadDataset'])->name('analisis.dataset.upload');
        Route::post('analisis/dataset/{dataset}/audit', [SmartCatchAnalysisController::class, 'runAudit'])->name('analisis.dataset.audit');
        Route::post('analisis/dataset/{dataset}/mapping', [SmartCatchAnalysisController::class, 'updateColumnMapping'])->name('analisis.dataset.mapping');
        Route::post('analisis/dataset/{dataset}/correction', [SmartCatchAnalysisController::class, 'createManualCorrection'])->name('analisis.dataset.correction');
        Route::post('analisis/dataset/{dataset}/exclude', [SmartCatchAnalysisController::class, 'excludeRow'])->name('analisis.dataset.exclude');
        Route::post('analisis/dataset/{dataset}/derive', [SmartCatchAnalysisController::class, 'createDerivedVersion'])->name('analisis.dataset.derive');
        Route::patch('analisis/dataset/{dataset}/archive', [SmartCatchAnalysisController::class, 'archiveDataset'])->name('analisis.dataset.archive');
        Route::post('analisis/import', [SmartCatchAnalysisController::class, 'importAiOutputs'])->name('analisis.import');
        Route::post('analisis/run', [SmartCatchAnalysisController::class, 'executeAiRun'])->name('analisis.run');
        Route::patch('analisis/run/{run}/review', [SmartCatchAnalysisController::class, 'updateReview'])->name('analisis.review');
        Route::post('analisis/run/{run}/narrative', [SmartCatchAnalysisController::class, 'updateNarrative'])->name('analisis.narrative');
        Route::post('analisis/run/{run}/publish', [SmartCatchAnalysisController::class, 'publish'])->name('analisis.publish');
        Route::post('analisis/publication/{publication}/unpublish', [SmartCatchAnalysisController::class, 'unpublish'])->name('analisis.unpublish');
        Route::patch('analisis/run/{run}/archive', [SmartCatchAnalysisController::class, 'archiveRun'])->name('analisis.archive');

        // Spatial Data Management (Manajemen Data Spasial)
        Route::get('spasial', [SpatialDataManagementController::class, 'index'])->name('spasial');
        Route::post('spasial/upload', [SpatialDataManagementController::class, 'upload'])->name('spasial.upload');
        Route::post('spasial/audit-all', [SpatialDataManagementController::class, 'batchAudit'])->name('spasial.audit-all');
        Route::post('spasial/{dataset}/audit', [SpatialDataManagementController::class, 'audit'])->name('spasial.audit');
        Route::patch('spasial/{dataset}/toggle-publish', [SpatialDataManagementController::class, 'togglePublish'])->name('spasial.toggle-publish');
        Route::delete('spasial/{dataset}', [SpatialDataManagementController::class, 'destroy'])->name('spasial.destroy');
        Route::post('spasial/{id}/restore', [SpatialDataManagementController::class, 'restore'])->name('spasial.restore');
        Route::put('spasial/layer/{config}', [SpatialDataManagementController::class, 'updateLayer'])->name('spasial.layer.update');
        Route::put('spasial/study-area/{area}', [SpatialDataManagementController::class, 'updateStudyArea'])->name('spasial.study-area.update');
        Route::patch('spasial/fisheries/{dataset}/toggle-publish', [SpatialDataManagementController::class, 'togglePublishFisheries'])->name('spasial.fisheries.toggle-publish');
        Route::delete('spasial/fisheries/{dataset}', [SpatialDataManagementController::class, 'destroyFisheries'])->name('spasial.fisheries.destroy');
        Route::post('spasial/fisheries/{id}/restore', [SpatialDataManagementController::class, 'restoreFisheries'])->name('spasial.fisheries.restore');

        Route::view('publikasi', 'admin.publikasi')->name('publikasi');
    });

// ─────────────────────────────────────────────────────────────────────────────
// Settings Routes  (see routes/settings.php)
// ─────────────────────────────────────────────────────────────────────────────

require __DIR__.'/settings.php';

// ─────────────────────────────────────────────────────────────────────────────
// Local-only Visual Preview Routes  (never loaded in production)
// ─────────────────────────────────────────────────────────────────────────────

if (app()->environment('local')) {
    require __DIR__.'/preview.php';
}

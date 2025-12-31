<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransceiverController; 
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\AdministrativeRegionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::redirect('/home', '/dashboard');

Auth::routes();

// Dashboard Routes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/map-data', [DashboardController::class, 'getMapData'])->name('dashboard.mapData');
Route::get('/dashboard/statistics', [DashboardController::class, 'getStatistics'])->name('dashboard.statistics');

// Transceivers Routes
Route::prefix('transceivers')->name('transceivers.')->group(function () {
    // Validation routes (must be before resource routes)
    Route::get('check-site-id', [TransceiverController::class, 'checkSiteId'])->name('check-site-id');
    
    // Export routes (must be before resource routes)
    Route::get('export', [TransceiverController::class, 'export'])->name('export'); 
    Route::get('export/excel', [TransceiverController::class, 'exportExcel'])->name('export.excel');
    Route::get('export/pdf', [TransceiverController::class, 'exportPdf'])->name('export.pdf');

    // Bulk action routes
    Route::post('bulk-delete', [TransceiverController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('bulk-status', [TransceiverController::class, 'bulkUpdateStatus'])->name('bulk-status');
    Route::post('bulk/delete', [TransceiverController::class, 'bulkDelete'])->name('bulk.delete');
    Route::post('bulk/status', [TransceiverController::class, 'bulkUpdateStatus'])->name('bulk.status');
    
    // Filter routes
    Route::get('status/{status}', [TransceiverController::class, 'getByStatus'])->name('by-status');
    Route::get('kecamatan/{kecamatan}', [TransceiverController::class, 'getByKecamatan'])->name('by-kecamatan');
});

// Transceivers resource routes (standard CRUD)
Route::resource('transceivers', TransceiverController::class);

// Kecamatan Routes
Route::prefix('kecamatan')->name('kecamatan.')->group(function () {
    Route::get('export/excel', [KecamatanController::class, 'exportExcel'])->name('export.excel');
    Route::get('export/pdf', [KecamatanController::class, 'exportPdf'])->name('export.pdf');
});

Route::resource('kecamatan', KecamatanController::class);

// Administrative Region Routes
Route::resource('administrative-regions', AdministrativeRegionController::class);
Route::get('administrative-regions/kecamatan/{kecamatan}', [AdministrativeRegionController::class, 'getByKecamatan'])
     ->name('administrative-regions.by-kecamatan');

// API Routes
Route::prefix('api')->name('api.')->group(function () {
    // Transceivers API
    Route::prefix('transceivers')->name('transceivers.')->group(function () {
        Route::get('administrative-regions-by-kecamatan', [TransceiverController::class, 'getAdministrativeRegionsByKecamatan'])
             ->name('regions-by-kecamatan');
        Route::get('export-stats', [TransceiverController::class, 'getExportStats'])
             ->name('export-stats');
        Route::get('stats', [TransceiverController::class, 'getStats'])->name('stats');
        Route::get('public', [TransceiverController::class, 'index'])->name('public');
    });
    
    // Kecamatan API
    Route::prefix('kecamatan')->name('kecamatan.')->group(function () {
        Route::get('public', [KecamatanController::class, 'index'])->name('public');
        Route::get('export-stats', function () {
            try {
                $stats = [
                    'total_exports_today' => rand(1, 10),
                    'last_export_time' => now()->subHours(rand(1, 24))->diffForHumans(),
                    'most_exported_format' => 'Excel',
                    'user' => 'MukarramLuthfiAlManfaluti',
                    'timestamp' => now()->toISOString()
                ];
                
                return response()->json([
                    'success' => true,
                    'data' => $stats
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'error' => $e->getMessage()
                ], 500);
            }
        })->name('export-stats');
    });
});

Route::get('/api/administrative-regions/{kecamatanId}', [App\Http\Controllers\TransceiverController::class, 'getAdministrativeRegions']);

// Coverage Routes
Route::prefix('coverage')->name('coverage.')->middleware('auth')->group(function () {
    Route::get('/', [\App\Http\Controllers\CoverageController::class, 'dashboard'])->name('dashboard');
    Route::get('index', [\App\Http\Controllers\CoverageController::class, 'index'])->name('index');
    Route::post('generate', [\App\Http\Controllers\CoverageController::class, 'generate'])->name('generate');
    Route::get('stats', [\App\Http\Controllers\CoverageController::class, 'stats'])->name('stats');
});

Route::get('/lh-test', function () {
    return response('Lighthouse test OK', 200)
        ->header('Content-Type', 'text/plain');
});
<?php

use App\Http\Controllers\TransceiverController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\AdministrativeRegionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\AdministrativeRegion;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public API routes
Route::prefix('v1')->group(function () {
    // Transceivers
    Route::get('transceivers', [TransceiverController::class, 'index']);
    Route::get('transceivers/{transceiver}', [TransceiverController::class, 'show']);
    Route::get('transceivers/status/{status}', [TransceiverController::class, 'getByStatus']);
    Route::get('transceivers/kecamatan/{kecamatan}', [TransceiverController::class, 'getByKecamatan']);

    // Kecamatan
    Route::get('kecamatan', [KecamatanController::class, 'index']);
    Route::get('kecamatan/{kecamatan}', [KecamatanController::class, 'show']);

    // Administrative Regions
    Route::get('administrative-regions', [AdministrativeRegionController::class, 'index']);
    Route::get('administrative-regions/kecamatan/{kecamatan}', [AdministrativeRegionController::class, 'getByKecamatan']);

    // Dashboard data
    Route::get('dashboard/map-data', [DashboardController::class, 'getMapData']);
    Route::get('dashboard/statistics', [DashboardController::class, 'getStatistics']);
});

// Authenticated API routes
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    // CRUD operations for transceivers
    Route::post('transceivers', [TransceiverController::class, 'store']);
    Route::put('transceivers/{transceiver}', [TransceiverController::class, 'update']);
    Route::delete('transceivers/{transceiver}', [TransceiverController::class, 'destroy']);
});

Route::get('/administrative-regions/{kecamatanId}', function($kecamatanId) {
    try {
        $regions = AdministrativeRegion::where('kecamatan_id', $kecamatanId)
                                     ->select('id', 'name', 'type')
                                     ->orderBy('name')
                                     ->get();
        
        return response()->json([
            'success' => true,
            'regions' => $regions
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading data',
            'error' => $e->getMessage()
        ], 500);
    }
});
<?php

use App\Http\Controllers\Api\UuidApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public API info endpoint
Route::get('/info', function () {
    return response()->json([
        'name' => 'UUID Management API',
        'version' => '1.0',
        'description' => 'Centralized UUID generation and management system',
        'endpoints' => [
            'POST /api/v1/uuid/generate' => 'Generate a new UUID',
            'GET /api/v1/uuid/{uuid}' => 'Get UUID details',
            'GET /api/v1/uuid/{uuid}/exists' => 'Check if UUID exists',
            'GET /api/v1/uuids' => 'List UUIDs created by your system',
        ],
    ]);
});

// Authenticated API endpoints
Route::middleware('auth.system')->prefix('v1')->group(function () {
    // Generate UUID
    Route::post('/uuid/generate', [UuidApiController::class, 'generate']);
    
    // Get UUID details
    Route::get('/uuid/{uuid}', [UuidApiController::class, 'show']);
    
    // Check if UUID exists
    Route::get('/uuid/{uuid}/exists', [UuidApiController::class, 'exists']);
    
    // List UUIDs (filtered by authenticated system)
    Route::get('/uuids', [UuidApiController::class, 'index']);
});

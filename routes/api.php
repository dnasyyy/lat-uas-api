<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataDiriController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Data Diri CRUD Routes
Route::prefix('data-diri')->group(function () {
    Route::get('/', [DataDiriController::class, 'index']);           // GET /api/data-diri
    Route::post('/', [DataDiriController::class, 'store']);          // POST /api/data-diri
    Route::get('/{id}', [DataDiriController::class, 'show']);        // GET /api/data-diri/{id}
    Route::put('/{id}', [DataDiriController::class, 'update']);      // PUT /api/data-diri/{id}
    Route::delete('/{id}', [DataDiriController::class, 'destroy']);  // DELETE /api/data-diri/{id}
});

// Alternative: Using resource route (uncomment if you prefer this approach)
// Route::apiResource('data-diri', DataDiriController::class);

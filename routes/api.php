<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlatKesehatanApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Prefix otomatis: /api
*/

Route::get('/alat', [AlatKesehatanApiController::class, 'index']);
Route::get('/alat/{id}', [AlatKesehatanApiController::class, 'show']);
Route::post('/alat', [AlatKesehatanApiController::class, 'store']);
Route::put('/alat/{id}', [AlatKesehatanApiController::class, 'update']);
Route::delete('/alat/{id}', [AlatKesehatanApiController::class, 'destroy']);

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PersonApiController;

Route::get('/persons', [PersonApiController::class, 'index']);
Route::post('/persons', [PersonApiController::class, 'store']);
Route::put('/persons/{id}', [PersonApiController::class, 'update']);
Route::delete('/persons/{id}', [PersonApiController::class, 'destroy']);

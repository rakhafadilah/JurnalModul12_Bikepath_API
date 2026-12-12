<?php

use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JalurController;
use Illuminate\Support\Facades\Route;

// Publik
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::get('/jalur', [JalurController::class, 'index']);
Route::get('/jalur/{id}', [JalurController::class, 'show'])->whereNumber('id');
Route::get('/jalur/{id}/foto', [JalurController::class, 'foto'])->whereNumber('id');

// Perlu token (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Jalur: hanya admin (dicek di controller -> 403)
    Route::post('/jalur', [JalurController::class, 'store']);
    Route::patch('/jalur/{id}', [JalurController::class, 'update'])->whereNumber('id');
    Route::delete('/jalur/{id}', [JalurController::class, 'destroy'])->whereNumber('id');

    // Aktivitas
    Route::get('/aktivitas', [AktivitasController::class, 'index']);
    Route::post('/aktivitas', [AktivitasController::class, 'store']);
    Route::get('/aktivitas/{id}', [AktivitasController::class, 'show'])->whereNumber('id');
    Route::patch('/aktivitas/{id}', [AktivitasController::class, 'update'])->whereNumber('id');
    Route::delete('/aktivitas/{id}', [AktivitasController::class, 'destroy'])->whereNumber('id');
    Route::get('/aktivitas/{id}/bukti', [AktivitasController::class, 'bukti'])->whereNumber('id');
});

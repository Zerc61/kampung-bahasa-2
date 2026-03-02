<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\Admin\AdminController;

Route::get('/jadwal', [UserController::class, 'jadwal']);
Route::post('/register', [UserController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function(Request $request) {
        return $request->user();
    });

    Route::get('/jadwal', [AdminController::class, 'jadwal']);
    Route::post('/jadwal', [AdminController::class, 'storeJadwal']);
    Route::put('/jadwal/{id}', [AdminController::class, 'updateJadwal']);
    Route::delete('/jadwal/{id}', [AdminController::class, 'deleteJadwal']);

    Route::get('/registers', [AdminController::class, 'registers']);
    Route::post('/registers/{id}/accept', [AdminController::class, 'acceptRegister']);
    Route::post('/registers/{id}/reject', [AdminController::class, 'rejectRegister']);
});

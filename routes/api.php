<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::apiResource('setting', SettingController::class);
Route::apiResource('user', UserController::class);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])
->middleware('auth:sanctum');

Route::prefix('user-role')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [UserController::class, 'role']);
});

Route::prefix('user-permission')->middleware(['auth:sanctum'])->group(function () {
    Route::put('/{user}', [UserController::class, 'manage_permission']);
});

Route::prefix('user-password')->middleware(['auth:sanctum'])->group(function () {
    Route::put('/{user}', [UserController::class, 'manage_password']);
});


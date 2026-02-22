<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ThemeController;

use App\Http\Controllers\{
    DashboardController
};


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::apiResource('setting', SettingController::class);
Route::apiResource('theme', ThemeController::class);
// Route::apiResource('user', UserController::class);

Route::prefix('user')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::get('/{user}', [UserController::class, 'show']);
    Route::post('/', [UserController::class, 'store']);
    Route::post('/{profile}', [UserController::class, 'update']);
    Route::delete('/{user}', [UserController::class, 'destroy']);
});

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login'])->middleware(['throttle:5,1']);

Route::post('/login-production', [AuthController::class, 'login_production']);

Route::post('/logout', [AuthController::class, 'logout'])
->middleware('auth:sanctum');

Route::prefix('user-role')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [UserController::class, 'role']);
});

Route::prefix('user-profile')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [UserController::class, 'user_profile']);
});

Route::prefix('user-permission')->middleware(['auth:sanctum'])->group(function () {
    Route::put('/{user}', [UserController::class, 'manage_permission']);
});

Route::prefix('user-password')->middleware(['auth:sanctum'])->group(function () {
    Route::put('/{user}', [UserController::class, 'manage_password']);
});

Route::get('/dropbox/auth', [DropboxController::class, 'redirectToDropbox']);
Route::get('/dropbox/callback', [DropboxController::class, 'handleDropboxCallback']);


use App\Http\Controllers\{
    VehicleController,
    CustomerController,
    SaleController
};

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('vehicles', VehicleController::class);
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('sales', SaleController::class);
});
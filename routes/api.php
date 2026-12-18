<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\User\AuthController as UserAuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [UserAuthController::class, 'register']);
    Route::post('/login', [UserAuthController::class, 'login']);

    Route::post('/logout', [UserAuthController::class, 'logout'])
        ->middleware('auth:sanctum');
});

Route::prefix('admin-auth')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->middleware('auth:sanctum');
});

Route::prefix('admin')
    ->middleware(['auth:sanctum', 'permission:roles.manage'])
    ->group(function () {
        Route::apiResource('roles', RolesController::class);
    });

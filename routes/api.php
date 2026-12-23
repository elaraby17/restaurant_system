<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\Admin\UserController;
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

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    // الأدوار والصلاحيات
    Route::middleware('can:roles.manage')->group(function () {
        Route::get('permissions', [RolesController::class, 'permissions']);
        Route::post('permissions', [RolesController::class, 'createPermission']);
        Route::post('roles', [RolesController::class, 'createRole']);
        Route::post('users/{user}/role', [RolesController::class, 'assignRole']);
    });

    // العملاء
    Route::apiResource('customers', UserController::class)
        ->middleware('can:customers.manage');

    // الأدمنز
    Route::apiResource('admins', AdminController::class)
        ->except('destroy')
        ->middleware('can:admins.manage');
});

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Api\PartnerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use \App\Http\Controllers\Api\ChargeController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/settings/public', [SettingController::class, 'public']);
    Route::get('/partners/options', [PartnerController::class, 'options']);
    Route::get('/users/roles', [UserController::class, 'roles']);
    Route::get('/roles/permissions', [RoleController::class, 'permissions']);
    Route::get('/partners/search', [PartnerController::class, 'search']);

    Route::apiResource('partners', PartnerController::class);
    Route::apiResource('settings', SettingController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('charges', ChargeController::class);
});
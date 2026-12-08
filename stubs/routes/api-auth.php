<?php

use App\Http\Controllers\AuthController;
use App\Http\Middleware\TokenAuth;
use Illuminate\Support\Facades\Route;

Route::prefix('api/auth')->middleware('api')->group(function (): void {
    Route::middleware('throttle:10,1,api-auth')->group(function (): void {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('verify-email', [AuthController::class, 'verifyEmail']);
        Route::post('recover-password', [AuthController::class, 'recoverPassword']);
        Route::post('recover-password/check-code', [AuthController::class, 'checkRecoveryCode']);
        Route::post('recover-password/reset', [AuthController::class, 'resetPassword']);
    });

    Route::middleware(TokenAuth::class)->group(function (): void {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('change-password', [AuthController::class, 'changePassword']);
    });
});

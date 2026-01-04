<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(\App\Http\Middleware\SetLocale::class)->group(function () {

    Route::prefix('auth')->group(function () {
        Route::post('app_user_login', [\App\Http\Controllers\Auth\UserLoginController::class, 'appUserLogin']);
        Route::get('app_user_logout', [\App\Http\Controllers\Auth\UserLoginController::class, 'appUserLogout']);
        Route::get('get_data', [\App\Http\Controllers\Auth\UserLoginController::class, 'GetData']);
        Route::post('app_user_register', [\App\Http\Controllers\Auth\UserAccountCreateController::class, 'creatAppUser']);

        Route::post('sent_otp', [\App\Http\Controllers\Auth\UserAccountCreateController::class, 'sendOtp']);

        Route::post('verify-otp', [\App\Http\Controllers\Auth\UserAccountCreateController::class, 'verifyOtp']);

        Route::post('set-password', [\App\Http\Controllers\Auth\UserAccountCreateController::class, 'setPassword']);
        Route::post('complete_profile', [\App\Http\Controllers\Auth\UserAccountCreateController::class, 'completeProfile']);
    });
});


<?php

use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\PersonalAccessToken;

Route::middleware('guest')->group(function () {
    Route::get('register', 'Auth\RegisteredUserController@create')
        ->name('register');

    Route::post('register', 'Auth\RegisteredUserController@store');

    Route::get('login', 'Auth\AuthenticatedSessionController@create')
        ->name('login');

    Route::post('login/', 'Auth\AuthenticatedSessionController@store');

    Route::get('tg-login/{token?}', 'Auth\AuthenticatedSessionController@store');

    Route::get('forgot-password', 'Auth\PasswordResetLinkController@create')
        ->name('password.request');

    Route::post('forgot-password', 'Auth\PasswordResetLinkController@store')
        ->name('password.email');

    Route::get('reset-password/{token}', 'Auth\NewPasswordController@create')
        ->name('password.reset');

    Route::post('reset-password', 'Auth\NewPasswordController@store')
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', 'Auth\EmailVerificationNotificationController@store')
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', 'Auth\ConfirmablePasswordController@show')
        ->name('password.confirm');

    Route::post('confirm-password', 'Auth\ConfirmablePasswordController@store');

    Route::put('password', 'Auth\PasswordController@update')
        ->name('password.update');

    Route::post('logout', 'Auth\AuthenticatedSessionController@destroy')
        ->name('logout');
});

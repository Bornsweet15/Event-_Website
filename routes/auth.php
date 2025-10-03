<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\ForgetPasswordController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Route;

Route::middleware('redirect.if.authenticated')->group(function () {
    // route for registation view
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
        
        // route to create or register user

    Route::post('register', [RegisteredUserController::class, 'store'])->name('user.create');

    // route to show verification form  
    Route::get('verify-otp/{token}', [RegisteredUserController::class, 'showVerificationForm'])->name('verify.otp');
    

    // route to submit otp
    route:: post('/verify-otp/{token}', [RegisteredUserController::class,'verifyotp'])->name('user.verify-otp');

    // route to resend otp
    route:: post('/resend-otp/{token}',[RegisteredUserController::class,'resendotp'])->name('user.resend-otp');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.submit');

    // forget password route
    Route::controller(ForgetPasswordController::class)->group(function (){
        Route::get('forget-password', 'ShowEmailForm')->name('password.reset');
        Route::post('/forget-password','submitEmail')->name('email.submit');
        
        // route to show otp form  
        Route::get('confirm-code/{token}', 'showConfirmationCode')->name('confirm.code');
        Route::post('/verify-password-otp/{token}','verifypasswordotp')->name('user.verify-password-otp');

        // route to return reset password view
        Route::get('reset-password/{token}', 'showResetPasswordForm')->name('password.reset.form');
        Route::post('/reset-password/{token}', 'submitResetPassword')->name('reset.password.submit');

        // route to archived count view
        
    });
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

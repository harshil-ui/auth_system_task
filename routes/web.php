<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\MobileOtpLoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth', 'active.verified'])
    ->get('/', fn() => view('dashboard'))
    ->name('dashboard');

Route::prefix('register')->middleware('guest')->group(function () {

    Route::get('/', [RegisterController::class, 'showRegistrationForm'])
        ->name('register.form');

    Route::post('/', [RegisterController::class, 'register'])
        ->name('register');
});


Route::prefix('email')->group(function () {

    Route::get('/verify', fn() => view('auth.verify-email'))
        ->middleware('auth')
        ->name('verification.notice');

    Route::post('/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'Verification link sent!');
    })->middleware(['auth', 'throttle:6,1'])
        ->name('verification.send');

    Route::get('/verify/{id}/{hash}', function (Request $request, $id, $hash) {

        if (! URL::hasValidSignature($request)) {
            abort(401, 'Invalid or expired verification link.');
        }

        $user = User::findOrFail($id);

        auth()->login($user);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            $user->status = 'active';
            $user->save();
        }

        return view('auth.email-verified-success');
    })->name('verification.verify');
});


Route::prefix('login-otp')->middleware('guest')->group(function () {

    Route::get('/', [MobileOtpLoginController::class, 'showOtpForm'])
        ->name('login');

    Route::post('/send', [MobileOtpLoginController::class, 'sendOtp'])
        ->name('login.otp.send');

    Route::post('/verify', [MobileOtpLoginController::class, 'verifyOtp'])
        ->name('login.otp.verify');
});


Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->middleware('auth')->name('logout');


Route::prefix('password')->middleware('guest')->group(function () {

    Route::get('/forgot', [PasswordResetController::class, 'showLinkRequestForm'])
        ->name('password.request');

    Route::post('/email', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    Route::get('/reset/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset', [PasswordResetController::class, 'reset'])
        ->name('password.update');
});

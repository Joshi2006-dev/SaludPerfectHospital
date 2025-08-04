<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use App\Livewire\Auth\ConfirmPassword;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\VerifyEmail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Middleware\VerificarPaciente;

// Rutas para usuarios que NO están autenticados (invitados)
Route::middleware('guest')->group(function () {
        // Mostrar formulario de login
    Route::get('/log-in', [AccountController::class, 'showLogin'])->name('login');
        // Mostrar formulario de registro
    Route::get('/register', [AccountController::class, 'showRegister'])->name('register');
        // Mostrar formulario para solicitar restablecer contraseña
    Route::get('forgot-password', ForgotPassword::class)->name('password.request');
        // Mostrar formulario para restablecer contraseña con token
    Route::get('reset-password/{token}', ResetPassword::class)->name('password.reset');
});
// Rutas para usuarios autenticados

Route::middleware('auth')->group(function () {
    Route::get('verify-email', VerifyEmail::class)
        ->name('verification.notice');
    // Verificar el correo con id y hash, protegida con firma y límite de intentos
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    // Confirmar contraseña para acciones sensibles
    Route::get('confirm-password', ConfirmPassword::class)
        ->name('password.confirm');
});


// Ruta para cerrar sesión, usando Livewire Action
Route::post('logout', App\Livewire\Actions\Logout::class)
    ->name('logout');

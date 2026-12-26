<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use Illuminate\Support\Facades\Route;

// Não há cadastro aberto: novas contas são criadas no painel, em Usuários.
Route::middleware('guest')->group(function () {
    Route::get('entrar', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('entrar', [AuthenticatedSessionController::class, 'store']);
    Route::post('entrar/demonstracao', [AuthenticatedSessionController::class, 'demo'])->name('login.demo');
    Route::get('esqueci-a-senha', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('esqueci-a-senha', [PasswordResetLinkController::class, 'store'])->middleware('throttle:forms')->name('password.email');
    Route::get('nova-senha/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('nova-senha', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::put('senha', [PasswordController::class, 'update'])->middleware('demo.readonly')->name('password.update');
    Route::post('sair', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

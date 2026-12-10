<?php

use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [FileUploadController::class, 'index'])->name('home');
    Route::post('/files', [FileUploadController::class, 'store'])->name('files.store');
    Route::get('/files/{id}/preview', [FileUploadController::class, 'preview'])->whereNumber('id')->name('files.preview');
    Route::get('/files/{id}/download', [FileUploadController::class, 'download'])->whereNumber('id')->name('files.download');
    Route::delete('/files/{id}', [FileUploadController::class, 'destroy'])->whereNumber('id')->name('files.destroy');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

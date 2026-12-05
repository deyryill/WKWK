<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ConfessController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureModerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore', [HomeController::class, 'explore'])->name('explore');
Route::get('/confess/search', [HomeController::class, 'search'])->name('confess.search');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/confess', [ConfessController::class, 'store'])->name('confess.store');
    Route::patch('/confess/{id}', [ConfessController::class, 'update'])->name('confess.update');
    Route::delete('/confess/{id}', [ConfessController::class, 'destroy'])->name('confess.destroy');
    Route::post('/confess/{id}/react', [ConfessController::class, 'react'])->name('confess.react');
});

Route::middleware(['auth', EnsureModerator::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::patch('/confess/{id}', [AdminController::class, 'updateConfess'])->name('confess.update');
    Route::delete('/confess/{id}', [AdminController::class, 'destroyConfess'])->name('confess.destroy');

    Route::post('/users', [AdminController::class, 'storeUser'])->name('user.store');
    Route::patch('/users/{id}', [AdminController::class, 'updateUser'])->name('user.update');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('user.destroy');
});

Auth::routes();
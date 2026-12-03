<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('home');
Route::get('/profile', fn () => view('profile'))->name('profile');
Route::get('/setting', fn () => view('setting'))->name('setting');

Auth::routes();
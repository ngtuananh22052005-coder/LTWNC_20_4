<?php

use App\Http\Controllers\SocialAuthController;
use Illuminate\Support\Facades\Route;

// Trang đăng nhập
Route::get('/login', fn() => view('auth.login'))->name('login');

// OAuth routes
Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');

// Đăng xuất
Route::post('/logout', [SocialAuthController::class, 'logout'])->name('logout');

// Dashboard (yêu cầu đăng nhập)
Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard')->middleware('auth');

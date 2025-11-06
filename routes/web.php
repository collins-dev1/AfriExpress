<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::post('register', [AuthController::class, 'register'])->name('register.post');
Route::get('login', [AuthController::class, 'loginRegisterView'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');

// Landing Page Routes
Route::get('/shop', [LandingPageController::class, 'shop'])->name('shop');
Route::get('/about', [LandingPageController::class, 'about'])->name('about');
Route::get('/contact', [LandingPageController::class, 'contact'])->name('contact');
Route::get('/cart', [LandingPageController::class, 'cart'])->name('cart');
Route::get('/terms', [LandingPageController::class, 'terms'])->name('terms');
Route::get('/policy', [LandingPageController::class, 'policy'])->name('policy');

// Admin-only routes
Route::middleware([AdminMiddleware::class])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
});

// Logout route — accessible to any logged-in user
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

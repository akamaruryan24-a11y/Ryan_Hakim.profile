<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatbotController;

// 1. Route ke halaman utama (Menggunakan HomeController agar rapi)
Route::get('/', [HomeController::class, 'index']);

// 2. Chatbot route
Route::post('/chatbot', [ChatbotController::class, 'chat']);

// 3. Auth routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

// 4. Protected admin routes
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('portfolios', AdminController::class)->except(['show']);
    Route::patch('portfolios/{portfolio}/toggle', [AdminController::class, 'toggleStatus'])->name('portfolios.toggle');
});
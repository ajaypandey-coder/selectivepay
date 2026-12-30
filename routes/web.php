<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [HomeController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login');
    Route::get('/', [HomeController::class, 'login'])->name('login');
});

// Authenticated routes
Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/', [HomeController::class, 'login'])->name('login');
    Route::get('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/merchants', [UserController::class, 'index'])
        ->name('users.index');
    Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::delete('/admin/merchants/{id}', [UserController::class, 'destroyMerchant'])->name('merchants.destroy');
   
    Route::get('payments', [AdminPaymentController::class, 'index'])->name('admin.payments.index');
        Route::get('/payments/{id}', [AdminPaymentController::class, 'show'])
        ->name('admin.payments.show');
});
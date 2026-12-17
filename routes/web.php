<?php
use App\Http\Controllers\{AuthController, TopupController, AdminController};
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/register', 'register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [TopupController::class, 'dashboard'])->name('dashboard');
    Route::post('/topup', [TopupController::class, 'store'])->name('topup');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(Admin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/game', [AdminController::class, 'game'])->name('game');
        Route::post('/product', [AdminController::class, 'product'])->name('product');
        Route::patch('/order/{transaction}', [AdminController::class, 'status'])->name('status');
        Route::delete('/order/{transaction}', [AdminController::class, 'destroy'])->name('destroy');
    });
});
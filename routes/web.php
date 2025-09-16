<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController;

// Halaman utama (landing page user)
Route::get('/', [UserController::class, 'index'])->name('user.home');

// CRUD buku (admin)
Route::resource('book', BookController::class);

// CRUD kategori (admin)
Route::resource('categories', CategoryController::class);

// Aktivitas user yang butuh login
Route::middleware(['auth'])->group(function () {
    // Cart
    Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('user.add_to_cart');
    Route::get('/cart', [CartController::class, 'viewCart'])->name('user.cart');
    Route::get('/cart/remove/{id}', [CartController::class, 'removeFromCart'])->name('user.remove_from_cart');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('user.checkout');

    // Transaksi
    Route::get('/transaction', [CartController::class, 'transaction'])->name('user.transaction');

    // Profil user
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/profile/update', [UserController::class, 'updateProfile'])->name('user.updateProfile');

    // Logout (POST lebih aman)
    Route::GET('/logout', function () {
        Auth::logout();
        return redirect('/');
    })->name('logout');
});

// Login & Register
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Struktur:
|  - Halaman utama "/" diarahkan ke dashboard (atau login bila belum masuk).
|  - Grup "guest": hanya untuk user yang BELUM login (register & login).
|  - Grup "auth": semua fitur aplikasi, wajib login.
*/

// Root: arahkan sesuai status login.
Route::get('/', fn () => redirect()->route('dashboard'));

/* ----------------------- ROUTE UNTUK TAMU (belum login) ----------------------- */
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    // throttle:5,1 = maksimal 5 percobaan login per menit (proteksi brute-force).
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

/* ----------------------- ROUTE TERPROTEKSI (wajib login) ---------------------- */
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Transaksi (CRUD). only() membatasi hanya route yang dipakai.
    Route::resource('transactions', TransactionController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Kategori (CRUD)
    Route::resource('categories', CategoryController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});

/* ----------------------- ROUTE ADMIN (wajib login + admin) -------------------- */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // Kelola pengguna
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('users.toggle');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Semua transaksi (lintas user)
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::delete('/transactions/{transaction}', [AdminController::class, 'destroyTransaction'])->name('transactions.destroy');
});

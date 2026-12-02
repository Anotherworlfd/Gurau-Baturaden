<?php

use App\Http\Controllers\AuthController;
use App\Models\Paket;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Beranda Pengunjung)
Route::get('/', function () {
    $pakets = Paket::all();
    return view('home', compact('pakets'));
})->name('home');

// Halaman Login & Register (Hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout (Hanya untuk yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman Khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});

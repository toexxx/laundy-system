<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;

Route::get('/', function () {
    return redirect('/login');
});

// Login Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (harus login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
// Routes untuk navigasi
    Route::get('/pelanggan', function () {
        return view('pelanggan'); // Akan kita buat nanti
    });
    
    Route::get('/orderan', function () {
        return view('orderan'); // Akan kita buat nanti
    });
    
    Route::get('/status-orderan', function () {
        return view('status-orderan'); // Akan kita buat nanti
    });
    
    Route::get('/pembayaran', function () {
        return view('pembayaran'); // Akan kita buat nanti
    });
    
    Route::get('/laporan', function () {
        return view('laporan'); // Akan kita buat nanti
    });

//pelanggan
Route::get('/pelanggan', function () {
    return view('pelanggan');
});
Route::get('/pelanggan', [PelangganController::class, 'index']);
    Route::post('/pelanggan', [PelangganController::class, 'store']);
    Route::get('/pelanggan/{id}', [PelangganController::class, 'show']);
    Route::put('/pelanggan/{id}', [PelangganController::class, 'update']);
    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy']);
Route::get('/status-orderan', function () {
    return view('status-orderan');
});
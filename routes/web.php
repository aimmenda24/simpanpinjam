<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TabunganController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // DASHBOARD
    Route::get('/dashboard', [TabunganController::class, 'dashboard'])
        ->name('dashboard');

    // TABUNG
    Route::get('/tabung', [TabunganController::class, 'halamanTabung']);
    Route::post('/tabung', [TabunganController::class, 'tabung']);

    // AMBIL
    Route::get('/ambil', [TabunganController::class, 'halamanAmbil']);
    Route::post('/ambil', [TabunganController::class, 'ambil']);

    // PINJAM
    Route::get('/pinjam', [PinjamanController::class, 'halamanPinjam']);
    Route::post('/pinjam', [PinjamanController::class, 'store']);

    // PEMBAYARAN
    Route::get('/pembayaran', [PembayaranController::class, 'index']);
    Route::post('/bayar/{id}', [PembayaranController::class, 'store']);

});

require __DIR__.'/auth.php';
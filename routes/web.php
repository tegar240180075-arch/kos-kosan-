<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // Kamar Routes
    Route::resource('kamar', App\Http\Controllers\KamarController::class);
    
    // Penyewa Routes
    Route::resource('penyewa', App\Http\Controllers\PenyewaController::class);

    // Transaksi Sewa Routes
    Route::resource('transaksi-sewa', App\Http\Controllers\TransaksiSewaController::class);
    Route::post('transaksi-sewa/{id}/selesai', [App\Http\Controllers\TransaksiSewaController::class, 'markAsDone'])->name('transaksi-sewa.selesai');
    Route::get('/export-laporan', [App\Http\Controllers\ExportController::class, 'exportLaporan'])->name('export-laporan');

    // Profil Routes
    Route::get('/profil', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [App\Http\Controllers\ProfileController::class, 'update'])->name('profil.update');

    // Pembayaran Routes
    Route::get('pembayaran', [App\Http\Controllers\PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('pembayaran/create', [App\Http\Controllers\PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('pembayaran', [App\Http\Controllers\PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::delete('pembayaran/{id}', [App\Http\Controllers\PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

    // Fasilitas Routes
    Route::resource('fasilitas', App\Http\Controllers\FasilitasController::class);

    // Catatan Insiden Routes
    Route::resource('catatan-insiden', App\Http\Controllers\CatatanInsidenController::class)->except(['edit', 'update', 'show']);
    Route::post('catatan-insiden/{id}/selesai', [App\Http\Controllers\CatatanInsidenController::class, 'selesaikan'])->name('catatan-insiden.selesai');
});

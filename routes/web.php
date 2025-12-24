<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\LogActivityController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BukuBesarController;
use App\Http\Controllers\NeracaController;
use App\Http\Controllers\LabaRugiController;
use App\Http\Controllers\ArusKasController;
use App\Http\Controllers\PerubahanModalController;
use App\Http\Controllers\SaldoAwalKasController;



// ✅ Cegah Loop Redirect
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin' && request()->route()->getName() !== 'admin.dashboard') {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->role === 'perangkat' && request()->route()->getName() !== 'perangkat.dashboard') {
            return redirect()->route('perangkat.dashboard');
        }
    }
    return redirect('/login');
})->name('home');

// ✅ Rute Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

// ✅ Middleware untuk semua pengguna yang sudah login
Route::middleware(['auth'])->group(function () {

    // Rute Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['web', 'auth'])->group(function () {
        Route::get('/jurnal', [JurnalController::class, 'index'])->name('jurnal.index');
    });
    
    // ✅ Rute khusus untuk Admin
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin-dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::resource('jurnal', JurnalController::class);
    });
        // Log Aktivitas
        Route::get('/log-aktivitas', [LogActivityController::class, 'index'])->name('log.index');
    

    // ✅ Rute khusus untuk Perangkat BUMDes
    Route::middleware(['perangkat'])->group(function () {
        Route::get('/perangkat-dashboard', function () {
            return view('perangkat.dashboard');
        })->name('perangkat.dashboard');
       
        // Hanya bisa melihat dan menambahkan jurnal
        Route::get('/jurnal', [JurnalController::class, 'index'])->name('jurnal.index');
        Route::get('/jurnal/create', [JurnalController::class, 'create'])->name('jurnal.create');
        Route::post('/jurnal', [JurnalController::class, 'store'])->name('jurnal.store');
    }); // ✅ Perbaikan: Menutup grup middleware perangkat

    // ✅ Rute Laporan Keuangan (Tersedia untuk semua user yang login)
    

    Route::get('/buku-besar', [BukuBesarController::class, 'index'])->name('buku_besar.index');
    Route::post('/buku-besar/generate', [BukuBesarController::class, 'generate'])->name('buku_besar.generate');

    Route::get('/neraca', [NeracaController::class, 'index'])->name('neraca.index');
    Route::post('/neraca/generate', [NeracaController::class, 'generate'])->name('neraca.generate');
    Route::get('/neraca/export-pdf', [NeracaController::class, 'exportPDF'])->name('neraca.export.pdf');

    Route::get('/laba-rugi', [LabaRugiController::class, 'index'])->name('laba_rugi.index');
    Route::post('/laba-rugi/generate', [LabaRugiController::class, 'generate'])->name('laba_rugi.generate');
    Route::get('/laba-rugi/export-pdf', [LabaRugiController::class, 'exportPDF'])->name('laba_rugi.export.pdf');

    Route::prefix('arus-kas')->group(function () {
        Route::get('/', [ArusKasController::class, 'index'])->name('arus_kas.index');
        Route::get('/export-pdf', [ArusKasController::class, 'exportPDF'])->name('arus_kas.export.pdf');
    });
    
    // Route untuk Saldo Awal Kas
    Route::prefix('saldo-awal')->group(function () {
        Route::get('/edit', [SaldoAwalKasController::class, 'edit'])->name('saldo_awal.edit');
        Route::put('/update', [SaldoAwalKasController::class, 'update'])->name('saldo_awal.update');
    });
    
    Route::get('/perubahan-modal', [PerubahanModalController::class, 'index'])->name('perubahan_modal.index');
    Route::post('/perubahan-modal/generate', [PerubahanModalController::class, 'generate'])->name('perubahan_modal.generate');
    Route::get('/perubahan-modal/export-pdf', [PerubahanModalController::class, 'exportPDF'])->name('perubahan_modal.export.pdf');

}); // ✅ Perbaikan: Menutup grup middleware auth

// ✅ Sistem autentikasi Laravel (Register, Login, dll.)
require __DIR__.'/auth.php';

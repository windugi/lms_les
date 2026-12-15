<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {

        // Route Dashboard sesuai role
        Route::middleware(['role:admin'])->group(function () {
            Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
            Route::resource('mapel', \App\Http\Controllers\Admin\MapelController::class);
            Route::resource('paket', \App\Http\Controllers\Admin\PaketLesController::class);
            Route::resource('grup', \App\Http\Controllers\Admin\GrupController::class);
            Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
        Route::resource('mapel', \App\Http\Controllers\Admin\MapelController::class);
        Route::resource('paket', \App\Http\Controllers\Admin\PaketLesController::class);
        Route::resource('grup', \App\Http\Controllers\Admin\GrupController::class);

        // Grup Siswa
        Route::get('grup/{grup_id}/siswa', [\App\Http\Controllers\Admin\GrupSiswaController::class, 'index'])->name('grup.siswa.index');
        Route::post('grup/{grup_id}/siswa', [\App\Http\Controllers\Admin\GrupSiswaController::class, 'store'])->name('grup.siswa.store');
        Route::delete('grup/{grup_id}/siswa/{id}', [\App\Http\Controllers\Admin\GrupSiswaController::class, 'destroy'])->name('grup.siswa.destroy');
        Route::post('grup/{grup_id}/siswa/{id}/postpone', [\App\Http\Controllers\Admin\GrupSiswaController::class, 'postpone'])->name('grup.siswa.postpone');
        Route::post('grup/{grup_id}/siswa/{id}/aktifkan', [\App\Http\Controllers\Admin\GrupSiswaController::class, 'aktifkan'])->name('grup.siswa.aktifkan');
        Route::post('grup/{grup_id}/siswa/{id}/pindah', [\App\Http\Controllers\Admin\GrupSiswaController::class, 'pindahGrup'])->name('grup.siswa.pindah');
        Route::post('grup/{grup_id}/generate-sesi', [\App\Http\Controllers\Admin\GrupSiswaController::class, 'generateSesi'])->name('grup.generate.sesi');
        });

        Route::resource('sesi', \App\Http\Controllers\Admin\SesiLesController::class);

        Route::get('pembayaran', [\App\Http\Controllers\Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('pembayaran/{grup_siswa_id}', [\App\Http\Controllers\Admin\PembayaranController::class, 'store'])->name('pembayaran.store');
        Route::put('pembayaran/{id}', [\App\Http\Controllers\Admin\PembayaranController::class, 'update'])->name('pembayaran.update');
        Route::delete('pembayaran/{id}', [\App\Http\Controllers\Admin\PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
        Route::post('grup/{grup_id}/hapus-semua-sesi', [\App\Http\Controllers\Admin\GrupSiswaController::class, 'destroyAllSesi'])->name('grup.hapus.semua.sesi');
        Route::post('sesi/{sesi_id}/generate-key', [\App\Http\Controllers\KeyController::class, 'generate'])->name('sesi.generate.key');

        Route::post('sesi/{sesi_id}/materi', [\App\Http\Controllers\MateriController::class, 'store'])->name('materi.store');
        Route::delete('materi/{id}', [\App\Http\Controllers\MateriController::class, 'destroy'])->name('materi.destroy');

        Route::resource('libur', \App\Http\Controllers\Admin\HariLiburController::class)->except(['edit', 'update', 'show']);

        Route::resource('user', \App\Http\Controllers\Admin\UserController::class)->except(['show']);

    });

    Route::middleware(['role:tutor'])->group(function () {
        Route::get('/tutor/dashboard', [DashboardController::class, 'tutor'])->name('tutor.dashboard');
    });

    Route::middleware(['role:siswa'])->group(function () {
        Route::get('/siswa/dashboard', [DashboardController::class, 'siswa'])->name('siswa.dashboard');
    });

    // ROUTE BERSAMA (Admin, Tutor, Siswa)
    Route::get('materi/{id}', [\App\Http\Controllers\MateriController::class, 'show'])->name('materi.show');
});

require __DIR__.'/auth.php';
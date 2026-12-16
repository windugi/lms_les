<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {

    // ================= ADMIN =================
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
        Route::post('grup/{grup_id}/hapus-semua-sesi', [\App\Http\Controllers\Admin\GrupSiswaController::class, 'destroyAllSesi'])->name('grup.hapus.semua.sesi');

        // Sesi (kecuali show, karena show di-share dengan tutor)
        Route::resource('sesi', \App\Http\Controllers\Admin\SesiLesController::class)->except(['show']);

        // Pembayaran
        Route::get('pembayaran', [\App\Http\Controllers\Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('pembayaran/{grup_siswa_id}', [\App\Http\Controllers\Admin\PembayaranController::class, 'store'])->name('pembayaran.store');
        Route::put('pembayaran/{id}', [\App\Http\Controllers\Admin\PembayaranController::class, 'update'])->name('pembayaran.update');
        Route::delete('pembayaran/{id}', [\App\Http\Controllers\Admin\PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

        // Hari Libur
        Route::resource('libur', \App\Http\Controllers\Admin\HariLiburController::class)->except(['edit', 'update', 'show']);

        // User
        Route::resource('user', \App\Http\Controllers\Admin\UserController::class)->except(['show']);

        // Materi Mapel (Curriculum - Admin CRUD)
        Route::resource('materi-mapel', \App\Http\Controllers\Admin\MateriMapelController::class)->except(['edit', 'update']);
    });

    // ================= TUTOR =================
    Route::middleware(['role:tutor'])->group(function () {
        Route::get('/tutor/dashboard', [DashboardController::class, 'tutor'])->name('tutor.dashboard');

        // Nanti: schedule, curriculum, kelas, siswa, kehadiran, report
        Route::get('/tutor/schedule', [\App\Http\Controllers\Tutor\ScheduleController::class, 'index'])->name('tutor.schedule.index');
        Route::get('/tutor/curriculum', [\App\Http\Controllers\Tutor\CurriculumController::class, 'index'])->name('tutor.curriculum.index');
        Route::get('/tutor/curriculum/{id}', [\App\Http\Controllers\Tutor\CurriculumController::class, 'show'])->name('tutor.curriculum.show');
        Route::get('/tutor/kelas', [\App\Http\Controllers\Tutor\KelasController::class, 'index'])->name('tutor.kelas.index');
        Route::get('/tutor/siswa', [\App\Http\Controllers\Tutor\SiswaController::class, 'index'])->name('tutor.siswa.index');
        Route::get('/tutor/kehadiran', [\App\Http\Controllers\Tutor\KehadiranController::class, 'index'])->name('tutor.kehadiran.index');
        Route::get('/tutor/report', [\App\Http\Controllers\Tutor\ReportController::class, 'index'])->name('tutor.report.index');
        Route::post('/tutor/sesi/{sesi_id}/absen', [\App\Http\Controllers\Tutor\KehadiranController::class, 'absen'])->name('tutor.kehadiran.absen');
        Route::get('/tutor/report', [\App\Http\Controllers\Tutor\ReportController::class, 'index'])->name('tutor.report.index');
        Route::get('/tutor/report/create', [\App\Http\Controllers\Tutor\ReportController::class, 'create'])->name('tutor.report.create');
        Route::post('/tutor/report', [\App\Http\Controllers\Tutor\ReportController::class, 'store'])->name('tutor.report.store');
        Route::delete('/tutor/report/{id}', [\App\Http\Controllers\Tutor\ReportController::class, 'destroy'])->name('tutor.report.destroy');
    });

    // ================= SISWA =================
    Route::middleware(['role:siswa'])->group(function () {
        Route::get('/siswa/dashboard', [DashboardController::class, 'siswa'])->name('siswa.dashboard');

        Route::get('/siswa/sesi', [\App\Http\Controllers\Siswa\SesiController::class, 'index'])->name('siswa.sesi.index');
        Route::post('/siswa/sesi/{sesi_id}/buka', [\App\Http\Controllers\Siswa\SesiController::class, 'buka'])->name('siswa.sesi.buka');
        Route::post('/siswa/tugas/{tugas_id}/kumpul', [\App\Http\Controllers\Siswa\TugasController::class, 'kumpul'])->name('siswa.tugas.kumpul');
        Route::delete('/siswa/tugas/{id}/hapus', [\App\Http\Controllers\Siswa\TugasController::class, 'destroy'])->name('siswa.tugas.destroy');
        Route::get('/siswa/sesi/{sesi_id}/materi', [\App\Http\Controllers\Siswa\SesiController::class, 'materi'])->name('siswa.sesi.materi');
        Route::get('/siswa/laporan', [\App\Http\Controllers\Siswa\LaporanController::class, 'index'])->name('siswa.laporan.index');
    });

    // ================= ROUTE BERSAMA (Admin, Tutor, Siswa) =================
    Route::get('materi/{id}', [\App\Http\Controllers\MateriController::class, 'show'])->name('materi.show');
    Route::post('sesi/{sesi_id}/generate-key', [\App\Http\Controllers\KeyController::class, 'generate'])->name('sesi.generate.key');
    Route::post('sesi/{sesi_id}/materi', [\App\Http\Controllers\MateriController::class, 'store'])->name('materi.store');
    Route::delete('materi/{id}', [\App\Http\Controllers\MateriController::class, 'destroy'])->name('materi.destroy');
    Route::delete('pengumpulan/{id}', [\App\Http\Controllers\PengumpulanController::class, 'destroy'])->name('pengumpulan.destroy');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    // Detail Sesi (shared admin + tutor)
    Route::get('sesi/{id}', [\App\Http\Controllers\Admin\SesiLesController::class, 'show'])->name('sesi.show');
});

require __DIR__.'/auth.php';
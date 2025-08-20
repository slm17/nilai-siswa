<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\PengajarController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\BobotNilaiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

// ADD: controller ganti password pertama
use App\Http\Controllers\Auth\FirstPasswordChangeController;

Route::get('/', fn() => redirect()->route('dashboard'));
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('admin/users', AdminUserController::class)
        ->except(['show'])
        ->names('admin.users')
        ->parameters(['admin/users' => 'user']);

    // ADD: reset password cepat oleh admin (opsional)
    Route::post('admin/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])
        ->name('admin.users.reset_password');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('siswa', SiswaController::class);
    Route::resource('guru',  GuruController::class);
    Route::resource('mapel', MapelController::class);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('tahun-ajaran', TahunAjaranController::class);
    Route::resource('pengajar', PengajarController::class);
    Route::resource('kelas', KelasController::class);
});

Route::middleware(['auth', 'role:admin,guru'])->group(function () {
    Route::resource('nilai', NilaiController::class)->except(['show']);
});

Route::middleware(['auth', 'role:admin,guru'])->group(function () {
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');

    // Rekap per Kelas
    Route::get('/laporan/kelas', [ReportController::class, 'rekapKelas'])->name('laporan.kelas');
    Route::get('/laporan/kelas/export', [ReportController::class, 'rekapKelasExport'])->name('laporan.kelas.export');

    // Rekap per Mapel
    Route::get('/laporan/mapel', [ReportController::class, 'rekapMapel'])->name('laporan.mapel');
    Route::get('/laporan/mapel/export', [ReportController::class, 'rekapMapelExport'])->name('laporan.mapel.export');
});

Route::middleware(['auth', 'role:admin,guru'])->group(function () {
    Route::get('/rapor', [RaporController::class, 'form'])->name('rapor.form');         // pilih siswa & tahun ajaran
    Route::get('/rapor/lihat', [RaporController::class, 'show'])->name('rapor.show');   // tampilan rapor siap cetak
});

Route::middleware(['auth', 'role:admin,guru'])->group(function () {
    Route::get('/rapor/pdf', [RaporController::class, 'pdf'])->name('rapor.pdf');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('bobot', BobotNilaiController::class)->parameters(['bobot' => 'bobot']);
});

Route::post('admin/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])
    ->name('admin.users.reset_password');

Route::post('admin/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])
    ->name('admin.users.reset_password');

// SISWA
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/rapor-saya',        [RaporController::class, 'myForm'])->name('rapor.self.form');
    Route::get('/rapor-saya/lihat',  [RaporController::class, 'myShow'])->name('rapor.self.show');
    Route::get('/rapor-saya/pdf',    [RaporController::class, 'myPdf'])->name('rapor.self.pdf');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // ADD: route ganti password pertama (wajib saat pertama login)
    Route::get('/password/change-first', [FirstPasswordChangeController::class, 'create'])
        ->name('password.change.form');
    Route::post('/password/change-first', [FirstPasswordChangeController::class, 'store'])
        ->name('password.change.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminPoliController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Pasien\PoliController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profil/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('admin.dashboard');

    Route::resource('polis', AdminPoliController::class)->except('show');
    Route::resource('dokter', DokterController::class)->except('show');
    Route::resource('pasien', PasienController::class)->except('show');
    Route::resource('obat', ObatController::class);

    Route::get('/dokter/export/pdf', [ExportController::class, 'dokterPdf'])->name('dokter.export.pdf');
    Route::get('/dokter/export/excel', [ExportController::class, 'dokterExcel'])->name('dokter.export.excel');
    Route::get('/pasien/export/pdf', [ExportController::class, 'pasienPdf'])->name('pasien.export.pdf');
    Route::get('/pasien/export/excel', [ExportController::class, 'pasienExcel'])->name('pasien.export.excel');
    Route::get('/obat/export/pdf', [ExportController::class, 'obatPdf'])->name('obat.export.pdf');
    Route::get('/obat/export/excel', [ExportController::class, 'obatExcel'])->name('obat.export.excel');
});

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dokter.dashboard');

    Route::resource('jadwal-periksa', JadwalPeriksaController::class);
});

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::get('/dashboard', function () {
        return view('pasien.dashboard');
    })->name('pasien.dashboard');

    Route::get('/daftar', [PoliController::class, 'get'])->name('pasien.daftar');
    Route::post('/daftar', [PoliController::class, 'submit'])->name('pasien.daftar.submit');
    Route::get('/riwayat-pendaftaran', [PoliController::class, 'history'])->name('pasien.riwayat');
});

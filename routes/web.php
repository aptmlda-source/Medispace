<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetailPemeriksaanController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\KategoriObatController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\ObatDiberikanController;
use App\Http\Controllers\ObatMasukController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RayonController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SiswaPortalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [PageController::class, 'home'])->name('home');

// autentikasi
Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [UserController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [UserController::class, 'login'])->name('login.proses');
    Route::get('/register', [UserController::class, 'showRegister'])->name('register');
    Route::post('/register', [UserController::class, 'register'])->name('register.proses');
});
Route::post('/keluar', [UserController::class, 'logout'])->middleware('auth')->name('logout');

// setelah login
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Ruang Siswa
    Route::middleware('role:siswa')->prefix('ruang-siswa')->name('ruang_siswa.')->group(function (): void {
        Route::get('/riwayat', [SiswaPortalController::class, 'riwayat'])->name('riwayat');
        Route::post('/kunjungan', [SiswaPortalController::class, 'storeKunjungan'])->name('kunjungan.store');
        Route::get('/bmi', [SiswaPortalController::class, 'bmi'])->name('bmi');
        Route::get('/pola-makan', [SiswaPortalController::class, 'makan'])->name('makan');
    });

    // Akses Admin dan Petugas UKS
    Route::middleware('role:admin,petugas')->group(function (): void {

        Route::resource('kategori_obat', KategoriObatController::class)->except(['show']);
        Route::resource('obat', ObatController::class)->except(['show']);
        Route::resource('kunjungan', KunjunganController::class)->except(['create', 'store'])->whereNumber('kunjungan');
        Route::resource('detail_pemeriksaan', DetailPemeriksaanController::class);
        Route::resource('obat_masuk', ObatMasukController::class)->only(['store', 'edit', 'update', 'destroy'])->whereNumber('obat_masuk');
        Route::resource('obat_diberikan', ObatDiberikanController::class)->only(['store', 'destroy'])->whereNumber('obat_diberikan');

        // Laporan & Export PDF / Excel
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

        Route::get('/export/obat/pdf', [ExportController::class, 'obatPdf'])->name('export.obat.pdf');
        Route::get('/export/obat/excel', [ExportController::class, 'obatExcel'])->name('export.obat.excel');
        Route::get('/export/kunjungan/pdf', [ExportController::class, 'kunjunganPdf'])->name('export.kunjungan.pdf');
        Route::get('/export/kunjungan/excel', [ExportController::class, 'kunjunganExcel'])->name('export.kunjungan.excel');
    });

    // Khusus Admin
    Route::middleware('role:admin')->group(function (): void {
        Route::resource('rayon', RayonController::class)->except(['show']);
        Route::resource('kelas', KelasController::class)->except(['show']);
        Route::resource('siswa', SiswaController::class)->except(['show']);
        Route::get('/export/siswa/pdf', [ExportController::class, 'siswaPdf'])->name('export.siswa.pdf');
        Route::get('/export/siswa/excel', [ExportController::class, 'siswaExcel'])->name('export.siswa.excel');
        Route::resource('petugas', PetugasController::class)->except(['show']);
    });
});

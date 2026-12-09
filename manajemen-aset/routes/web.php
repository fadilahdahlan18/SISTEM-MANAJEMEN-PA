<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanPortalController;
use App\Http\Controllers\KategoriAsetController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LokasiAsetController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isManajemen()
            ? redirect()->route('dashboard')
            : redirect()->route('karyawan.dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Shared authenticated routes (Manajemen & Karyawan)
    Route::get('/karyawan/dashboard', [DashboardController::class, 'karyawanIndex'])->name('karyawan.dashboard');
    Route::get('/karyawan/data-aset', [KaryawanPortalController::class, 'asetIndex'])->name('karyawan.aset.index');
    Route::get('/karyawan/scan-qr', [KaryawanPortalController::class, 'scanQr'])->name('karyawan.scan');
    Route::get('/karyawan/pengajuan-layanan', [KaryawanPortalController::class, 'layananIndex'])->name('karyawan.layanan.index');
    Route::post('/karyawan/pengajuan-layanan/kerusakan', [KaryawanPortalController::class, 'storeDamageReport'])->name('karyawan.layanan.kerusakan.store');
    Route::post('/karyawan/pengajuan-layanan/permintaan', [KaryawanPortalController::class, 'storeServiceRequest'])->name('karyawan.layanan.permintaan.store');
    Route::get('/aset/{aset}', [AsetController::class, 'show'])->whereNumber('aset')->name('aset.show');
    Route::get('/qr-aset/scan-lookup', [AsetController::class, 'qrLookup'])->name('qr.lookup');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Manajemen-only routes
    Route::middleware('role:manajemen')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Aset
        Route::get('/aset', [AsetController::class, 'index'])->name('aset.index');
        Route::get('/aset/tambah', [AsetController::class, 'create'])->name('aset.create');
        Route::post('/aset', [AsetController::class, 'store'])->name('aset.store');
        Route::get('/aset/{aset}/edit', [AsetController::class, 'edit'])->whereNumber('aset')->name('aset.edit');
        Route::put('/aset/{aset}', [AsetController::class, 'update'])->whereNumber('aset')->name('aset.update');
        Route::delete('/aset/{aset}', [AsetController::class, 'destroy'])->whereNumber('aset')->name('aset.destroy');

        // QR Code Aset
        Route::get('/qr-aset', [AsetController::class, 'qrIndex'])->name('qr.index');
        Route::get('/qr-aset/{aset}/download', [AsetController::class, 'qrDownload'])->whereNumber('aset')->name('qr.download');
        Route::get('/qr-aset/{aset}/label', [AsetController::class, 'qrLabel'])->whereNumber('aset')->name('qr.label');

        // Riwayat Aset (Rangkuman & Retensi Aset)
        Route::get('/riwayat-aset', [AsetController::class, 'history'])->name('riwayat-aset.index');
        Route::patch('/riwayat-aset/retensi', [AsetController::class, 'updateRetention'])->name('riwayat-aset.retensi');
        Route::post('/riwayat-aset/bersihkan', [AsetController::class, 'cleanupExpired'])->name('riwayat-aset.cleanup');

        // Pemeliharaan
        Route::get('/pemeliharaan', [MaintenanceController::class, 'index'])->name('maintenance.index');
        Route::post('/pemeliharaan', [MaintenanceController::class, 'store'])->name('maintenance.store');
        Route::patch('/pemeliharaan/{maintenance}/status', [MaintenanceController::class, 'updateStatus'])->name('maintenance.update-status');

        // Kategori
        Route::get('/kategori', [KategoriAsetController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [KategoriAsetController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{kategori}', [KategoriAsetController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{kategori}', [KategoriAsetController::class, 'destroy'])->name('kategori.destroy');

        // Pengadaan
        Route::get('/pengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
        Route::post('/pengadaan', [PengadaanController::class, 'store'])->name('pengadaan.store');
        Route::put('/pengadaan/{pengadaan}', [PengadaanController::class, 'update'])->name('pengadaan.update');
        Route::patch('/pengadaan/{pengadaan}/status', [PengadaanController::class, 'updateStatus'])->name('pengadaan.update-status');

        // Pembelian
        Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
        Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
        Route::put('/pembelian/{pembelian}', [PembelianController::class, 'update'])->name('pembelian.update');
        Route::delete('/pembelian/{pembelian}', [PembelianController::class, 'destroy'])->name('pembelian.destroy');
        Route::get('/pembelian/{pembelian}/bukti', [PembelianController::class, 'downloadBukti'])->name('pembelian.bukti');

        // Lokasi Aset
        Route::get('/lokasi', [LokasiAsetController::class, 'index'])->name('lokasi.index');
        Route::post('/lokasi', [LokasiAsetController::class, 'store'])->name('lokasi.store');
        Route::put('/lokasi/{lokasi}', [LokasiAsetController::class, 'update'])->name('lokasi.update');
        Route::delete('/lokasi/{lokasi}', [LokasiAsetController::class, 'destroy'])->name('lokasi.destroy');

        // Data Pemasok
        Route::get('/pemasok', [PemasokController::class, 'index'])->name('pemasok.index');
        Route::post('/pemasok', [PemasokController::class, 'store'])->name('pemasok.store');
        Route::put('/pemasok/{pemasok}', [PemasokController::class, 'update'])->name('pemasok.update');
        Route::delete('/pemasok/{pemasok}', [PemasokController::class, 'destroy'])->name('pemasok.destroy');

        // Laporan, Kelola Profil Pengguna, & Pengaturan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::post('/profil/pengguna', [ProfileController::class, 'storeUser'])->name('users.store');
        Route::put('/profil/pengguna/{targetUser}', [ProfileController::class, 'updateUser'])->name('users.update');
        Route::delete('/profil/pengguna/{targetUser}', [ProfileController::class, 'destroyUser'])->name('users.destroy');
        Route::get('/pengaturan', [ProfileController::class, 'settings'])->name('settings.index');
    });
});

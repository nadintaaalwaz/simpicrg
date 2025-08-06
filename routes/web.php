<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardKaryawanController;
use App\Http\Controllers\PresensiKaryawanController;
use App\Http\Controllers\DashboardSuperAdminController;
use App\Http\Controllers\PresensiHarianController;
use App\Http\Controllers\PresensiKegiatanController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\HariLiburController;
use App\Http\Controllers\PengajuanController;

Route::get('/', function () {
    return view('welcome');
});

#Login
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

#Register
Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

#Dashboard Karyawan
Route::get('/dashboard-karyawan', [DashboardKaryawanController::class, 'index'])->name('dashboard.dashboard_karyawan');

#Presensi Karyawan 
Route::get('/dashboard/presensi', [PresensiKaryawanController::class, 'index'])->name('presensi.index');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

#Presensi Masuk
Route::get('/dashboard/presensi/masuk', function () {
    return view('dashboard.presensi-masuk');
})->name('presensi.masuk');

// Proses simpan presensi masuk
Route::post('/dashboard/presensi/masuk/store', [PresensiHarianController::class, 'storeMasuk'])->name('presensi.storeMasuk');
Route::get('/presensi/cek-masuk', [PresensiHarianController::class, 'cekPresensiMasuk'])->name('presensi.cekMasuk');

#Presensi Kegiatan
Route::get('/presensi-kegiatan', function () {
    return view('dashboard.presensi-kegiatan');
})->name('presensi.kegiatan');

// Simpan data presensi kegiatan
Route::post('/presensi-kegiatan', [PresensiKegiatanController::class, 'store'])->name('presensi.kegiatan.store');

# Presensi Keluar
Route::get('/presensi-keluar', [PresensiHarianController::class, 'formKeluar'])->name('presensi.keluar');
Route::post('/presensi-keluar', [PresensiHarianController::class, 'storeKeluar'])->name('presensi.storeKeluar');
Route::get('/presensi/cek-keluar', [PresensiHarianController::class, 'cekPresensiKeluar'])->name('presensi.cekKeluar');

#Form Riwayat
Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');

#Profil
Route::get('/profile', [DashboardKaryawanController::class, 'profile'])->name('profile');
Route::put('/profile/update', [DashboardKaryawanController::class, 'updateProfile'])->name('profile.update');

#Halaman Form Pengajuan
Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/pengajuan-karyawan', [PengajuanController::class, 'index'])->name('pengajuan-karyawan');
    Route::post('/pengajuan-karyawan/store', [PengajuanController::class, 'store'])->name('pengajuan.store');
});


#Dashboard Super Admin
Route::get('/dashboard-superadmin', [DashboardSuperAdminController::class, 'index'])->name('dashboard.superadmin');
Route::delete('/dashboard/superadmin/hari-libur/{id}', [DashboardSuperAdminController::class, 'destroy'])->name('superadmin.hari_libur.destroy');
Route::post('/superadmin/hari-libur', [HariLiburController::class, 'store'])->name('superadmin.hari_libur.store');



#Pengajuan SuperAdmin
Route::get('/superadmin/pengajuan', [PengajuanController::class, 'indexSuperadmin'])->name('superadmin.pengajuan');
// web.php
Route::post('/pengajuan/update-status', [PengajuanController::class, 'updateStatus'])->name('pengajuan.updateStatus');


#monitoring superadmin
Route::get('/superadmin/monitoring', [MonitoringController::class, 'index'])->name('superadmin.monitoring');

// Grup untuk semua role yang sudah login
Route::prefix('superadmin')->middleware(['auth'])->group(function () {
    // Bisa diakses admin dan superadmin
    Route::get('/user-management', [UserManagementController::class, 'index'])->name('superadmin.user.management');
});

// Grup khusus untuk superadmin saja
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin,admin')->group(function () {
    Route::get('/user/create', [UserManagementController::class, 'create'])->name('superadmin.user.create');
    Route::post('/user/store', [UserManagementController::class, 'store'])->name('superadmin.user.store');
    Route::get('/user/{user}/edit', [UserManagementController::class, 'edit'])->name('superadmin.user.edit');
    Route::put('/user/{user}', [UserManagementController::class, 'update'])->name('superadmin.user.update');
});

Route::middleware(['auth', 'role:superadmin,admin'])->group(function () {
    Route::delete('/superadmin/user/{user}', [UserManagementController::class, 'destroy'])->name('superadmin.user.destroy');
});

Route::get('/dashboard-superadmin', [DashboardSuperAdminController::class, 'index'])
     ->name('dashboard.superadmin');

Route::get('/check-email', function (\Illuminate\Http\Request $request) {
    $exists = \App\Models\User::where('email', $request->email)->exists();
    return response()->json(['exists' => $exists]);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/riwayat/pdf', [RiwayatController::class, 'generatePDF'])->name('riwayat.pdf');
    Route::get('/rekap-formal/{userId}/{year}/{month}', [App\Http\Controllers\RiwayatController::class, 'generateFormalPDF'])->name('rekap.formal.pdf');
});

Route::get('/superadmin/monitoring/pdf', [MonitoringController::class, 'exportPdf'])->name('superadmin.monitoring.pdf');
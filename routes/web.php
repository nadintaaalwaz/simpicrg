<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PresensiKaryawanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'loginSubmit']);

Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);
Route::get('/dashboard-karyawan', [DashboardController::class, 'index'])->name('dashboard.karyawan');
Route::get('/dashboard/presensi', [PresensiKaryawanController::class, 'index'])->name('presensi.index');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard/presensi/masuk', function () {
    return view('dashboard.presensi-masuk');
})->name('presensi.masuk');
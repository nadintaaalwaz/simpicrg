<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PresensiHarian;
use App\Models\PresensiKegiatan;

class MonitoringController extends Controller
{
    /**
     * Menampilkan halaman monitoring dengan data presensi harian dan kegiatan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // --- Mengambil Data Presensi Harian dengan Relasi (Eager Loading) ---
        // Ini akan mengambil presensi harian, beserta data user dan divisi terkait
        $presensiHarian = PresensiHarian::with('user.division')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->get();

        // --- Mengambil Data Presensi Kegiatan dengan Relasi (Eager Loading) ---
        // Ini akan mengambil presensi kegiatan, beserta data user dan divisi terkait
        $presensiKegiatan = PresensiKegiatan::with('user.division')
            ->orderBy('tanggal', 'desc')
            ->orderBy('waktu_kegiatan', 'desc')
            ->get();

        // Mengirim kedua data ke view
        return view('dashboard.superadmin-monitoring', [
            'presensiHarian' => $presensiHarian,
            'presensiKegiatan' => $presensiKegiatan
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\PresensiHarian;

class DashboardKaryawanController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $userId = $user->id_user; // pastikan kolom ini memang ada
        $today = now()->format('Y-m-d');

        $presensi = PresensiHarian::where('id_user', $userId)
                        ->whereDate('tanggal', $today)
                        ->first();

        $nama = $user->nama;

        return view('dashboard.dashboard_karyawan', compact('presensi', 'nama'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\PresensiHarian;
use App\Models\PresensiKegiatan;

class RiwayatController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $presensiHarian = PresensiHarian::with('user.division') // ✅ Ganti 'divisi' jadi 'division'
            ->where('id_user', $user->id_user)
            ->orderByDesc('tanggal')
            ->get();

        $presensiKegiatan = PresensiKegiatan::with('user.division') // ✅ Ganti 'divisi' jadi 'division'
            ->where('id_user', $user->id_user)
            ->orderByDesc('tanggal')
            ->get();

        return view('dashboard.riwayat', compact('presensiHarian', 'presensiKegiatan'));
    }
}

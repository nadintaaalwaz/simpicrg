<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PresensiKegiatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PresensiKegiatanController extends Controller
{
    public function index()
    {
        return view('dashboard.presensi-kegiatan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'deskripsi_kegiatan' => 'required',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $tanggalHariIni = Carbon::now('Asia/Jakarta')->toDateString();
        $idUser = Auth::user()->id_user;

        $fotoPath = $request->file('foto')->store('presensi_kegiatan', 'public');

        PresensiKegiatan::create([
            'id_user' => $idUser,
            'tanggal' => $tanggalHariIni,
            'deskripsi_kegiatan' => $request->deskripsi_kegiatan,
            'foto' => $fotoPath,
             'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'jam_wib' => Carbon::now('Asia/Jakarta')->format('l, d-m-Y H:i:s') . ' WIB',
            'waktu_kegiatan' => Carbon::now('Asia/Jakarta')->format('H:i'),
        ]);

        return response("<script>alert('Presensi kegiatan berhasil!'); window.location.href = '".route('dashboard.dashboard_karyawan')."';</script>");
    }
}

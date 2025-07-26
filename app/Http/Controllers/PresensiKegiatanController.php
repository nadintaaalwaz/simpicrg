<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PresensiKegiatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PresensiKegiatanController extends Controller
{
    // Menampilkan halaman form presensi kegiatan
    public function index()
    {
        return view('dashboard.presensi-kegiatan');
    }

    // Menyimpan data presensi kegiatan ke database
    public function store(Request $request)
    {
        // ✅ Foto sekarang wajib diisi
        $request->validate([
            'deskripsi_kegiatan' => 'required',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $tanggalHariIni = Carbon::now('Asia/Jakarta')->toDateString();
        $idUser = Auth::user()->id_user;

        // ✅ Cek apakah sudah presensi kegiatan hari ini
        $cekPresensiKegiatan = PresensiKegiatan::where('id_user', $idUser)
            ->where('tanggal', $tanggalHariIni)
            ->exists();

        if ($cekPresensiKegiatan) {
            return back()->withErrors(['msg' => 'Anda sudah melakukan presensi kegiatan hari ini.']);
        }

        // ✅ Upload foto
        $fotoPath = $request->file('foto')->store('presensi_kegiatan', 'public');

        // ✅ Simpan data ke DB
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

        return redirect()->route('dashboard.dashboard_karyawan')->with('success', 'Presensi kegiatan berhasil dikirim.');
    }
}

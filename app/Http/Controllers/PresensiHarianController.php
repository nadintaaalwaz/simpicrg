<?php

namespace App\Http\Controllers;

use App\Models\PresensiHarian;
use App\Models\HariLibur;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class PresensiHarianController extends Controller
{
    public function storeMasuk(Request $request)
    {
        $user = Auth::user();
        $tanggalHariIni = Carbon::now()->toDateString();

        // ❌ Cek Hari Libur
        if (HariLibur::where('tanggal', $tanggalHariIni)->exists()) {
            return back()->withErrors(['msg' => 'Hari ini adalah hari libur.']);
        }

        // ❌ Cek Apakah Sudah Presensi Masuk
        $sudahPresensi = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->exists();

        if ($sudahPresensi) {
            return back()->withErrors(['msg' => 'Anda sudah melakukan presensi masuk hari ini.']);
        }

        // ✅ Validasi foto
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = $request->file('foto');
        $fotoPath = $foto->store('foto_masuk', 'public');

        // ✅ Tentukan status kehadiran
        $jamSekarang = Carbon::now('Asia/Jakarta');
        $batasTelat = Carbon::createFromTime(8, 0, 0); // jam 08:00
        $status = $jamSekarang->gt($batasTelat) ? 'Terlambat' : 'Hadir';

        PresensiHarian::create([
            'id_user' => $user->id_user,
            'tanggal' => $tanggalHariIni,
            'jam_masuk' => $jamSekarang,
            'foto_masuk' => $fotoPath,
            'status_kehadiran' => $status,
        ]);

        return redirect()->route('dashboard.dashboard_karyawan')->with('success', 'Presensi masuk berhasil');
    }

    public function formKeluar()
    {
        return view('dashboard.presensi-keluar');
    }

    public function storeKeluar(Request $request)
    {
        $user = Auth::user();
        $tanggalHariIni = Carbon::now()->toDateString();

        // ✅ Validasi apakah user sudah presensi masuk
        $presensi = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->first();

        // ✅ Baris ini untuk cegah error jika data tidak ditemukan
        if (!$presensi) {
            return back()->withErrors(['msg' => 'Anda belum melakukan presensi masuk hari ini.']);
        }

        // ✅ Cegah presensi keluar ganda
        if ($presensi->jam_keluar !== null) {
            return back()->withErrors(['msg' => 'Anda sudah melakukan presensi keluar hari ini.']);
        }

        // ✅ Validasi & simpan foto keluar
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = $request->file('foto');
        $fotoPath = $foto->store('foto_keluar', 'public');

        // ✅ Simpan jam keluar
        $presensi->jam_keluar = Carbon::now('Asia/Jakarta');
        $presensi->foto_keluar = $fotoPath;
        $presensi->save();

        return redirect()->route('dashboard.dashboard_karyawan')->with('success', 'Presensi keluar berhasil');
    }
}

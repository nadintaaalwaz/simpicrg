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

        // Cek Hari Libur
        if (HariLibur::where('tanggal', $tanggalHariIni)->exists()) {
            return back()->withErrors(['msg' => 'Hari ini adalah hari libur.']);
        }

        // Cek Apakah Sudah Presensi Masuk
        $sudahPresensi = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->exists();

        if ($sudahPresensi) {
            return back()->withErrors(['msg' => 'Anda sudah melakukan presensi masuk hari ini.']);
        }

        // ✅ Validasi foto base64
        $request->validate([
            'foto_masuk' => 'required|string'
        ]);

        // ✅ Proses base64 jadi file .png
        $base64Image = $request->input('foto_masuk');

        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
            $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
            $type = strtolower($type[1]); // jpg, png, etc.

            if (!in_array($type, ['jpg', 'jpeg', 'png'])) {
                return back()->withErrors(['msg' => 'Format gambar tidak didukung.']);
            }

            $base64Image = base64_decode($base64Image);
            if ($base64Image === false) {
                return back()->withErrors(['msg' => 'Gagal decode gambar.']);
            }
        } else {
            return back()->withErrors(['msg' => 'Format foto tidak valid.']);
        }

        // Simpan file ke storage
        $filename = 'foto_masuk_' . uniqid() . '.' . $type;
        $path = storage_path('app/public/foto_masuk/' . $filename);
        file_put_contents($path, $base64Image);
        $fotoPath = 'foto_masuk/' . $filename;

        // Tentukan status kehadiran
        $jamSekarang = Carbon::now('Asia/Jakarta');
        $batasTelat = Carbon::createFromTime(7, 30, 0, 'Asia/Jakarta');
        $status = $jamSekarang->gt($batasTelat) ? 'Terlambat' : 'Hadir';

        // Simpan presensi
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

        // Cek apakah user sudah presensi masuk
        $presensi = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->first();

        if (!$presensi) {
            return back()->withErrors(['msg' => 'Anda belum melakukan presensi masuk hari ini.']);
        }

        if ($presensi->jam_keluar !== null) {
            return back()->withErrors(['msg' => 'Anda sudah melakukan presensi keluar hari ini.']);
        }

        // ✅ Validasi input base64
        $request->validate([
            'foto_keluar' => 'required|string'
        ]);

        $base64Image = $request->input('foto_keluar');

        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
            $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
            $type = strtolower($type[1]);

            if (!in_array($type, ['jpg', 'jpeg', 'png'])) {
                return back()->withErrors(['msg' => 'Format gambar tidak didukung.']);
            }

            $base64Image = base64_decode($base64Image);
            if ($base64Image === false) {
                return back()->withErrors(['msg' => 'Gagal decode gambar.']);
            }
        } else {
            return back()->withErrors(['msg' => 'Format foto tidak valid.']);
        }

        // Simpan file foto
        $filename = 'foto_keluar_' . uniqid() . '.' . $type;
        $path = storage_path('app/public/foto_keluar/' . $filename);
        file_put_contents($path, $base64Image);
        $fotoPath = 'foto_keluar/' . $filename;

        // Simpan presensi keluar
        $presensi->jam_keluar = Carbon::now('Asia/Jakarta');
        $presensi->foto_keluar = $fotoPath;
        $presensi->save();

        return redirect()->route('dashboard.dashboard_karyawan')->with('success', 'Presensi keluar berhasil');
    }

}

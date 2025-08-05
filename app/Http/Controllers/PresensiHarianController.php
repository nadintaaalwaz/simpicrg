<?php

namespace App\Http\Controllers;

use App\Models\PresensiHarian;
use App\Models\HariLibur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // <-- DITAMBAHKAN
use Illuminate\Support\Carbon;

class PresensiHarianController extends Controller
{
    public function storeMasuk(Request $request)
    {
        $user = Auth::user();
        $tanggalHariIni = Carbon::now()->toDateString();

        if (Carbon::now()->isSunday()) {
        // Jika hari ini adalah Minggu, kembalikan dengan pesan error
            return back()->withErrors(['msg' => 'Tidak bisa melakukan presensi pada hari Minggu.']);
        }
        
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

        $request->validate([
            'foto_masuk' => 'required|string'
        ]);

        $base64Image = $request->input('foto_masuk');

        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
            $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
            $type = strtolower($type[1]);

            if (!in_array($type, ['jpg', 'jpeg', 'png'])) {
                return back()->withErrors(['msg' => 'Format gambar tidak didukung.']);
            }

            $imageData = base64_decode($base64Image);
            if ($imageData === false) {
                return back()->withErrors(['msg' => 'Gagal decode gambar.']);
            }
        } else {
            return back()->withErrors(['msg' => 'Format foto tidak valid.']);
        }

        // === PERBAIKAN DI SINI ===
        // Simpan file ke storage menggunakan fasad Storage
        $filename = 'foto_masuk_' . uniqid() . '.' . $type;
        $fotoPath = 'foto_masuk/' . $filename; // Path relatif untuk disimpan di database
        
        // Perintah ini akan otomatis membuat folder 'foto_masuk' jika belum ada
        Storage::disk('public')->put($fotoPath, $imageData);
        // =========================

        // Tentukan status kehadiran
        $jamSekarang = Carbon::now('Asia/Jakarta');
        $batasTelat = Carbon::createFromTime(8, 00, 0, 'Asia/Jakarta');
        $status = $jamSekarang->gt($batasTelat) ? 'Terlambat' : 'Hadir';

        PresensiHarian::create([
            'id_user' => $user->id_user,
            'tanggal' => $tanggalHariIni,
            'jam_masuk' => $jamSekarang,
            'foto_masuk' => $fotoPath,
            'status_kehadiran' => $status,
        ]);

        return response("<script>alert('Presensi masuk berhasil!'); window.location.href = '".route('dashboard.dashboard_karyawan')."';</script>");
    }
    public function cekPresensiMasuk()
    {
        $user = Auth::user();
        $tanggalHariIni = Carbon::now()->toDateString();

        $sudahPresensi = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->exists();

        if ($sudahPresensi) {
            return redirect()->route('presensi.index')->with('success', 'Anda sudah melakukan presensi masuk hari ini');
        } else {
            return redirect()->route('presensi.masuk')->with('success', 'Silakan lakukan presensi masuk sekarang');
        }
    }

    public function formKeluar()
    {
        return view('dashboard.presensi-keluar');
    }

    public function storeKeluar(Request $request)
    {
        $user = Auth::user();
        $tanggalHariIni = Carbon::now()->toDateString();

        $presensi = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->first();

        if (!$presensi) {
            return back()->withErrors(['msg' => 'Anda belum melakukan presensi masuk hari ini.']);
        }

        if ($presensi->jam_keluar !== null) {
            return back()->withErrors(['msg' => 'Anda sudah melakukan presensi keluar hari ini.']);
        }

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

            $imageData = base64_decode($base64Image);
            if ($imageData === false) {
                return back()->withErrors(['msg' => 'Gagal decode gambar.']);
            }
        } else {
            return back()->withErrors(['msg' => 'Format foto tidak valid.']);
        }

        // === PERBAIKAN DI SINI ===
        // Simpan file foto menggunakan fasad Storage
        $filename = 'foto_keluar_' . uniqid() . '.' . $type;
        $fotoPath = 'foto_keluar/' . $filename; // Path relatif untuk disimpan di database
        
        // Perintah ini akan otomatis membuat folder 'foto_keluar' jika belum ada
        Storage::disk('public')->put($fotoPath, $imageData);
        // =========================

        // Simpan presensi keluar
        $presensi->jam_keluar = Carbon::now('Asia/Jakarta');
        $presensi->foto_keluar = $fotoPath;
        $presensi->save();

        return response("<script>alert('Presensi keluar berhasil!'); window.location.href = '".route('dashboard.dashboard_karyawan')."';</script>");
    }
    public function cekPresensiKeluar()
    {
        $user = Auth::user();
        $tanggalHariIni = Carbon::now()->toDateString();

        $presensi = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->first();

        if ($presensi && $presensi->jam_keluar) {
            // Sudah presensi keluar
            return redirect()->route('presensi.index')->with('success', 'Anda sudah melakukan presensi keluar hari ini');
        } elseif ($presensi && !$presensi->jam_keluar) {
            // Belum presensi keluar
            return redirect()->route('presensi.keluar')->with('success', 'Silakan lakukan presensi keluar sekarang');
        } else {
            // Belum presensi masuk
            return redirect()->route('presensi.index')->with('error', 'Anda belum melakukan presensi masuk hari ini');
        }
    }
}
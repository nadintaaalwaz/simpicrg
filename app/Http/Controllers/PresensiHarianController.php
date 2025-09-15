<?php

namespace App\Http\Controllers;

use App\Models\PresensiHarian;
use App\Models\HariLibur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod; // <-- untuk loop tanggal

class PresensiHarianController extends Controller
{
    /**
     * Isi "Tidak Hadir" HANYA untuk KEMARIN (bukan hari ini),
     * skip weekend & hari libur. Dipanggil saat ada event (mis. presensi/dash).
     */
    private function cekDanSetTidakHadir()
    {
        $tz = 'Asia/Jakarta';
        $today = Carbon::now($tz)->startOfDay();
        $targetDate = $today->copy()->subDay(); // KEMARIN

        // Skip jika kemarin weekend/holiday
        if ($targetDate->isWeekend()) return;

        $isHoliday = HariLibur::whereDate('tanggal', $targetDate->toDateString())->exists();
        if ($isHoliday) return;

        $allKaryawan = User::where('role', 'karyawan')->get();

        foreach ($allKaryawan as $karyawan) {
            $ada = PresensiHarian::where('id_user', $karyawan->id_user)
                ->whereDate('tanggal', $targetDate->toDateString())
                ->exists();

            if (!$ada) {
                PresensiHarian::create([
                    'id_user' => $karyawan->id_user,
                    'tanggal' => $targetDate->toDateString(),
                    'status_kehadiran' => 'Tidak Hadir',
                ]);
            }
        }
    }

    /**
     * Backfill "Tidak Hadir" untuk USER tertentu dari awal bulan sampai KEMARIN.
     * Dipakai saat dashboard dibuka supaya data selalu rapi tanpa scheduler.
     */
    public function refreshTidakHadirOnOpenForUser($id_user, ?string $from = null, ?string $to = null)
    {
        $tz = 'Asia/Jakarta';
        $now = Carbon::now($tz);
        $fromDate = $from ? Carbon::parse($from, $tz)->startOfDay() : $now->copy()->startOfMonth();
        $toDate   = $to   ? Carbon::parse($to,   $tz)->startOfDay() : $now->copy()->subDay();

        if ($toDate->lt($fromDate)) return;

        $liburDates = HariLibur::whereBetween('tanggal', [$fromDate->toDateString(), $toDate->toDateString()])
            ->pluck('tanggal')->map(fn($d) => Carbon::parse($d, $tz)->toDateString())->toArray();

        foreach (CarbonPeriod::create($fromDate, $toDate) as $date) {
            $d = $date->toDateString();
            if ($date->isWeekend() || in_array($d, $liburDates)) continue;

            $exists = PresensiHarian::where('id_user', $id_user)->whereDate('tanggal', $d)->exists();
            if (!$exists) {
                PresensiHarian::create([
                    'id_user' => $id_user,
                    'tanggal' => $d,
                    'status_kehadiran' => 'Tidak Hadir',
                ]);
            }
        }
    }

    /**
     * Versi backfill untuk SEMUA karyawan (opsional untuk dashboard superadmin).
     */
    public function refreshTidakHadirOnOpenForAllUsers(?string $from = null, ?string $to = null)
    {
        $karyawans = User::where('role', 'karyawan')->pluck('id_user');
        foreach ($karyawans as $id) {
            $this->refreshTidakHadirOnOpenForUser($id, $from, $to);
        }
    }

    public function storeMasuk(Request $request)
    {
        // Backfill otomatis (kemarin & hari-hari sebelumnya), bukan hari ini
        $this->cekDanSetTidakHadir();

        $tz = 'Asia/Jakarta';
        $user = Auth::user();
        $tanggalHariIni = Carbon::now($tz)->toDateString();

        if (Carbon::now($tz)->isSunday()) {
            return back()->withErrors(['msg' => 'Tidak bisa melakukan presensi pada hari Minggu.']);
        }

        if (HariLibur::where('tanggal', $tanggalHariIni)->exists()) {
            return back()->withErrors(['msg' => 'Hari ini adalah hari libur.']);
        }

        // ✅ Fix: cek "sudah presensi masuk" HANYA jika jam_masuk sudah terisi
        $sudahPresensiMasuk = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->whereNotNull('jam_masuk')
            ->exists();

        if ($sudahPresensiMasuk) {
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

        $filename = 'foto_masuk_' . uniqid() . '.' . $type;
        $fotoPath = 'foto_masuk/' . $filename;
        Storage::disk('public')->put($fotoPath, $imageData);

        $jamSekarang = Carbon::now($tz);
        $batasTelat = Carbon::createFromTime(7, 30, 0, $tz);
        $status = $jamSekarang->gt($batasTelat) ? 'Terlambat' : 'Hadir';

        // Update record (kalau sebelumnya "Tidak Hadir" untuk hari ini), atau buat baru
        PresensiHarian::updateOrCreate(
            ['id_user' => $user->id_user, 'tanggal' => $tanggalHariIni],
            [
                'jam_masuk' => $jamSekarang,
                'foto_masuk' => $fotoPath,
                'status_kehadiran' => $status,
            ]
        );

        return response("<script>alert('Presensi masuk berhasil!'); window.location.href = '".route('dashboard.dashboard_karyawan')."';</script>");
    }

    public function cekPresensiMasuk()
    {
        $tz = 'Asia/Jakarta';
        $user = Auth::user();
        $tanggalHariIni = Carbon::now($tz)->toDateString();

        // ✅ Fix: cek hanya jika jam_masuk terisi
        $sudahPresensiMasuk = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->whereNotNull('jam_masuk')
            ->exists();

        if ($sudahPresensiMasuk) {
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
        // Backfill otomatis (kemarin & sebelumnya)
        $this->cekDanSetTidakHadir();

        $tz = 'Asia/Jakarta';
        $user = Auth::user();
        $tanggalHariIni = Carbon::now($tz)->toDateString();

        $presensi = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->first();

        // ✅ Fix: harus sudah presensi masuk dulu (jam_masuk != null)
        if (!$presensi || $presensi->jam_masuk === null) {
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

        $filename = 'foto_keluar_' . uniqid() . '.' . $type;
        $fotoPath = 'foto_keluar/' . $filename;
        Storage::disk('public')->put($fotoPath, $imageData);

        $presensi->jam_keluar = Carbon::now($tz);
        $presensi->foto_keluar = $fotoPath;
        $presensi->save();

        return response("<script>alert('Presensi keluar berhasil!'); window.location.href = '".route('dashboard.dashboard_karyawan')."';</script>");
    }

    public function cekPresensiKeluar()
    {
        $tz = 'Asia/Jakarta';
        $user = Auth::user();
        $tanggalHariIni = Carbon::now($tz)->toDateString();

        $presensi = PresensiHarian::where('id_user', $user->id_user)
            ->where('tanggal', $tanggalHariIni)
            ->first();

        // ✅ Fix: bedakan kondisi jam_masuk
        if ($presensi && $presensi->jam_masuk && $presensi->jam_keluar) {
            return redirect()->route('presensi.index')->with('success', 'Anda sudah melakukan presensi keluar hari ini');
        } elseif ($presensi && $presensi->jam_masuk && !$presensi->jam_keluar) {
            return redirect()->route('presensi.keluar')->with('success', 'Silakan lakukan presensi keluar sekarang');
        } else {
            return redirect()->route('presensi.index')->with('error', 'Anda belum melakukan presensi masuk hari ini');
        }
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\User;
use App\Models\PresensiHarian;
use App\Models\HariLibur; 
use App\Models\Pengajuan;

class DashboardKaryawanController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('dashboard.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $user->id_user . ',id_user',
            'password' => 'nullable|string|min:6',
            'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->nama = $validated['nama'];
        $user->email = $validated['email'];

        // Hanya ubah password jika diisi
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        // Proses upload foto baru
        if ($request->hasFile('foto_profile')) {
            // Hapus foto lama jika ada
            if ($user->foto_profile && Storage::exists('public/' . $user->foto_profile)) {
                Storage::delete('public/' . $user->foto_profile);
            }

            // Simpan foto baru
            $path = $request->file('foto_profile')->store('foto_profile', 'public');
            $user->foto_profile = $path;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function riwayat(Request $request)
    {
        $user = Auth::user();
        $periode = $request->get('periode', 'mingguan');

        $query = PresensiHarian::where('id_user', $user->id_user);

        switch ($periode) {
            case 'bulanan':
                $query->whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year);
                break;
            case 'tahunan':
                $query->whereYear('tanggal', now()->year);
                break;
            default: // mingguan
                $query->whereBetween('tanggal', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
        }

        $dataPresensi = $query->orderBy('tanggal', 'asc')->get();
        
        $labels = $dataPresensi->pluck('tanggal')->map(function ($date) {
            return Carbon::parse($date)->translatedFormat('d M');
        });

        $values = $dataPresensi->pluck('status_kehadiran')->map(function () {
            return 1; // Setiap entri dihitung sebagai 1 presensi
        });

        $chartData = [
            'labels' => $labels,
            'datasets' => [[
                'label' => 'Riwayat Presensi',
                'data' => $values,
                'backgroundColor' => 'rgba(96, 0, 0, 0.6)',
                'borderColor' => 'rgba(96, 0, 0, 1)',
                'borderWidth' => 1
            ]]
        ];

        return view('dashboard.riwayat', [
            'chartData' => json_encode($chartData),
            'periode' => $periode,
            'riwayat' => $dataPresensi
        ]);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $today = now()->toDateString();
        
        // Ambil data presensi hari ini
        $presensi = PresensiHarian::where('id_user', $user->id_user)
            ->whereDate('tanggal', $today)
            ->first();

        // Data untuk Chart Rekap Absensi (Bulan Ini)
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $presensiData = PresensiHarian::where('id_user', $user->id_user)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->select('status_kehadiran', DB::raw('count(*) as total'))
            ->groupBy('status_kehadiran')
            ->pluck('total', 'status_kehadiran');
        
        // Gabungkan 'Hadir' dan 'Terlambat'
        $hadirCount = ($presensiData['Hadir'] ?? 0) + ($presensiData['Terlambat'] ?? 0);

        // === LOGIKA BARU UNTUK 'BELUM ABSEN' ===
        $belumAbsenCount = 0;
        $hariIni = Carbon::now();

        // Cek jika hari ini BUKAN Sabtu atau Minggu DAN user belum presensi masuk
        if (!$hariIni->isWeekend() && is_null($presensi)) {
            // Cek juga jika hari ini bukan hari libur nasional
            $isHariLibur = HariLibur::where('tanggal', $today)->exists();
            if (!$isHariLibur) {
                $belumAbsenCount = 1;
            }
        }
        // =====================================

        // Hitung jumlah pengajuan yang sedang aktif di bulan ini dan disetujui
        $cutiCount = Pengajuan::where('user_id', $user->id_user)
            ->where('keterangan', 'Cuti')
            ->where('status', 'Disetujui')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_mulai', [$startDate, $endDate])
                    ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('tanggal_mulai', '<=', $startDate)
                                ->where('tanggal_selesai', '>=', $endDate);
                    });
            })
            ->count();

        $izinCount = Pengajuan::where('user_id', $user->id_user)
            ->where('keterangan', 'Izin')
            ->where('status', 'Disetujui')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_mulai', [$startDate, $endDate])
                    ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('tanggal_mulai', '<=', $startDate)
                                ->where('tanggal_selesai', '>=', $endDate);
                    });
            })
            ->count();

        $sakitCount = Pengajuan::where('user_id', $user->id_user)
            ->where('keterangan', 'Sakit')
            ->where('status', 'Disetujui')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_mulai', [$startDate, $endDate])
                    ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('tanggal_mulai', '<=', $startDate)
                                ->where('tanggal_selesai', '>=', $endDate);
                    });
            })
            ->count();

        // Siapkan data chart
        $chartData = (object)[
            'hadir' => $hadirCount,
            'izin'  => $izinCount,
            'sakit' => $sakitCount,
            'cuti'  => $cutiCount,
            'belum' => $belumAbsenCount,
        ];

        $pengajuans = Pengajuan::with('user') // Tambahkan ini untuk memuat relasi user
                        ->where('user_id', $user->id_user)
                        ->latest()
                        ->take(5)
                        ->get();
                        
        return view('dashboard.dashboard_karyawan', [
            'nama' => $user->nama,
            'presensi' => $presensi,
            'chartData' => $chartData,
            'pengajuan' => $pengajuans,
        ]);
    }
}
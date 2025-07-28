<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\PresensiHarian;
// use App\Models\Pengajuan; // Dimatikan sementara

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
            'password' => 'nullable|string|min:6|confirmed',
            'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->nama = $validated['nama'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        if ($request->hasFile('foto_profile')) {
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

        // Ambil data dari presensi_harian
        $presensiData = PresensiHarian::where('id_user', $user->id_user)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->select('status_kehadiran', DB::raw('count(*) as total'))
            ->groupBy('status_kehadiran')
            ->pluck('total', 'status_kehadiran');
        
        // === PERUBAHAN DI SINI ===
        // Query untuk pengajuan dimatikan sementara
        /* $pengajuanData = Pengajuan::where('id_user', $user->id_user)
            ->where('status', 'Disetujui')
            ->whereBetween('tanggal_mulai', [$startDate, $endDate])
            ->select('jenis_pengajuan', DB::raw('count(*) as total'))
            ->groupBy('jenis_pengajuan')
            ->pluck('total', 'jenis_pengajuan');
        */

        // Gabungkan 'Hadir' dan 'Terlambat'
        $hadirCount = ($presensiData['Hadir'] ?? 0) + ($presensiData['Terlambat'] ?? 0);

        // Siapkan data chart (0 jika tidak ada)
        // Data pengajuan diatur ke 0 untuk sementara
        $chartData = (object)[
            'hadir' => $hadirCount,
            'izin'  => 0,
            'sakit' => 0,
            'cuti'  => 0,
            'belum' => 0,
        ];

        // Ambil 5 pengajuan terakhir (dibuat array kosong sementara)
        $pengajuanTerakhir = [];

        return view('dashboard.dashboard_karyawan', [
            'nama' => $user->nama,
            'presensi' => $presensi,
            'chartData' => $chartData,
            'pengajuanTerakhir' => $pengajuanTerakhir,
        ]);
    }
}

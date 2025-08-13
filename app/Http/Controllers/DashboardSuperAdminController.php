<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // 1. Tambahkan Request
use App\Models\User;
use App\Models\HariLibur;
use App\Models\PresensiHarian;
use Illuminate\Support\Carbon;
use App\Models\Pengajuan; 

class DashboardSuperAdminController extends Controller
{
    public function index(Request $request) // 2. Terima Request
    {
        $periode = $request->query('periode', 'hari');
        $now = Carbon::now('Asia/Jakarta');
        switch ($periode) {

            case 'minggu':
                $startDate = $now->startOfWeek()->toDateString();
                $endDate = $now->endOfWeek()->toDateString();
                break;
            case 'bulan':
                $startDate = $now->startOfMonth()->toDateString();
                $endDate = $now->endOfMonth()->toDateString();
                break;
            case 'tahun':
                $startDate = $now->startOfYear()->toDateString();
                $endDate = $now->endOfYear()->toDateString();
                break;
            default:
                $startDate = $endDate = $now->toDateString();
                break;
        }

        $totalKaryawan = User::where('role', 'karyawan')->count();
        
        $hadirTepatWaktu = PresensiHarian::whereBetween('tanggal', [$startDate, $endDate])
                                         ->where('status_kehadiran', 'Hadir')
                                         ->count();
        
        $terlambat = PresensiHarian::whereBetween('tanggal', [$startDate, $endDate])
                                   ->where('status_kehadiran', 'Terlambat')
                                   ->count();
        
        if ($periode === 'hari') {
            $totalSudahPresensi = $hadirTepatWaktu + $terlambat;
            $belumAbsen = $totalKaryawan - $totalSudahPresensi;
        } else {
            $belumAbsen = 0; 
        }
        $tidakHadirCount = PresensiHarian::whereBetween('tanggal', [$startDate, $endDate])
                                ->where('status_kehadiran', 'Tidak Hadir')
                                ->count();

        $chartData = [
            'hadir' => $hadirTepatWaktu,
            'terlambat' => $terlambat,
            'belum_absen' => $belumAbsen < 0 ? 0 : $belumAbsen, 
            'tidak_hadir' => $tidakHadirCount,
            'cuti' => 0, 
            'izin' => 0, 
            'sakit' => 0, 
        ];

        $totalPresensiHariIni = PresensiHarian::where('tanggal', Carbon::today()->toDateString())
                                              ->whereNotNull('jam_keluar') 
                                              ->count();
        $hariLibur = HariLibur::orderBy('tanggal', 'asc')->get();
        $totalHariLibur = $hariLibur->count();

        $query = Pengajuan::with('user');

        if ($request->filled('nama')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->nama . '%');
            });
        }

        if ($request->filled('jenis')) {
            $query->where('keterangan', $request->jenis);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        $pengajuans = $query->latest()->get();

        return view('dashboard.superadmin-dashboard', compact(
            'totalKaryawan', 
            'hariLibur', 
            'totalPresensiHariIni',
            'totalHariLibur',
            'chartData',
            'periode', 
            'pengajuans'
        ));
    }

    public function destroy($id)
    {
        $libur = HariLibur::findOrFail($id);
        $libur->delete();

        return redirect()->route('dashboard.superadmin')->with('success', 'Hari libur berhasil dihapus.');
    }
}

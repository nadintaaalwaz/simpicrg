<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\HariLibur;
use App\Models\PresensiHarian;
// Model PresensiKegiatan tidak perlu digunakan lagi di sini
use Illuminate\Support\Carbon;

class DashboardSuperAdminController extends Controller
{
    public function index()
    {
        $tanggalHariIni = Carbon::now('Asia/Jakarta')->toDateString();

        $totalPresensiHariIni = PresensiHarian::where('tanggal', $tanggalHariIni)
                                              ->whereNotNull('jam_keluar') 
                                              ->count();
        
        $totalKaryawan = User::where('role', 'karyawan')->count();
        $hariLibur = HariLibur::orderBy('tanggal', 'asc')->get();
        $totalHariLibur = $hariLibur->count();

        return view('dashboard.superadmin-dashboard', compact(
            'totalKaryawan', 
            'hariLibur', 
            'totalPresensiHariIni',
            'totalHariLibur'
        ));
    }

    public function destroy($id)
    {
        $libur = HariLibur::findOrFail($id);
        $libur->delete();

        return redirect()->route('dashboard.superadmin')->with('success', 'Hari libur berhasil dihapus.');
    }
}

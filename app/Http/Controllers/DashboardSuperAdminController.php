<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\HariLibur; 
use App\Models\PresensiHarian;      
use App\Models\PresensiKegiatan;   
use Illuminate\Support\Carbon;

class DashboardSuperAdminController extends Controller
{
    public function index()
    {
        $tanggalHariIni = Carbon::now('Asia/Jakarta')->toDateString();

        // Ambil ID user unik yang melakukan presensi harian hari ini
        $usersPresensiHarian = PresensiHarian::where('tanggal', $tanggalHariIni)->pluck('id_user');

        // Ambil ID user unik yang melakukan presensi kegiatan hari ini
        $usersPresensiKegiatan = PresensiKegiatan::where('tanggal', $tanggalHariIni)->pluck('id_user');

        // Gabungkan kedua koleksi, ambil ID yang unik saja, lalu hitung jumlahnya
        $totalPresensiHariIni = $usersPresensiHarian->merge($usersPresensiKegiatan)->unique()->count();
        
        $totalKaryawan = User::where('role', 'karyawan')->count();
        $hariLibur = HariLibur::orderBy('tanggal', 'asc')->get();

        $totalHariLibur = $hariLibur->count();

        return view('dashboard.superadmin-dashboard', compact('totalKaryawan', 'hariLibur', 'totalPresensiHariIni', 'totalHariLibur'));
    }

    /**
     * Menghapus data hari libur.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $libur = HariLibur::findOrFail($id);
        $libur->delete();

        return redirect()->route('dashboard.superadmin')->with('success', 'Hari libur berhasil dihapus.');
    }
}

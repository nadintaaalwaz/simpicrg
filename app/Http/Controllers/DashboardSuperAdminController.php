<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\HariLibur; 
class DashboardSuperAdminController extends Controller
{
    public function index()
    {
        $totalKaryawan = User::where('role', 'karyawan')->count();
        $hariLibur = HariLibur::orderBy('tanggal', 'asc')->get();

        return view('dashboard.superadmin-dashboard', compact('totalKaryawan', 'hariLibur'));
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

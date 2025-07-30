<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DashboardSuperAdminController extends Controller
{
    public function index() {
        // 2. Hitung jumlah user dengan role 'karyawan'
        $totalKaryawan = User::where('role', 'karyawan')->count();

        // 3. Kirim data hitungan tersebut ke view
        return view('dashboard.superadmin-dashboard', [
            'totalKaryawan' => $totalKaryawan
        ]);
    }
}

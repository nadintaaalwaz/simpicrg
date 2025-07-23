<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardKaryawanController extends Controller
{
    public function index()
    {
        $nama = Auth::check() ? Auth::user()->nama : 'Guest';
        return view('dashboard.dashboard_karyawan', compact('nama'));
    }
}

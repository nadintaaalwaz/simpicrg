<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $nama = Auth::user()->name;
        } else {
            $nama = 'Guest';
        }

        return view('dashboard.karyawan', compact('nama'));
    }
}


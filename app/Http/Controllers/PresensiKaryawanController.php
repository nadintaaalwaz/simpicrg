<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresensiKaryawanController extends Controller
{
    public function index()
    {
        $nama = Auth::check() ? Auth::user()->name : 'Guest';
        return view('dashboard.presensikaryawan', compact('nama'));
    }
}
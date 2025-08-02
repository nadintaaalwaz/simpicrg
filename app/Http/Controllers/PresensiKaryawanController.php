<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HariLibur;
use App\Models\Pengajuan;
use Carbon\Carbon;

class PresensiKaryawanController extends Controller
{
    public function index()
    {
        $nama = Auth::check() ? Auth::user()->nama : 'Guest';
        $today = Carbon::now()->format('Y-m-d');
        $libur = HariLibur::where('tanggal', $today)->first();
        $isLibur = $libur ? true : false;
        $namaLibur = $libur ? $libur->keterangan : null;

        $userId = Auth::id();

        $pengajuanAktif = Pengajuan::where('user_id', $userId)
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->whereIn('keterangan', ['cuti', 'izin', 'sakit'])
            ->where('status', 'disetujui')
            ->first();

        $jenisPengajuanAktif = $pengajuanAktif ? $pengajuanAktif->keterangan : null;

        return view('dashboard.presensikaryawan', compact('nama', 'isLibur', 'namaLibur', 'jenisPengajuanAktif'));
    }
}
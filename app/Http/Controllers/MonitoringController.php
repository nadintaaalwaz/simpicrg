<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PresensiHarian;
use App\Models\PresensiKegiatan;
use App\Models\User;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;

class MonitoringController extends Controller
{
    /**
     * Menampilkan halaman monitoring dengan data presensi harian dan kegiatan.
     */
    public function index(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');

        // Pagination untuk presensi harian (20 data per halaman)
        $presensiHarian = PresensiHarian::with('user.division')
            ->when($month, fn($query) => $query->whereMonth('tanggal', $month))
            ->when($year, fn($query) => $query->whereYear('tanggal', $year))
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->paginate(10) // ⬅ batasi 20 data per halaman
            ->appends($request->query()); // ⬅ supaya query string filter tetap ada

        // Presensi kegiatan (bisa juga dipagination kalau perlu)
        $presensiKegiatan = PresensiKegiatan::with('user.division')
            ->orderBy('tanggal', 'desc')
            ->orderBy('waktu_kegiatan', 'desc')
            ->get();

        return view('dashboard.superadmin-monitoring', [
            'presensiHarian' => $presensiHarian,
            'presensiKegiatan' => $presensiKegiatan
        ]);
    }

    /**
     * Mengekspor data presensi harian ke dalam file PDF.
     */
    public function exportPdf(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');

        // Ambil semua user (asumsi primary key user adalah id_user)
        $users = User::with('division')->get();

        $rekap = [];

        foreach ($users as $user) {
            // Kehadiran (presensi harian)
            $hadir = PresensiHarian::where('id_user', $user->id_user)
                ->when($month, fn($q) => $q->whereMonth('tanggal', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal', $year))
                ->count();

            // Hari kerja berdasarkan tanggal unik
            $hariKerja = PresensiHarian::where('id_user', $user->id_user)
                ->when($month, fn($q) => $q->whereMonth('tanggal', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal', $year))
                ->distinct('tanggal')
                ->count('tanggal');

            // Pengajuan cuti/izin/sakit menggunakan user_id (bukan id_user)
            $cuti = Pengajuan::where('user_id', $user->id_user)
                ->where('keterangan', 'cuti')
                ->when($month, fn($q) => $q->whereMonth('tanggal_mulai', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal_mulai', $year))
                ->count();

            $izin = Pengajuan::where('user_id', $user->id_user)
                ->where('keterangan', 'izin')
                ->when($month, fn($q) => $q->whereMonth('tanggal_mulai', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal_mulai', $year))
                ->count();

            $sakit = Pengajuan::where('user_id', $user->id_user)
                ->where('keterangan', 'sakit')
                ->when($month, fn($q) => $q->whereMonth('tanggal_mulai', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal_mulai', $year))
                ->count();

            // Tanpa keterangan (jaga supaya tidak negatif)
            $tanpa = $hariKerja - ($hadir + $cuti + $izin + $sakit);
            $tanpa = $tanpa < 0 ? 0 : $tanpa;

            $rekap[] = [
                'nama' => $user->nama,
                'hari_kerja' => $hariKerja,
                'sakit' => $sakit,
                'izin' => $izin,
                'cuti' => $cuti,
                'tanpa_keterangan' => $tanpa,
                'total_kehadiran' => $hadir,
            ];
        }

        $pdf = Pdf::loadView('dashboard.monitoring_pdf', [
            'rekap' => $rekap,
            'month' => $month,
            'year' => $year,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-monitoring.pdf');
    }
}

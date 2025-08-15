<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PresensiHarian;
use App\Models\PresensiKegiatan;
use App\Models\User;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');
        $keyword = $request->input('keyword'); // Ambil kata kunci pencarian

        // Mulai query
        $presensiQuery = PresensiHarian::with('user.division')
            ->when($month, fn($query) => $query->whereMonth('tanggal', $month))
            ->when($year, fn($query) => $query->whereYear('tanggal', $year));

        // Tambahkan kondisi pencarian JIKA ada keyword
        $presensiQuery->when($keyword, function ($query, $keyword) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('tanggal', 'like', "%{$keyword}%") // Cari di kolom tanggal
                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('nama', 'like', "%{$keyword}%"); // Cari di nama user
                    })
                    ->orWhereHas('user.division', function ($divisionQuery) use ($keyword) {
                        $divisionQuery->where('name', 'like', "%{$keyword}%"); // Cari di nama divisi
                    });
            });
        });

        // Lanjutkan dengan ordering dan paginasi
        $presensiHarian = $presensiQuery->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->paginate(10)
            ->withQueryString(); // withQueryString akan membawa semua filter (bulan, tahun, keyword) saat pindah halaman

        // Data kegiatan tidak berubah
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
        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        $labelBulan = Carbon::createFromDate($year, $month, 1)
            ->locale('id')->translatedFormat('F Y');

        // Ambil semua user yang role-nya karyawan
        $users = User::with('division')
            ->where('role', 'karyawan') // ⬅ filter hanya karyawan
            ->get();

        $rekap = [];

        foreach ($users as $user) {
            // Total hadir (Hadir + Terlambat) dari presensi_harian
            $hadir = PresensiHarian::where('id_user', $user->id_user)
                ->whereIn('status_kehadiran', ['Hadir', 'Terlambat'])
                ->when($month, fn($q) => $q->whereMonth('tanggal', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal', $year))
                ->count();

            // Hari kerja (dihitung dari jumlah hari unik presensi, default 24 jika tidak ada data)
            $hariKerja = PresensiHarian::when($month, fn($q) => $q->whereMonth('tanggal', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal', $year))
                ->distinct('tanggal')
                ->count('tanggal');

            $hariKerja = $hariKerja > 0 ? $hariKerja : 24; // default 24 hari

            // Cuti
            $cuti = Pengajuan::where('user_id', $user->id_user)
                ->where('keterangan', 'cuti')
                ->when($month, fn($q) => $q->whereMonth('tanggal_mulai', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal_mulai', $year))
                ->count();

            // Izin
            $izin = Pengajuan::where('user_id', $user->id_user)
                ->where('keterangan', 'izin')
                ->when($month, fn($q) => $q->whereMonth('tanggal_mulai', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal_mulai', $year))
                ->count();

            // Sakit
            $sakit = Pengajuan::where('user_id', $user->id_user)
                ->where('keterangan', 'sakit')
                ->when($month, fn($q) => $q->whereMonth('tanggal_mulai', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal_mulai', $year))
                ->count();

            // Tanpa keterangan dari presensi_harian
            $tanpa = PresensiHarian::where('id_user', $user->id_user)
                ->where('status_kehadiran', 'Tidak Hadir')
                ->when($month, fn($q) => $q->whereMonth('tanggal', $month))
                ->when($year, fn($q) => $q->whereYear('tanggal', $year))
                ->count();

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
            'year'  => $year,
            'labelBulan' => strtoupper($labelBulan),
        ])->setPaper('a4', 'landscape');

        $filename = 'rekap-monitoring-' . now()->setTimezone('Asia/Jakarta')->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

}

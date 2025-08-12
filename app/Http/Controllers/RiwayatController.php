<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PresensiHarian;
use App\Models\PresensiKegiatan;
use App\Models\Pengajuan;
use App\Models\User;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Ambil input filter dari request (URL)
        $selectedMonth = $request->input('month');
        $selectedYear = $request->input('year');

        // Query dasar untuk presensi harian
        $queryHarian = PresensiHarian::with('user.division')
            ->where('id_user', $user->id_user);

        // Terapkan filter jika ada yang dipilih oleh pengguna
        if ($selectedMonth) {
            $queryHarian->whereMonth('tanggal', $selectedMonth);
        }
        if ($selectedYear) {
            $queryHarian->whereYear('tanggal', $selectedYear);
        }

        // Ambil data setelah difilter
        $presensiHarian = $queryHarian->orderByDesc('tanggal')->get();

        // Anda bisa menambahkan filter yang sama di sini jika diperlukan untuk presensi kegiatan
        $presensiKegiatan = PresensiKegiatan::with('user.division')
            ->where('id_user', $user->id_user)
            ->orderByDesc('tanggal')
            ->get();

        return view('dashboard.riwayat', compact('presensiHarian', 'presensiKegiatan'));
    }

    public function generatePDF(Request $request)
    {
        $user = Auth::user();
        
        $month = $request->input('month');
        $year = $request->input('year');

        // Variabel default
        $startDate = null;
        $endDate = null;
        $period = "KESELURUHAN";
        $dateForFilename = Carbon::now();

        // Tentukan periode berdasarkan filter yang aktif
        if ($year && $month) {
            $date = Carbon::createFromDate($year, $month, 1);
            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();
            $period = mb_strtoupper($date->isoFormat('MMMM YYYY'), 'UTF-8');
            $dateForFilename = $date;
        } elseif ($year) {
            $date = Carbon::createFromDate($year, 1, 1);
            $startDate = $date->copy()->startOfYear();
            $endDate = $date->copy()->endOfYear();
            $period = "TAHUN " . $year;
            $dateForFilename = $date;
        }

        // Query Presensi Harian berdasarkan periode
        $dailyRecordsQuery = PresensiHarian::where('id_user', $user->id_user);
        if ($startDate && $endDate) {
            $dailyRecordsQuery->whereBetween('tanggal', [$startDate, $endDate]);
        }
        $dailyRecords = $dailyRecordsQuery->orderBy('tanggal', 'asc')->get();

        // Query Pengajuan (Izin, Sakit, Cuti) berdasarkan periode
        $perizinanRecordsQuery = Pengajuan::where('user_id', $user->id_user)
                                        ->where('status', 'Disetujui'); // Hanya ambil yang sudah disetujui
        if ($startDate && $endDate) {
            // Logika untuk mencari pengajuan yang bersinggungan dengan periode
            $perizinanRecordsQuery->where(function ($query) use ($startDate, $endDate) {
                $query->where('tanggal_mulai', '<=', $endDate)
                      ->where('tanggal_selesai', '>=', $startDate);
            });
        }
        $perizinanRecords = $perizinanRecordsQuery->get();

        // Membuat summary dari data yang sudah di-query
        $summary = [
            'hadir' => $dailyRecords->whereIn('status_kehadiran', ['Hadir', 'Terlambat'])->count(),
            'izin' => 0,
            'sakit' => 0,
            'cuti' => 0,
        ];

        foreach ($perizinanRecords as $pengajuan) {
            $pengajuanStart = Carbon::parse($pengajuan->tanggal_mulai);
            $pengajuanEnd = Carbon::parse($pengajuan->tanggal_selesai);
            
            // Tentukan rentang tanggal yang relevan (irisan antara periode pengajuan dan periode filter)
            $actualStart = $pengajuanStart->max($startDate);
            $actualEnd = $pengajuanEnd->min($endDate);

            // Hitung selisih hari (inklusif)
            if ($actualStart->lte($actualEnd)) {
                $daysCount = $actualStart->diffInDays($actualEnd) + 1;

                // Tambahkan jumlah hari ke kategori yang sesuai
                switch (strtolower($pengajuan->keterangan)) {
                    case 'izin':
                        $summary['izin'] += $daysCount;
                        break;
                    case 'sakit':
                        $summary['sakit'] += $daysCount;
                        break;
                    case 'cuti':
                        $summary['cuti'] += $daysCount;
                        break;
                }
            }
        }
        
        $tanggalDownload = Carbon::now()->isoFormat('D MMMM YYYY');

        $data = [
            'user' => $user,
            'period' => $period,
            'tanggalDownload' => $tanggalDownload,
            'dailyRecords' => $dailyRecords,
            'summary' => $summary,
        ];

        $pdf = PDF::loadView('dashboard.riwayat_pdf', $data); 
        $fileName = 'rekap-absensi-' . str_replace(' ', '-', $user->nama) . '-' . $dateForFilename->format('Y-m') . '.pdf';
        
        return $pdf->download($fileName);
    }
}
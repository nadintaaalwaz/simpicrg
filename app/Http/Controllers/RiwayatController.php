<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\PresensiHarian;
use App\Models\PresensiKegiatan;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Pengajuan;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;


class RiwayatController extends Controller
{
    public function index(Request $request) // Tambahkan Request $request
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

        // Lakukan hal yang sama untuk presensi kegiatan jika perlu
        $presensiKegiatan = PresensiKegiatan::with('user.division')
            ->where('id_user', $user->id_user)
            ->orderByDesc('tanggal')
            ->get(); // Anda bisa menambahkan filter yang sama di sini jika diperlukan

        // Kirim data dan filter yang dipilih ke view agar dropdown menampilkan pilihan terakhir
        return view('dashboard.riwayat', compact('presensiHarian', 'presensiKegiatan', 'selectedMonth', 'selectedYear'));
    }

    /**
     * Generate PDF berdasarkan filter yang dipilih.
     */
    public function generatePDF(Request $request) // Tambahkan Request $request
    {
        $user = Auth::user();
        
        // Ambil filter dari request (URL)
        $month = $request->input('month');
        $year = $request->input('year');

        // Tentukan periode berdasarkan filter yang aktif
        if ($year && $month) {
            // Jika bulan dan tahun dipilih
            $date = Carbon::createFromDate($year, $month, 1);
            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();
            $period = mb_strtoupper($date->isoFormat('MMMM YYYY'), 'UTF-8');
        } elseif ($year) {
            // Jika hanya tahun yang dipilih
            $date = Carbon::createFromDate($year, 1, 1);
            $startDate = $date->copy()->startOfYear();
            $endDate = $date->copy()->endOfYear();
            $period = "TAHUN " . $year;
        } else {
            // Default: Jika tidak ada filter, ambil semua data (atau bisa juga bulan ini)
            // Untuk contoh ini, kita ambil semua data jika tidak ada filter
             $dailyRecords = PresensiHarian::where('id_user', $user->id_user)
                                      ->orderBy('tanggal', 'asc')
                                      ->get();
            $perizinanRecords = Pengajuan::where('user_id', $user->id)->get();
            $period = "KESELURUHAN";
            $date = Carbon::now(); // untuk nama file
        }

        // Jika ada filter, jalankan query dengan whereBetween
        if(isset($startDate) && isset($endDate)) {
            $dailyRecords = PresensiHarian::where('id_user', $user->id_user)
                                        ->whereBetween('tanggal', [$startDate, $endDate])
                                        ->orderBy('tanggal', 'asc')
                                        ->get();

            $perizinanRecords = Pengajuan::where('user_id', $user->id)
                                        ->where(function ($query) use ($startDate, $endDate) {
                                            $query->whereBetween('tanggal_mulai', [$startDate, $endDate])
                                                    ->orWhereBetween('tanggal_selesai', [$startDate, $endDate]);
                                        })
                                        ->get();
        }

        $tanggalDownload = Carbon::now()->isoFormat('D MMMM YYYY');

        $summary = [
            'hadir' => $dailyRecords->where('status_kehadiran', 'Hadir')->count(),
            'izin' => $perizinanRecords->where('tipe_perizinan', 'Izin')->count(),
            'sakit' => $perizinanRecords->where('tipe_perizinan', 'Sakit')->count(),
            'cuti' => $perizinanRecords->where('tipe_perizinan', 'Cuti')->count(),
        ];

        $data = [
            'user' => $user,
            'period' => $period,
            'tanggalDownload' => $tanggalDownload,
            'dailyRecords' => $dailyRecords,
            'summary' => $summary,
        ];

        $pdf = PDF::loadView('dashboard.riwayat_pdf', $data); 
        $fileName = 'rekap-formal-' . str_replace(' ', '-', $user->nama) . '-' . $date->format('Y-m') . '.pdf';
        return $pdf->download($fileName);
    }

    public function generateFormalPDF($userId, $year, $month)
    {
        $user = User::with('division')->findOrFail($userId);

        $date = Carbon::createFromDate($year, $month, 1);
        $startDate = $date->copy()->startOfMonth();
        $endDate = $date->copy()->endOfMonth();
        
        $period = mb_strtoupper($date->isoFormat('MMMM YYYY'), 'UTF-8');
        
        $tanggalDownload = Carbon::now()->isoFormat('D MMMM YYYY');

        $dailyRecords = PresensiHarian::where('id_user', $user->id_user)
                                    ->whereBetween('tanggal', [$startDate, $endDate])
                                    ->orderBy('tanggal', 'asc')
                                    ->get();

        $perizinanRecords = Pengajuan::where('id_user', $user->id_user)
                                    ->where(function ($query) use ($startDate, $endDate) {
                                        $query->whereBetween('tanggal_mulai', [$startDate, $endDate])
                                                ->orWhereBetween('tanggal_selesai', [$startDate, $endDate]);
                                    })
                                    ->get();

        $summary = [
            'hadir' => $dailyRecords->where('status_kehadiran', 'Hadir')->count(),            
            'izin' => $perizinanRecords->where('tipe_perizinan', 'Izin')->count(),
            'sakit' => $perizinanRecords->where('tipe_perizinan', 'Sakit')->count(),
            'cuti' => $perizinanRecords->where('tipe_perizinan', 'Cuti')->count(),
        ];

        $data = [
            'user' => $user,
            'period' => $period,
            'tanggalDownload' => $tanggalDownload,
            'dailyRecords' => $dailyRecords,
            'summary' => $summary,
        ];

        $pdf = PDF::loadView('dashboard.riwayat_pdf', $data);

        $fileName = 'rekap-formal-' . str_replace(' ', '-', $user->nama) . '-' . $period . '.pdf';
        return $pdf->download($fileName);
    }

}

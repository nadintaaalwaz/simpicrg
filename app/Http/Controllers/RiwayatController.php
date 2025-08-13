<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PresensiHarian;
use App\Models\PresensiKegiatan;
use App\Models\Pengajuan;
use App\Models\User;
use App\Models\HariLibur; 
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Pagination\LengthAwarePaginator;


class RiwayatController extends Controller
{
    /**
     * Menampilkan halaman riwayat yang lengkap (termasuk hari tidak hadir).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $selectedMonth = $request->input('month', now()->month);
        $selectedYear = $request->input('year', now()->year);

        // Fungsi ini mengembalikan array, kita tampung dulu
        $dailyRecordsArray = $this->buildFullAttendanceHistory($user, $selectedMonth, $selectedYear);

        // 2. LOGIKA UTAMA UNTUK MENGUBAH ARRAY MENJADI OBJEK PAGINASI
        $perPage = 15; // Jumlah item per halaman, bisa diubah
        $currentPage = $request->input('page', 1); // Mengambil nomor halaman dari URL (?page=2)
        $totalRecords = count($dailyRecordsArray); // Menghitung total data

        // "Memotong" array besar menjadi potongan kecil sesuai halaman saat ini
        $itemsForCurrentPage = array_slice($dailyRecordsArray, ($currentPage - 1) * $perPage, $perPage);

        // Membuat objek Paginator secara manual dari potongan data
        $presensiHarian = new LengthAwarePaginator(
            $itemsForCurrentPage, // data untuk halaman ini
            $totalRecords,        // total semua data
            $perPage,             // item per halaman
            $currentPage,         // halaman saat ini
            // Opsi ini penting agar filter (bulan & tahun) tetap ada di link paginasi
            ['path' => $request->url(), 'query' => $request->query()]
        );
        // ====================================================================

        // Ambil data presensi kegiatan (tidak berubah)
        $presensiKegiatan = PresensiKegiatan::with('user.division')
            ->where('id_user', $user->id_user)
            ->whereMonth('tanggal', $selectedMonth)
            ->whereYear('tanggal', $selectedYear)
            ->orderByDesc('tanggal')
            ->get();
            
        // 3. KIRIM OBJEK PAGINATOR KE VIEW
        return view('dashboard.riwayat', [
            'presensiHarian' => $presensiHarian, // Variabel ini sekarang adalah objek Paginator
            'presensiKegiatan' => $presensiKegiatan
        ]);
    }

    /**
     * Generate PDF rekap absensi berdasarkan filter yang dipilih.
     */
    public function generatePDF(Request $request)
    {
        $user = Auth::user();
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        // Panggil fungsi yang sama untuk konsistensi data antara view dan PDF
        $dailyRecords = $this->buildFullAttendanceHistory($user, $month, $year);
        
        // Buat Summary dari data yang sudah jadi
        $summary = [
            'hadir' => collect($dailyRecords)->whereIn('status_kehadiran', ['Hadir', 'Terlambat'])->count(),
            'izin' => collect($dailyRecords)->where('status_kehadiran', 'Izin')->count(),
            'sakit' => collect($dailyRecords)->where('status_kehadiran', 'Sakit')->count(),
            'cuti' => collect($dailyRecords)->where('status_kehadiran', 'Cuti')->count(),
            'tidak_hadir' => collect($dailyRecords)->where('status_kehadiran', 'Tidak Hadir')->count(),
        ];

        // Format periode untuk judul PDF
        $date = Carbon::create($year, $month, 1);
        $period = mb_strtoupper($date->isoFormat('MMMM YYYY'), 'UTF-8');
        $dateForFilename = $date;
        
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

    /**
     * Fungsi utama untuk membangun riwayat absensi lengkap per hari.
     */
    private function buildFullAttendanceHistory(User $user, $month, $year): array
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // 1. Ambil semua data yang diperlukan dalam satu kali query per tabel
        $presensiData = PresensiHarian::where('id_user', $user->id_user)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get()->keyBy(fn($item) => Carbon::parse($item->tanggal)->toDateString());

        $pengajuanData = Pengajuan::where('user_id', $user->id_user)
            ->where('status', 'Disetujui')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('tanggal_mulai', '<=', $endDate)
                      ->where('tanggal_selesai', '>=', $startDate);
            })->get();
        
        $liburData = HariLibur::whereBetween('tanggal', [$startDate, $endDate])
            ->pluck('tanggal')->map(fn($d) => Carbon::parse($d)->toDateString())->toArray();

        // 2. Proses pengajuan menjadi array yang mudah diakses per tanggal
        $leaveMap = [];
        foreach ($pengajuanData as $pengajuan) {
            $leavePeriod = CarbonPeriod::create($pengajuan->tanggal_mulai, $pengajuan->tanggal_selesai);
            foreach ($leavePeriod as $date) {
                $leaveMap[$date->toDateString()] = $pengajuan->keterangan; // 'Izin', 'Sakit', atau 'Cuti'
            }
        }
        
        // 3. Bangun hasil akhir dengan mengiterasi setiap hari dalam sebulan
        $finalRecords = [];
        $period = CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            $dateString = $date->toDateString();
            
            // Cek prioritas status:
            // 1. Cek Presensi
            if (isset($presensiData[$dateString])) {
                $finalRecords[] = $presensiData[$dateString];
            } 
            // 2. Cek Izin/Sakit/Cuti
            elseif (isset($leaveMap[$dateString])) {
                $finalRecords[] = (object)[
                    'user' => $user, // tambahkan data user
                    'tanggal' => $date->toDateString(),
                    'jam_masuk' => null,
                    'jam_keluar' => null,
                    'status_kehadiran' => $leaveMap[$dateString],
                    'foto_masuk' => null,
                    'foto_keluar' => null,
                ];
            }
            // 3. Cek Hari Libur Nasional
            elseif (in_array($dateString, $liburData)) {
                // Lewati atau bisa ditambahkan jika ingin ditampilkan
            }
            // 4. Cek Weekend (Sabtu/Minggu)
            elseif ($date->isWeekend()) {
                // Lewati hari libur
            }
            // 5. Jika tidak ada semua di atas dan bukan hari di masa depan, maka Tidak Hadir
            elseif ($date->isPast() || $date->isToday()) {
                 $finalRecords[] = (object)[
                    'user' => $user,
                    'tanggal' => $date->toDateString(),
                    'jam_masuk' => null,
                    'jam_keluar' => null,
                    'status_kehadiran' => 'Tidak Hadir',
                    'foto_masuk' => null,
                    'foto_keluar' => null,
                ];
            }
        }
        
        // Urutkan berdasarkan tanggal dari yang terbaru
        return array_reverse($finalRecords);
    }
}
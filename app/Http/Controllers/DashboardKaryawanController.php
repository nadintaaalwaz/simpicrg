<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\PresensiHarian;
use App\Models\HariLibur; 
use App\Models\Pengajuan;
use Carbon\CarbonPeriod;

class DashboardKaryawanController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('dashboard.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $user->id_user . ',id_user',
            'password' => 'nullable|string|min:6',
            'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->nama = $validated['nama'];
        $user->email = $validated['email'];

        // Hanya ubah password jika diisi
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        // Proses upload foto baru
        if ($request->hasFile('foto_profile')) {
            // Hapus foto lama jika ada
            if ($user->foto_profile && Storage::exists('public/' . $user->foto_profile)) {
                Storage::delete('public/' . $user->foto_profile);
            }

            // Simpan foto baru
            $path = $request->file('foto_profile')->store('foto_profile', 'public');
            $user->foto_profile = $path;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function riwayat(Request $request)
    {
        $user = Auth::user();
        $periode = $request->get('periode', 'mingguan');

        $query = PresensiHarian::where('id_user', $user->id_user);

        switch ($periode) {
            case 'bulanan':
                $query->whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year);
                break;
            case 'tahunan':
                $query->whereYear('tanggal', now()->year);
                break;
            default: // mingguan
                $query->whereBetween('tanggal', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
        }

        $dataPresensi = $query->orderBy('tanggal', 'asc')->get();
        
        $labels = $dataPresensi->pluck('tanggal')->map(function ($date) {
            return Carbon::parse($date)->translatedFormat('d M');
        });

        $values = $dataPresensi->pluck('status_kehadiran')->map(function () {
            return 1; // Setiap entri dihitung sebagai 1 presensi
        });

        $chartData = [
            'labels' => $labels,
            'datasets' => [[
                'label' => 'Riwayat Presensi',
                'data' => $values,
                'backgroundColor' => 'rgba(96, 0, 0, 0.6)',
                'borderColor' => 'rgba(96, 0, 0, 1)',
                'borderWidth' => 1
            ]]
        ];

        return view('dashboard.riwayat', [
            'chartData' => json_encode($chartData),
            'periode' => $periode,
            'riwayat' => $dataPresensi
        ]);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        $periode = $request->get('periode', 'hari');

        // Tentukan rentang tanggal berdasarkan filter periode
        switch ($periode) {
            case 'minggu':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
            case 'bulan':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'tahun':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                break;
            case 'hari':
            default:
                $startDate = Carbon::now()->startOfDay();
                $endDate = Carbon::now()->endOfDay();
                break;
        }

        // 1. Ambil semua tanggal presensi dalam periode
        $presensiRecords = PresensiHarian::where('id_user', $user->id_user)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get();
        
        $presensiDates = $presensiRecords->pluck('tanggal')->map(fn($d) => Carbon::parse($d)->toDateString())->unique()->toArray();
        
        // 2. Ambil semua tanggal libur nasional dalam periode
        $liburDates = HariLibur::whereBetween('tanggal', [$startDate, $endDate])->pluck('tanggal')->map(fn($d) => Carbon::parse($d)->toDateString())->toArray();

        // 3. Ambil semua pengajuan yang disetujui yang bersinggungan dengan periode
        $pengajuanDisetujui = Pengajuan::where('user_id', $user->id_user)
            ->where('status', 'Disetujui')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('tanggal_mulai', '<=', $endDate->toDateString())
                      ->where('tanggal_selesai', '>=', $startDate->toDateString());
            })
            ->get();
            
        // --- LOGIKA PERHITUNGAN UNTUK GRAFIK ---

        // Inisialisasi semua counter
        $hadirCount = 0;
        $izinCount = 0;
        $sakitCount = 0;
        $cutiCount = 0;
        $tidakHadirCount = 0;
        $belumAbsenCount = 0;

        // Hitung Kehadiran (Hadir + Terlambat)
        $hadirCount = $presensiRecords->whereIn('status_kehadiran', ['Hadir', 'Terlambat'])->count();

        // Hitung Izin, Sakit, Cuti berdasarkan rentang hari (LEBIH AKURAT)
        $leaveDates = [];
        foreach ($pengajuanDisetujui as $p) {
            $pStart = Carbon::parse($p->tanggal_mulai);
            $pEnd = Carbon::parse($p->tanggal_selesai);
            
            // Tentukan irisan tanggal pengajuan dengan periode filter
            $actualStart = $pStart->max($startDate);
            $actualEnd = $pEnd->min($endDate);

            if ($actualStart->lte($actualEnd)) {
                $daysCount = $actualStart->diffInDays($actualEnd) + 1;
                $period = CarbonPeriod::create($actualStart, $actualEnd);
                
                foreach($period as $date) {
                    $leaveDates[] = $date->toDateString();
                }

                switch (strtolower($p->keterangan)) {
                    case 'izin': $izinCount += $daysCount; break;
                    case 'sakit': $sakitCount += $daysCount; break;
                    case 'cuti': $cutiCount += $daysCount; break;
                }
            }
        }
        $leaveDates = array_unique($leaveDates);

        // Gabungkan semua hari yang sudah tercatat (presensi atau izin/cuti/sakit)
        $accountedForDates = array_unique(array_merge($presensiDates, $leaveDates));
        
        // Buat periode untuk diiterasi
        $periodRange = CarbonPeriod::create($startDate, $endDate->min($today)); // Iterasi sampai hari ini atau akhir periode

        // Hitung TIDAK HADIR (untuk hari yang telah lewat) dan BELUM ABSEN (untuk hari ini)
        foreach($periodRange as $date) {
            $dateString = $date->toDateString();

            // Lewati weekend dan hari libur nasional
            if ($date->isWeekend() || in_array($dateString, $liburDates)) {
                continue;
            }

            // Jika hari sudah tercatat, lewati
            if (in_array($dateString, $accountedForDates)) {
                continue;
            }

            // Cek untuk HARI INI -> dihitung sebagai "Belum Absen"
            if ($date->isToday()) {
                $belumAbsenCount = 1;
            } 
            // Cek untuk HARI LALU -> dihitung sebagai "Tidak Hadir"
            elseif ($date->isPast()) {
                $tidakHadirCount++;
            }
        }

        // Finalisasi data untuk Chart
        $chartData = (object)[
            'hadir' => $hadirCount,
            'izin'  => $izinCount,
            'sakit' => $sakitCount,
            'cuti'  => $cutiCount,
            'tidak_hadir' => $tidakHadirCount,
            'belum' => $belumAbsenCount,
        ];

        // Ambil daftar pengajuan untuk ditampilkan di tabel
        $pengajuans = Pengajuan::with('user')
            ->where('user_id', $user->id_user)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_mulai', [$startDate, $endDate])
                      ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                      ->orWhere(function($q) use ($startDate, $endDate) {
                          $q->where('tanggal_mulai', '<', $startDate)
                            ->where('tanggal_selesai', '>', $endDate);
                      });
            })
            ->latest()
            ->get();
        
        return view('dashboard.dashboard_karyawan', [
            'nama' => $user->nama,
            'presensi' => $presensiRecords->where('tanggal', $today->toDateString())->first(),
            'chartData' => $chartData,
            'pengajuan' => $pengajuans,
            'periode' => $periode
        ]);
    }
}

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

        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        if ($request->hasFile('foto_profile')) {
            if ($user->foto_profile && Storage::exists('public/' . $user->foto_profile)) {
                Storage::delete('public/' . $user->foto_profile);
            }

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
            return 1; 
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

        $presensiHariIni = PresensiHarian::where('id_user', $user->id_user)
        ->whereDate('tanggal', $today)
        ->first();

        $presensiRecords = PresensiHarian::where('id_user', $user->id_user)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get();
        
        $presensiDates = $presensiRecords->pluck('tanggal')->map(fn($d) => Carbon::parse($d)->toDateString())->unique()->toArray();
        
        $liburDates = HariLibur::whereBetween('tanggal', [$startDate, $endDate])->pluck('tanggal')->map(fn($d) => Carbon::parse($d)->toDateString())->toArray();

        $pengajuanDisetujui = Pengajuan::where('user_id', $user->id_user)
            ->where('status', 'Disetujui')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('tanggal_mulai', '<=', $endDate->toDateString())
                      ->where('tanggal_selesai', '>=', $startDate->toDateString());
            })
            ->get();

        $hadirCount = 0;
        $izinCount = 0;
        $sakitCount = 0;
        $cutiCount = 0;
        $tidakHadirCount = 0;
        $belumAbsenCount = 0;

        $hadirCount = $presensiRecords->whereIn('status_kehadiran', ['Hadir', 'Terlambat'])->count();

        $leaveDates = [];
        foreach ($pengajuanDisetujui as $p) {
            $pStart = Carbon::parse($p->tanggal_mulai);
            $pEnd = Carbon::parse($p->tanggal_selesai);
            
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

        $accountedForDates = array_unique(array_merge($presensiDates, $leaveDates));
        
        $periodRange = CarbonPeriod::create($startDate, $endDate->min($today));

        foreach($periodRange as $date) {
            $dateString = $date->toDateString();

            if ($date->isWeekend() || in_array($dateString, $liburDates)) {
                continue;
            }

            if (in_array($dateString, $accountedForDates)) {
                continue;
            }

            if ($date->isToday()) {
                $belumAbsenCount = 1;
            } 
        
            elseif ($date->isPast()) {
                $tidakHadirCount++;
            }
        }

        $chartData = (object)[
            'hadir' => $hadirCount,
            'izin'  => $izinCount,
            'sakit' => $sakitCount,
            'cuti'  => $cutiCount,
            'tidak_hadir' => $tidakHadirCount,
            'belum' => $belumAbsenCount,
        ];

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
            'presensi' => $presensiHariIni,
            'chartData' => $chartData,
            'pengajuan' => $pengajuans,
            'periode' => $periode
        ]);
    }
}

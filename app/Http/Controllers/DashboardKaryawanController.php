<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\PresensiHarian;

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

        // ✅ Update password hanya jika ada input
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        // ✅ Update foto jika diupload
        if ($request->hasFile('foto_profile')) {
            $foto = $request->file('foto_profile');
            $path = $foto->store('foto_profile', 'public');
            $user->foto_profile = $path;
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function riwayat(Request $request)
    {
        $user = Auth::user();
        $periode = $request->get('periode', 'mingguan'); // default mingguan

        // Ambil data presensi user
        $query = PresensiHarian::select('tanggal', DB::raw('COUNT(*) as jumlah'))
                    ->where('id_user', $user->id_user)
                    ->groupBy('tanggal')
                    ->orderBy('tanggal', 'asc');

        if ($periode === 'bulanan') {
            $data = $query->whereMonth('tanggal', now()->month)
                        ->whereYear('tanggal', now()->year)
                        ->get();
        } elseif ($periode === 'tahunan') {
            $data = $query->whereYear('tanggal', now()->year)
                        ->get();
        } else { // mingguan
            $data = $query->whereBetween('tanggal', [
                            Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()
                        ])
                        ->get();
        }

        // Siapkan data untuk Chart.js
        $labels = [];
        $values = [];

        foreach ($data as $item) {
            $labels[] = Carbon::parse($item->tanggal)->translatedFormat('d M');
            $values[] = $item->jumlah;
        }

        $chartData = [
            'labels' => $labels,
            'datasets' => [[
                'label' => 'Jumlah Presensi',
                'data' => $values,
                'backgroundColor' => 'rgba(75, 192, 192, 0.6)',
                'borderColor' => 'rgba(75, 192, 192, 1)',
                'borderWidth' => 1
            ]]
        ];

        return view('dashboard.riwayat', [
            'chartData' => json_encode($chartData),
            'periode' => $periode
        ]);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id_user;
        $today = now()->format('Y-m-d');
        $periode = $request->get('periode', 'tahun');

        // Inisialisasi waktu berdasarkan filter
        switch ($periode) {
            case 'minggu':
                $startDate = Carbon::now()->startOfWeek();
                break;
            case 'bulan':
                $startDate = Carbon::now()->startOfMonth();
                break;
            default:
                $startDate = Carbon::now()->startOfYear();
                break;
        }

        $endDate = Carbon::now()->endOfDay();

        // Ambil data dari presensi_harian
        $presensiData = PresensiHarian::where('id_user', $userId)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->select('status_kehadiran', DB::raw('count(*) as total'))
            ->groupBy('status_kehadiran')
            ->pluck('total', 'status_kehadiran');

        // Siapkan data chart (0 jika tidak ada)
        $chartData = (object)[
            'hadir' => $presensiData['Hadir'] ?? 0,
            'belum' => $presensiData->has(null) ? $presensiData[null] : 0,
            'cuti' => $presensiData['Cuti'] ?? 0,
            'izin' => $presensiData['Izin'] ?? 0,
            'sakit' => $presensiData['Sakit'] ?? 0,
        ];

        $presensi = PresensiHarian::where('id_user', $userId)
            ->whereDate('tanggal', $today)
            ->first();

        $nama = $user->nama;

        return view('dashboard.dashboard_karyawan', compact('presensi', 'chartData', 'periode', 'user', 'nama'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function index()
    { 
        $pengajuans = Pengajuan::where('user_id', Auth::user()->id_user)
                            ->latest()
                            ->paginate(5); 

        return view('dashboard.pengajuan-karyawan', compact('pengajuans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'keterangan_tambahan' => 'nullable|string',
        ]);

        $filePath = null;
        if ($request->hasFile('bukti')) {
            $filePath = $request->file('bukti')->store('bukti_pengajuan', 'public');
        }

        Pengajuan::create([
            'user_id' => Auth::user()->id_user, // sesuaikan primary key user
            'keterangan' => $request->keterangan,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'bukti' => $filePath,
            'keterangan_tambahan' => $request->keterangan_tambahan,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('pengajuan-karyawan')->with('success', 'Pengajuan berhasil dikirim.');
    }
    public function indexSuperadmin(Request $request)
    {
        $keyword = $request->keyword;

        // Mulai query dasar
        $pengajuansQuery = Pengajuan::with(['user', 'user.division']); // Pastikan relasi division di-load

        // Terapkan filter pencarian HANYA JIKA ada keyword
        if ($keyword) {
            $pengajuansQuery->where(function ($query) use ($keyword) {
                
                // 1. Cari berdasarkan NAMA KARYAWAN atau NAMA DIVISI
                $query->whereHas('user', function ($userQuery) use ($keyword) {
                    $userQuery->where('nama', 'like', '%' . $keyword . '%')
                            ->orWhereHas('division', function ($divisionQuery) use ($keyword) {
                                $divisionQuery->where('name', 'like', '%' . $keyword . '%');
                            });
                });

                // 2. Cari berdasarkan JENIS IZIN (Cuti, Sakit, Izin)
                $query->orWhere('keterangan', 'like', '%' . $keyword . '%');

                // 3. Cari berdasarkan TAHUN (jika keyword adalah 4 digit angka)
                if (is_numeric($keyword) && strlen($keyword) == 4) {
                    $query->orWhereYear('tanggal_mulai', $keyword)
                        ->orWhereYear('tanggal_selesai', $keyword);
                }

                // 4. Cari berdasarkan NAMA BULAN (Bahasa Indonesia)
                $indonesianMonths = [
                    'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4, 
                    'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8, 
                    'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12
                ];
                $monthNumber = $indonesianMonths[strtolower($keyword)] ?? null;

                if ($monthNumber) {
                    $query->orWhereMonth('tanggal_mulai', $monthNumber)
                        ->orWhereMonth('tanggal_selesai', $monthNumber);
                }

                // 5. Cari berdasarkan TANGGAL LENGKAP (jika formatnya valid)
                try {
                    $searchDate = \Carbon\Carbon::parse($keyword)->format('Y-m-d');
                    $query->orWhere(function ($dateQuery) use ($searchDate) {
                        $dateQuery->where('tanggal_mulai', '<=', $searchDate)
                                ->where('tanggal_selesai', '>=', $searchDate);
                    });
                } catch (\Exception $e) {
                    // Abaikan jika keyword bukan format tanggal yang valid
                }
            });
        }

        // Lanjutkan dengan pengurutan dan paginasi
        $pengajuans = $pengajuansQuery->latest()
            ->paginate(8)
            ->withQueryString();

        return view('dashboard.superadmin-pengajuan', compact('pengajuans'));
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:pengajuan,id_pengajuan',
            'status' => 'required|in:Menunggu,Disetujui,Ditolak',
        ]);

        $pengajuan = Pengajuan::findOrFail($request->id);
        $pengajuan->status = $request->status;
        $pengajuan->save();

        return response()->json(['success' => true, 'message' => 'Status diperbarui.']);
    }
}

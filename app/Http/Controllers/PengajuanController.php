<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = Pengajuan::where('user_id', Auth::user()->id_user)->latest()->get();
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
    public function indexSuperadmin()
    {
        $pengajuans = Pengajuan::with('user')->latest()->get();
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

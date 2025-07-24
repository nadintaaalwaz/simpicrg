<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $userId = $user->id_user; // pastikan kolom ini memang ada
        $today = now()->format('Y-m-d');

        $presensi = PresensiHarian::where('id_user', $userId)
                        ->whereDate('tanggal', $today)
                        ->first();

        $nama = $user->nama;

        return view('dashboard.dashboard_karyawan', compact('presensi', 'nama'));
    }
}

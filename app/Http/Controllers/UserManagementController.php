<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    /**
     * Menampilkan halaman manajemen pengguna.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'superadmin') {
            $users = User::all(); // Superadmin bisa melihat semua user
        } elseif ($user->role === 'admin') {
            $users = User::where('role', 'karyawan')->get(); // Admin hanya melihat karyawan
        } else {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return view('dashboard.superadmin-user-management', compact('users'));
    }

    /**
     * Menampilkan formulir untuk membuat pengguna baru.
     */
    public function create()
    {
        // Menghapus pengambilan data divisi
        return view('dashboard.superadmin-tambah-admin');
    }

    /**
     * Menyimpan pengguna baru ke dalam database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'jenis_kelamin' => 'required|string|in:Laki-laki,Perempuan',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'jenis_kelamin' => $request->jenis_kelamin,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('superadmin.user.management')
                         ->with('success', 'Admin baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir untuk mengedit pengguna.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function edit(User $user)
    {
        return view('dashboard.superadmin-edit-admin', [
            'user' => $user
        ]);
    }

    /**
     * Memperbarui data pengguna di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id_user, 'id_user')],
            'jenis_kelamin' => 'required|string|in:Laki-laki,Perempuan',
            // Password bersifat opsional, hanya divalidasi jika diisi
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Update data dasar pengguna
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->jenis_kelamin = $request->jenis_kelamin;

        // Jika kolom password diisi, maka hash dan update passwordnya
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('superadmin.user.management')
                         ->with('success', 'Data admin berhasil diperbarui.');
    }


    /**
     * Menghapus pengguna dari database.
     */
    public function destroy(User $user)
    {
        if ($user->id_user === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        // Otorisasi: Admin hanya boleh menghapus karyawan
        if (Auth::user()->role === 'admin' && $user->role !== 'karyawan') {
            return back()->with('error', 'Anda tidak memiliki izin untuk menghapus pengguna ini.');
        }
        $user->delete();
        return redirect()->route('superadmin.user.management')->with('success', 'User ini berhasil dihapus.');
    }
}

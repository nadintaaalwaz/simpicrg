<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        $divisions = Division::all(); // ambil semua data divisi
        return view('auth.register', compact('divisions'));
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100', // Ubah 'nama' menjadi 'name'
        'email' => 'required|email|unique:users,email',
        'jenis_kelamin' => 'required|string|max:10',
        'divisi_id' => 'required|exists:divisions,id_divisi',
        'password' => 'required|min:6|confirmed',
        'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $fotoPath = null;
    if ($request->hasFile('foto_profile')) {
        $fotoPath = $request->file('foto_profile')->store('foto_profile', 'public');
    }

    User::create([
        'nama' => $request->name, // Ubah 'nama' menjadi 'name'
        'email' => $request->email,
        'jenis_kelamin' => $request->jenis_kelamin,
        'divisi_id' => $request->divisi_id,
        'password' => Hash::make($request->password),
        'foto_profile' => $fotoPath,
        'role' => 'karyawan', // default
    ]);

    return redirect('/login')->with('success', 'Registrasi berhasil. Silakan login.');
}
}
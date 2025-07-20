<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showForm()
    {
        $divisions = Division::all(); 
        return view('auth.register', compact('divisions'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'                  => 'required|string|max:100',
            'email'                 => 'required|email|unique:users,email',
            'jenis_kelamin'         => 'required|string|in:Laki-laki,Perempuan',
            'divisi_id'             => 'required|exists:divisions,id_divisi', 
            'password'              => ['required', 'confirmed', Password::min(6)],
            'foto_profile'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('foto_profile')) {
            $photoPath = $request->file('foto_profile')->store('foto_profile', 'public');
        }

        User::create([
            'nama'          => $validatedData['name'],
            'email'         => $validatedData['email'],
            'jenis_kelamin' => $validatedData['jenis_kelamin'],
            'divisi_id'     => $validatedData['divisi_id'],
            'password'      => Hash::make($validatedData['password']),
            'foto_profile'  => $photoPath,
            'role'          => 'karyawan',
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
    }
}

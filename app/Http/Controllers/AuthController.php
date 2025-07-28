<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    // Tampilkan form login
    public function loginForm() {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Cek apakah email terdaftar
        $user = User::where('email', $request->input('email'))->first();
        if (!$user) {
            return back()->withErrors([
                'email' => 'Akun tidak ditemukan. Silakan registrasi terlebih dahulu.'
            ])->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect berdasarkan role
            $user = Auth::user();
            if ($user->role === 'superadmin') {
                return redirect('/dashboard-superadmin');
            } elseif ($user->role === 'admin') {
                return redirect('/dashboard-superadmin');
            } elseif ($user->role === 'karyawan') {
                return redirect('/dashboard-karyawan');
            } else {
                Auth::logout(); // jika role tidak dikenali
                return back()->withErrors(['email' => 'Role tidak dikenali.'])->withInput();
            }
        }

        // Email terdaftar tapi password salah
        throw ValidationException::withMessages([
            'email' => 'Login gagal. Email atau password salah.',
        ]);
    }

    // Tampilkan form register
    public function registerForm() {
        return view('auth.register'); 
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

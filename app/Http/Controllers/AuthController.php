<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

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

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect berdasarkan role
            $user = Auth::user();
            if ($user->role === 'superadmin') {
                return redirect('/dashboard-superadmin');
            } elseif ($user->role === 'admin') {
                return redirect('/dashboard-admin');
            } elseif ($user->role === 'karyawan') {
                return redirect('/dashboard-karyawan');
            } else {
                Auth::logout(); // jika role tidak dikenali
                return back()->withErrors(['email' => 'Role tidak dikenali.']);
            }
        }

        // Gagal login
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

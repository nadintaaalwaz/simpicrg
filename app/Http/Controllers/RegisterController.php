<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'gender' => 'required',
            'division' => 'required',
            'password' => 'required|min:6',
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('photo')->store('profile_photos', 'public');

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender,
            'division' => $request->division,
            'password' => Hash::make($request->password),
            'photo' => $path,
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil!');
    }

}

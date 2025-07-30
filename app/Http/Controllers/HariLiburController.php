<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HariLibur;

class HariLiburController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'tanggal' => 'required|date',
        ]);

        HariLibur::create([
            'keterangan' => $request->keterangan,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->back()->with('success', 'Hari libur berhasil ditambahkan.');
    }
}

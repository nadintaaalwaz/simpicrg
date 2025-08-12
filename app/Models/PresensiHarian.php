<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresensiHarian extends Model
{
    use HasFactory;

    protected $table = 'presensi_harian';
    protected $primaryKey = 'id_presensi';

    protected $fillable = [
        'id_user',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'foto_masuk',
        'foto_keluar',
        'status_kehadiran',
    ];
    protected $casts = [
        'tanggal' => 'date', // Otomatis ubah kolom tanggal
        'jam_masuk' => 'datetime', // Mungkin perlu juga untuk jam
        'jam_keluar' => 'datetime', // Mungkin perlu juga untuk jam
    ];

    // Relasi ke tabel users
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}

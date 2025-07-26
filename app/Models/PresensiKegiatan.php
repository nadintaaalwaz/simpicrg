<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresensiKegiatan extends Model
{
    use HasFactory;

    protected $table = 'presensi_kegiatan';

    protected $fillable = [
        'id_user',
        'tanggal',
        'deskripsi_kegiatan',
        'foto',
        'latitude',
        'longitude',
        'waktu_kegiatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    use HasFactory;

    protected $table = 'divisions';
    protected $primaryKey = 'id_divisi'; // Mengubah primary key sesuai dengan kolom di tabel
    protected $fillable = ['name']; // Mengubah kolom yang dapat diisi sesuai dengan kolom di tabel

    public function users()
    {
        return $this->hasMany(User::class, 'divisi_id');
    }
}

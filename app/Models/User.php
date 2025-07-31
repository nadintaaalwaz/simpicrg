<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Tambahkan model Division
use App\Models\Division;

/**
 * @property int $id_user
 * @property string $nama
 * @property string $email
 * @property string $jenis_kelamin
 * @property string $password
 * @property string $foto_profile
 * @property int|null $divisi_id
 * @property string $role
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'email',
        'jenis_kelamin',
        'password',
        'foto_profile',
        'divisi_id',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function division()
    {
        return $this->belongsTo(Division::class, 'divisi_id', 'id_divisi');
    }
}

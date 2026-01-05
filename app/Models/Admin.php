<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    // Sesuaikan ke tabel dan primary key yang ada di DB lama
    protected $table = 'admin';
    protected $primaryKey = 'ID_ADMIN';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'KODE_ADMIN',
        'USERNAME',
        'PASSWORD',
        'NAMA_ADMIN',
        'JABATAN',
        'EMAIL',
        'NO_TELEPON',
        'ALAMAT',
        'AVATAR',
    ];

    protected $hidden = ['PASSWORD'];

    public function logs()
    {
        return $this->hasMany(LogAktivitas::class, 'ADMIN_ID', 'ID_ADMIN');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    use HasFactory;

    protected $table = 'log_aktivitas';
    public $timestamps = false;

    protected $fillable = [
        'ADMIN_ID',
        'BARANG_ID',
        'WAKTU_AKTIVITAS',
        'JENIS_AKTIVITAS',
        'KETERANGAN',
    ];

    protected $casts = [
        'WAKTU_AKTIVITAS' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'ADMIN_ID', 'ID_ADMIN');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'BARANG_ID', 'ID_BARANG');
    }
}

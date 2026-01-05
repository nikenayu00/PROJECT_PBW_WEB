<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\LogAktivitas;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $primaryKey = 'ID_BARANG';
    public $timestamps = false;

    protected $fillable = [
        'NAMA_BARANG',
        'KATEGORI_ID',
        'LOKASI_ID',
        'TANGGAL_PEROLEHAN',
        'JENIS_INVENTARIS',
        'HARGA_PEROLEHAN',
        'JUMLAH',
        'KONDISI',
        'TANGGAL_INPUT',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'KATEGORI_ID', 'ID_KATEGORI');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'LOKASI_ID', 'ID_LOKASI');
    }

    public function logs()
    {
        return $this->hasMany(LogAktivitas::class, 'BARANG_ID', 'ID_BARANG');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'lokasi';
    protected $primaryKey = 'ID_LOKASI';
    public $timestamps = false;
    protected $fillable = ['NAMA_LOKASI', 'KETERANGAN'];

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'LOKASI_ID', 'ID_LOKASI');
    }
}

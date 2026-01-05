<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'ID_KATEGORI';
    public $timestamps = false;
    protected $fillable = ['NAMA_KATEGORI', 'KETERANGAN'];

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'KATEGORI_ID', 'ID_KATEGORI');
    }
}

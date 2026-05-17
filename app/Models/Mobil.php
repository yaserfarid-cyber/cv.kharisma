<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobils';

    protected $fillable = [
        'kode_mobil',
        'nama_mobil',
        'merk',
        'no_polisi',
        'tahun',
        'warna',
        'harga_sewa',
        'status',
    ];

    public function servisKendaraans()
    {
        return $this->hasMany(ServisKendaraan::class, 'mobil_id');
    }
}
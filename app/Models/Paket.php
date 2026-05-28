<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table = 'pakets';

    protected $fillable = [
        'kode_paket',
        'nama_paket',
        'keterangan',
        'harga_satuan',
        'durasi_bulan',
        'status',
    ];
}
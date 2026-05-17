<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggans';

    protected $fillable = [
        'user_id',
        'keterangan',
        'no_polisi',
        'kode_paket',
        'harga_satuan',
        'qty',
        'bln',
        'jumlah',
        'total',
        'status_pelanggan',
    ];

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'pelanggan_id');
    }

    public function pengembalians()
    {
        return $this->hasMany(Pengembalian::class, 'pelanggan_id');
    }

    public function dendas()
    {
        return $this->hasMany(Denda::class, 'pelanggan_id');
    }
}
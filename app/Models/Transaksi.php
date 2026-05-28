<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'kode_transaksi',
        'pelanggan_id',
        'tanggal_transaksi',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_transaksi',
        'catatan',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function detail()
    {
        return $this->hasOne(DetailTransaksi::class, 'transaksi_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'dendas';

    protected $fillable = [
        'pelanggan_id',
        'tanggal_denda',
        'jenis_kerusakan',
        'deskripsi_kerusakan',
        'biaya_denda',
        'status_denda',
        'catatan',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }
}
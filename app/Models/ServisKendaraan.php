<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServisKendaraan extends Model
{
    protected $table = 'servis_kendaraans';

    protected $fillable = [
        'mobil_id',
        'tanggal_servis',
        'jenis_servis',
        'bengkel',
        'biaya_servis',
        'status_servis',
        'catatan',
    ];

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }
}
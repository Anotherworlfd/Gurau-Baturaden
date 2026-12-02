<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'pesanan_id',
        'bukti_bayar',
        'nominal_transfer',
        'status_verifikasi',
        'catatan_admin',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}

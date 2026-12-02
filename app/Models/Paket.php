<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $fillable = [
        'nama_paket',
        'kategori',
        'deskripsi',
        'harga',
        'kuota_harian',
        'gambar',
    ];

    public function keranjangs()
    {
        return $this->hasMany(Keranjang::class);
    }

    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}

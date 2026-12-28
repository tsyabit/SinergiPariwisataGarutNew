<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgenWisata extends Model
{
    protected $table = 'agen_wisatas';

    protected $fillable = [
        'nama_agen',
        'lokasi',
        'kontak',
        'paket_wisata',
        'harga_paket',
        'gambar',
        'deskripsi',
    ];
}

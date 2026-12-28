<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penginapan extends Model
{
    protected $fillable = [
        'wisatawan_id',
        'nama_penginapan',
        'lokasi',
        'harga_per_malam',
        'fasilitas',
        'jumlah_kamar_total',
        'gambar',
        'deskripsi',
    ];

    protected $casts = [
        'harga_per_malam' => 'integer',
    ];

    public function wisatawan(): BelongsTo
    {
        return $this->belongsTo(Wisatawan::class);
    }
}

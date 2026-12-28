<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wisata extends Model
{
    protected $fillable = [
        'wisatawan_id',
        'nama_wisata',
        'lokasi',
        'deskripsi',
        'harga_tiket',
        'gambar',
    ];

    protected $casts = [
        'harga_tiket' => 'integer',
    ];

    public function wisatawan(): BelongsTo
    {
        return $this->belongsTo(Wisatawan::class);
    }
}

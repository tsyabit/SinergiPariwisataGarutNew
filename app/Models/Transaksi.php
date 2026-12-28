<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'wisatawan_id',
        'total_harga',
        'status_pembayaran',
        'metode_pembayaran',
        'bukti_pembayaran',
    ];

    protected $casts = [
        'total_harga' => 'float',
    ];

    public function detailTransaksis(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function wisatawan(): BelongsTo
    {
        return $this->belongsTo(Wisatawan::class);
    }
}

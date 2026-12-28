<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTransaksi extends Model
{
    protected $fillable = [
        'transaksi_id',
        'jenis_item',
        'item_id',
        'nama_item',
        'harga_satuan',
        'jumlah',
        'subtotal',
        'tanggal_kunjungan',
        'tanggal_checkin',
        'tanggal_checkout',
        'jumlah_kamar',
    ];

    protected $casts = [
        'harga_satuan' => 'float',
        'jumlah' => 'integer',
        'subtotal' => 'float',
        'jumlah_kamar' => 'integer',
        'tanggal_kunjungan' => 'date',
        'tanggal_checkin' => 'date',
        'tanggal_checkout' => 'date',
    ];

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }
}

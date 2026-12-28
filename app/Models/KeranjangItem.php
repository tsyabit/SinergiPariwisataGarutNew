<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeranjangItem extends Model
{
    protected $table = 'keranjang_items';

    protected $fillable = [
        'wisatawan_id',
        'jenis_item',
        'item_id',
        'quantity',
        'catatan',
        'tanggal_kunjungan',
        'tanggal_checkin',
        'tanggal_checkout',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'tanggal_checkin' => 'date',
        'tanggal_checkout' => 'date',
    ];

    public function wisatawan(): BelongsTo
    {
        return $this->belongsTo(Wisatawan::class);
    }
}

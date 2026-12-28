<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $fillable = [
        'wisatawan_id',
        'tiket_id',
        'nama_pemesan',
        'email',
        'jumlah_tiket',
        'tanggal_kunjungan',
        'total_harga',
        'status_pembayaran',
        'bukti_pembayaran',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];

    public function tiket()
    {
        return $this->belongsTo(Tiket::class);
    }
}

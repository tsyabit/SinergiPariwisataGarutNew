<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BookingTourGuide extends Model
{
    protected $fillable = [
        'wisatawan_id',
        'tour_guide_id',
        'nama_pemesan',
        'email',
        'tanggal_booking',
        'jumlah_orang',
        'total_harga',
        'catatan',
        'status',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status_pembayaran',
    ];

    protected $casts = [
        'tanggal_booking' => 'date',
        'jumlah_orang' => 'integer',
        'total_harga' => 'integer',
    ];

    public function tourGuide()
    {
        return $this->belongsTo(TourGuide::class);
    }

    public function wisatawan()
    {
        return $this->belongsTo(Wisatawan::class);
    }

    public function guideReview(): HasOne
    {
        return $this->hasOne(GuideReview::class, 'booking_tour_guide_id');
    }
}

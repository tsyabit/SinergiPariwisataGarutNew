<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class TourGuide extends Model
{
    protected $table = 'tour_guides';

    protected $fillable = [
        'wisatawan_id',
        'nama_guide',
        'bahasa',
        'kontak',
        'harga',
        'pengalaman',
        'gambar',
        'deskripsi',
    ];

    protected $casts = [
        'harga' => 'integer',
    ];

    public function wisatawan()
    {
        return $this->belongsTo(Wisatawan::class);
    }

    public function reviews(): HasManyThrough
    {
        return $this->hasManyThrough(
            GuideReview::class,
            BookingTourGuide::class,
            'tour_guide_id',
            'booking_tour_guide_id',
            'id',
            'id'
        );
    }
}

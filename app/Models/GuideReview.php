<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuideReview extends Model
{
    protected $fillable = [
        'booking_tour_guide_id',
        'rating',
        'text',
        'visibility',
        'processing_status',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(BookingTourGuide::class, 'booking_tour_guide_id');
    }

    public function sentimentPredictions(): HasMany
    {
        return $this->hasMany(SentimentPrediction::class, 'guide_review_id');
    }

    public function latestSentimentPrediction()
    {
        return $this->hasOne(SentimentPrediction::class, 'guide_review_id')->latestOfMany('processed_at');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SentimentPrediction extends Model
{
    protected $fillable = [
        'guide_review_id',
        'model_version_id',
        'label',
        'processed_at',
    ];

    protected $casts = ['processed_at' => 'datetime'];

    public function review(): BelongsTo
    {
        return $this->belongsTo(GuideReview::class, 'guide_review_id');
    }

    public function modelVersion(): BelongsTo
    {
        return $this->belongsTo(ModelVersion::class);
    }
}

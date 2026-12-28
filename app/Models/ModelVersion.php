<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelVersion extends Model
{
    protected $fillable = [
        'version',
        'artifact_path',
        'corpus_hash',
        'metrics_json',
        'activated_at',
    ];

    protected $casts = [
        'metrics_json' => 'array',
        'activated_at' => 'datetime',
    ];

    public function predictions(): HasMany
    {
        return $this->hasMany(SentimentPrediction::class);
    }
}

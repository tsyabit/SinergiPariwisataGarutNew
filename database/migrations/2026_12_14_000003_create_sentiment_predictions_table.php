<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sentiment_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guide_review_id')->constrained('guide_reviews')->cascadeOnDelete();
            $table->foreignId('model_version_id')->constrained('model_versions')->restrictOnDelete();
            $table->string('label', 20)->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->unique(['guide_review_id', 'model_version_id'], 'review_model_prediction_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sentiment_predictions');
    }
};

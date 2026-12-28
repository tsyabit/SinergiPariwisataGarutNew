<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guide_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_tour_guide_id')
                ->unique()
                ->constrained('booking_tour_guides')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('text');
            $table->string('visibility', 20)->default('public');
            $table->string('processing_status', 20)->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_reviews');
    }
};

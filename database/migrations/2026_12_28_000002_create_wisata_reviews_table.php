<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wisata_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wisata_id')->constrained('wisatas')->cascadeOnDelete();
            $table->foreignId('wisatawan_id')->constrained('wisatawans')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('ulasan');
            $table->timestamps();
            $table->unique(['wisata_id', 'wisatawan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wisata_reviews');
    }
};

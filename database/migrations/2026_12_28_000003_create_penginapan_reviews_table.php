<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penginapan_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penginapan_id')->constrained('penginapans')->cascadeOnDelete();
            $table->foreignId('wisatawan_id')->constrained('wisatawans')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('ulasan')->nullable();
            $table->timestamps();
            $table->unique(['penginapan_id', 'wisatawan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penginapan_reviews');
    }
};

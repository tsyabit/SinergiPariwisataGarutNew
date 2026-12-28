<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjang_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('wisatawan_id')
                ->constrained('wisatawans')
                ->cascadeOnDelete();

            $table->string('jenis_item');
            $table->unsignedBigInteger('item_id');
            $table->unsignedInteger('quantity')->default(1);

            $table->date('tanggal_kunjungan')->nullable();
            $table->date('tanggal_checkin')->nullable();
            $table->date('tanggal_checkout')->nullable();

            $table->timestamps();

            $table->unique(
                ['wisatawan_id', 'jenis_item', 'item_id'],
                'keranjang_wisatawan_item_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang_items');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();

            $table->string('kode_transaksi')->unique();
            $table->unsignedBigInteger('wisatawan_id');

            $table->decimal('total_harga', 12, 2)->default(0);

            $table->string('status_pembayaran')
                ->default('Belum Dibayar');

            $table->string('metode_pembayaran')->nullable();
            $table->string('bukti_pembayaran')->nullable();

            $table->timestamps();

            $table->index('wisatawan_id');
            $table->index('status_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};

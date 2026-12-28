<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaksi_id')
                ->constrained('transaksis')
                ->cascadeOnDelete();

            // Jenis barang: tiket atau penginapan
            $table->string('jenis_item');

            // ID wisata atau penginapan
            $table->unsignedBigInteger('item_id');

            // Menyimpan nama dan harga saat transaksi dibuat
            $table->string('nama_item');
            $table->decimal('harga_satuan', 12, 2);
            $table->unsignedInteger('jumlah')->default(1);
            $table->decimal('subtotal', 12, 2);

            // Khusus tiket wisata
            $table->date('tanggal_kunjungan')->nullable();

            // Khusus penginapan
            $table->date('tanggal_checkin')->nullable();
            $table->date('tanggal_checkout')->nullable();
            $table->unsignedInteger('jumlah_kamar')->nullable();

            $table->timestamps();

            $table->index(['jenis_item', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};

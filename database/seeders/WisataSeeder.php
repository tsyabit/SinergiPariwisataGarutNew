<?php

namespace Database\Seeders;

use App\Models\Wisata;
use App\Models\Wisatawan;
use Illuminate\Database\Seeder;

class WisataSeeder extends Seeder
{
    public function run(): void
    {
        $ownerId = Wisatawan::where('email', 'wisata@sipgar.test')->value('id');

        $items = [
            [
                'wisatawan_id' => $ownerId,
                'nama_wisata' => 'Gunung Papandayan',
                'lokasi' => 'Garut',
                'deskripsi' => 'Wisata gunung populer dengan pemandangan indah.',
                'harga_tiket' => 35000,
                'gambar' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee',
            ],
            [
                'wisatawan_id' => $ownerId,
                'nama_wisata' => 'Pantai Santolo',
                'lokasi' => 'Pameungpeuk',
                'deskripsi' => 'Pantai indah dengan pasir putih.',
                'harga_tiket' => 20000,
                'gambar' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
            ],
            [
                'wisatawan_id' => $ownerId,
                'nama_wisata' => 'Situ Bagendit',
                'lokasi' => 'Banyuresmi',
                'deskripsi' => 'Danau wisata terkenal di Garut.',
                'harga_tiket' => 15000,
                'gambar' => 'https://images.unsplash.com/photo-1517840901100-8179e982acb7',
            ],
        ];

        foreach ($items as $item) {
            Wisata::firstOrCreate(
                ['nama_wisata' => $item['nama_wisata']],
                $item
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Penginapan;
use App\Models\Wisatawan;
use Illuminate\Database\Seeder;

class PenginapanSeeder extends Seeder
{
    public function run(): void
    {
        $ownerId = Wisatawan::where('email', 'penginapan@sipgar.test')->value('id');

        $items = [
            [
                'wisatawan_id' => $ownerId,
                'nama_penginapan' => 'Hotel Cipanas Garut',
                'lokasi' => 'Tarogong Kaler, Garut',
                'harga_per_malam' => 375000,
                'fasilitas' => 'Kolam air panas, WiFi, parkir, restoran',
                'gambar' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945',
                'deskripsi' => 'Penginapan nyaman dekat kawasan wisata Cipanas Garut.',
            ],
            [
                'wisatawan_id' => $ownerId,
                'nama_penginapan' => 'Villa Darajat Pass',
                'lokasi' => 'Samarang, Garut',
                'harga_per_malam' => 500000,
                'fasilitas' => 'Villa keluarga, pemandangan alam, kolam renang',
                'gambar' => 'https://images.unsplash.com/photo-1518780664697-55e3ad937233',
                'deskripsi' => 'Villa dengan suasana pegunungan dan udara sejuk.',
            ],
            [
                'wisatawan_id' => $ownerId,
                'nama_penginapan' => 'Santolo Beach Inn',
                'lokasi' => 'Pameungpeuk, Garut',
                'harga_per_malam' => 300000,
                'fasilitas' => 'Dekat pantai, kamar AC, parkir',
                'gambar' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85',
                'deskripsi' => 'Penginapan dekat Pantai Santolo untuk liburan keluarga.',
            ],
        ];

        foreach ($items as $item) {
            Penginapan::firstOrCreate(
                ['nama_penginapan' => $item['nama_penginapan']],
                $item
            );
        }
    }
}

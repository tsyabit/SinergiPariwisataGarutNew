<?php

namespace Database\Seeders;

use App\Models\Wisatawan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAccountSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Akun demo tidak boleh dibuat di production.');
        }

        $password = env('SIPGAR_SEED_PASSWORD');
        if (! is_string($password) || strlen($password) < 12) {
            throw new \RuntimeException('SIPGAR_SEED_PASSWORD harus diisi minimal 12 karakter untuk akun demo.');
        }

        $accounts = [
            [
                'nama' => 'Admin SIPGAR',
                'email' => 'admin@sipgar.test',

                'no_hp' => '081200000001',
                'alamat' => 'Garut Kota',
                'role' => 'admin',
            ],
            [
                'nama' => 'Pemilik Wisata Garut',
                'email' => 'wisata@sipgar.test',

                'no_hp' => '081200000002',
                'alamat' => 'Tarogong Kaler, Garut',
                'role' => 'pemilik_wisata',
            ],
            [
                'nama' => 'Pemilik Penginapan Garut',
                'email' => 'penginapan@sipgar.test',

                'no_hp' => '081200000003',
                'alamat' => 'Cipanas, Garut',
                'role' => 'pemilik_penginapan',
            ],
            [
                'nama' => 'Rina Mulyani (Guide)',
                'email' => 'guide@sipgar.test',

                'no_hp' => '081234567890',
                'alamat' => 'Garut',
                'role' => 'tour_guide',
            ],
            [
                'nama' => 'Wisatawan Demo',
                'email' => 'wisatawan@sipgar.test',

                'no_hp' => '081200000005',
                'alamat' => 'Bandung',
                'role' => 'wisatawan',
            ],
        ];

        foreach ($accounts as $account) {
            Wisatawan::firstOrCreate(
                ['email' => $account['email']],
                [
                    'nama' => $account['nama'],
                    'password' => Hash::make($password),
                    'no_hp' => $account['no_hp'],
                    'alamat' => $account['alamat'],
                    'role' => $account['role'],
                ]
            );
        }
    }
}

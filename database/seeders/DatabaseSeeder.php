<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Paket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Gurau',
            'email'    => 'admin@gurau.test',
            'password' => Hash::make('password123'),
            'no_hp'    => '081200000001',
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Pengunjung Gurau',
            'email'    => 'user@gurau.test',
            'password' => Hash::make('password123'),
            'no_hp'    => '081200000002',
            'role'     => 'customer',
        ]);

        Paket::insert([
            [
                'nama_paket'   => 'Tiket Masuk',
                'kategori'     => 'tiket_masuk',
                'deskripsi'    => 'Nikmati pengalaman berwisata di Gurau Baturraden dengan akses area wisata, free perahu, dan area rekreasi.',
                'harga'        => 5000,
                'kuota_harian' => 200,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_paket'   => 'Paket Outbound',
                'kategori'     => 'paket_wisata',
                'deskripsi'    => 'Kegiatan team building & outbound kelompok lengkap dengan instruktur dan area lapangan.',
                'harga'        => 150000,
                'kuota_harian' => 50,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_paket'   => 'Paket Camping',
                'kategori'     => 'paket_wisata',
                'deskripsi'    => 'Paket berkemah malam hari di alam terbuka Gurau Baturraden beserta fasilitas api unggun.',
                'harga'        => 200000,
                'kuota_harian' => 40,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}

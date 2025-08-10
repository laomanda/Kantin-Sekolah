<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\User;

class BarangSeeder extends Seeder
{
    public function run()
    {
        // Ambil user kantin
        $kantinUser = User::where('username', 'kantin')->first();
        
        if (!$kantinUser) {
            $this->command->error('User kantin tidak ditemukan. Jalankan UserSeeder terlebih dahulu.');
            return;
        }

        $barangs = [
            [
                'nama_barang' => 'Nasi Goreng',
                'harga' => 15000,
                'stok' => 50,
                'user_id' => $kantinUser->id,
            ],
            [
                'nama_barang' => 'Mie Goreng',
                'harga' => 12000,
                'stok' => 40,
                'user_id' => $kantinUser->id,
            ],
            [
                'nama_barang' => 'Es Teh Manis',
                'harga' => 3000,
                'stok' => 100,
                'user_id' => $kantinUser->id,
            ],
            [
                'nama_barang' => 'Es Jeruk',
                'harga' => 4000,
                'stok' => 80,
                'user_id' => $kantinUser->id,
            ],
            [
                'nama_barang' => 'Ayam Goreng',
                'harga' => 18000,
                'stok' => 30,
                'user_id' => $kantinUser->id,
            ],
            [
                'nama_barang' => 'Sate Ayam',
                'harga' => 20000,
                'stok' => 25,
                'user_id' => $kantinUser->id,
            ],
            [
                'nama_barang' => 'Bakso',
                'harga' => 10000,
                'stok' => 60,
                'user_id' => $kantinUser->id,
            ],
            [
                'nama_barang' => 'Soto Ayam',
                'harga' => 12000,
                'stok' => 35,
                'user_id' => $kantinUser->id,
            ],
            [
                'nama_barang' => 'Es Krim',
                'harga' => 5000,
                'stok' => 0, // Stok habis
                'user_id' => $kantinUser->id,
            ],
            [
                'nama_barang' => 'Kue Bolu',
                'harga' => 8000,
                'stok' => 0, // Stok habis
                'user_id' => $kantinUser->id,
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }

        $this->command->info('Data barang kantin berhasil ditambahkan!');
    }
} 
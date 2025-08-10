<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Topup;
use App\Models\Withdrawal;
use App\Models\User;
use App\Models\Siswa;

class TopupWithdrawalSeeder extends Seeder
{
    public function run()
    {
        // Ambil user bank
        $bankUser = User::where('username', 'bank')->first();
        
        if (!$bankUser) {
            $this->command->error('User bank tidak ditemukan. Jalankan UserSeeder terlebih dahulu.');
            return;
        }

        // Ambil beberapa siswa
        $siswas = Siswa::limit(5)->get();
        
        if ($siswas->isEmpty()) {
            $this->command->error('Data siswa tidak ditemukan. Jalankan DatabaseSeeder terlebih dahulu.');
            return;
        }

        // Data Topup
        $topups = [
            ['jumlah' => 50000, 'siswa_id' => $siswas[0]->id, 'user_id' => $bankUser->id],
            ['jumlah' => 75000, 'siswa_id' => $siswas[1]->id, 'user_id' => $bankUser->id],
            ['jumlah' => 100000, 'siswa_id' => $siswas[2]->id, 'user_id' => $bankUser->id],
            ['jumlah' => 25000, 'siswa_id' => $siswas[3]->id, 'user_id' => $bankUser->id],
            ['jumlah' => 150000, 'siswa_id' => $siswas[4]->id, 'user_id' => $bankUser->id],
        ];

        foreach ($topups as $topup) {
            Topup::create($topup);
        }

        // Data Withdrawal
        $withdrawals = [
            ['jumlah' => 20000, 'siswa_id' => $siswas[0]->id, 'user_id' => $bankUser->id],
            ['jumlah' => 15000, 'siswa_id' => $siswas[1]->id, 'user_id' => $bankUser->id],
            ['jumlah' => 30000, 'siswa_id' => $siswas[2]->id, 'user_id' => $bankUser->id],
            ['jumlah' => 10000, 'siswa_id' => $siswas[3]->id, 'user_id' => $bankUser->id],
            ['jumlah' => 50000, 'siswa_id' => $siswas[4]->id, 'user_id' => $bankUser->id],
        ];

        foreach ($withdrawals as $withdrawal) {
            Withdrawal::create($withdrawal);
        }

        $this->command->info('Data topup dan withdrawal berhasil ditambahkan!');
    }
} 
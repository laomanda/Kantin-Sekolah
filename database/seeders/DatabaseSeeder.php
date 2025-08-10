<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles
        $roles = ['admin', 'bank', 'kantin', 'siswa'];
        $roleIds = [];
        foreach ($roles as $role) {
            $roleModel = Role::firstOrCreate(['name' => $role]);
            $roleIds[$role] = $roleModel->id;
        }

        // Seed users per role
        $users = [
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role_id' => $roleIds['admin'],
            ],
            [
                'username' => 'bank',
                'password' => Hash::make('bank123'),
                'role_id' => $roleIds['bank'],
            ],
            [
                'username' => 'kantin',
                'password' => Hash::make('kantin123'),
                'role_id' => $roleIds['kantin'],
            ],
            [
                'username' => 'siswa',
                'password' => Hash::make('siswa123'),
                'role_id' => $roleIds['siswa'],
            ],
        ];
        foreach ($users as $user) {
            User::firstOrCreate(['username' => $user['username']], $user);
        }
        
        // Jalankan seeder untuk data barang, topup, dan withdrawal
        $this->call([
            BarangSeeder::class,
            TopupWithdrawalSeeder::class,
        ]);
    }
}

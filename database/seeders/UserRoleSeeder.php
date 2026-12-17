<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Muhammad Ibrahim',
                'email' => 'siswa@emateri.test',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Ahmad Zaki, M.Kom',
                'email' => 'guru@emateri.test',
                'role' => 'guru',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Admin E-Materi',
                'email' => 'admin@emateri.test',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                $account
            );
        }
    }
}
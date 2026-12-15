<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Administrator',
                'email'    => 'admin@kampus.ac.id',
                'role'     => 'admin',
                'password' => Hash::make('password123'),
            ],
            [
                'name'     => 'Budi Mahasiswa',
                'email'    => 'mahasiswa@kampus.ac.id',
                'role'     => 'mahasiswa',
                'password' => Hash::make('password123'),
            ],
            [
                'name'     => 'Siti Alumni',
                'email'    => 'alumni@kampus.ac.id',
                'role'     => 'alumni',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
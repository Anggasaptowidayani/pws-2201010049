<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // forceCreate: role sengaja tidak ada di #[Fillable], jadi diisi lewat sini
        User::forceCreate([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'admin123',
            'role' => 'admin',
        ]);

        User::forceCreate([
            'name' => 'Operator',
            'email' => 'operator@example.com',
            'password' => 'operator123',
            'role' => 'operator',
        ]);

        User::forceCreate([
            'name' => 'Mahasiswa',
            'email' => 'user@example.com',
            'password' => 'user123',
            'role' => 'user',
        ]);
    }
}
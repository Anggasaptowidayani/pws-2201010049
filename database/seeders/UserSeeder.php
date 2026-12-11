<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@example.com'
        ]);

        $admin->forceFill([
            'name' => 'Admin',
            'password' => 'admin123',
            'role' => 'admin',
        ])->save();

        $user = User::firstOrNew([
            'email' => 'user@example.com'
        ]);

        $user->forceFill([
            'name' => 'Mahasiswa',
            'password' => 'user123',
            'role' => 'user',
        ])->save();
    }
}
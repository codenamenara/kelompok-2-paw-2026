<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Password otomatis di-hash oleh cast 'hashed' di model User
        User::updateOrCreate(
            ['email' => 'admin@restoran.com'],
            [
                'name'     => 'Admin Restoran',
                'no_hp'    => '081234567890',
                'password' => 'admin123',
                'role'     => 'admin',
            ]
        );
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@laundry.com',
            'password' => 'admin123',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir',
            'username' => 'kasir',
            'email' => 'kasir@laundry.com',
            'password' => 'kasir123',
            'role' => 'kasir',
        ]);
    }
}

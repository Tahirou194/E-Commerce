<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@demo.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Alice Client',
            'email' => 'alice@demo.com',
            'password' => Hash::make('client123'),
            'role' => 'client',
        ]);
        User::create([
            'name' => 'Bob Client',
            'email' => 'bob@demo.com',
            'password' => Hash::make('client123'),
            'role' => 'client',
        ]);
    }
}

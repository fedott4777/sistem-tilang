<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name'     => 'Admin Utama',
            'email'    => 'admin@tilang.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Petugas Satu',
            'email'    => 'petugas1@tilang.com',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
        ]);
    }
}
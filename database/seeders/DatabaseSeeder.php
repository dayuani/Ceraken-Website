<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Ceraken',
            'email' => 'admin@gmail.com', // gunakan email untuk standar Laravel
            'password' => Hash::make('1234'),
        ]);
    }
}
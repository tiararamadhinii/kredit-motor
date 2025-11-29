<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'adminkreditmotor',
            'name' => 'Administrator Kredit Motor',
            'email' => 'admin@kreditmotor.com',
            'password' => Hash::make('adminkreditmotor'),
            'role' => 1
        ]);
    }
}

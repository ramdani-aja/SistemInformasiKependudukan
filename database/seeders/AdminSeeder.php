<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin0411@gmail.com'],
            [
                'name' => 'Pengurus RT 04/11',
                'password' => Hash::make('admin0411'),
                'role' => 'admin',
                'status' => 'active',
            ],
        );
    }
}

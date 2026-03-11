<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@skynet.com'],
            [
                'name'     => 'Admin',
                'email'    => 'admin@skynet.com',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );
    }
}

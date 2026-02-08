<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default sesuai aturan:
        // email: admin@promosindo.com
        // pw: password
        User::updateOrCreate(
            ['email' => 'admin@promosindo.com'],
            [
                'name' => 'Admin Promosindo',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );
    }
}

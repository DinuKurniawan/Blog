<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed production baseline account only.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@blog.com'],
            [
                'name' => 'Admin Blog',
                'role' => 'admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );
    }
}

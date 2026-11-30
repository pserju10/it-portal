<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insertOrIgnore([
            'name' => 'IT Portal Admin',
            'email' => 'admin@ucc.edu.jm',
            'email_verified_at' => now(),
            'password' => '$2y$10$trWE3jZvcYncqX9qi52tKuWvU.RpMUSoDURLekFGImmpNGLREwGKW',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

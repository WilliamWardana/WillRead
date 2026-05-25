<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // Wajib ada

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'William',
                'email' => 'william@example.com',
                'password' => bcrypt('123123123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Wardana',
                'email' => 'wardana@example.com',
                'password' => bcrypt('123123123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('author')->insert([
            ['name' => 'F. Scott Fitzgerald'],
            ['name' => 'Stephen Hawking'],
            ['name' => 'Sun Tzu'],
            ['name' => 'Eric Ries'],
            ['name' => 'Yuval Noah Harari'],
            ['name' => 'Robert C. Martin'],
            ['name' => 'Frank Herbert'],
            ['name' => 'James Clear'],
            ['name' => 'George Orwell'],
            ['name' => 'Daniel Kahneman'],
        ]);
    }
}

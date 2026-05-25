<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('genres')->insert([
            ['name' => 'Fiction'],
            ['name' => 'Self-Improvement & Psychology'],
            ['name' => 'History & Science'],
            ['name' => 'Technology & Programming'],
            ['name' => 'Business & Finance'],
            ['name' => 'Health & Wellness'],
            ['name' => 'Travel & Adventure'],
            ['name' => 'Cooking & Food'],
            ['name' => 'Art & Design'],
        ]);
    }
}

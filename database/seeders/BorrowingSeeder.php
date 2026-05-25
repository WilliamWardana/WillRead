<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('borrowings')->insert([
            [
                'user_id' => 5,
                'book_id' => 1,
                'borrowed_at' => '2026-01-15',
                'due_at' => '2026-01-25',
                'due_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

<?php

namespace Database\Seeders;
use App\Models\Product;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('product')->insert([
            [
            'id' => (string) Str::uuid(), // Generate UUID
            'tile' => 'Aiman',
            'description' => 'aiman@example.com',
            'created_at' => Carbon::now(),               // ✅ Timestamp
            'updated_at' => Carbon::now(),
            ],
            [
            'id' => (string) Str::uuid(), // Generate UUID
            'tile' => 'Aqilah',
            'description' => 'aqilah@example.com',
            'created_at' => Carbon::now(),               // ✅ Timestamp
            'updated_at' => Carbon::now(),
            ],
            [
            'id' => (string) Str::uuid(), // Generate UUID
            'tile' => 'Wafiq',
            'description' => 'wafiq@example.com',
            'created_at' => Carbon::now(),               // ✅ Timestamp
            'updated_at' => Carbon::now(),
            ],
            [
            'id' => (string) Str::uuid(), // Generate UUID
            'tile' => 'Hakim',
            'description' => 'hakim@example.com',
            'created_at' => Carbon::now(),               // ✅ Timestamp
            'updated_at' => Carbon::now(),
            ]

        ]);
    }
}

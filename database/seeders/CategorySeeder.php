<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use illuminate\Support\Facades\DB;
use illuminate\Support\Facades\Hash;

class CategorySeeder extends Seeder
{

    public function run(): void
    {
        DB::table('categories')->insert([
    'name' => "VHS",
    ]);

    DB::table('categories')->insert([
    'name' => "DVD",
    ]);

    DB::table('categories')->insert([
    'name' => "Blu-Ray",
    ]);
    }
}

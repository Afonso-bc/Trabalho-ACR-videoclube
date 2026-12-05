<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use illuminate\Support\Facades\DB;
use illuminate\Support\Facades\Hash;

class FormatoSeeder extends Seeder
{

    public function run(): void
    {
        DB::table('formatos')->insert([
    'nome' => "VHS",
    'for_id' => "1",
    ]);

    DB::table('formatos')->insert([
    'nome' => "DVD",
    'for_id' => "2",
    ]);

    DB::table('formatos')->insert([
    'nome' => "Blu-Ray",
    'for_id' => "3",
    ]);
    }
}

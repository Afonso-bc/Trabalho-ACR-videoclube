<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use illuminate\Support\Facades\DB;
use illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {
       DB::table('users')->insert([
        'nome' => "vendedor",
        'email' => "vendedor@videoclube.pt",
        'password' => Hash::make('vdb'),
        'isAdmin' => true,
        ]);

        DB::table('users')->insert([
        'nome' => "cliente",
        'email' => "cliente@videoclube.pt",
        'password' => Hash::make('cliente'),
        ]);
    }
}





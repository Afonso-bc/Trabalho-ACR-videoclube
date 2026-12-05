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
        'name' => "admin",
        'email' => "admin@videoclube.pt",
        'password' => Hash::make('admin'),
        'isAdmin' => true,
        ]);

        DB::table('users')->insert([
        'name' => "client",
        'email' => "client@videoclube.pt",
        'password' => Hash::make('client'),
        ]);
    }
}





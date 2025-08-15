<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name'     => 'Eduardo Erazo',
                'email'    => 'admin@example.com',
                'password' => Hash::make('password123'),
                'age'      => 27
            ],
            [
                'name'     => 'Juan Pérez',
                'email'    => 'juan@example.com',
                'password' => Hash::make('password123'),
                'age'      => 25
            ],
            [
                'name'     => 'María López',
                'email'    => 'maria@example.com',
                'password' => Hash::make('password123'),
                'age'      => 28
            ]
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'tiara24si@mahasiswa.pcr.ac.id'],
            [
                'name' => 'Tiara',
                'password' => Hash::make('Mahasiswa123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}

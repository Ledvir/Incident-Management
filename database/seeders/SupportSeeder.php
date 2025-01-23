<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SupportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Supports - Project 1
        DB::table('users')->insert([
            [
                'name' => 'Support S1',
                'email' => 'support@example.com',
                'password' => Hash::make('12345678'),
                'role' => 1,
            ],
            [
                'name' => 'Support S2',
                'email' => 'support2@example.com',
                'password' => Hash::make('12345678'),
                'role' => 1,
            ]
        ]);
    }
}

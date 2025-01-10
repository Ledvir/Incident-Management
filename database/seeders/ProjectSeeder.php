<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('projects')->insert([
            [
                'name' => 'Project A',
                'description' => 'Project A is to develop a modern website.',
            ],
            [
                'name' => 'Project B',
                'description' => 'Project B consists of developing an Android application.',
            ]
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Category A1',
                'project_id' => 1,
            ],
            [
                'name' => 'Category A2',
                'project_id' => 1,
            ],
            [
                'name' => 'Category B1',
                'project_id' => 2,
            ],
            [
                'name' => 'Category B2',
                'project_id' => 2,
            ]
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProjectUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('project_user')->insert([
            [
                'project_id' => 1,
                'user_id' => 3,
                'level_id' => 1,
            ],
            [
                'project_id' => 1,
                'user_id' => 4,
                'level_id' => 2,
            ],
        ]);
    }
}

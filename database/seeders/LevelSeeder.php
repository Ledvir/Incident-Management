<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('levels')->insert([
            [   
                'name' => 'Telephone support',
                'project_id' => 1,            
            ],
            [
                'name' => 'Sending a technician',
                'project_id' => 1,            
            ],
            [
                'name' => 'Help Desk',
                'project_id' => 2,            
            ],
            [
                'name' => 'Specialized consultation',
                'project_id' => 2,            
            ]
        ]);
    }
}

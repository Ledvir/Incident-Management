<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IncidentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('incidents')->insert([
            'title' => 'First incident',
            'description' => 'What happens is that a problem was found on the page and it was closed.',
            'severity' => 'N',
            'category_id' => 2,
            'project_id' => 1,
            'level_id' => 1,
            'client_id' => 2,
            'support_id' => 3,
            'created_at' => now(),
        ]);
    }
}

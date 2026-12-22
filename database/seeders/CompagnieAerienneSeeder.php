<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompagnieAerienneSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('compagnie_aeriennes')->insert([
            [
                'Nom' => 'Royal Air Maroc',
                'description' => 'Compagnie aérienne marocaine',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'Nom' => 'Air France',
                'description' => 'Compagnie aérienne française',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'Nom' => 'Qatar Airways',
                'description' => 'Compagnie aérienne qatarie',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
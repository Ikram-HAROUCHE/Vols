<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VolSeeder extends Seeder
{
    public function run(): void
    {
        $compagnie1 = DB::table('compagnie_aeriennes')
            ->where('Nom', 'Royal Air Maroc')
            ->first();

        $compagnie2 = DB::table('compagnie_aeriennes')
            ->where('Nom', 'Air France')
            ->first();

        $compagnie3 = DB::table('compagnie_aeriennes')
            ->where('Nom', 'Qatar Airways')
            ->first();

        DB::table('vols')->insert([
            [
                'NumeroVol' => 'AT123',
                'Destination' => 'Paris',
                'compagnie_id' => $compagnie1->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'NumeroVol' => 'AF456',
                'Destination' => 'Casablanca',
                'compagnie_id' => $compagnie2->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'NumeroVol' => 'QR789',
                'Destination' => 'Doha',
                'compagnie_id' => $compagnie3->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

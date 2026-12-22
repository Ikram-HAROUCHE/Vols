<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompagnieAerienne;
use App\Models\Vol;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        CompagnieAerienne::factory(10)->create();

        Vol::factory(50)->create();
    }
}

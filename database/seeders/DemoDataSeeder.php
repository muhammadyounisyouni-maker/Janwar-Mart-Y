<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use RuntimeException;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('Demo data may only be seeded in a non-production environment.');
        }

        $this->call([
            CategorySeeder::class,
            AdminSeeder::class,
            DemoAnimalSeeder::class,
            DemoDoctorSeeder::class,
        ]);
    }
}

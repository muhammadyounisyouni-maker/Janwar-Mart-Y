<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (env('SEED_DEMO_ANIMALS', false)) {
            $this->call(DemoDataSeeder::class);
        } else {
            $this->call([
                CategorySeeder::class,
                AdminSeeder::class,
            ]);
        }
    }
}

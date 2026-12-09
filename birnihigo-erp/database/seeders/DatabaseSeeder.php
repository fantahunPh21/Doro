<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BirnihigoSeeder::class,
            BirnihigoDemoDataSeeder::class,
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Llama aquí a tus seeders
        $this->call(ProductosARASeeder::class);
    }
}

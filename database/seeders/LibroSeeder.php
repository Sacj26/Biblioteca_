<?php

namespace Database\Seeders;

use App\Models\libro;
use Illuminate\Database\Seeder;

class LibroSeeder extends Seeder
{
    /**
     * Ejecuta el seeder de libros.
     */
    public function run(): void
    {
        // Crear 100 libros de prueba usando el factory
        libro::factory()->count(100)->create();
        
        $this->command->info('✅ Se crearon 100 libros de prueba exitosamente.');
    }
}

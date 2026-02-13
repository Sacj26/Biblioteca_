<?php

namespace Database\Factories;

use App\Models\libro;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\libro>
 */
class LibroFactory extends Factory
{
    protected $model = libro::class;

    /**
     * Define el estado por defecto del modelo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $generos = ['Ficción', 'No Ficción', 'Ciencia Ficción', 'Fantasía', 'Misterio', 'Romance', 'Terror', 'Historia', 'Biografía', 'Autoayuda', 'Técnico', 'Educativo'];
        $editoriales = ['Planeta', 'Alfaguara', 'Anagrama', 'Penguin Random House', 'Salamandra', 'Tusquets', 'Debolsillo', 'Océano', 'Paidós', 'Crítica'];
        $idiomas = ['Español', 'Inglés', 'Francés', 'Alemán', 'Italiano'];
        
        return [
            'nombre' => fake()->sentence(rand(2, 4)),
            'isbn' => fake()->isbn13(),
            'editorial' => fake()->randomElement($editoriales),
            'año_publicacion' => fake()->numberBetween(1950, 2026),
            'genero' => fake()->randomElement($generos),
            'num_paginas' => fake()->numberBetween(100, 800),
            'idioma' => fake()->randomElement($idiomas),
            'precio' => fake()->randomFloat(2, 10, 150),
            'stock' => fake()->numberBetween(0, 50),
            'descripcion' => fake()->text(200),
            'autor' => fake()->name(),
        ];
    }
}

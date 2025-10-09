<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->randomElement([
                'Tecnología',
                'Programación',
                'Diseño',
                'Marketing',
                'Negocios',
                'Desarrollo Personal',
                'Salud y Bienestar',
                'Ciencia',
                'Arte',
                'Educación'
            ]),
            'body' => $this->faker->paragraph(3),
        ];
    }
}

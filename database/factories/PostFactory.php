<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $user = User::inRandomOrder()->first();
        $categoria = Categoria::inRandomOrder()->first();
        
        return [
            'name' => $this->faker->sentence(6),
            'body' => $this->faker->paragraphs(5, true),
            'user_id' => $user ? $user->id : User::factory(),
            'categoria_id' => $categoria ? $categoria->id : Categoria::factory(),
        ];
    }
}

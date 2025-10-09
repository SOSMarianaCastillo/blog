<?php

namespace Database\Factories;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    protected $model = Tag::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->unique()->randomElement([
                'PHP',
                'Laravel',
                'JavaScript',
                'Vue.js',
                'React',
                'Node.js',
                'MySQL',
                'CSS',
                'HTML',
                'Python',
                'Django',
                'Bootstrap',
                'Tailwind',
                'API REST',
                'Git',
                'Docker',
                'AWS',
                'DevOps',
                'Testing',
                'Seguridad'
            ]),
        ];
    }
}

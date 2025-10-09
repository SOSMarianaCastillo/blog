<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $titles = ['Developer', 'Designer', 'Writer', 'Teacher', 'Student', 'Engineer', 'Artist', 'Manager', 'Consultant', 'Analyst'];
        
        return [
            'title' => $this->faker->randomElement($titles),
            'biografia' => $this->faker->paragraph(2),
            'website' => $this->faker->domainName(),
            'user_id' => User::factory(),
        ];
    }
}

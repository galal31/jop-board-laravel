<?php

namespace Database\Factories\user;

use App\Models\User;
use App\Models\user\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'title' => $this->faker->sentence(),
            'body' => $this->faker->paragraph(),
            'active' => rand(0, 1)
        ];
    }
}

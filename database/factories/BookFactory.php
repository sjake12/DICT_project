<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'author' => fake()->name(),
            'genre' => fake()->randomElement(['Action', 'Sci-Fi', 'Romance', 'Documentary', 'Fantasy']),
            'publication_year' => fake()->year($max = 'now'),
        ];
    }
}

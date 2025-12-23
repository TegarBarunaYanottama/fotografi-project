<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Photo>
 */
class PhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    return [
        'title' => fake()->sentence(4),
        'description' => fake()->paragraph(),
        'category' => fake()->word(),
        'image_url' => 'https://picsum.photos/600/400?random=' . rand(1, 100),
    ];
}}

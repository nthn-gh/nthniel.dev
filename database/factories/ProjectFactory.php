<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

// Makes fake projects for the automated tests
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'category' => 'Web App',
            'project_url' => fake()->url(),
        ];
    }
}

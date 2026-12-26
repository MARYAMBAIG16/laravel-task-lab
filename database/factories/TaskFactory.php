<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'course' => 'DevOps',
            'due_date' => '2027-01-15',
            'status' => 'Pending',
        ];
    }
}

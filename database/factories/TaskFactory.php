<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'department_id' => Department::factory(),
            'created_by' => User::factory(),
            'assigned_to' => null,
            'priority' => fake()->randomElement([
                'low', 'medium', 'high', 'urgent'
            ]),
            'status' => 'pending',
            'due_date' => fake()->dateTimeBetween('now', '+1 month'),
            'completed_at' => null,
        ];
    }
}
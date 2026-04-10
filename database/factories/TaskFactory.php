<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = $this->faker->randomElement(['pending', 'completed', 'non_compliant']);
        return [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'due_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'assigned_user' => $this->faker->numberBetween(1, 10),
            'priority' => $this->faker->randomElement(['low', 'medium', 'high']),
            'status' => $status,
            'corrective_action' => $status === 'non_compliant' ? $this->faker->paragraph() : null,
        ];
    }
}

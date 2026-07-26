<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\Task;
use App\Models\TaskApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TaskApplication>
 */
class TaskApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'task_id' => Task::factory(),
            'freelancer_id' => User::factory()->freelancer(),
            'proposed_amount' => fake()->numberBetween(150, 3000),
            'proposed_duration_days' => fake()->numberBetween(1, 25),
            'cover_letter' => fake()->paragraphs(2, true),
            'status' => fake()->randomElement(ApplicationStatus::cases()),
            'completion_note' => null,
            'extension_days' => null,
            'extension_reason' => null,
        ];
    }

    /**
     * Indicate that the application status is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Pending,
        ]);
    }

    /**
     * Indicate that the application status is accepted.
     */
    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Accepted,
        ]);
    }

    /**
     * Indicate that the application status is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Completed,
            'completion_note' => fake()->paragraph(),
        ]);
    }

    /**
     * Indicate that the application status is rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Rejected,
        ]);
    }

    /**
     * Indicate that the application status is withdrawn.
     */
    public function withdrawn(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Withdrawn,
        ]);
    }
}

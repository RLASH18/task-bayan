<?php

namespace Database\Factories;

use App\Enums\AiModerationStatus;
use App\Enums\TaskStatus;
use App\Models\Category;
use App\Models\Task;
use App\Models\User;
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
        $budgetMin = fake()->numberBetween(1000, 15000);
        $budgetMax = $budgetMin + fake()->numberBetween(2000, 25000);

        return [
            'customer_id' => User::factory()->customer(),
            'category_id' => Category::factory(),
            'title' => fake()->sentence(6),
            'description' => fake()->paragraphs(3, true),
            'budget_min' => $budgetMin,
            'budget_max' => $budgetMax,
            'duration_days' => fake()->numberBetween(1, 30),
            'deadline' => fake()->dateTimeBetween('+1 week', '+2 months'),
            'location' => fake()->randomElement([
                'Remote',
                'Manila, Philippines',
                'Cebu City, Philippines',
                'Davao City, Philippines',
                'Quezon City, Philippines',
                'Makati City, Philippines',
                'Taguig / BGC, Philippines',
                'Pampanga, Philippines',
            ]),
            'status' => fake()->randomElement([
                TaskStatus::Open,
                TaskStatus::Open,
                TaskStatus::Open,
                TaskStatus::Open,
                TaskStatus::InProgress,
                TaskStatus::Completed,
            ]),
            'ai_moderation_status' => AiModerationStatus::Approved,
            'ai_moderation_notes' => 'Content complies with platform standards',
        ];
    }

    /**
     * Indicate that the task is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::Pending,
            'ai_moderation_status' => AiModerationStatus::Pending,
        ]);
    }

    /**
     * Indicate that the task is open.
     */
    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::Open,
            'ai_moderation_status' => AiModerationStatus::Approved,
        ]);
    }

    /**
     * Indicate that the task is rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::Rejected,
            'ai_moderation_status' => AiModerationStatus::Rejected,
            'rejection_reason' => 'Violates community guidelines',
        ]);
    }

    /**
     * Indicate that the task is in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::InProgress,
            'ai_moderation_status' => AiModerationStatus::Approved,
        ]);
    }

    /**
     * Indicate that the task is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::Completed,
            'ai_moderation_status' => AiModerationStatus::Approved,
        ]);
    }

    /**
     * Indicate that the task is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::Cancelled,
            'ai_moderation_status' => AiModerationStatus::Approved,
        ]);
    }
}

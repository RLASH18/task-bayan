<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\Task;
use App\Models\User;
use App\Models\UserInteraction;
use Illuminate\Database\Seeder;

class UserInteractionSeeder extends Seeder
{
    /**
     * Seed sample freelancer interaction data for the recommendation algorithm.
     */
    public function run(): void
    {
        $freelancers = User::where('user_type', UserType::Freelancer)->get();
        $tasks = Task::all();

        if ($freelancers->isEmpty() || $tasks->isEmpty()) {
            return;
        }

        $interactionTypes = ['view', 'click', 'apply', 'save', 'share'];

        foreach ($freelancers as $freelancer) {
            // Pick 2-4 random tasks for each freelancer to interact with
            $randomTasks = $tasks->random(min(4, $tasks->count()));

            foreach ($randomTasks as $task) {
                $type = fake()->randomElement($interactionTypes);

                UserInteraction::create([
                    'user_id' => $freelancer->id,
                    'task_id' => $task->id,
                    'category_id' => $task->category_id,
                    'interaction_type' => $type,
                    'interaction_weight' => UserInteraction::getWeightForType($type),
                    'created_at' => now()->subDays(fake()->numberBetween(1, 25)),
                ]);
            }
        }
    }
}

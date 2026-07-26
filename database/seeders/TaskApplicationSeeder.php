<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\UserType;
use App\Models\Task;
use App\Models\TaskApplication;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $freelancers = User::where('user_type', UserType::Freelancer)->get();
        $tasks = Task::all();

        if ($freelancers->isEmpty() || $tasks->isEmpty()) {
            return;
        }

        $mainFreelancer = User::where('email', 'freelancer@example.com')->first() ?? $freelancers->first();

        // Seed applications for main freelancer across various tasks
        $sampleTasks = $tasks->take(4);
        $statuses = [
            ApplicationStatus::Pending,
            ApplicationStatus::Accepted,
            ApplicationStatus::Completed,
            ApplicationStatus::Rejected,
        ];

        foreach ($sampleTasks as $index => $task) {
            $status = $statuses[$index % count($statuses)];
            $proposedAmount = $task->budget_min ? ($task->budget_min + 50) : 250;

            TaskApplication::firstOrCreate(
                [
                    'task_id' => $task->id,
                    'freelancer_id' => $mainFreelancer->id,
                ],
                [
                    'proposed_amount' => $proposedAmount,
                    'proposed_duration_days' => max(1, $task->duration_days - 1),
                    'cover_letter' => "Hello! I am highly experienced in this field and can deliver high-quality work within the specified timeframe. Looking forward to discussing this project with you.",
                    'status' => $status,
                    'completion_note' => $status === ApplicationStatus::Completed ? 'Completed all milestone requirements on schedule.' : null,
                ]
            );
        }

        // Seed random applications for other freelancers ensuring unique (task_id, freelancer_id)
        foreach ($tasks as $task) {
            // Pick 1-3 random freelancers (excluding ones who already applied)
            $existingFreelancerIds = TaskApplication::where('task_id', $task->id)->pluck('freelancer_id');
            $eligibleFreelancers = $freelancers->whereNotIn('id', $existingFreelancerIds)->shuffle();

            $applicants = $eligibleFreelancers->take(rand(1, 3));

            foreach ($applicants as $freelancer) {
                $proposedAmount = $task->budget_min
                    ? rand((int) $task->budget_min, (int) ($task->budget_max ?? $task->budget_min + 200))
                    : rand(100, 500);

                TaskApplication::create([
                    'task_id' => $task->id,
                    'freelancer_id' => $freelancer->id,
                    'proposed_amount' => $proposedAmount,
                    'proposed_duration_days' => max(1, $task->duration_days + rand(-2, 2)),
                    'cover_letter' => "Hi! I would love to assist you with '{$task->title}'. I have 4+ years of experience delivering similar projects.",
                    'status' => fake()->randomElement([
                        ApplicationStatus::Pending,
                        ApplicationStatus::Pending,
                        ApplicationStatus::Accepted,
                        ApplicationStatus::Rejected,
                        ApplicationStatus::Withdrawn,
                    ]),
                ]);
            }
        }
    }
}

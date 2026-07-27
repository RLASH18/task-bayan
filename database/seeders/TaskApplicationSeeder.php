<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\TaskStatus;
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

        // Seed diverse applications for main freelancer across open & in-progress tasks
        $sampleTasks = $tasks->take(6);
        $statuses = [
            ApplicationStatus::Pending,
            ApplicationStatus::Accepted,
            ApplicationStatus::Completed,
            ApplicationStatus::Rejected,
            ApplicationStatus::Pending,
            ApplicationStatus::Withdrawn,
        ];

        foreach ($sampleTasks as $index => $task) {
            $status = $statuses[$index % count($statuses)];
            $proposedAmount = $task->budget_min ? ($task->budget_min + 500) : 5000;

            TaskApplication::firstOrCreate(
                [
                    'task_id' => $task->id,
                    'freelancer_id' => $mainFreelancer->id,
                ],
                [
                    'proposed_amount' => $proposedAmount,
                    'proposed_duration_days' => max(1, $task->duration_days - 1),
                    'cover_letter' => "Hello! I am highly interested in working on '{$task->title}'. I have over 5 years of experience delivering similar projects with excellent client satisfaction. I am ready to start immediately.",
                    'status' => $status,
                    'completion_note' => $status === ApplicationStatus::Completed ? 'Completed all milestone deliverables on schedule.' : null,
                ]
            );
        }

        // Seed random applications for other freelancers across all tasks
        foreach ($tasks as $task) {
            // Pick 2-5 random freelancers per task
            $existingFreelancerIds = TaskApplication::where('task_id', $task->id)->pluck('freelancer_id');
            $eligibleFreelancers = $freelancers->whereNotIn('id', $existingFreelancerIds)->shuffle();

            $applicantsCount = rand(2, 5);
            $applicants = $eligibleFreelancers->take($applicantsCount);

            $hasAccepted = TaskApplication::where('task_id', $task->id)
                ->where('status', ApplicationStatus::Accepted)
                ->exists();

            foreach ($applicants as $freelancer) {
                $proposedAmount = $task->budget_min
                    ? rand((int) $task->budget_min, (int) ($task->budget_max ?? $task->budget_min + 5000))
                    : rand(3000, 15000);

                // Ensure only max ONE accepted application per task
                $status = ApplicationStatus::Pending;
                if (! $hasAccepted && rand(1, 4) === 1 && $task->status !== TaskStatus::Pending) {
                    $status = ApplicationStatus::Accepted;
                    $hasAccepted = true;
                } elseif (rand(1, 6) === 1) {
                    $status = ApplicationStatus::Rejected;
                }

                TaskApplication::create([
                    'task_id' => $task->id,
                    'freelancer_id' => $freelancer->id,
                    'proposed_amount' => $proposedAmount,
                    'proposed_duration_days' => max(1, $task->duration_days + rand(-2, 3)),
                    'cover_letter' => "Hi! I'm an experienced professional and would love to help you with '{$task->title}'. I can guarantee timely delivery and high quality work.",
                    'status' => $status,
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Enums\TaskStatus;
use App\Enums\UserType;
use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = User::where('user_type', UserType::Customer)->get();
        $categories = Category::all();

        if ($customers->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $sampleTasks = [
            [
                'title' => 'Build a Responsive E-Commerce Landing Page',
                'description' => 'We need a front-end developer to build a modern, high-converting landing page using Vue.js and Tailwind CSS. Figma designs will be provided.',
                'budget_min' => 300,
                'budget_max' => 600,
                'duration_days' => 7,
                'location' => 'Remote',
                'status' => TaskStatus::Open,
                'category' => 'Web Development',
            ],
            [
                'title' => 'Redesign Brand Identity & Company Logo',
                'description' => 'Looking for a talented graphic designer to refresh our company logo, color palette, typography guidelines, and social media banners.',
                'budget_min' => 200,
                'budget_max' => 500,
                'duration_days' => 5,
                'location' => 'Manila, Philippines',
                'status' => TaskStatus::Open,
                'category' => 'Graphic Design',
            ],
            [
                'title' => 'Write 5 Technical Blog Posts on Laravel 13',
                'description' => 'Need an experienced technical writer to craft five detailed, SEO-friendly articles covering new Laravel 13 features and best practices.',
                'budget_min' => 150,
                'budget_max' => 350,
                'duration_days' => 10,
                'location' => 'Remote',
                'status' => TaskStatus::InProgress,
                'category' => 'Content Writing',
            ],
            [
                'title' => 'Executive Virtual Assistant for E-commerce Business',
                'description' => 'Seeking a proactive virtual assistant for customer support email management, order processing, and supplier communication (20 hrs/week).',
                'budget_min' => 400,
                'budget_max' => 800,
                'duration_days' => 30,
                'location' => 'Cebu City, Philippines',
                'status' => TaskStatus::Open,
                'category' => 'Virtual Assistant',
            ],
            [
                'title' => 'Facebook & Instagram Ad Campaign Setup',
                'description' => 'Set up and optimize Meta ad campaigns for our local retail product launch, including audience targeting and pixel configuration.',
                'budget_min' => 250,
                'budget_max' => 450,
                'duration_days' => 14,
                'location' => 'Remote',
                'status' => TaskStatus::Completed,
                'category' => 'Digital Marketing',
            ],
            [
                'title' => 'Edit Short-form Reels for YouTube & TikTok',
                'description' => 'Transform raw podcast video clips into engaging 60-second vertical videos with dynamic captions, sound effects, and transitions.',
                'budget_min' => 100,
                'budget_max' => 300,
                'duration_days' => 3,
                'location' => 'Remote',
                'status' => TaskStatus::Open,
                'category' => 'Video Editing',
            ],
        ];

        // Seed specific sample tasks
        foreach ($sampleTasks as $index => $taskData) {
            $customer = $customers[$index % $customers->count()];
            $category = $categories->firstWhere('name', $taskData['category']) ?? $categories->random();

            Task::create([
                'customer_id' => $customer->id,
                'category_id' => $category->id,
                'title' => $taskData['title'],
                'description' => $taskData['description'],
                'budget_min' => $taskData['budget_min'],
                'budget_max' => $taskData['budget_max'],
                'duration_days' => $taskData['duration_days'],
                'deadline' => now()->addDays($taskData['duration_days'] + 5),
                'location' => $taskData['location'],
                'status' => $taskData['status'],
            ]);
        }

        // Seed random additional tasks using factory
        foreach ($customers as $customer) {
            Task::factory(2)->create([
                'customer_id' => $customer->id,
                'category_id' => fn () => $categories->random()->id,
            ]);
        }
    }
}

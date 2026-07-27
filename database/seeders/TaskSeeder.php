<?php

namespace Database\Seeders;

use App\Enums\AiModerationStatus;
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

        $mainCustomer = User::where('email', 'customer@example.com')->first() ?? $customers->first();

        $sampleTasks = [
            [
                'title' => 'Build a Responsive E-Commerce Landing Page',
                'description' => 'We need a front-end developer to build a modern, high-converting landing page using Vue.js and Tailwind CSS. Figma designs will be provided.',
                'budget_min' => 15000,
                'budget_max' => 30000,
                'duration_days' => 7,
                'location' => 'Remote',
                'status' => TaskStatus::Open,
                'ai_moderation_status' => AiModerationStatus::Approved,
                'category' => 'Web Development',
            ],
            [
                'title' => 'Custom AI Chatbot Integration for Customer Support',
                'description' => 'Integrate OpenAI / Gemini API into our Laravel platform to automate customer inquiry responses.',
                'budget_min' => 18000,
                'budget_max' => 40000,
                'duration_days' => 10,
                'location' => 'Remote',
                'status' => TaskStatus::Pending,
                'ai_moderation_status' => AiModerationStatus::Pending,
                'category' => 'Data Science & AI/ML',
            ],
            [
                'title' => 'Write 5 Technical Blog Posts on Laravel 13',
                'description' => 'Need an experienced technical writer to craft five detailed, SEO-friendly articles covering new Laravel 13 features and best practices.',
                'budget_min' => 5000,
                'budget_max' => 12000,
                'duration_days' => 10,
                'location' => 'Remote',
                'status' => TaskStatus::InProgress,
                'ai_moderation_status' => AiModerationStatus::Approved,
                'category' => 'Content Writing & Copywriting',
            ],
            [
                'title' => 'Crypto Token AirDrop Scheme Promotion',
                'description' => 'Guaranteed 100x return investment scheme promotion across social media channels.',
                'budget_min' => 50000,
                'budget_max' => 100000,
                'duration_days' => 2,
                'location' => 'Remote',
                'status' => TaskStatus::Rejected,
                'ai_moderation_status' => AiModerationStatus::Rejected,
                'category' => 'Digital Marketing & SEO',
                'rejection_reason' => 'Prohibited fraudulent scheme and scam activity detected.',
            ],
            [
                'title' => 'Redesign Brand Identity & Company Logo',
                'description' => 'Looking for a talented graphic designer to refresh our company logo, color palette, typography guidelines, and social media banners.',
                'budget_min' => 8000,
                'budget_max' => 18000,
                'duration_days' => 5,
                'location' => 'Manila, Philippines',
                'status' => TaskStatus::Open,
                'ai_moderation_status' => AiModerationStatus::Approved,
                'category' => 'Graphic & UI/UX Design',
            ],
            [
                'title' => 'Executive Virtual Assistant for E-commerce Business',
                'description' => 'Seeking a proactive virtual assistant for customer support email management, order processing, and supplier communication (20 hrs/week).',
                'budget_min' => 12000,
                'budget_max' => 25000,
                'duration_days' => 30,
                'location' => 'Cebu City, Philippines',
                'status' => TaskStatus::Open,
                'ai_moderation_status' => AiModerationStatus::Approved,
                'category' => 'Virtual Assistant & Admin',
            ],
            [
                'title' => 'Facebook & Instagram Ad Campaign Setup',
                'description' => 'Set up and optimize Meta ad campaigns for our local retail product launch, including audience targeting and pixel configuration.',
                'budget_min' => 10000,
                'budget_max' => 20000,
                'duration_days' => 14,
                'location' => 'Remote',
                'status' => TaskStatus::Completed,
                'ai_moderation_status' => AiModerationStatus::Approved,
                'category' => 'Digital Marketing & SEO',
            ],
            [
                'title' => 'Edit Short-form Reels for YouTube & TikTok',
                'description' => 'Transform raw podcast video clips into engaging 60-second vertical videos with dynamic captions, sound effects, and transitions.',
                'budget_min' => 4000,
                'budget_max' => 10000,
                'duration_days' => 3,
                'location' => 'Remote',
                'status' => TaskStatus::Open,
                'ai_moderation_status' => AiModerationStatus::Approved,
                'category' => 'Video Editing & Animation',
            ],
            [
                'title' => 'iOS & Android Mobile App UI/UX Design',
                'description' => 'Create wireframes, interactive prototypes, and high-fidelity UI screens for a fintech mobile application.',
                'budget_min' => 25000,
                'budget_max' => 50000,
                'duration_days' => 14,
                'location' => 'Makati City, Philippines',
                'status' => TaskStatus::Open,
                'ai_moderation_status' => AiModerationStatus::Approved,
                'category' => 'Graphic & UI/UX Design',
            ],
            [
                'title' => 'Full-Stack Developer for SaaS Dashboard',
                'description' => 'Develop an admin dashboard with analytics charts, user management, and subscription billing using Laravel Livewire and Alpine.js.',
                'budget_min' => 35000,
                'budget_max' => 70000,
                'duration_days' => 20,
                'location' => 'BGC Taguig, Philippines',
                'status' => TaskStatus::Open,
                'ai_moderation_status' => AiModerationStatus::Approved,
                'category' => 'Web Development',
            ],
        ];

        // Seed curated tasks specifically for customer@example.com
        foreach ($sampleTasks as $taskData) {
            $category = $categories->firstWhere('name', $taskData['category']) ?? $categories->random();

            Task::create([
                'customer_id' => $mainCustomer->id,
                'category_id' => $category->id,
                'title' => $taskData['title'],
                'description' => $taskData['description'],
                'budget_min' => $taskData['budget_min'],
                'budget_max' => $taskData['budget_max'],
                'duration_days' => $taskData['duration_days'],
                'deadline' => now()->addDays($taskData['duration_days'] + 5),
                'location' => $taskData['location'],
                'status' => $taskData['status'],
                'ai_moderation_status' => $taskData['ai_moderation_status'],
                'ai_moderation_notes' => $taskData['ai_moderation_status'] === AiModerationStatus::Approved ? 'Content complies with platform standards' : null,
                'rejection_reason' => $taskData['rejection_reason'] ?? null,
            ]);
        }

        // Seed 40+ additional tasks distributed across all customers (including customer@example.com)
        for ($i = 0; $i < 42; $i++) {
            $customer = ($i % 3 === 0) ? $mainCustomer : $customers->random();
            $category = $categories->random();

            $isOpen = $i < 34;

            Task::factory()->create([
                'customer_id' => $customer->id,
                'category_id' => $category->id,
                'status' => $isOpen ? TaskStatus::Open : fake()->randomElement([TaskStatus::InProgress, TaskStatus::Pending, TaskStatus::Completed]),
                'ai_moderation_status' => $isOpen ? AiModerationStatus::Approved : AiModerationStatus::Pending,
            ]);
        }
    }
}

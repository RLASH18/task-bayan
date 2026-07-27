<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Web Development',
                'description' => 'Website creation, full-stack applications, bug fixes, and API integrations.',
                'icon' => 'code-bracket',
            ],
            [
                'name' => 'Graphic & UI/UX Design',
                'description' => 'Logo design, branding materials, mobile UI/UX, and social media graphics.',
                'icon' => 'paint-brush',
            ],
            [
                'name' => 'Mobile App Development',
                'description' => 'iOS & Android native or cross-platform apps using Flutter, React Native, or Swift.',
                'icon' => 'device-phone-mobile',
            ],
            [
                'name' => 'Content Writing & Copywriting',
                'description' => 'Blog posts, sales copy, technical documentation, and SEO article writing.',
                'icon' => 'document-text',
            ],
            [
                'name' => 'Virtual Assistant & Admin',
                'description' => 'Administrative support, data entry, email management, customer service, and scheduling.',
                'icon' => 'user-group',
            ],
            [
                'name' => 'Digital Marketing & SEO',
                'description' => 'Social media management, Meta ad campaigns, SEO optimization, and email marketing.',
                'icon' => 'chart-bar',
            ],
            [
                'name' => 'Video Editing & Animation',
                'description' => 'Video post-production, Short-form Reels/TikToks, motion graphics, and sound design.',
                'icon' => 'video-camera',
            ],
            [
                'name' => 'Customer Support & Chat',
                'description' => 'Live chat assistance, helpdesk support, email dispatching, and ticketing management.',
                'icon' => 'chat-bubble-left-right',
            ],
            [
                'name' => 'Accounting & Bookkeeping',
                'description' => 'QuickBooks/Xero bookkeeping, financial reporting, invoicing, and tax preparation.',
                'icon' => 'calculator',
            ],
            [
                'name' => 'Translation & Transcription',
                'description' => 'Tagalog/English translation, audio/video transcription, and subtitle creation.',
                'icon' => 'language',
            ],
            [
                'name' => 'Audio & Voiceover',
                'description' => 'Podcast editing, commercial voiceovers, jingles, and background music scoring.',
                'icon' => 'microphone',
            ],
            [
                'name' => 'Data Science & AI/ML',
                'description' => 'Data visualization, web scraping, Machine Learning model tuning, and AI prompt engineering.',
                'icon' => 'cpu-chip',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'icon' => $category['icon'],
                    'is_active' => true,
                ]
            );
        }
    }
}

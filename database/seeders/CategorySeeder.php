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
                'name' => 'Graphic Design',
                'description' => 'Logo design, branding materials, UI/UX design, and social media graphics.',
                'icon' => 'paint-brush',
            ],
            [
                'name' => 'Content Writing',
                'description' => 'Blog posts, copywriting, technical documentation, and SEO article writing.',
                'icon' => 'document-text',
            ],
            [
                'name' => 'Virtual Assistant',
                'description' => 'Administrative support, data entry, email management, and scheduling.',
                'icon' => 'user-group',
            ],
            [
                'name' => 'Digital Marketing',
                'description' => 'Social media management, SEO optimization, PPC campaigns, and email marketing.',
                'icon' => 'chart-bar',
            ],
            [
                'name' => 'Video Editing',
                'description' => 'Video post-production, Reels/TikTok editing, motion graphics, and audio mixing.',
                'icon' => 'video-camera',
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

<?php

namespace Database\Seeders;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Default Test Users
        User::firstOrCreate(
            ['email' => 'freelancer@example.com'],
            [
                'name' => 'John Freelancer',
                'password' => 'password',
                'user_type' => UserType::Freelancer,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Ryan Customer',
                'password' => 'password',
                'user_type' => UserType::Customer,
                'email_verified_at' => now(),
            ]
        );

        // Create additional sample users (15 customers, 25 freelancers)
        User::factory(15)->customer()->create();
        User::factory(25)->freelancer()->create();

        // Call modular seeders in sequence
        $this->call([
            CategorySeeder::class,
            TaskSeeder::class,
            TaskApplicationSeeder::class,
        ]);
    }
}

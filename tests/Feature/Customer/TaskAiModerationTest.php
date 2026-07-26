<?php

namespace Tests\Feature\Customer;

use App\Ai\Agents\TaskModerationAgent;
use App\Enums\TaskStatus;
use App\Enums\UserType;
use App\Jobs\ModerateTaskWithAiJob;
use App\Mail\TaskApprovedMail;
use App\Mail\TaskRejectedMail;
use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Laravel\Ai\Ai;
use Tests\TestCase;

class TaskAiModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_posted_task_starts_as_pending_and_dispatches_moderation_job(): void
    {
        $customer = User::factory()->create(['user_type' => UserType::Customer->value]);
        $category = Category::factory()->create(['is_active' => true]);

        $task = Task::create([
            'customer_id'          => $customer->id,
            'category_id'          => $category->id,
            'title'                => 'Build a Custom E-Commerce Website',
            'description'          => 'Looking for a full stack Laravel developer to create a storefront.',
            'budget_min'           => 5000,
            'budget_max'           => 15000,
            'duration_days'        => 10,
            'status'               => TaskStatus::Pending->value,
            'ai_moderation_status' => 'pending',
        ]);

        $this->assertEquals(TaskStatus::Pending, $task->status);
        $this->assertEquals('pending', $task->ai_moderation_status);
    }

    public function test_ai_moderation_job_approves_safe_task_and_sends_email(): void
    {
        Mail::fake();

        Ai::fakeAgent(TaskModerationAgent::class, [
            ['approved' => true, 'reason' => 'Content complies with policies'],
        ]);

        $customer = User::factory()->create(['user_type' => UserType::Customer->value]);
        $category = Category::factory()->create(['is_active' => true]);

        $task = Task::create([
            'customer_id'          => $customer->id,
            'category_id'          => $category->id,
            'title'                => 'Designing a Business Logo',
            'description'          => 'Need a modern minimalist logo design in vector format.',
            'budget_min'           => 1000,
            'budget_max'           => 3000,
            'duration_days'        => 3,
            'status'               => TaskStatus::Pending->value,
            'ai_moderation_status' => 'pending',
        ]);

        $job = new ModerateTaskWithAiJob($task);
        $job->handle();

        $task->refresh();

        $this->assertEquals(TaskStatus::Open, $task->status);
        $this->assertEquals('approved', $task->ai_moderation_status);
        $this->assertEquals('Content complies with policies', $task->ai_moderation_notes);

        Mail::assertSent(TaskApprovedMail::class, function ($mail) use ($customer) {
            return $mail->hasTo($customer->email);
        });
    }

    public function test_ai_moderation_job_rejects_inappropriate_task_and_sends_rejection_email(): void
    {
        Mail::fake();

        Ai::fakeAgent(TaskModerationAgent::class, [
            ['approved' => false, 'reason' => 'Prohibited phishing activity detected'],
        ]);

        $customer = User::factory()->create(['user_type' => UserType::Customer->value]);
        $category = Category::factory()->create(['is_active' => true]);

        $task = Task::create([
            'customer_id'          => $customer->id,
            'category_id'          => $category->id,
            'title'                => 'Suspicious Money Scheme',
            'description'          => 'Get rich quick phishing activity',
            'budget_min'           => 50000,
            'budget_max'           => 100000,
            'duration_days'        => 1,
            'status'               => TaskStatus::Pending->value,
            'ai_moderation_status' => 'pending',
        ]);

        $job = new ModerateTaskWithAiJob($task);
        $job->handle();

        $task->refresh();

        $this->assertEquals(TaskStatus::Rejected, $task->status);
        $this->assertEquals('rejected', $task->ai_moderation_status);
        $this->assertEquals('Prohibited phishing activity detected', $task->rejection_reason);

        Mail::assertSent(TaskRejectedMail::class, function ($mail) use ($customer) {
            return $mail->hasTo($customer->email);
        });
    }
}

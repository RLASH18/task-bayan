<?php

namespace App\Jobs;

use App\Ai\Agents\TaskModerationAgent;
use App\Enums\AiModerationStatus;
use App\Enums\TaskStatus;
use App\Mail\TaskApprovedMail;
use App\Mail\TaskRejectedMail;
use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Laravel\Ai\Enums\Lab;

class ModerateTaskWithAiJob implements ShouldQueue
{
    use Queueable;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     */
    public int $backoff = 20;

    /**
     * Create a new job instance.
     */
    public function __construct(public Task $task)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $prompt = "Task Title: {$this->task->title}\nTask Description: {$this->task->description}";

            $result = (new TaskModerationAgent)->prompt(
                $prompt,
                provider: Lab::Gemini,
                model: 'gemini-2.5-flash',
            );

            if (! empty($result['approved'])) {
                $this->approveTask($result['reason'] ?? 'Approved by AI moderation');
            } else {
                $this->rejectTask($result['reason'] ?? 'Content violated platform policies');
            }
        } catch (\Throwable $e) {
            Log::error("[ModerateTaskWithAiJob] Error processing task #{$this->task->id}: " . $e->getMessage());

            // Throw exception so queue worker can retry according to $tries and $backoff
            throw $e;
        }
    }

    /**
     * Approve the task and notify the customer.
     */
    protected function approveTask(string $notes): void
    {
        Log::info("[AI Moderation SUCCESS] Task #{$this->task->id} ('{$this->task->title}') APPROVED. Notes: {$notes}");

        $this->task->update([
            'status' => TaskStatus::Open->value,
            'ai_moderation_status' => AiModerationStatus::Approved->value,
            'ai_moderation_notes' => $notes,
        ]);

        if ($this->task->customer?->email) {
            try {
                Mail::to($this->task->customer->email)->send(new TaskApprovedMail($this->task));
            } catch (\Throwable $e) {
                Log::error("Failed to send TaskApprovedMail for task ID {$this->task->id}: " . $e->getMessage());
            }
        }
    }

    /**
     * Reject the task and notify the customer with the reason.
     */
    protected function rejectTask(string $reason): void
    {
        Log::info("[AI Moderation FAILED] Task #{$this->task->id} ('{$this->task->title}') REJECTED. Reason: {$reason}");

        $this->task->update([
            'status' => TaskStatus::Rejected->value,
            'ai_moderation_status' => AiModerationStatus::Rejected->value,
            'ai_moderation_notes' => $reason,
            'rejection_reason' => $reason,
        ]);

        if ($this->task->customer?->email) {
            try {
                Mail::to($this->task->customer->email)->send(new TaskRejectedMail($this->task, $reason));
            } catch (\Throwable $e) {
                Log::error("Failed to send TaskRejectedMail for task ID {$this->task->id}: " . $e->getMessage());
            }
        }
    }

    /**
     * Handle job failure after max retries.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("[ModerateTaskWithAiJob] Max retries reached for task #{$this->task->id}. Failing gracefully: " . $exception->getMessage());

        // Only if max retries fail, auto-approve so user isn't stuck forever
        $this->approveTask('Auto-approved due to AI moderation service unavailability');
    }
}

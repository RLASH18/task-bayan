<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Enums\SubmissionStatus;
use App\Enums\TaskStatus;
use App\Models\TaskSubmission;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\TaskSubmissionRepositoryInterface;

class TaskSubmissionService
{
    public function __construct(
        protected TaskSubmissionRepositoryInterface $submissionRepository,
        protected TaskRepositoryInterface $taskRepository,
        protected TaskApplicationRepositoryInterface $taskApplicationRepository
    ) {}

    /**
     * Submit work deliverable for a task (by freelancer).
     */
    public function submitWork(
        int $taskId,
        int $freelancerId,
        string $notes,
        ?string $attachmentUrl = null,
        ?string $submissionLink = null
    ): TaskSubmission {
        $task = $this->taskRepository->find($taskId);

        if (! $task) {
            throw new \InvalidArgumentException('Task not found.');
        }

        // Create the submission record using BaseRepository create() method
        /** @var TaskSubmission $submission */
        $submission = $this->submissionRepository->create([
            'task_id' => $taskId,
            'freelancer_id' => $freelancerId,
            'notes' => $notes,
            'attachment_url' => $attachmentUrl,
            'submission_link' => $submissionLink,
            'status' => SubmissionStatus::Submitted,
        ]);

        // Update task status to Under Review
        $this->taskRepository->update($taskId, [
            'status' => TaskStatus::UnderReview,
        ]);

        return $submission;
    }

    /**
     * Approve work deliverable and mark task completed (by client).
     */
    public function approveWork(int $submissionId, int $clientId, ?string $feedback = null): bool
    {
        $submission = $this->submissionRepository->findWithRelations($submissionId);

        if (! $submission || $submission->task->client_id !== $clientId) {
            throw new \InvalidArgumentException('Unauthorized or invalid submission.');
        }

        // Update submission status to Approved
        $this->submissionRepository->updateStatus($submissionId, SubmissionStatus::Approved, $feedback);

        // Update task status to Completed
        $this->taskRepository->update($submission->task_id, [
            'status' => TaskStatus::Completed,
        ]);

        // Find and update accepted application to Completed
        $acceptedApp = $submission->task->applications
            ->firstWhere('freelancer_id', $submission->freelancer_id);

        if ($acceptedApp) {
            $this->taskApplicationRepository->update($acceptedApp->id, [
                'status' => ApplicationStatus::Completed,
                'completion_note' => $submission->notes,
            ]);
        }

        return true;
    }

    /**
     * Request revision on a deliverable (by client).
     */
    public function requestRevision(int $submissionId, int $clientId, string $feedback): bool
    {
        $submission = $this->submissionRepository->findWithRelations($submissionId);

        if (! $submission || $submission->task->client_id !== $clientId) {
            throw new \InvalidArgumentException('Unauthorized or invalid submission.');
        }

        if (empty(trim($feedback))) {
            throw new \InvalidArgumentException('Revision feedback is required.');
        }

        // Update submission status to Revision Requested
        $this->submissionRepository->updateStatus($submissionId, SubmissionStatus::RevisionRequested, $feedback);

        // Update task status to Revision Requested
        $this->taskRepository->update($submission->task_id, [
            'status' => TaskStatus::RevisionRequested,
        ]);

        return true;
    }
}

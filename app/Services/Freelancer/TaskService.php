<?php

namespace App\Services\Freelancer;

use App\Enums\ApplicationStatus;
use App\Enums\TaskStatus;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskService
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepo,
        protected TaskApplicationRepositoryInterface $taskAppRepo,
    ) {}

    /**
     * Get a list of available tasks for freelancers with optional filtering.
     */
    public function browse(array $filters = [])
    {
        return $this->taskRepo->getBrowseTasks($filters);
    }

    /**
     * Check if a freelancer can apply for a task.
     */
    public function canApply(int $taskId, int $freelancerId): bool
    {
        return ! $this->taskAppRepo->hasFreelancerApplied($taskId, $freelancerId);
    }

    /**
     * Submit an application for a task.
     */
    public function submitApplication(int $taskId, int $freelancerId, array $data)
    {
        return $this->taskAppRepo->create([
            'task_id' => $taskId,
            'freelancer_id' => $freelancerId,
            'proposed_amount' => $data['proposed_amount'],
            'proposed_duration_days' => $data['proposed_duration_days'],
            'cover_letter' => $data['cover_letter'],
            'status' => ApplicationStatus::Pending,
        ]);
    }

    /**
     * Get applications for a freelancer with pagination
     */
    public function getApplications(int $freelancerId, ?string $status = null, int $perPage = 10)
    {
        return $this->taskAppRepo->getForFreelancer($freelancerId, $status, $perPage);
    }

    /**
     * Withdraw an application
     */
    public function withdrawApplication(int $applicationId, int $freelancerId): bool
    {
        return $this->taskAppRepo->withdraw($applicationId, $freelancerId);
    }

    /**
     * Get ongoing jobs for a freelancer.
     */
    public function getOngoingJobs(int $freelancerId, int $perPage = 10)
    {
        return $this->taskAppRepo->getActiveJobs($freelancerId, $perPage);
    }

    /**
     * Mark job as complete.
     */
    public function markJobComplete(int $applicationId, int $freelancerId, string $note): bool
    {
        $updated = $this->taskAppRepo->markComplete($applicationId, $freelancerId, $note);

        if ($updated) {
            $application = $this->taskAppRepo->find($applicationId);

            $this->taskRepo->update($application->task_id, [
                'status' => TaskStatus::Completed
            ]);
        }

        return $updated;
    }

    /**
     * Request deadline extension.
     */
    public function requestJobExtension(int $applicationId, int $freelancerId, int $days, string $reason): bool
    {
        // Example logic. Add repo method.
        return $this->taskAppRepo->requestExtension($applicationId, $freelancerId, $days, $reason);
    }

    /**
     * Get aggregated stats for the freelancer dashboard.
     */
    public function dashboardStats(int $freelancerId): array
    {
        return $this->taskAppRepo->getDashboardStats($freelancerId);
    }

    /**
     * Get recent applications for the freelancer dashboard.
     */
    public function recentApplications(int $freelancerId, int $limit = 5)
    {
        return $this->taskAppRepo->getRecentForFreelancer($freelancerId, $limit);
    }

}

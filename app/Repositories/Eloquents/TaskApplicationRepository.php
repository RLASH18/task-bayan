<?php

namespace App\Repositories\Eloquents;

use App\Enums\ApplicationStatus;
use App\Enums\TaskStatus;
use App\Models\TaskApplication;
use App\Repositories\Contracts\TaskApplicationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TaskApplicationRepository extends BaseRepository implements TaskApplicationRepositoryInterface
{
    public function __construct(TaskApplication $taskApplication)
    {
        parent::__construct($taskApplication);
    }

    public function getForTask(int $taskId): Collection
    {
        return $this->query()
            ->where('task_id', $taskId)
            ->where('status', '!=', ApplicationStatus::Withdrawn)
            ->with('freelancer')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function hasFreelancerApplied(int $taskId, int $freelancerId): bool
    {
        return $this->query()
            ->where('task_id', $taskId)
            ->where('freelancer_id', $freelancerId)
            ->exists();
    }

    public function getForFreelancer(int $freelancerId, ?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
        return $this->query()
            ->where('freelancer_id', $freelancerId)
            ->when($status && strtolower($status) !== 'all', fn($q) => $q->where('status', ApplicationStatus::from($status)))
            ->with('task')
            ->latest()
            ->paginate($perPage);
    }

    public function getAllForFreelancer(int $freelancerId): Collection
    {
        return $this->query()
            ->where('freelancer_id', $freelancerId)
            ->get();
    }

    public function withdraw(int $id, int $freelancerId): bool
    {
        return $this->query()
            ->where('id', $id)
            ->where('freelancer_id', $freelancerId)
            ->where('status', ApplicationStatus::Pending)
            ->update(['status' => ApplicationStatus::Withdrawn]) > 0;
    }

    public function getJobsForFreelancer(int $freelancerId, ?string $status = null, int $perPage = 6): LengthAwarePaginator
    {
        $query = $this->query()
            ->where('freelancer_id', $freelancerId)
            ->whereIn('status', [ApplicationStatus::Accepted, ApplicationStatus::Completed])
            ->with(['task.client', 'task.category', 'task.submissions']);

        if (! empty($status) && strtolower($status) !== 'all') {
            if ($status === 'in_progress') {
                $query->whereHas('task', fn ($q) => $q->where('status', TaskStatus::InProgress));
            } elseif ($status === 'under_review') {
                $query->whereHas('task', fn ($q) => $q->where('status', TaskStatus::UnderReview));
            } elseif ($status === 'revision_requested') {
                $query->whereHas('task', fn ($q) => $q->where('status', TaskStatus::RevisionRequested));
            } elseif ($status === 'completed') {
                $query->whereHas('task', fn ($q) => $q->where('status', \App\Enums\TaskStatus::Completed));
            }
        }

        return $query->latest()->paginate($perPage);
    }

    public function getAllJobsForFreelancer(int $freelancerId): Collection
    {
        return $this->query()
            ->where('freelancer_id', $freelancerId)
            ->whereIn('status', [ApplicationStatus::Accepted, ApplicationStatus::Completed])
            ->with('task')
            ->get();
    }

    public function getActiveJobs(int $freelancerId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->query()
            ->where('freelancer_id', $freelancerId)
            ->where('status', ApplicationStatus::Accepted)
            ->with('task.client')
            ->latest()
            ->paginate($perPage);
    }

    public function markComplete(int $id, int $freelancerId, string $note): bool
    {
        return $this->query()
            ->where('id', $id)
            ->where('freelancer_id', $freelancerId)
            ->where('status', ApplicationStatus::Accepted)
            ->update([
                'status' => ApplicationStatus::Completed,
                'completion_note' => $note
            ]) > 0;
    }

    public function requestExtension(int $id, int $freelancerId, int $days, string $reason): bool
    {
        return $this->query()
            ->where('id', $id)
            ->where('freelancer_id', $freelancerId)
            ->where('status', ApplicationStatus::Accepted)
            ->update([
                'extension_days' => $days,
                'extension_reason' => $reason
            ]) > 0;
    }

    public function getRecentForClient(int $clientId, int $limit = 5): Collection
    {
        return $this->query()
            ->whereHas('task', fn ($q) => $q->where('client_id', $clientId))
            ->with(['task:id,title,budget_min,budget_max', 'freelancer:id,name'])
            ->where('status', '!=', ApplicationStatus::Withdrawn)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getDashboardStats(int $freelancerId): array
    {
        $applications = $this->query()
            ->where('freelancer_id', $freelancerId)
            ->get();

        $activeApps = $applications->where('status', ApplicationStatus::Pending)->count();
        $ongoingTasks = $applications->where('status', ApplicationStatus::Accepted)->count();
        $completed = $applications->where('status', ApplicationStatus::Completed)->count();
        $totalEarned = $applications->where('status', ApplicationStatus::Completed)->sum('proposed_amount');

        // Success Rate: (Completed / (Completed + Rejected)) * 100
        $finishedApps = $applications->whereIn('status', [ApplicationStatus::Completed, ApplicationStatus::Rejected])->count();
        $successRate = $finishedApps > 0 ? round(($completed / $finishedApps) * 100) : 0;

        return [
            'active_applications' => $activeApps,
            'ongoing_tasks' => $ongoingTasks,
            'total_earnings' => $totalEarned,
            'success_rate' => $successRate,
            'profile_completion' => 85 // Phase 2: Calculate based on user profile fields
        ];
    }

    public function getRecentForFreelancer(int $freelancerId, int $limit = 5): Collection
    {
        return $this->query()
            ->where('freelancer_id', $freelancerId)
            ->with(['task:id,title,budget_min,budget_max,client_id', 'task.client:id,name'])
            ->latest()
            ->limit($limit)
            ->get();
    }
}

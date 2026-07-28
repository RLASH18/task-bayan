<?php

namespace App\Repositories\Eloquents;

use App\Models\Task;
use App\Models\UserInteraction;
use App\Repositories\Contracts\UserInteractionRepositoryInterface;

class UserInteractionRepository extends BaseRepository implements UserInteractionRepositoryInterface
{
    public function __construct(UserInteraction $userInteraction)
    {
        parent::__construct($userInteraction);
    }

    public function recordInteraction(int $userId, int $taskId, string $type): ?UserInteraction
    {
        $task = Task::select('id', 'category_id')->find($taskId);

        if (! $task) {
            return null;
        }

        $weight = UserInteraction::getWeightForType($type);

        return $this->create([
            'user_id' => $userId,
            'task_id' => $taskId,
            'category_id' => $task->category_id,
            'interaction_type' => $type,
            'interaction_weight' => $weight,
        ]);
    }

    public function getCategoryScores(int $userId, int $days = 30): array
    {
        return $this->query()
            ->where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->selectRaw('category_id, SUM(interaction_weight) as total_weight')
            ->groupBy('category_id')
            ->orderByDesc('total_weight')
            ->pluck('total_weight', 'category_id')
            ->toArray();
    }
}

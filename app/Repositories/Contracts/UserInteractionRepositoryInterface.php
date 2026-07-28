<?php

namespace App\Repositories\Contracts;

use App\Models\UserInteraction;

interface UserInteractionRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Record a user interaction for recommendation learning.
     */
    public function recordInteraction(int $userId, int $taskId, string $type): ?UserInteraction;

    /**
     * Get aggregated category score weights for a user over a specific day window.
     */
    public function getCategoryScores(int $userId, int $days = 30): array;
}

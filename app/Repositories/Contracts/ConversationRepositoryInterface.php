<?php

namespace App\Repositories\Contracts;

use App\Models\Conversation;
use Illuminate\Database\Eloquent\Collection;

interface ConversationRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get all conversations for a given user ordered by latest message date.
     */
    public function getForUser(int $userId): Collection;

    /**
     * Find or create a conversation between a client and freelancer, optionally tied to a task.
     */
    public function findOrCreateBetween(int $userId1, int $userId2, ?int $taskId = null): Conversation;

    /**
     * Check if a user is a participant in a conversation.
     */
    public function isParticipant(int $conversationId, int $userId): bool;

    /**
     * Get total unread messages count across all conversations for a user.
     */
    public function getTotalUnreadCount(int $userId): int;
}

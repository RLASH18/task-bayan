<?php

namespace App\Repositories\Contracts;

use App\Models\Message;
use Illuminate\Database\Eloquent\Collection;

interface MessageRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get messages for a specific conversation ordered by creation date ascending.
     */
    public function getForConversation(int $conversationId, int $limit = 100): Collection;

    /**
     * Create a new message in a conversation.
     */
    public function createMessage(int $conversationId, int $senderId, string $content, ?string $attachmentUrl = null): Message;

    /**
     * Mark all messages in a conversation as read for a given user.
     */
    public function markAsRead(int $conversationId, int $userId): void;
}

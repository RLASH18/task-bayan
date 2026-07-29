<?php

namespace App\Repositories\Eloquents;

use App\Models\ConversationParticipant;
use App\Models\Message;
use App\Repositories\Contracts\MessageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MessageRepository extends BaseRepository implements MessageRepositoryInterface
{
    public function __construct(Message $model)
    {
        parent::__construct($model);
    }

    public function getForConversation(int $conversationId, int $limit = 100): Collection
    {
        return $this->query()
            ->where('conversation_id', $conversationId)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->get();
    }

    public function createMessage(int $conversationId, int $senderId, string $content, ?string $attachmentUrl = null): Message
    {
        $message = $this->create([
            'conversation_id' => $conversationId,
            'sender_id' => $senderId,
            'message' => $content,
            'attachment_url' => $attachmentUrl,
            'is_read' => false,
        ]);

        return $message->load('sender');
    }

    public function markAsRead(int $conversationId, int $userId): void
    {
        // Mark unread messages sent by others in this conversation as read
        $this->query()
            ->where('conversation_id', $conversationId)
            ->where('sender_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Update participant's last_read_at
        ConversationParticipant::where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->update(['last_read_at' => now()]);
    }
}

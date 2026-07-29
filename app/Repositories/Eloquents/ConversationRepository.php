<?php

namespace App\Repositories\Eloquents;

use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Message;
use App\Repositories\Contracts\ConversationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ConversationRepository extends BaseRepository implements ConversationRepositoryInterface
{
    public function __construct(Conversation $model)
    {
        parent::__construct($model);
    }

    public function getForUser(int $userId): Collection
    {
        return $this->query()
            ->whereHas('participants', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with([
                'users',
                'task',
                'latestMessage',
            ])
            ->get()
            ->sortByDesc(function ($conversation) {
                return $conversation->latestMessage?->created_at ?? $conversation->created_at;
            })
            ->values();
    }

    public function findOrCreateBetween(int $userId1, int $userId2, ?int $taskId = null): Conversation
    {
        // Check for existing conversation with these two users
        $query = $this->query()->whereHas('participants', function ($q) use ($userId1) {
            $q->where('user_id', $userId1);
        })->whereHas('participants', function ($q) use ($userId2) {
            $q->where('user_id', $userId2);
        });

        if ($taskId) {
            $query->where('task_id', $taskId);
        }

        $existing = $query->first();

        if ($existing) {
            return $existing;
        }

        // Create new conversation
        $conversation = $this->create([
            'task_id' => $taskId,
        ]);

        // Attach participants
        ConversationParticipant::create([
            'conversation_id' => $conversation->id,
            'user_id' => $userId1,
        ]);

        ConversationParticipant::create([
            'conversation_id' => $conversation->id,
            'user_id' => $userId2,
        ]);

        return $conversation->load(['users', 'task', 'latestMessage']);
    }

    public function isParticipant(int $conversationId, int $userId): bool
    {
        return ConversationParticipant::where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->exists();
    }

    public function getTotalUnreadCount(int $userId): int
    {
        return Message::whereHas('conversation.participants', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->where('sender_id', '!=', $userId)
        ->where('is_read', false)
        ->count();
    }
}

<?php

namespace App\Services;

use App\Events\MessageSent;
use App\Models\Message;
use App\Repositories\Contracts\MessageRepositoryInterface;

class MessagingService
{
    public function __construct(
        protected MessageRepositoryInterface $messageRepository
    ) {}

    /**
     * Send a message and dispatch broadcast event.
     */
    public function sendMessage(int $conversationId, int $senderId, string $content, ?string $attachmentUrl = null): Message
    {
        $message = $this->messageRepository->createMessage($conversationId, $senderId, $content, $attachmentUrl);

        // Dispatch real-time broadcasting event via Reverb with fallback
        try {
            broadcast(new MessageSent($message))->toOthers();
        } catch (\Throwable $e) {
            // Log/ignore fallback if local Reverb server is offline
        }

        return $message;
    }
}

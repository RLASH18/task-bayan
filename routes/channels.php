<?php

use App\Repositories\Contracts\ConversationRepositoryInterface;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    return app(ConversationRepositoryInterface::class)
        ->isParticipant((int) $conversationId, (int) $user->id);
});

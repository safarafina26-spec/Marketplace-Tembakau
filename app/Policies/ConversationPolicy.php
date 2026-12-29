<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;

class ConversationPolicy
{
    public function view(User $user, Conversation $conversation): bool
    {
        return $user->isAdmin()
            || $conversation->seller_id === $user->id
            || $conversation->buyer_id === $user->id;
    }

    public function sendMessage(User $user, Conversation $conversation): bool
    {
        return $conversation->seller_id === $user->id
            || $conversation->buyer_id === $user->id;
    }
}

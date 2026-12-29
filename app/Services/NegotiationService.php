<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class NegotiationService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function sendMessage(Conversation $conversation, User $sender, string $body): Message
    {
        return DB::transaction(function () use ($conversation, $sender, $body) {
            $message = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $sender->id,
                'message_type' => 'text',
                'body' => trim($body),
            ]);

            $conversation->update(['last_message_at' => now()]);

            $recipientId = $sender->id === $conversation->seller_id
                ? $conversation->buyer_id
                : $conversation->seller_id;

            $this->notifications->send(
                $recipientId,
                'message_new',
                'Pesan Negosiasi Baru',
                "{$sender->name} mengirim pesan pada negosiasi {$conversation->product->name}.",
                route('negotiations.show', $conversation)
            );

            return $message->load('sender:id,name,role');
        });
    }
}

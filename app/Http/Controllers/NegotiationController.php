<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Services\NegotiationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NegotiationController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private NegotiationService $negotiationService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = Conversation::with(['product.primaryImage', 'seller', 'buyer', 'offer'])
            ->where(function ($q) use ($user) {
                $q->where('seller_id', $user->id)->orWhere('buyer_id', $user->id);
            })
            ->orderByDesc('last_message_at')
            ->paginate(15);

        return view('negotiations.index', ['conversations' => $conversations]);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $this->authorize('view', $conversation);

        $conversation->load(['product.primaryImage', 'seller.profile', 'buyer.profile', 'offer', 'messages.sender']);

        // Tandai pesan pihak lawan sebagai terbaca
        $conversation->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('negotiations.show', ['conversation' => $conversation]);
    }

    public function sendMessage(Request $request, Conversation $conversation): RedirectResponse|JsonResponse
    {
        $this->authorize('sendMessage', $conversation);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:2000'],
        ]);

        $message = $this->negotiationService->sendMessage($conversation, $request->user(), $validated['body']);

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 201);
        }

        return back();
    }

    public function pollMessages(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorize('view', $conversation);

        $afterId = (int) $request->query('after_id', 0);

        $messages = $conversation->messages()
            ->with('sender:id,name,role')
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get();

        return response()->json(['messages' => $messages]);
    }
}

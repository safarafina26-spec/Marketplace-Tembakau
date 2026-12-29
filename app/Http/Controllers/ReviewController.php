<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();

        if ($order->seller_id !== $user->id && $order->buyer_id !== $user->id) {
            abort(403);
        }

        if ($order->status !== 'selesai') {
            return back()->withErrors(['review' => 'Ulasan hanya dapat diberikan setelah pesanan selesai.']);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $revieweeId = $user->id === $order->seller_id ? $order->buyer_id : $order->seller_id;

        Review::updateOrCreate(
            [
                'order_id' => $order->id,
                'reviewer_id' => $user->id,
            ],
            [
                'reviewee_id' => $revieweeId,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil disimpan.');
    }
}

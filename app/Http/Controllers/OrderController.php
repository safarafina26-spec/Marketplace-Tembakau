<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Order;
use App\Services\OrderTransactionService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private OrderTransactionService $service)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $orders = Order::with(['product', 'seller', 'buyer', 'transaction'])
            ->where(function ($q) use ($user) {
                $q->where('seller_id', $user->id)->orWhere('buyer_id', $user->id);
            })
            ->latest()
            ->paginate(12);

        return view('orders.index', ['orders' => $orders]);
    }

    public function storeFromOffer(Request $request, Offer $offer): RedirectResponse
    {
        if ($offer->buyer_id !== $request->user()->id && $offer->seller_id !== $request->user()->id) {
            abort(403);
        }

        $order = $this->service->createFromOffer($request->user(), $offer);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat dan stok produk telah direservasi.');
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);
        $order->load(['product.primaryImage', 'seller.profile', 'buyer.profile', 'offer', 'transaction', 'reviews.reviewer']);

        return view('orders.show', ['order' => $order]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,diproses,siap_dikirim,selesai,dibatalkan'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->service->updateStatus($request->user(), $order, $validated['status'], $validated['notes'] ?? null);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}

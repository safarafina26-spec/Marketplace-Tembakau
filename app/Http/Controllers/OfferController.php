<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Product;
use App\Services\OfferService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfferController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private OfferService $offerService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $receivedOffers = Offer::with(['product', 'buyer.profile', 'conversation'])
            ->where('seller_id', $user->id)
            ->latest()
            ->paginate(10, ['*'], 'received_page');

        $sentOffers = Offer::with(['product', 'seller.profile', 'conversation'])
            ->where('buyer_id', $user->id)
            ->latest()
            ->paginate(10, ['*'], 'sent_page');

        return view('offers.index', [
            'receivedOffers' => $receivedOffers,
            'sentOffers' => $sentOffers,
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        if (! $request->user()->canMakeOffers()) {
            abort(403, 'Hanya Pengepul, Pedagang, atau Gudang yang dapat mengajukan penawaran.');
        }

        $validated = $request->validate([
            'quantity' => ['required', 'numeric', 'min:0.1', 'max:' . (float) $product->stock],
            'offered_price' => ['required', 'numeric', 'min:1000', 'max:100000000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $offer = $this->offerService->createOffer($request->user(), $product, $validated);

        return redirect()->route('offers.show', $offer)
            ->with('success', 'Penawaran harga berhasil dikirim ke penjual.');
    }

    public function show(Offer $offer): View
    {
        $this->authorize('view', $offer);
        $offer->load(['product.primaryImage', 'seller.profile', 'buyer.profile', 'histories.actor', 'conversation', 'order']);

        return view('offers.show', ['offer' => $offer]);
    }

    public function counter(Request $request, Offer $offer): RedirectResponse
    {
        $this->authorize('respond', $offer);

        $validated = $request->validate([
            'offered_price' => ['required', 'numeric', 'min:1000', 'max:100000000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->offerService->counterOffer($request->user(), $offer, (float) $validated['offered_price'], $validated['notes'] ?? null);

        return back()->with('success', 'Harga balasan berhasil dikirim.');
    }

    public function accept(Request $request, Offer $offer): RedirectResponse
    {
        $this->authorize('respond', $offer);
        $this->offerService->acceptOffer($request->user(), $offer);

        return back()->with('success', 'Penawaran disepakati! Silakan lanjutkan ke pembuatan pesanan.');
    }

    public function reject(Request $request, Offer $offer): RedirectResponse
    {
        $this->authorize('respond', $offer);
        $validated = $request->validate(['notes' => ['nullable', 'string', 'max:500']]);
        $this->offerService->rejectOffer($request->user(), $offer, $validated['notes'] ?? null);

        return back()->with('success', 'Penawaran telah ditolak.');
    }

    public function cancel(Request $request, Offer $offer): RedirectResponse
    {
        $this->authorize('cancel', $offer);
        $this->offerService->cancelOffer($request->user(), $offer);

        return back()->with('success', 'Penawaran telah dibatalkan.');
    }
}

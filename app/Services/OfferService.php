<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Offer;
use App\Models\OfferHistory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OfferService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function createOffer(User $buyer, Product $product, array $data): Offer
    {
        if ($product->user_id === $buyer->id) {
            throw ValidationException::withMessages(['product' => 'Anda tidak dapat menawar produk milik Anda sendiri.']);
        }

        if ($product->status !== 'active' || (float) $data['quantity'] > (float) $product->stock) {
            throw ValidationException::withMessages(['quantity' => 'Jumlah pembelian melebihi stok yang tersedia atau produk tidak aktif.']);
        }

        return DB::transaction(function () use ($buyer, $product, $data) {
            $offer = Offer::create([
                'offer_code' => 'OFR-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'product_id' => $product->id,
                'seller_id' => $product->user_id,
                'buyer_id' => $buyer->id,
                'initial_price' => $product->initial_price,
                'offered_price' => $data['offered_price'],
                'quantity' => $data['quantity'],
                'notes' => $data['notes'] ?? null,
                'status' => 'pending',
                'last_offered_by' => $buyer->id,
                'offered_at' => now(),
                'expires_at' => now()->addDays(3),
            ]);

            OfferHistory::create([
                'offer_id' => $offer->id,
                'actor_id' => $buyer->id,
                'action' => 'created',
                'price' => $offer->offered_price,
                'quantity' => $offer->quantity,
                'notes' => $offer->notes,
            ]);

            $conversation = Conversation::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'seller_id' => $product->user_id,
                    'buyer_id' => $buyer->id,
                ],
                [
                    'offer_id' => $offer->id,
                    'last_message_at' => now(),
                ]
            );

            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $buyer->id,
                'message_type' => 'offer_update',
                'offered_price' => $offer->offered_price,
                'body' => "Mengajukan penawaran baru: Rp " . number_format((float) $offer->offered_price, 0, ',', '.') . "/kg untuk " . number_format((float) $offer->quantity, 2, ',', '.') . " {$product->weight_unit}." . ($offer->notes ? " Catatan: {$offer->notes}" : ''),
            ]);

            $this->notifications->send(
                $product->user_id,
                'offer_new',
                'Penawaran Harga Baru',
                "{$buyer->name} mengajukan penawaran Rp " . number_format((float) $offer->offered_price, 0, ',', '.') . "/kg untuk {$product->name}.",
                route('offers.show', $offer)
            );

            return $offer;
        });
    }

    public function counterOffer(User $actor, Offer $offer, float $newPrice, ?string $notes = null): Offer
    {
        return DB::transaction(function () use ($actor, $offer, $newPrice, $notes) {
            $offer->update([
                'offered_price' => $newPrice,
                'notes' => $notes ?? $offer->notes,
                'status' => 'counter_offer',
                'last_offered_by' => $actor->id,
                'responded_at' => now(),
            ]);

            OfferHistory::create([
                'offer_id' => $offer->id,
                'actor_id' => $actor->id,
                'action' => 'counter',
                'price' => $newPrice,
                'quantity' => $offer->quantity,
                'notes' => $notes,
            ]);

            $conversation = $offer->conversation;
            if ($conversation) {
                $conversation->update(['last_message_at' => now()]);
                Message::create([
                    'conversation_id' => $conversation->id,
                    'sender_id' => $actor->id,
                    'message_type' => 'offer_update',
                    'offered_price' => $newPrice,
                    'body' => "Mengajukan harga balasan: Rp " . number_format($newPrice, 0, ',', '.') . "/kg." . ($notes ? " Catatan: {$notes}" : ''),
                ]);
            }

            $recipientId = $actor->id === $offer->seller_id ? $offer->buyer_id : $offer->seller_id;
            $this->notifications->send(
                $recipientId,
                'offer_counter',
                'Harga Balasan Diterima',
                "{$actor->name} mengajukan harga balasan Rp " . number_format($newPrice, 0, ',', '.') . "/kg pada {$offer->product->name}.",
                route('offers.show', $offer)
            );

            return $offer;
        });
    }

    public function acceptOffer(User $actor, Offer $offer): Offer
    {
        return DB::transaction(function () use ($actor, $offer) {
            $offer->update([
                'status' => 'accepted',
                'responded_at' => now(),
            ]);

            OfferHistory::create([
                'offer_id' => $offer->id,
                'actor_id' => $actor->id,
                'action' => 'accepted',
                'price' => $offer->offered_price,
                'quantity' => $offer->quantity,
                'notes' => 'Penawaran disepakati.',
            ]);

            if ($offer->conversation) {
                $offer->conversation->update(['last_message_at' => now()]);
                Message::create([
                    'conversation_id' => $offer->conversation->id,
                    'sender_id' => $actor->id,
                    'message_type' => 'offer_update',
                    'offered_price' => $offer->offered_price,
                    'body' => "Menyetujui penawaran pada harga Rp " . number_format((float) $offer->offered_price, 0, ',', '.') . "/kg. Siap diproses menjadi pesanan.",
                ]);
            }

            $recipientId = $actor->id === $offer->seller_id ? $offer->buyer_id : $offer->seller_id;
            $this->notifications->send(
                $recipientId,
                'offer_accepted',
                'Penawaran Disepakati',
                "{$actor->name} menyetujui penawaran {$offer->offer_code} sebesar Rp " . number_format((float) $offer->offered_price, 0, ',', '.') . "/kg.",
                route('offers.show', $offer)
            );

            return $offer;
        });
    }

    public function rejectOffer(User $actor, Offer $offer, ?string $notes = null): Offer
    {
        return DB::transaction(function () use ($actor, $offer, $notes) {
            $offer->update([
                'status' => 'rejected',
                'responded_at' => now(),
            ]);

            OfferHistory::create([
                'offer_id' => $offer->id,
                'actor_id' => $actor->id,
                'action' => 'rejected',
                'price' => $offer->offered_price,
                'quantity' => $offer->quantity,
                'notes' => $notes ?? 'Penawaran ditolak.',
            ]);

            if ($offer->conversation) {
                $offer->conversation->update(['last_message_at' => now()]);
                Message::create([
                    'conversation_id' => $offer->conversation->id,
                    'sender_id' => $actor->id,
                    'message_type' => 'offer_update',
                    'body' => "Menolak penawaran." . ($notes ? " Alasan: {$notes}" : ''),
                ]);
            }

            $recipientId = $actor->id === $offer->seller_id ? $offer->buyer_id : $offer->seller_id;
            $this->notifications->send(
                $recipientId,
                'offer_rejected',
                'Penawaran Ditolak',
                "{$actor->name} menolak penawaran {$offer->offer_code}.",
                route('offers.show', $offer)
            );

            return $offer;
        });
    }

    public function cancelOffer(User $buyer, Offer $offer): Offer
    {
        return DB::transaction(function () use ($buyer, $offer) {
            $offer->update([
                'status' => 'cancelled',
                'responded_at' => now(),
            ]);

            OfferHistory::create([
                'offer_id' => $offer->id,
                'actor_id' => $buyer->id,
                'action' => 'cancelled',
                'price' => $offer->offered_price,
                'quantity' => $offer->quantity,
                'notes' => 'Dibatalkan oleh pembeli.',
            ]);

            return $offer;
        });
    }
}

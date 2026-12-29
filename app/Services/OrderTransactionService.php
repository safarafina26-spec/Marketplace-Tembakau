<?php

namespace App\Services;

use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderTransactionService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public function createFromOffer(User $actor, Offer $offer): Order
    {
        if ($offer->status !== 'accepted') {
            throw ValidationException::withMessages(['offer' => 'Pesanan hanya dapat dibuat dari penawaran yang sudah disepakati.']);
        }

        if ($offer->order()->exists()) {
            throw ValidationException::withMessages(['offer' => 'Pesanan untuk penawaran ini sudah dibuat.']);
        }

        return DB::transaction(function () use ($actor, $offer) {
            $product = Product::whereKey($offer->product_id)->lockForUpdate()->firstOrFail();

            if ((float) $product->stock < (float) $offer->quantity) {
                throw ValidationException::withMessages(['stock' => 'Stok produk tidak mencukupi untuk membuat pesanan ini.']);
            }

            $newStock = round((float) $product->stock - (float) $offer->quantity, 2);
            $product->update([
                'stock' => $newStock,
                'status' => $newStock <= 0 ? 'sold_out' : $product->status,
            ]);

            $totalAmount = round((float) $offer->offered_price * (float) $offer->quantity, 2);

            $order = Order::create([
                'order_code' => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'offer_id' => $offer->id,
                'product_id' => $product->id,
                'seller_id' => $offer->seller_id,
                'buyer_id' => $offer->buyer_id,
                'agreed_price' => $offer->offered_price,
                'quantity' => $offer->quantity,
                'total_amount' => $totalAmount,
                'status' => 'menunggu_konfirmasi',
                'seller_confirmed_at' => $actor->id === $offer->seller_id ? now() : null,
                'buyer_confirmed_at' => $actor->id === $offer->buyer_id ? now() : null,
            ]);

            Transaction::create([
                'transaction_code' => 'TRX-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'order_id' => $order->id,
                'seller_id' => $offer->seller_id,
                'buyer_id' => $offer->buyer_id,
                'agreed_price' => $offer->offered_price,
                'quantity' => $offer->quantity,
                'total_amount' => $totalAmount,
                'payment_method' => 'tunai',
                'payment_status' => 'belum_bayar',
            ]);

            $recipientId = $actor->id === $offer->seller_id ? $offer->buyer_id : $offer->seller_id;
            $this->notifications->send(
                $recipientId,
                'order_new',
                'Pesanan Baru Dibuat',
                "Pesanan {$order->order_code} telah dibuat untuk {$product->name} sebesar Rp " . number_format($totalAmount, 0, ',', '.') . '.',
                route('orders.show', $order)
            );

            return $order;
        });
    }

    public function updateStatus(User $actor, Order $order, string $newStatus, ?string $notes = null): Order
    {
        $allowedTransitions = [
            'menunggu_konfirmasi' => ['disetujui', 'dibatalkan'],
            'disetujui' => ['diproses', 'dibatalkan'],
            'diproses' => ['siap_dikirim', 'dibatalkan'],
            'siap_dikirim' => ['selesai'],
        ];

        $allowed = $allowedTransitions[$order->status] ?? [];
        if (! in_array($newStatus, $allowed, true)) {
            throw ValidationException::withMessages(['status' => 'Perubahan status pesanan tidak valid.']);
        }

        if (in_array($newStatus, ['disetujui', 'diproses', 'siap_dikirim'], true) && $actor->id !== $order->seller_id) {
            throw ValidationException::withMessages(['status' => 'Hanya penjual yang dapat memproses status ini.']);
        }

        if ($newStatus === 'selesai' && $actor->id !== $order->buyer_id && $actor->id !== $order->seller_id) {
            throw ValidationException::withMessages(['status' => 'Anda tidak berwenang menyelesaikan pesanan ini.']);
        }

        return DB::transaction(function () use ($actor, $order, $newStatus, $notes) {
            $updates = ['status' => $newStatus];

            if ($actor->id === $order->seller_id && ! $order->seller_confirmed_at) {
                $updates['seller_confirmed_at'] = now();
            }
            if ($actor->id === $order->buyer_id && ! $order->buyer_confirmed_at) {
                $updates['buyer_confirmed_at'] = now();
            }

            if ($newStatus === 'dibatalkan') {
                $updates['cancelled_reason'] = $notes;
                $product = Product::whereKey($order->product_id)->lockForUpdate()->first();
                if ($product) {
                    $restoredStock = round((float) $product->stock + (float) $order->quantity, 2);
                    $product->update([
                        'stock' => $restoredStock,
                        'status' => $product->status === 'sold_out' && $restoredStock > 0 ? 'active' : $product->status,
                    ]);
                }
                if ($order->transaction) {
                    $order->transaction->update(['payment_status' => 'dibatalkan']);
                }
            } else {
                $updates['shipping_notes'] = $notes ?? $order->shipping_notes;
            }

            if ($newStatus === 'selesai' && $order->transaction) {
                $order->transaction->update([
                    'completed_at' => $order->transaction->completed_at ?? now(),
                ]);
            }

            $order->update($updates);

            $recipientId = $actor->id === $order->seller_id ? $order->buyer_id : $order->seller_id;
            $this->notifications->send(
                $recipientId,
                'order_confirmed',
                'Status Pesanan Diperbarui',
                "Pesanan {$order->order_code} kini berstatus: " . $order->statusLabel() . '.',
                route('orders.show', $order)
            );

            return $order;
        });
    }

    public function recordPayment(
        User $actor,
        Transaction $transaction,
        array $data,
        ?UploadedFile $paymentProof = null,
        ?UploadedFile $completionProof = null
    ): Transaction {
        return DB::transaction(function () use ($actor, $transaction, $data, $paymentProof, $completionProof) {
            $updates = [
                'payment_method' => $data['payment_method'],
                'payment_status' => $data['payment_status'],
                'notes' => $data['notes'] ?? $transaction->notes,
            ];

            if ($paymentProof) {
                $name = Str::uuid() . '.' . $paymentProof->getClientOriginalExtension();
                $updates['payment_proof_path'] = $paymentProof->storeAs('proofs/payments', $name, 'public');
            }

            if ($completionProof) {
                $name = Str::uuid() . '.' . $completionProof->getClientOriginalExtension();
                $updates['completion_proof_path'] = $completionProof->storeAs('proofs/completions', $name, 'public');
            }

            if ($data['payment_status'] === 'lunas') {
                $updates['paid_at'] = $transaction->paid_at ?? now();
                $updates['completed_at'] = $transaction->completed_at ?? now();
            }

            $transaction->update($updates);

            if ($data['payment_status'] === 'lunas') {
                $recipientId = $actor->id === $transaction->seller_id ? $transaction->buyer_id : $transaction->seller_id;
                $this->notifications->send(
                    $recipientId,
                    'transaction_completed',
                    'Pembayaran & Transaksi Dicatat Lunas',
                    "Transaksi {$transaction->transaction_code} telah dicatat lunas.",
                    route('orders.show', $transaction->order_id)
                );
            }

            return $transaction;
        });
    }
}

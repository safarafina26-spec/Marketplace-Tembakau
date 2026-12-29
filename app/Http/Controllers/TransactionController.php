<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\OrderTransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function __construct(private OrderTransactionService $service)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $transactions = Transaction::with(['order.product', 'seller', 'buyer'])
            ->where(function ($q) use ($user) {
                $q->where('seller_id', $user->id)->orWhere('buyer_id', $user->id);
            })
            ->latest()
            ->paginate(12);

        return view('transactions.index', ['transactions' => $transactions]);
    }

    public function updatePayment(Request $request, Transaction $transaction): RedirectResponse
    {
        $user = $request->user();
        if ($transaction->seller_id !== $user->id && $transaction->buyer_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:tunai,transfer_langsung,tempo_kesepakatan'],
            'payment_status' => ['required', 'in:belum_bayar,menunggu_verifikasi,lunas,dibatalkan'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'completion_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $this->service->recordPayment(
            $user,
            $transaction,
            $validated,
            $request->file('payment_proof'),
            $request->file('completion_proof')
        );

        return back()->with('success', 'Catatan pembayaran dan transaksi berhasil diperbarui.');
    }
}

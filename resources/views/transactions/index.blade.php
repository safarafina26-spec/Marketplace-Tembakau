@extends('layouts.app')

@section('title', 'Riwayat Transaksi — TEMBAKAU MADURA')

@section('content')
<h3 class="fw-bold text-tm-green mb-4">Riwayat Transaksi</h3>

<div class="card card-tm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Pesanan / Produk</th>
                    <th>Harga Disepakati</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status Bayar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td class="small fw-semibold">{{ $trx->transaction_code }}</td>
                    <td>
                        <div class="fw-semibold">{{ $trx->order?->product?->name }}</div>
                        <div class="small text-muted">{{ $trx->order?->order_code }}</div>
                    </td>
                    <td>Rp {{ number_format($trx->agreed_price, 0, ',', '.') }}/kg</td>
                    <td class="fw-bold text-tm-green">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    <td class="small">{{ \App\Models\Transaction::PAYMENT_METHODS[$trx->payment_method] ?? $trx->payment_method }}</td>
                    <td><span class="badge bg-secondary">{{ \App\Models\Transaction::PAYMENT_STATUSES[$trx->payment_status] ?? $trx->payment_status }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('orders.show', $trx->order_id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $transactions->links() }}</div>
@endsection

@extends('layouts.app')

@section('title', 'Pesanan Saya — TEMBAKAU MADURA')

@section('content')
<h3 class="fw-bold text-tm-green mb-4">Daftar Pesanan</h3>

<div class="card card-tm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Produk</th>
                    <th>Penjual / Pembeli</th>
                    <th>Jumlah</th>
                    <th>Total Transaksi</th>
                    <th>Status Pesanan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="fw-semibold small">{{ $order->order_code }}</td>
                    <td>{{ $order->product?->name }}</td>
                    <td class="small">
                        <div>Penjual: {{ $order->seller?->name }}</div>
                        <div>Pembeli: {{ $order->buyer?->name }}</div>
                    </td>
                    <td>{{ number_format($order->quantity, 2, ',', '.') }} kg</td>
                    <td class="fw-bold text-tm-green">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td><span class="badge bg-tm-green">{{ $order->statusLabel() }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-tm-primary">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection

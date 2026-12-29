@extends('layouts.app')

@section('title', 'Detail Penawaran ' . $offer->offer_code . ' — TEMBAKAU MADURA')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold text-tm-green mb-0">Penawaran {{ $offer->offer_code }}</h4>
        <small class="text-muted">Diajukan {{ $offer->offered_at->format('d M Y H:i') }}</small>
    </div>
    @if($offer->conversation)
        <a href="{{ route('negotiations.show', $offer->conversation) }}" class="btn btn-tm-gold">
            <i class="bi bi-chat-dots me-1"></i> Buka Ruang Negosiasi
        </a>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-tm p-4 mb-4">
            <h6 class="fw-bold text-tm-green mb-3">Ringkasan Penawaran</h6>
            <div class="row g-2 small">
                <div class="col-6"><strong>Produk:</strong> {{ $offer->product->name }}</div>
                <div class="col-6"><strong>Status:</strong> <span class="badge bg-tm-green">{{ strtoupper(str_replace('_', ' ', $offer->status)) }}</span></div>
                <div class="col-6"><strong>Penjual:</strong> {{ $offer->seller->name }}</div>
                <div class="col-6"><strong>Pembeli:</strong> {{ $offer->buyer->name }}</div>
                <div class="col-6"><strong>Harga Awal:</strong> Rp {{ number_format($offer->initial_price, 0, ',', '.') }}/kg</div>
                <div class="col-6"><strong>Harga Penawaran Saat Ini:</strong> <span class="fw-bold text-tm-green">Rp {{ number_format($offer->offered_price, 0, ',', '.') }}/kg</span></div>
                <div class="col-6"><strong>Jumlah Pembelian:</strong> {{ number_format($offer->quantity, 2, ',', '.') }} {{ $offer->product->weight_unit }}</div>
                <div class="col-6"><strong>Estimasi Total:</strong> Rp {{ number_format($offer->offered_price * $offer->quantity, 0, ',', '.') }}</div>
                @if($offer->notes)
                    <div class="col-12 mt-2"><strong>Catatan:</strong> {{ $offer->notes }}</div>
                @endif
            </div>

            <hr class="my-4">

            @can('respond', $offer)
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <form method="POST" action="{{ route('offers.accept', $offer) }}">
                        @csrf
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Terima Penawaran</button>
                    </form>
                    <form method="POST" action="{{ route('offers.reject', $offer) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>Tolak Penawaran</button>
                    </form>
                </div>

                <form method="POST" action="{{ route('offers.counter', $offer) }}" class="bg-light p-3 rounded border">
                    @csrf
                    <h6 class="fw-bold small mb-2">Ajukan Harga Balasan (Counter Offer)</h6>
                    <div class="row g-2">
                        <div class="col-md-5">
                            <input type="number" step="500" min="1000" name="offered_price" value="{{ (int) $offer->offered_price }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="Catatan negosiasi...">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-tm-primary btn-sm w-100">Kirim</button>
                        </div>
                    </div>
                </form>
            @endcan

            @can('cancel', $offer)
                <form method="POST" action="{{ route('offers.cancel', $offer) }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan Penawaran</button>
                </form>
            @endcan

            @if($offer->status === 'accepted')
                @if($offer->order)
                    <a href="{{ route('orders.show', $offer->order) }}" class="btn btn-tm-primary mt-3">Lihat Pesanan ({{ $offer->order->order_code }})</a>
                @elseif(Route::has('orders.storeFromOffer'))
                    <form method="POST" action="{{ route('orders.storeFromOffer', $offer) }}" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-tm-gold fw-bold">
                            <i class="bi bi-bag-check me-1"></i> Buat Pesanan dari Kesepakatan Ini
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-tm p-4">
            <h6 class="fw-bold text-tm-green mb-3">Riwayat Penawaran</h6>
            @foreach($offer->histories as $history)
                <div class="border-start border-3 border-success ps-3 pb-3 mb-2 small">
                    <div class="fw-semibold">{{ strtoupper($history->action) }} &bull; Rp {{ number_format($history->price, 0, ',', '.') }}/kg</div>
                    <div class="text-muted">{{ $history->actor->name }} &bull; {{ $history->created_at->format('d M Y H:i') }}</div>
                    @if($history->notes)
                        <div class="mt-1">{{ $history->notes }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

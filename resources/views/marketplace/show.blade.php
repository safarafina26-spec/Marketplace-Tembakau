@extends('layouts.app')

@section('title', $product->name . ' — TEMBAKAU MADURA')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="{{ route('marketplace.index') }}" class="text-tm-green text-decoration-none">Marketplace</a></li>
        <li class="breadcrumb-item active">{{ $product->name }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-tm overflow-hidden">
            @if($product->images->isNotEmpty())
                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-100 object-fit-cover" style="height: 360px;">
                @if($product->images->count() > 1)
                    <div class="p-2 d-flex gap-2 overflow-auto">
                        @foreach($product->images as $img)
                            <img src="{{ asset('storage/' . $img->image_path) }}" class="rounded border object-fit-cover" style="width:72px;height:72px;">
                        @endforeach
                    </div>
                @endif
            @else
                <div class="d-flex flex-column align-items-center justify-content-center text-muted" style="height: 340px; background: linear-gradient(135deg, #E8EFEA 0%, #F8F5EE 100%);">
                    <i class="bi bi-leaf display-3 text-tm-green opacity-50"></i>
                    <span class="mt-2 small">Foto produk belum diunggah</span>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-tm p-4 h-100">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <span class="badge badge-gold">{{ $product->category?->name }}</span>
                <span class="badge bg-tm-green">{{ $product->grade }}</span>
            </div>
            <h3 class="fw-bold text-dark mb-2">{{ $product->name }}</h3>
            <div class="fs-3 fw-bold text-tm-green mb-3">
                Rp {{ number_format($product->initial_price, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">/ kg (Harga Awal)</span>
            </div>

            <div class="row g-2 small mb-4 bg-light p-3 rounded">
                <div class="col-6"><strong>Jenis Tembakau:</strong> {{ $product->tobacco_type }}</div>
                <div class="col-6"><strong>Varietas:</strong> {{ $product->variety ?: '-' }}</div>
                <div class="col-6"><strong>Berat Kemasan:</strong> {{ number_format($product->weight, 2, ',', '.') }} {{ $product->weight_unit }}</div>
                <div class="col-6"><strong>Stok Tersedia:</strong> {{ number_format($product->stock, 2, ',', '.') }} {{ $product->weight_unit }}</div>
                <div class="col-6"><strong>Lokasi Asal:</strong> {{ $product->origin_location }}</div>
                <div class="col-6"><strong>Dipublikasikan:</strong> {{ optional($product->published_at ?? $product->created_at)->format('d M Y') }}</div>
            </div>

            <h6 class="fw-bold">Deskripsi Produk</h6>
            <p class="text-muted mb-4">{{ $product->description }}</p>

            <div class="border-top pt-3 mb-4">
                <div class="small text-muted">Penjual</div>
                <div class="fw-bold">{{ $product->user?->profile?->business_name ?? $product->user?->name }}</div>
                <div class="small text-muted">
                    {{ $product->user?->roleLabel() }} &bull; Kec. {{ $product->user?->profile?->kecamatan ?? $product->origin_kecamatan }}
                    @if($product->user?->isVerified())
                        <span class="badge bg-success ms-1">Terverifikasi</span>
                    @endif
                </div>
            </div>

            @auth
                @if(auth()->id() === $product->user_id)
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i> Kelola Produk Ini
                    </a>
                @elseif(auth()->user()->canMakeOffers() && $product->stock > 0 && Route::has('offers.store'))
                    <form method="POST" action="{{ route('offers.store', $product) }}" class="border rounded p-3 bg-light">
                        @csrf
                        <h6 class="fw-bold text-tm-green mb-3"><i class="bi bi-tags me-1"></i>Ajukan Penawaran Harga</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Jumlah Pembelian ({{ $product->weight_unit }})</label>
                                <input type="number" step="0.01" min="1" max="{{ $product->stock }}" name="quantity" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Harga Penawaran / kg (Rp)</label>
                                <input type="number" step="500" min="1000" name="offered_price" value="{{ (int) $product->initial_price }}" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Catatan untuk Penjual</label>
                                <textarea name="notes" rows="2" class="form-control" placeholder="Contoh: Pengambilan langsung di lokasi jika kualitas sesuai."></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-tm-gold w-100 mt-3">
                            <i class="bi bi-send me-1"></i> Kirim Penawaran Harga
                        </button>
                    </form>
                @elseif($product->stock <= 0)
                    <div class="alert alert-warning mb-0 small">Stok produk ini sedang habis.</div>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-tm-primary">Masuk untuk Mengajukan Penawaran</a>
            @endauth
        </div>
    </div>
</div>
@endsection

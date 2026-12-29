@extends('layouts.app')

@section('title', 'Marketplace Tembakau Madura — TEMBAKAU MADURA')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-tm-green mb-1">Marketplace Tembakau Madura</h3>
        <p class="text-muted small mb-0">Temukan tembakau berkualitas langsung dari petani dan pengepul Kabupaten Pamekasan</p>
    </div>
    @auth
        @if(auth()->user()->canSellProducts())
            <a href="{{ route('products.create') }}" class="btn btn-tm-primary">
                <i class="bi bi-plus-circle me-1"></i> Jual Tembakau
            </a>
        @endif
    @endauth
</div>

<div class="card card-tm p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('marketplace.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Cari Produk / Kategori</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Contoh: Prancak, Gunung...">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Kategori</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Kualitas / Grade</label>
            <select name="grade" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade }}" {{ request('grade') === $grade ? 'selected' : '' }}>{{ $grade }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Kecamatan</label>
            <select name="kecamatan" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach($kecamatans as $kec)
                    <option value="{{ $kec }}" {{ request('kecamatan') === $kec ? 'selected' : '' }}>{{ $kec }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Rentang Harga / kg (Rp)</label>
            <div class="input-group input-group-sm">
                <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control" placeholder="Min">
                <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="Max">
            </div>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Min. Stok</label>
            <input type="number" step="1" name="min_weight" value="{{ request('min_weight') }}" class="form-control form-control-sm" placeholder="kg">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Urutkan</label>
            <select name="sort" class="form-select form-select-sm">
                <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Terpopuler</option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-center pt-2">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="in_stock" value="1" id="in_stock" {{ request('in_stock') ? 'checked' : '' }}>
                <label class="form-check-label small" for="in_stock">Hanya stok tersedia</label>
            </div>
        </div>
        <div class="col-md-5 d-flex justify-content-end gap-2">
            <a href="{{ route('marketplace.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            <button type="submit" class="btn btn-tm-primary btn-sm px-3"><i class="bi bi-funnel me-1"></i>Terapkan Filter</button>
        </div>
    </form>
</div>

@if($popularProducts->isNotEmpty() && !request()->hasAny(['q', 'category_id', 'grade', 'kecamatan']))
<div class="mb-4">
    <h5 class="fw-bold text-tm-green mb-3"><i class="bi bi-fire text-tm-gold me-2"></i>Produk Populer</h5>
    <div class="row g-3">
        @foreach($popularProducts as $item)
            <div class="col-md-6 col-lg-3">
                @include('marketplace._card', ['product' => $item])
            </div>
        @endforeach
    </div>
</div>
@endif

<h5 class="fw-bold text-tm-green mb-3">Katalog Tembakau ({{ $products->total() }})</h5>
<div class="row g-3">
    @forelse($products as $product)
        <div class="col-md-6 col-lg-3">
            @include('marketplace._card', ['product' => $product])
        </div>
    @empty
        <div class="col-12">
            <div class="card card-tm p-5 text-center text-muted">
                <i class="bi bi-search fs-1 mb-2"></i>
                <p class="mb-0">Belum ada produk tembakau yang sesuai dengan filter pencarian Anda.</p>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection

<div class="card card-tm h-100 overflow-hidden d-flex flex-column">
    <div class="bg-light position-relative" style="height: 185px;">
        @if($product->primaryImage)
            <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
        @else
            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted" style="background: linear-gradient(135deg, #E8EFEA 0%, #F8F5EE 100%);">
                <i class="bi bi-leaf fs-1 text-tm-green opacity-50"></i>
                <span class="small mt-1">{{ $product->tobacco_type }}</span>
            </div>
        @endif
        <span class="badge bg-tm-green position-absolute top-0 start-0 m-2">{{ $product->grade }}</span>
        @if($product->stock <= 0)
            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Stok Habis</span>
        @endif
    </div>
    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="small text-muted mb-1">{{ $product->category?->name }}</div>
        <h6 class="fw-bold text-dark mb-2">{{ Str::limit($product->name, 52) }}</h6>
        <div class="fs-5 fw-bold text-tm-green mb-2">
            Rp {{ number_format($product->initial_price, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">/ kg</span>
        </div>
        <div class="small text-muted mb-3">
            <div><i class="bi bi-box me-1"></i>Stok: <strong>{{ number_format($product->stock, 0, ',', '.') }} {{ $product->weight_unit }}</strong></div>
            <div><i class="bi bi-geo-alt me-1"></i>Kec. {{ $product->origin_kecamatan }}</div>
            <div><i class="bi bi-person me-1"></i>{{ $product->user?->profile?->business_name ?? $product->user?->name }}</div>
        </div>
        <a href="{{ route('marketplace.show', $product) }}" class="btn btn-tm-primary btn-sm mt-auto w-100">
            Detail Produk
        </a>
    </div>
</div>

@extends('layouts.app')

@section('title', 'Kelola Produk Tembakau — TEMBAKAU MADURA')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-tm-green mb-1">Produk Tembakau Saya</h3>
        <p class="text-muted small mb-0">Kelola daftar produk, harga awal, dan stok tersedia</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-tm-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Produk
    </a>
</div>

<div class="card card-tm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th>Kategori / Grade</th>
                    <th>Harga Awal</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $product->name }}</div>
                        <div class="small text-muted">{{ $product->tobacco_type }} &bull; Kec. {{ $product->origin_kecamatan }}</div>
                    </td>
                    <td>
                        <div>{{ $product->category?->name }}</div>
                        <span class="badge badge-gold">{{ $product->grade }}</span>
                    </td>
                    <td>Rp {{ number_format($product->initial_price, 0, ',', '.') }}/kg</td>
                    <td>{{ number_format($product->stock, 2, ',', '.') }} {{ $product->weight_unit }}</td>
                    <td><span class="badge bg-{{ $product->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($product->status) }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('marketplace.show', $product) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada produk yang ditambahkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection

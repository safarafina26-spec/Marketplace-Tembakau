@extends('layouts.app')

@section('title', 'Kategori Produk — Admin TEMBAKAU MADURA')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-tm-green mb-0">Kelola Kategori Produk</h3>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-tm p-4">
            <h6 class="fw-bold text-tm-green mb-3">Tambah Kategori Baru</h6>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-tm-primary w-100">Simpan Kategori</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-tm overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Kategori</th><th>Jumlah Produk</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $cat->name }}</div>
                            <div class="small text-muted">{{ $cat->description }}</div>
                        </td>
                        <td>{{ $cat->products_count }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

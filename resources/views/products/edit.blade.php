@extends('layouts.app')

@section('title', 'Ubah Produk — TEMBAKAU MADURA')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-tm p-4 p-md-5">
            <h4 class="fw-bold text-tm-green mb-4">Ubah Produk Tembakau</h4>
            <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('products._form', ['product' => $product])
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-tm-primary px-4">Perbarui Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

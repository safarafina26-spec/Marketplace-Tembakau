@extends('layouts.app')

@section('title', 'Dashboard ' . $user->roleLabel() . ' — TEMBAKAU MADURA')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-tm-green mb-1">Dashboard {{ $user->roleLabel() }}</h3>
        <p class="text-muted mb-0">
            Selamat datang, <strong>{{ $user->name }}</strong>
            @if($user->profile?->business_name)
                ({{ $user->profile->business_name }})
            @endif
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        @if($user->verification_status === 'verified')
            <span class="badge bg-success px-3 py-2"><i class="bi bi-patch-check-fill me-1"></i>Akun Terverifikasi</span>
        @elseif($user->verification_status === 'rejected')
            <span class="badge bg-danger px-3 py-2"><i class="bi bi-x-circle-fill me-1"></i>Verifikasi Ditolak</span>
        @else
            <span class="badge bg-warning text-dark px-3 py-2"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi Admin</span>
        @endif
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-person-gear me-1"></i>Ubah Profil
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    @if($user->canSellProducts())
    <div class="col-md-3 col-sm-6">
        <div class="card card-tm p-3 h-100">
            <div class="small text-muted">Produk Saya</div>
            <div class="fs-3 fw-bold text-tm-green">{{ $stats['products_count'] }}</div>
            @if(Route::has('products.index'))
                <a href="{{ route('products.index') }}" class="small text-decoration-none text-tm-green mt-1 d-inline-block">Kelola Produk &rarr;</a>
            @endif
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card card-tm p-3 h-100">
            <div class="small text-muted">Penawaran Masuk</div>
            <div class="fs-3 fw-bold text-tm-gold">{{ $stats['offers_received'] }}</div>
            @if(Route::has('offers.index'))
                <a href="{{ route('offers.index') }}" class="small text-decoration-none text-tm-green mt-1 d-inline-block">Lihat Penawaran &rarr;</a>
            @endif
        </div>
    </div>
    @endif

    @if($user->canMakeOffers())
    <div class="col-md-3 col-sm-6">
        <div class="card card-tm p-3 h-100">
            <div class="small text-muted">Penawaran Diajukan</div>
            <div class="fs-3 fw-bold text-tm-green">{{ $stats['offers_sent'] }}</div>
            @if(Route::has('offers.index'))
                <a href="{{ route('offers.index') }}" class="small text-decoration-none text-tm-green mt-1 d-inline-block">Pantau Penawaran &rarr;</a>
            @endif
        </div>
    </div>
    @endif

    <div class="col-md-3 col-sm-6">
        <div class="card card-tm p-3 h-100">
            <div class="small text-muted">Total Pesanan</div>
            <div class="fs-3 fw-bold text-tm-green">{{ $stats['orders_count'] }}</div>
            @if(Route::has('orders.index'))
                <a href="{{ route('orders.index') }}" class="small text-decoration-none text-tm-green mt-1 d-inline-block">Kelola Pesanan &rarr;</a>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-tm p-4 h-100">
            <h5 class="fw-bold text-tm-green mb-3">Aksi Cepat ({{ $user->roleLabel() }})</h5>
            <div class="d-flex flex-wrap gap-2">
                @if($user->canSellProducts() && Route::has('products.create'))
                    <a href="{{ route('products.create') }}" class="btn btn-tm-primary">
                        <i class="bi bi-plus-circle me-1"></i> Unggah Produk Tembakau
                    </a>
                @endif
                @if(Route::has('marketplace.index'))
                    <a href="{{ route('marketplace.index') }}" class="btn btn-tm-gold">
                        <i class="bi bi-shop me-1"></i> Cari Tembakau di Marketplace
                    </a>
                @endif
                @if(Route::has('negotiations.index'))
                    <a href="{{ route('negotiations.index') }}" class="btn btn-outline-success">
                        <i class="bi bi-chat-dots me-1"></i> Ruang Negosiasi
                    </a>
                @endif
                @if(Route::has('transactions.index'))
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-dark">
                        <i class="bi bi-receipt me-1"></i> Riwayat Transaksi
                    </a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-tm p-4 h-100">
            <h5 class="fw-bold text-tm-green mb-3">Notifikasi Terbaru</h5>
            @forelse($recentNotifications as $notif)
                <div class="border-bottom pb-2 mb-2 small">
                    <div class="fw-semibold">{{ $notif->title }}</div>
                    <div class="text-muted">{{ $notif->message }}</div>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada notifikasi terbaru.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

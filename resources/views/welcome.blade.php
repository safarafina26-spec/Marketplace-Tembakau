@extends('layouts.app')

@section('title', 'TEMBAKAU MADURA — Platform Digital Jual Beli Tembakau Madura')

@section('content')
<section class="card-tm p-4 p-lg-5 mb-5" style="background: linear-gradient(135deg, #1B4332 0%, #122D21 100%); color: #FFFFFF;">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge badge-gold px-3 py-2 mb-3 text-uppercase" style="background-color: rgba(212,175,55,0.2); color: #F7DC6F;">
                Kabupaten Pamekasan, Jawa Timur
            </span>
            <h1 class="display-5 fw-bold mb-3">Platform Digital Jual Beli <span class="text-tm-gold">Tembakau Madura</span></h1>
            <p class="lead opacity-75 mb-4">
                Menghubungkan petani tembakau secara langsung dengan pengepul, pedagang, dan gudang tembakau melalui sistem penawaran harga, negosiasi transparan, dan pencatatan transaksi yang aman.
            </p>
            <div class="d-flex flex-wrap gap-2">
                @if(Route::has('marketplace.index'))
                    <a href="{{ route('marketplace.index') }}" class="btn btn-tm-gold btn-lg px-4">
                        <i class="bi bi-shop me-2"></i>Jelajahi Marketplace
                    </a>
                @endif
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                    </a>
                @else
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-speedometer2 me-2"></i>Buka Dashboard
                    </a>
                @endguest
            </div>
        </div>
        <div class="col-lg-5">
            <div class="bg-white text-dark rounded-4 p-4 shadow">
                <h5 class="fw-bold text-tm-green mb-3"><i class="bi bi-diagram-3 me-2 text-tm-gold"></i>Ekosistem Terhubung</h5>
                <div class="d-flex flex-column gap-3 small">
                    <div class="d-flex align-items-start gap-3">
                        <span class="badge bg-tm-green rounded-pill p-2"><i class="bi bi-tree"></i></span>
                        <div>
                            <div class="fw-semibold">Petani Tembakau</div>
                            <div class="text-muted">Pasarkan hasil panen langsung dengan harga terbaik.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="badge bg-tm-green rounded-pill p-2"><i class="bi bi-truck"></i></span>
                        <div>
                            <div class="fw-semibold">Pengepul & Pedagang</div>
                            <div class="text-muted">Cari varietas unggulan Pamekasan & ajukan penawaran.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="badge bg-tm-green rounded-pill p-2"><i class="bi bi-building"></i></span>
                        <div>
                            <div class="fw-semibold">Gudang Tembakau</div>
                            <div class="text-muted">Serap stok berkualitas Grade A/B dalam jumlah besar.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mb-4">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-tm-green">Alur Jual Beli Terstruktur</h3>
        <p class="text-muted small">Transparan dari penawaran hingga transaksi selesai</p>
    </div>
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card card-tm p-4 h-100 text-center">
                <i class="bi bi-box-seam fs-1 text-tm-green mb-2"></i>
                <h6 class="fw-bold">1. Publikasi Produk</h6>
                <p class="small text-muted mb-0">Petani mengunggah jenis, varietas, grade, stok, dan harga awal.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-tm p-4 h-100 text-center">
                <i class="bi bi-tags fs-1 text-tm-gold mb-2"></i>
                <h6 class="fw-bold">2. Penawaran Harga</h6>
                <p class="small text-muted mb-0">Pembeli mengajukan harga penawaran dan jumlah pembelian.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-tm p-4 h-100 text-center">
                <i class="bi bi-chat-dots fs-1 text-tm-green mb-2"></i>
                <h6 class="fw-bold">3. Negosiasi Langsung</h6>
                <p class="small text-muted mb-0">Diskusi dan counter-offer langsung antara penjual dan pembeli.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-tm p-4 h-100 text-center">
                <i class="bi bi-check2-circle fs-1 text-tm-gold mb-2"></i>
                <h6 class="fw-bold">4. Pesanan & Transaksi</h6>
                <p class="small text-muted mb-0">Harga disepakati dikunci dalam pesanan, stok aman, dan riwayat tercatat.</p>
            </div>
        </div>
    </div>
</section>
@endsection

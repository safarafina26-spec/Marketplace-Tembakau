@extends('layouts.app')

@section('title', 'Admin Dashboard — TEMBAKAU MADURA')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-tm-green mb-1">Dashboard Admin TEMBAKAU MADURA</h3>
        <p class="text-muted small mb-0">Pemantauan pengguna, produk, penawaran, transaksi, dan pelaporan</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.users') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-people me-1"></i>Kelola Pengguna</a>
        <a href="{{ route('admin.categories') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-tags me-1"></i>Kategori Produk</a>
        <a href="{{ route('admin.export.transactions') }}" class="btn btn-tm-gold btn-sm"><i class="bi bi-download me-1"></i>Ekspor Laporan CSV</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card card-tm p-3">
            <div class="small text-muted">Total Pengguna</div>
            <div class="fs-3 fw-bold text-tm-green">{{ $stats['total_users'] }}</div>
            <div class="small text-muted">Petani: {{ $stats['total_petani'] }} | Pengepul: {{ $stats['total_pengepul'] }} | Pedagang: {{ $stats['total_pedagang'] }} | Gudang: {{ $stats['total_gudang'] }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-tm p-3">
            <div class="small text-muted">Total Produk</div>
            <div class="fs-3 fw-bold text-tm-green">{{ $stats['total_products'] }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-tm p-3">
            <div class="small text-muted">Total Penawaran & Pesanan</div>
            <div class="fs-3 fw-bold text-tm-gold">{{ $stats['total_offers'] }} / {{ $stats['total_orders'] }}</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-tm p-3">
            <div class="small text-muted">Transaksi Selesai (Lunas)</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['completed_transactions'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card card-tm p-3 h-100">
            <h6 class="fw-bold text-tm-green mb-3">Pengguna Berdasarkan Role</h6>
            <canvas id="chartRoles" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-tm p-3 h-100">
            <h6 class="fw-bold text-tm-green mb-3">Jumlah Produk per Kategori</h6>
            <canvas id="chartCategories" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-tm p-3 h-100">
            <h6 class="fw-bold text-tm-green mb-3">Aktivitas Marketplace</h6>
            <canvas id="chartActivity" height="220"></canvas>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-tm p-3">
            <h6 class="fw-bold text-tm-green mb-3">Pengguna Terbaru</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Nama</th><th>Role</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($latestUsers as $u)
                        <tr>
                            <td>{{ $u->name }}<div class="small text-muted">{{ $u->email }}</div></td>
                            <td><span class="badge badge-gold">{{ $u->roleLabel() }}</span></td>
                            <td><span class="badge bg-{{ $u->verification_status === 'verified' ? 'success' : 'warning text-dark' }}">{{ $u->verification_status }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-tm p-3">
            <h6 class="fw-bold text-tm-green mb-3">Produk Terbaru</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Produk</th><th>Penjual</th><th>Harga</th></tr></thead>
                    <tbody>
                        @foreach($latestProducts as $p)
                        <tr>
                            <td>{{ Str::limit($p->name, 36) }}</td>
                            <td class="small">{{ $p->user?->name }}</td>
                            <td class="fw-semibold">Rp {{ number_format($p->initial_price, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-tm p-3">
            <h6 class="fw-bold text-tm-green mb-3">Penawaran Terbaru</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Kode</th><th>Produk</th><th>Harga Tawar</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($latestOffers as $o)
                        <tr>
                            <td class="small">{{ $o->offer_code }}</td>
                            <td class="small">{{ Str::limit($o->product?->name, 28) }}</td>
                            <td class="small fw-semibold">Rp {{ number_format($o->offered_price, 0, ',', '.') }}</td>
                            <td><span class="badge bg-secondary">{{ $o->status }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-tm p-3">
            <h6 class="fw-bold text-tm-green mb-3">Transaksi Terbaru</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Kode</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($latestTransactions as $t)
                        <tr>
                            <td class="small">{{ $t->transaction_code }}</td>
                            <td class="fw-semibold">Rp {{ number_format($t->total_amount, 0, ',', '.') }}</td>
                            <td><span class="badge bg-secondary">{{ $t->payment_status }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const rolesData = @json($chartRoles);
const catData = @json($chartCategories);
const actData = @json($chartActivity);

new Chart(document.getElementById('chartRoles'), {
    type: 'doughnut',
    data: {
        labels: rolesData.labels,
        datasets: [{ data: rolesData.data, backgroundColor: ['#1B4332', '#2D6A4F', '#D4AF37', '#52796F'] }]
    }
});

new Chart(document.getElementById('chartCategories'), {
    type: 'bar',
    data: {
        labels: catData.labels,
        datasets: [{ label: 'Produk', data: catData.data, backgroundColor: '#1B4332' }]
    },
    options: { plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('chartActivity'), {
    type: 'bar',
    data: {
        labels: actData.labels,
        datasets: [{ label: 'Jumlah', data: actData.data, backgroundColor: '#D4AF37' }]
    },
    options: { plugins: { legend: { display: false } } }
});
</script>
@endpush

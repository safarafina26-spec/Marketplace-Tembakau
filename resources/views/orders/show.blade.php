@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_code . ' — TEMBAKAU MADURA')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold text-tm-green mb-0">Pesanan {{ $order->order_code }}</h4>
        <small class="text-muted">Dibuat {{ $order->created_at->format('d M Y H:i') }}</small>
    </div>
    <span class="badge bg-tm-green fs-6 px-3 py-2">{{ $order->statusLabel() }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-tm p-4 mb-4">
            <h6 class="fw-bold text-tm-green mb-3">Informasi Pesanan (Snapshot Kesepakatan)</h6>
            <div class="row g-2 small">
                <div class="col-6"><strong>Produk:</strong> {{ $order->product->name }}</div>
                <div class="col-6"><strong>Kode Penawaran:</strong> {{ $order->offer->offer_code }}</div>
                <div class="col-6"><strong>Penjual:</strong> {{ $order->seller->name }}</div>
                <div class="col-6"><strong>Pembeli:</strong> {{ $order->buyer->name }}</div>
                <div class="col-6"><strong>Harga Disepakati:</strong> Rp {{ number_format($order->agreed_price, 0, ',', '.') }}/kg</div>
                <div class="col-6"><strong>Jumlah:</strong> {{ number_format($order->quantity, 2, ',', '.') }} {{ $order->product->weight_unit }}</div>
                <div class="col-12 fs-5 fw-bold text-tm-green mt-2">
                    Total Transaksi: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </div>
                <div class="col-6 text-muted">Konfirmasi Penjual: {{ $order->seller_confirmed_at ? $order->seller_confirmed_at->format('d M Y H:i') : 'Belum' }}</div>
                <div class="col-6 text-muted">Konfirmasi Pembeli: {{ $order->buyer_confirmed_at ? $order->buyer_confirmed_at->format('d M Y H:i') : 'Belum' }}</div>
            </div>

            @if(!in_array($order->status, ['selesai', 'dibatalkan'], true))
                <hr class="my-4">
                <h6 class="fw-bold small mb-2">Perbarui Status Pesanan</h6>
                <div class="d-flex flex-wrap gap-2">
                    @if(auth()->id() === $order->seller_id)
                        @if($order->status === 'menunggu_konfirmasi')
                            <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                                @csrf
                                <input type="hidden" name="status" value="disetujui">
                                <button type="submit" class="btn btn-success btn-sm">Setujui Pesanan</button>
                            </form>
                        @elseif($order->status === 'disetujui')
                            <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                                @csrf
                                <input type="hidden" name="status" value="diproses">
                                <button type="submit" class="btn btn-primary btn-sm">Tandai Diproses</button>
                            </form>
                        @elseif($order->status === 'diproses')
                            <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                                @csrf
                                <input type="hidden" name="status" value="siap_dikirim">
                                <button type="submit" class="btn btn-tm-gold btn-sm">Siap Dikirim / Diambil</button>
                            </form>
                        @endif
                    @endif

                    @if($order->status === 'siap_dikirim')
                        <form method="POST" action="{{ route('orders.updateStatus', $order) }}">
                            @csrf
                            <input type="hidden" name="status" value="selesai">
                            <button type="submit" class="btn btn-success btn-sm">Selesaikan Pesanan</button>
                        </form>
                    @endif

                    @if(in_array($order->status, ['menunggu_konfirmasi', 'disetujui', 'diproses'], true))
                        <form method="POST" action="{{ route('orders.updateStatus', $order) }}" onsubmit="return confirm('Batalkan pesanan dan kembalikan stok?')">
                            @csrf
                            <input type="hidden" name="status" value="dibatalkan">
                            <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan Pesanan</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        @if($order->status === 'selesai' && Route::has('reviews.store'))
            @php $alreadyReviewed = $order->reviews->where('reviewer_id', auth()->id())->isNotEmpty(); @endphp
            <div class="card card-tm p-4">
                <h6 class="fw-bold text-tm-green mb-3">Ulasan Transaksi</h6>
                @if(!$alreadyReviewed)
                    <form method="POST" action="{{ route('reviews.store', $order) }}" class="mb-3">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Rating (1-5)</label>
                                <select name="rating" class="form-select form-select-sm" required>
                                    <option value="5">5 - Sangat Baik</option>
                                    <option value="4">4 - Baik</option>
                                    <option value="3">3 - Cukup</option>
                                    <option value="2">2 - Kurang</option>
                                    <option value="1">1 - Buruk</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold">Komentar</label>
                                <input type="text" name="comment" class="form-control form-control-sm" placeholder="Pengalaman transaksi Anda...">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-tm-primary btn-sm mt-2">Kirim Ulasan</button>
                    </form>
                @endif
                @foreach($order->reviews as $rev)
                    <div class="border-top pt-2 mt-2 small">
                        <strong>{{ $rev->reviewer->name }}</strong> &bull;
                        <span class="text-warning">{{ str_repeat('★', $rev->rating) }}</span>
                        <div class="text-muted">{{ $rev->comment }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        @if($order->transaction)
            @php $trx = $order->transaction; @endphp
            <div class="card card-tm p-4">
                <h6 class="fw-bold text-tm-green mb-2">Pencatatan Pembayaran Langsung</h6>
                <p class="small text-muted mb-3">
                    Pembayaran dilakukan berdasarkan kesepakatan langsung antara penjual dan pembeli (belum terintegrasi payment gateway).
                </p>
                <div class="small mb-3">
                    <div><strong>Kode Transaksi:</strong> {{ $trx->transaction_code }}</div>
                    <div><strong>Status Pembayaran:</strong> <span class="badge bg-secondary">{{ \App\Models\Transaction::PAYMENT_STATUSES[$trx->payment_status] ?? $trx->payment_status }}</span></div>
                </div>

                <form method="POST" action="{{ route('transactions.updatePayment', $trx) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select form-select-sm" required>
                            @foreach(\App\Models\Transaction::PAYMENT_METHODS as $key => $label)
                                <option value="{{ $key }}" {{ $trx->payment_method === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Status Pembayaran</label>
                        <select name="payment_status" class="form-select form-select-sm" required>
                            @foreach(\App\Models\Transaction::PAYMENT_STATUSES as $key => $label)
                                <option value="{{ $key }}" {{ $trx->payment_status === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Bukti Pembayaran (Opsional)</label>
                        <input type="file" name="payment_proof" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                        @if($trx->payment_proof_path)
                            <a href="{{ asset('storage/' . $trx->payment_proof_path) }}" target="_blank" class="small text-tm-green">Lihat bukti pembayaran</a>
                        @endif
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Bukti Penyelesaian (Opsional)</label>
                        <input type="file" name="completion_proof" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                        @if($trx->completion_proof_path)
                            <a href="{{ asset('storage/' . $trx->completion_proof_path) }}" target="_blank" class="small text-tm-green">Lihat bukti penyelesaian</a>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm">{{ $trx->notes }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-tm-primary btn-sm w-100">Simpan Catatan Transaksi</button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection

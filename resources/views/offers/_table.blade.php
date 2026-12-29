<div class="card card-tm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Produk</th>
                    <th>{{ $mode === 'received' ? 'Pembeli' : 'Penjual' }}</th>
                    <th>Harga Tawar</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($offers as $offer)
                <tr>
                    <td class="small fw-semibold">{{ $offer->offer_code }}</td>
                    <td>{{ $offer->product?->name }}</td>
                    <td>{{ $mode === 'received' ? $offer->buyer?->name : $offer->seller?->name }}</td>
                    <td class="fw-bold text-tm-green">Rp {{ number_format($offer->offered_price, 0, ',', '.') }}/kg</td>
                    <td>{{ number_format($offer->quantity, 2, ',', '.') }} {{ $offer->product?->weight_unit }}</td>
                    <td><span class="badge bg-secondary">{{ strtoupper(str_replace('_', ' ', $offer->status)) }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('offers.show', $offer) }}" class="btn btn-sm btn-tm-primary">Detail</a>
                        @if($offer->conversation)
                            <a href="{{ route('negotiations.show', $offer->conversation) }}" class="btn btn-sm btn-outline-success">Chat</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data penawaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $offers->links() }}</div>

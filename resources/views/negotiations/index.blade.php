@extends('layouts.app')

@section('title', 'Ruang Negosiasi — TEMBAKAU MADURA')

@section('content')
<h3 class="fw-bold text-tm-green mb-4">Percakapan Negosiasi</h3>

<div class="card card-tm overflow-hidden">
    <div class="list-group list-group-flush">
        @forelse($conversations as $conv)
            @php $partner = auth()->id() === $conv->seller_id ? $conv->buyer : $conv->seller; @endphp
            <a href="{{ route('negotiations.show', $conv) }}" class="list-group-item list-group-item-action p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold text-dark">{{ $conv->product->name }}</div>
                    <div class="small text-muted">
                        Dengan: <strong>{{ $partner->name }}</strong> ({{ $partner->roleLabel() }})
                        @if($conv->offer)
                            &bull; Penawaran: Rp {{ number_format($conv->offer->offered_price, 0, ',', '.') }}/kg ({{ strtoupper($conv->offer->status) }})
                        @endif
                    </div>
                </div>
                <div class="small text-muted">
                    {{ optional($conv->last_message_at ?? $conv->updated_at)->diffForHumans() }}
                </div>
            </a>
        @empty
            <div class="p-4 text-center text-muted">Belum ada percakapan negosiasi.</div>
        @endforelse
    </div>
</div>
<div class="mt-3">{{ $conversations->links() }}</div>
@endsection

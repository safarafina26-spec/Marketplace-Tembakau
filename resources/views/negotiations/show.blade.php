@extends('layouts.app')

@section('title', 'Negosiasi ' . $conversation->product->name . ' — TEMBAKAU MADURA')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-tm p-4">
            <h6 class="fw-bold text-tm-green mb-3">Produk Dinegosiasikan</h6>
            <div class="fw-bold mb-1">{{ $conversation->product->name }}</div>
            <div class="small text-muted mb-3">Harga Awal: Rp {{ number_format($conversation->product->initial_price, 0, ',', '.') }}/kg</div>

            @if($conversation->offer)
                @php $offer = $conversation->offer; @endphp
                <div class="bg-light p-3 rounded border mb-3 small">
                    <div><strong>Kode Penawaran:</strong> {{ $offer->offer_code }}</div>
                    <div><strong>Harga Penawaran:</strong> <span class="fw-bold text-tm-green">Rp {{ number_format($offer->offered_price, 0, ',', '.') }}/kg</span></div>
                    <div><strong>Jumlah:</strong> {{ number_format($offer->quantity, 2, ',', '.') }} {{ $conversation->product->weight_unit }}</div>
                    <div><strong>Status:</strong> <span class="badge bg-tm-green">{{ strtoupper(str_replace('_', ' ', $offer->status)) }}</span></div>
                </div>

                @can('respond', $offer)
                    <div class="d-grid gap-2 mb-3">
                        <form method="POST" action="{{ route('offers.accept', $offer) }}">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm w-100">Terima Penawaran</button>
                        </form>
                        <form method="POST" action="{{ route('offers.reject', $offer) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Tolak Penawaran</button>
                        </form>
                    </div>
                    <form method="POST" action="{{ route('offers.counter', $offer) }}" class="border-top pt-3">
                        @csrf
                        <label class="form-label small fw-semibold">Kirim Penawaran Baru / Balasan (Rp/kg)</label>
                        <div class="input-group input-group-sm">
                            <input type="number" step="500" min="1000" name="offered_price" value="{{ (int) $offer->offered_price }}" class="form-control" required>
                            <button type="submit" class="btn btn-tm-gold">Kirim</button>
                        </div>
                    </form>
                @endcan

                <a href="{{ route('offers.show', $offer) }}" class="btn btn-outline-secondary btn-sm w-100 mt-3">Lihat Detail Penawaran</a>
            @endif
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-tm d-flex flex-column" style="height: 540px;">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                <div>
                    @php $partner = auth()->id() === $conversation->seller_id ? $conversation->buyer : $conversation->seller; @endphp
                    <div class="fw-bold">{{ $partner->name }}</div>
                    <small class="text-muted">{{ $partner->roleLabel() }}</small>
                </div>
                <span class="badge badge-gold">Negosiasi Langsung</span>
            </div>

            <div id="chatMessages" class="p-3 flex-grow-1 overflow-auto d-flex flex-column gap-2" data-last-id="{{ $conversation->messages->last()?->id ?? 0 }}">
                @foreach($conversation->messages as $msg)
                    @php $isMe = $msg->sender_id === auth()->id(); @endphp
                    <div class="d-flex flex-column {{ $isMe ? 'align-items-end' : 'align-items-start' }}">
                        <div class="p-2 px-3 rounded-3 small {{ $msg->message_type === 'offer_update' ? 'bg-warning-subtle border border-warning text-dark' : ($isMe ? 'bg-tm-green text-white' : 'bg-light border text-dark') }}" style="max-width: 78%;">
                            <div class="fw-semibold mb-1" style="font-size: 0.75rem;">{{ $msg->sender->name }}</div>
                            <div>{{ $msg->body }}</div>
                        </div>
                        <small class="text-muted mt-1" style="font-size: 0.7rem;">{{ $msg->created_at->format('H:i') }}</small>
                    </div>
                @endforeach
            </div>

            <form id="chatForm" method="POST" action="{{ route('negotiations.send', $conversation) }}" class="p-3 border-top bg-light">
                @csrf
                <div class="input-group">
                    <input type="text" id="chatInput" name="body" class="form-control" placeholder="Tulis pesan negosiasi..." required autocomplete="off">
                    <button type="submit" class="btn btn-tm-primary px-4"><i class="bi bi-send"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    const box = document.getElementById('chatMessages');
    const form = document.getElementById('chatForm');
    const input = document.getElementById('chatInput');
    const currentUserId = {{ auth()->id() }};
    const pollUrl = "{{ route('negotiations.poll', $conversation) }}";

    if (box) box.scrollTop = box.scrollHeight;

    function appendMessage(msg) {
        const isMe = msg.sender_id === currentUserId;
        const wrapper = document.createElement('div');
        wrapper.className = 'd-flex flex-column ' + (isMe ? 'align-items-end' : 'align-items-start');

        const bubble = document.createElement('div');
        bubble.className = 'p-2 px-3 rounded-3 small ' + (msg.message_type === 'offer_update'
            ? 'bg-warning-subtle border border-warning text-dark'
            : (isMe ? 'bg-tm-green text-white' : 'bg-light border text-dark'));
        bubble.style.maxWidth = '78%';

        const senderEl = document.createElement('div');
        senderEl.className = 'fw-semibold mb-1';
        senderEl.style.fontSize = '0.75rem';
        senderEl.textContent = msg.sender ? msg.sender.name : 'Pengguna';

        const bodyEl = document.createElement('div');
        bodyEl.textContent = msg.body;

        bubble.appendChild(senderEl);
        bubble.appendChild(bodyEl);
        wrapper.appendChild(bubble);
        box.appendChild(wrapper);
        box.dataset.lastId = msg.id;
        box.scrollTop = box.scrollHeight;
    }

    form?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;

        const res = await fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ body: text })
        });
        if (res.ok) {
            const data = await res.json();
            if (data.message && data.message.id > Number(box.dataset.lastId)) {
                appendMessage(data.message);
            }
            input.value = '';
        }
    });

    setInterval(async function() {
        const lastId = Number(box.dataset.lastId || 0);
        const res = await fetch(`${pollUrl}?after_id=${lastId}`, {
            headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) return;
        const data = await res.json();
        (data.messages || []).forEach(msg => {
            if (msg.id > Number(box.dataset.lastId)) {
                appendMessage(msg);
            }
        });
    }, 4000);
})();
</script>
@endpush

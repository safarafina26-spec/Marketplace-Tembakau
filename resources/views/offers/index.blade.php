@extends('layouts.app')

@section('title', 'Penawaran Harga — TEMBAKAU MADURA')

@section('content')
<h3 class="fw-bold text-tm-green mb-4">Daftar Penawaran Harga</h3>

<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item">
        <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#received" type="button">
            Penawaran Masuk ({{ $receivedOffers->total() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#sent" type="button">
            Penawaran Diajukan ({{ $sentOffers->total() }})
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="received">
        @include('offers._table', ['offers' => $receivedOffers, 'mode' => 'received'])
    </div>
    <div class="tab-pane fade" id="sent">
        @include('offers._table', ['offers' => $sentOffers, 'mode' => 'sent'])
    </div>
</div>
@endsection

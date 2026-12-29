@extends('layouts.app')

@section('title', 'Notifikasi — TEMBAKAU MADURA')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-tm-green mb-0">Notifikasi</h3>
    <form method="POST" action="{{ route('notifications.markAllRead') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm">Tandai Semua Dibaca</button>
    </form>
</div>

<div class="card card-tm overflow-hidden">
    <div class="list-group list-group-flush">
        @forelse($notifications as $notif)
            <div class="list-group-item p-3 d-flex justify-content-between align-items-center {{ $notif->read_at ? '' : 'bg-warning-subtle' }}">
                <div>
                    <div class="fw-bold">{{ $notif->title }}</div>
                    <div class="small text-muted">{{ $notif->message }}</div>
                    <div class="small text-muted mt-1">{{ $notif->created_at->diffForHumans() }}</div>
                </div>
                <form method="POST" action="{{ route('notifications.markRead', $notif) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-tm-primary">Buka</button>
                </form>
            </div>
        @empty
            <div class="p-4 text-center text-muted">Belum ada notifikasi.</div>
        @endforelse
    </div>
</div>
<div class="mt-3">{{ $notifications->links() }}</div>
@endsection

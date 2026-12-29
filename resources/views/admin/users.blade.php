@extends('layouts.app')

@section('title', 'Kelola Pengguna — Admin TEMBAKAU MADURA')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-tm-green mb-0">Kelola & Verifikasi Pengguna</h3>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
</div>

<div class="card card-tm p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Cari Nama / Email / HP</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Role</label>
            <select name="role" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach(['petani', 'pengepul', 'pedagang', 'gudang', 'admin'] as $r)
                    <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Status Verifikasi</label>
            <select name="verification_status" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach(['pending', 'verified', 'rejected'] as $s)
                    <option value="{{ $s }}" {{ request('verification_status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-tm-primary btn-sm w-100">Filter</button>
        </div>
    </form>
</div>

<div class="card card-tm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Pengguna</th>
                    <th>Role</th>
                    <th>Kecamatan</th>
                    <th>Status</th>
                    <th>Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $u->name }}</div>
                        <div class="small text-muted">{{ $u->email }} &bull; {{ $u->phone }}</div>
                    </td>
                    <td><span class="badge badge-gold">{{ $u->roleLabel() }}</span></td>
                    <td class="small">{{ $u->profile?->kecamatan ?? '-' }}</td>
                    <td><span class="badge bg-{{ $u->verification_status === 'verified' ? 'success' : ($u->verification_status === 'rejected' ? 'danger' : 'warning text-dark') }}">{{ $u->verification_status }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.verify', $u) }}" class="d-flex gap-1 align-items-center">
                            @csrf
                            <select name="verification_status" class="form-select form-select-sm" style="width: 120px;">
                                <option value="pending" {{ $u->verification_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="verified" {{ $u->verification_status === 'verified' ? 'selected' : '' }}>Verified</option>
                                <option value="rejected" {{ $u->verification_status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-tm-primary">Simpan</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection

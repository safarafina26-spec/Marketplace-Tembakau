@extends('layouts.app')

@section('title', 'Profil Saya — TEMBAKAU MADURA')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-tm p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    @if($user->profile?->avatar_path)
                        <img src="{{ asset('storage/' . $user->profile->avatar_path) }}" alt="Foto Profil" class="rounded-circle object-fit-cover border" style="width:72px;height:72px;">
                    @else
                        <div class="rounded-circle bg-tm-green text-white d-flex align-items-center justify-content-center fw-bold fs-3" style="width:72px;height:72px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <h4 class="fw-bold text-tm-green mb-1">{{ $user->name }}</h4>
                        <span class="badge badge-gold">{{ $user->roleLabel() }}</span>
                        <span class="badge {{ $user->isVerified() ? 'bg-success' : 'bg-warning text-dark' }} ms-1">
                            {{ $user->isVerified() ? 'Terverifikasi' : ucfirst($user->verification_status) }}
                        </span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Usaha / Gudang / Kelompok Tani</label>
                        <input type="text" name="business_name" value="{{ old('business_name', $user->profile?->business_name) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $user->profile?->whatsapp_number) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kecamatan</label>
                        <select name="kecamatan" class="form-select" required>
                            @foreach($kecamatans as $kec)
                                <option value="{{ $kec }}" {{ old('kecamatan', $user->profile?->kecamatan) === $kec ? 'selected' : '' }}>{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kabupaten</label>
                        <input type="text" name="kabupaten" value="{{ old('kabupaten', $user->profile?->kabupaten ?? 'Kabupaten Pamekasan') }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="address" rows="2" class="form-control" required>{{ old('address', $user->profile?->address) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi Usaha</label>
                        <textarea name="business_description" rows="3" class="form-control">{{ old('business_description', $user->profile?->business_description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Foto Profil (JPG/PNG/WEBP, Maks 2MB)</label>
                        <input type="file" name="avatar" class="form-control" accept="image/jpeg,image/png,image/webp">
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
                    <button type="submit" class="btn btn-tm-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

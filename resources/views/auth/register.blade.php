@extends('layouts.app')

@section('title', 'Daftar Akun — TEMBAKAU MADURA')

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-lg-8">
        <div class="card card-tm p-4 p-md-5">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-tm-green mb-1">Pendaftaran Akun Baru</h3>
                <p class="text-muted small mb-0">Pilih jenis akun sesuai peran Anda dalam rantai pasok Tembakau Madura</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="business_name" class="form-label fw-semibold">Nama Usaha / Kelompok Tani</label>
                        <input type="text" id="business_name" name="business_name" value="{{ old('business_name') }}" class="form-control" placeholder="Opsional">
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="081234567890" required>
                    </div>
                    <div class="col-md-6">
                        <label for="role" class="form-label fw-semibold">Jenis Akun <span class="text-danger">*</span></label>
                        <select id="role" name="role" class="form-select" required>
                            <option value="">-- Pilih Jenis Akun --</option>
                            @foreach($roles as $key => $label)
                                <option value="{{ $key }}" {{ old('role') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="kecamatan" class="form-label fw-semibold">Kecamatan (Kab. Pamekasan) <span class="text-danger">*</span></label>
                        <select id="kecamatan" name="kecamatan" class="form-select" required>
                            <option value="">-- Pilih Kecamatan --</option>
                            @foreach($kecamatans as $kec)
                                <option value="{{ $kec }}" {{ old('kecamatan') === $kec ? 'selected' : '' }}>{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea id="address" name="address" rows="2" class="form-control" required>{{ old('address') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Min. 8 karakter (huruf & angka)" required>
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-tm-primary w-100 py-2">
                        <i class="bi bi-person-plus me-1"></i> Daftar Akun
                    </button>
                </div>
            </form>

            <hr class="my-4">
            <p class="text-center small mb-0">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-semibold text-tm-green text-decoration-none">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection

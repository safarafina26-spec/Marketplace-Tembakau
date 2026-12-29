@extends('layouts.app')

@section('title', 'Reset Password — TEMBAKAU MADURA')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card card-tm p-4 p-md-5">
            <h4 class="fw-bold text-tm-green mb-2">Buat Password Baru</h4>
            <p class="text-muted small mb-4">Masukkan password baru untuk akun Anda.</p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password Baru</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-tm-primary w-100">Simpan Password Baru</button>
            </form>
        </div>
    </div>
</div>
@endsection

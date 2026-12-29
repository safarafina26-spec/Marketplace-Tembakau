@extends('layouts.app')

@section('title', 'Masuk — TEMBAKAU MADURA')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card card-tm p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-tm-green text-white mb-3" style="width:56px;height:56px;">
                    <i class="bi bi-shield-lock fs-4"></i>
                </div>
                <h3 class="fw-bold text-tm-green mb-1">Masuk Akun</h3>
                <p class="text-muted small mb-0">Platform Digital Jual Beli Tembakau Madura</p>
            </div>

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" required autofocus>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="password" class="form-label fw-semibold mb-1">Password</label>
                        <a href="{{ route('password.request') }}" class="small text-tm-green text-decoration-none">Lupa password?</a>
                    </div>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" class="btn btn-tm-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <hr class="my-4">
            <p class="text-center small mb-0">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="fw-semibold text-tm-green text-decoration-none">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection

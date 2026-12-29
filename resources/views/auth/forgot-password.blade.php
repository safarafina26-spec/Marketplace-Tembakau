@extends('layouts.app')

@section('title', 'Lupa Password — TEMBAKAU MADURA')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card card-tm p-4 p-md-5">
            <h4 class="fw-bold text-tm-green mb-2">Lupa Password</h4>
            <p class="text-muted small mb-4">Masukkan email terdaftar untuk membuat tautan reset password.</p>

            @if(session('status'))
                <div class="alert alert-success small">
                    {{ session('status') }}
                    @if(session('local_reset_url'))
                        <div class="mt-2">
                            <a href="{{ session('local_reset_url') }}" class="fw-semibold text-decoration-underline">Klik di sini untuk Reset Password (Mode Lokal)</a>
                        </div>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <button type="submit" class="btn btn-tm-primary w-100">Kirim Tautan Reset</button>
            </form>
        </div>
    </div>
</div>
@endsection

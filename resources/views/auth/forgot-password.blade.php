@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
    <p class="text-muted small mb-4">Masukkan email akun Anda. Kami akan mengirim link reset password.</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-600">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary w-100 py-2 fw-600"><i class="bi bi-envelope-arrow-up me-1"></i> KIRIM LINK RESET</button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('login') }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke login</a>
    </div>
@endsection

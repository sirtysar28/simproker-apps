@extends('layouts.auth')

@section('content')
    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-600">Username atau Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" name="login" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" placeholder="admin" required autofocus>
            </div>
            @error('login')<div class="invalid-feedback d-block small">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label small fw-600">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
            <a href="{{ route('password.request') }}" class="small text-decoration-none">Lupa password?</a>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-600">
            <i class="bi bi-box-arrow-in-right me-1"></i> MASUK
        </button>
    </form>

    <div class="mt-4 demo-accounts text-muted">
        <div class="border-top pt-3">
            <i class="bi bi-info-circle"></i> Akun demo: <code>admin</code> (Super Admin),
            <code>supervisor</code> (Admin), <code>budi</code> (PIC), <code>viewer</code> (Management) &mdash; password: <code>password</code>
        </div>
    </div>
@endsection

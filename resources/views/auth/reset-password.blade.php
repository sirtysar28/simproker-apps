@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label class="form-label small fw-600">Email</label>
            <input type="email" name="email" value="{{ old('email', $email ?? '') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-600">Password Baru</label>
            <input type="password" name="password" class="form-control" required minlength="6">
        </div>
        <div class="mb-4">
            <label class="form-label small fw-600">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100 py-2 fw-600"><i class="bi bi-shield-check me-1"></i> RESET PASSWORD</button>
    </form>
@endsection

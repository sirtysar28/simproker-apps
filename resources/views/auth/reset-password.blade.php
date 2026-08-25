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
            <div class="input-group">
                <input type="password" name="password" id="newPassword" class="form-control" required minlength="6">
                <button class="btn btn-outline-secondary" type="button" onclick="togglePw('newPassword','newPwIcon')">
                    <i class="bi bi-eye" id="newPwIcon"></i>
                </button>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-600">Konfirmasi Password</label>
            <div class="input-group">
                <input type="password" name="password_confirmation" id="confirmPassword" class="form-control" required>
                <button class="btn btn-outline-secondary" type="button" onclick="togglePw('confirmPassword','confirmPwIcon')">
                    <i class="bi bi-eye" id="confirmPwIcon"></i>
                </button>
            </div>
        </div>
        <button class="btn btn-primary w-100 py-2 fw-600"><i class="bi bi-shield-check me-1"></i> RESET PASSWORD</button>
    </form>

    <script>
        function togglePw(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    </script>
@endsection

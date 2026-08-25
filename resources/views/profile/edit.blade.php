@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="mb-3">
        <h1 class="page-title mb-0">Profil Saya</h1>
        <div class="text-muted small">Kelola informasi akun dan password</div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-person me-2 text-primary"></i>Informasi Akun</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small fw-600">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Username</label>
                            <input type="text" value="{{ $user->username }}" class="form-control" disabled>
                            <div class="form-text">Username tidak dapat diubah.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Email</label>
                            <input type="email" value="{{ $user->email }}" class="form-control" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">No. HP</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Jabatan</label>
                            <input type="text" name="position" value="{{ old('position', $user->position) }}" class="form-control">
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-600">Role</label>
                                <input type="text" value="{{ $user->role_label }}" class="form-control" disabled>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-600">Divisi</label>
                                <input type="text" value="{{ $user->department?->name ?? '-' }}" class="form-control" disabled>
                            </div>
                        </div>
                        <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Profil</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-shield-lock me-2 text-primary"></i>Ubah Password</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label small fw-600">Password Saat Ini</label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Password Baru</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="6">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button class="btn btn-warning"><i class="bi bi-key me-1"></i>Ubah Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

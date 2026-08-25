@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="mb-3">
        <h1 class="page-title mb-0">Profil Saya</h1>
        <div class="text-muted small">Kelola informasi akun, foto profil, dan password</div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-person-badge me-2 text-primary"></i>Foto Profil</div>
                <div class="card-body text-center">
                    @if ($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="Foto Profil" class="rounded-circle border shadow-sm mb-3" style="width:120px;height:120px;object-fit:cover">
                    @else
                        <div class="avatar bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width:120px;height:120px;font-size:2.5rem;font-weight:700">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="avatarForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="name" value="{{ $user->name }}">
                        <input type="hidden" name="phone" value="{{ $user->phone }}">
                        <input type="hidden" name="position" value="{{ $user->position }}">

                        <div class="mb-2">
                            <input type="file" name="avatar" id="avatarInput" class="form-control @error('avatar') is-invalid @enderror" accept=".png,.jpg,.jpeg,.webp">
                            @error('avatar')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-text mb-3">Format PNG/JPG/WEBP, maksimal 2MB. Rasio disarankan 1:1.</div>

                        <div class="d-flex gap-2 justify-content-center">
                            <button class="btn btn-primary" type="submit" id="avatarSubmit"><i class="bi bi-upload me-1"></i>Upload Foto</button>
                            @if ($user->avatar)
                                <button class="btn btn-outline-danger" type="submit" form="removeAvatarForm"><i class="bi bi-trash me-1"></i>Hapus</button>
                            @endif
                        </div>
                    </form>

                    <form method="POST" action="{{ route('profile.avatar.remove') }}" id="removeAvatarForm"
                          onsubmit="return confirm('Hapus foto profil?')">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-person me-2 text-primary"></i>Informasi Akun</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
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
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="email@domain.com">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Email digunakan untuk notifikasi &amp; reset password.</div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label small fw-600">No. HP</label>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label small fw-600">Jabatan</label>
                                    <input type="text" name="position" value="{{ old('position', $user->position) }}" class="form-control">
                                </div>
                            </div>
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
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-shield-lock me-2 text-primary"></i>Ubah Password</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-600">Password Saat Ini</label>
                                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-600">Password Baru</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="6">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-600">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button class="btn btn-warning mt-3"><i class="bi bi-key me-1"></i>Ubah Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Preview foto sebelum upload
        const input = document.getElementById('avatarInput');
        if (input) {
            input.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    if (this.files[0].size > 2 * 1024 * 1024) {
                        alert('Ukuran file maksimal 2MB.');
                        this.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = e => {
                        let img = document.getElementById('avatarPreview');
                        if (!img) {
                            img = document.createElement('img');
                            img.id = 'avatarPreview';
                            img.className = 'rounded-circle border shadow-sm mb-3';
                            img.style.cssText = 'width:120px;height:120px;object-fit:cover';
                            const existing = document.querySelector('#avatarForm').parentNode.querySelector('img, .avatar');
                            if (existing) existing.replaceWith(img);
                        }
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
    });
</script>
@endpush

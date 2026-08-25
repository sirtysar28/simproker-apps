@extends('layouts.app')

@section('title', $user->exists ? 'Edit User' : 'Tambah User')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h1 class="page-title mb-0">{{ $user->exists ? 'Edit User: ' . $user->name : 'Tambah User Baru' }}</h1>
        <a href="{{ route('master.users.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>

    <div class="card" style="max-width: 860px;">
        <div class="card-body">
            <form method="POST" action="{{ $user->exists ? route('master.users.update', $user) : route('master.users.store') }}">
                @csrf
                @if ($user->exists) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-600">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-600">Jabatan</label>
                        <input type="text" name="position" value="{{ old('position', $user->position) }}" class="form-control" placeholder="cth: Teknisi Jaringan">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-600">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control" required placeholder="huruf/angka tanpa spasi">
                        @error('username')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-600">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                        @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-600">No. HP</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-600">Divisi</label>
                        <select name="department_id" class="form-select">
                            <option value="">- Pilih -</option>
                            @foreach ($departments as $d)
                                <option value="{{ $d->id }}" {{ old('department_id', $user->department_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-600">Role <span class="text-danger">*</span></label>
                        <select name="role" class="form-select" required>
                            @foreach ($roles as $value => $label)
                                <option value="{{ $value }}" {{ old('role', $user->getRoleNames()->first()) === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Super Admin: akses penuh &middot; Admin: kelola pekerjaan &amp; verifikasi &middot; PIC: pelaksana lapangan &middot; Viewer: monitoring saja</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-600">{{ $user->exists ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password' }} {{ $user->exists ? '' : '*' }}</label>
                        <input type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }} minlength="6">
                        @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ old('is_active', $user->exists ? $user->is_active : true) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="isActive">Akun aktif (dapat login)</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>{{ $user->exists ? 'Simpan Perubahan' : 'Simpan User' }}</button>
                    <a href="{{ route('master.users.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Manajemen User</h1>
            <div class="text-muted small">{{ $users->total() }} user terdaftar</div>
        </div>
        <a href="{{ route('master.users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Tambah User</a>
    </div>

    <div class="card">
        <div class="card-header py-3">
            <form method="GET" class="row g-2">
                <div class="col-7 col-md-4">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama, username, email...">
                </div>
                <div class="col-5 col-md-3">
                    <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        @foreach ($roles as $value => $label)
                            <option value="{{ $value }}" {{ request('role') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Cari</button></div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th class="d-none d-md-table-cell">Username</th>
                        <th>Role</th>
                        <th class="d-none d-lg-table-cell">Divisi</th>
                        <th class="d-none d-lg-table-cell">Kontak</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:34px;height:34px;font-size:.8rem">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    <div>
                                        <div class="fw-600 small">{{ $user->name }}</div>
                                        <div class="text-xs text-muted">{{ $user->position ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell"><code>{{ $user->username }}</code></td>
                            <td><span class="badge bg-{{ $user->hasRole('super_admin') ? 'dark' : ($user->hasRole('admin') ? 'primary' : ($user->hasRole('pic') ? 'info' : 'secondary')) }}">{{ $user->role_label }}</span></td>
                            <td class="d-none d-lg-table-cell small">{{ $user->department?->name ?? '-' }}</td>
                            <td class="d-none d-lg-table-cell small">{{ $user->email }}<br>{{ $user->phone }}</td>
                            <td class="text-center">
                                @if ($user->is_active === null || $user->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('master.users.edit', $user) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('master.users.destroy', $user) }}" data-confirm="Hapus user {{ $user->name }}?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada user</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer bg-white py-2">{{ $users->links() }}</div>
        @endif
    </div>
@endsection

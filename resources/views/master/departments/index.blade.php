@extends('layouts.app')

@section('title', 'Master Divisi')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Master Divisi</h1>
            <div class="text-muted small">Kelola daftar divisi organisasi</div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-plus-circle me-2 text-primary"></i>{{ isset($editDepartment) ? 'Edit Divisi' : 'Tambah Divisi' }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ isset($editDepartment) ? route('master.departments.update', $editDepartment) : route('master.departments.store') }}">
                        @csrf
                        @if (isset($editDepartment)) @method('PUT') @endif
                        <div class="mb-3">
                            <label class="form-label small fw-600">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="code" value="{{ old('code', $editDepartment->code ?? '') }}" class="form-control form-control-sm" required maxlength="20" placeholder="cth: IT">
                            @error('code')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Nama Divisi <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $editDepartment->name ?? '') }}" class="form-control form-control-sm" required placeholder="cth: Teknologi Informasi">
                            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Penanggung Jawab</label>
                            <input type="text" name="head_name" value="{{ old('head_name', $editDepartment->head_name ?? '') }}" class="form-control form-control-sm" placeholder="Nama kepala divisi">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Deskripsi</label>
                            <textarea name="description" rows="2" class="form-control form-control-sm">{{ old('description', $editDepartment->description ?? '') }}</textarea>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="deptActive" {{ old('is_active', $editDepartment->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="deptActive">Aktif</label>
                        </div>
                        <button class="btn btn-primary btn-sm w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-diagram-3 me-2 text-primary"></i>Daftar Divisi</div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Kode</th><th>Nama</th><th class="d-none d-md-table-cell">PJ</th><th class="text-center">Pekerjaan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($departments as $d)
                                <tr>
                                    <td><span class="badge bg-primary-subtle text-primary">{{ $d->code }}</span></td>
                                    <td class="fw-600 small">{{ $d->name }}</td>
                                    <td class="d-none d-md-table-cell small">{{ $d->head_name ?? '-' }}</td>
                                    <td class="text-center small">{{ $d->works_count }}</td>
                                    <td><span class="badge bg-{{ ($d->is_active ?? true) ? 'success' : 'secondary' }}">{{ ($d->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}</span></td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('master.departments.index', ['edit' => $d->id]) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                            <form method="POST" action="{{ route('master.departments.destroy', $d) }}" data-confirm="Hapus divisi {{ $d->name }}?">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada divisi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($departments->hasPages())<div class="card-footer bg-white py-2">{{ $departments->links() }}</div>@endif
            </div>
        </div>
    </div>
@endsection

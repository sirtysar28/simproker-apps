@extends('layouts.app')

@section('title', 'Jenis Pekerjaan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Master Jenis Pekerjaan</h1>
            <div class="text-muted small">Klasifikasi jenis pekerjaan (Maintenance, Instalasi, dll)</div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-plus-circle me-2 text-primary"></i>{{ isset($editWorkType) ? 'Edit Jenis' : 'Tambah Jenis' }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ isset($editWorkType) ? route('master.work-types.update', $editWorkType) : route('master.work-types.store') }}">
                        @csrf
                        @if (isset($editWorkType)) @method('PUT') @endif
                        <div class="mb-3">
                            <label class="form-label small fw-600">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="code" value="{{ old('code', $editWorkType->code ?? '') }}" class="form-control form-control-sm" required placeholder="cth: MNT">
                            @error('code')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Nama Jenis <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $editWorkType->name ?? '') }}" class="form-control form-control-sm" required placeholder="cth: Maintenance">
                            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Deskripsi</label>
                            <textarea name="description" rows="2" class="form-control form-control-sm">{{ old('description', $editWorkType->description ?? '') }}</textarea>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="typeActive" {{ old('is_active', $editWorkType->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="typeActive">Aktif</label>
                        </div>
                        <button class="btn btn-primary btn-sm w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-tags me-2 text-primary"></i>Daftar Jenis Pekerjaan</div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Kode</th><th>Nama</th><th class="d-none d-md-table-cell">Deskripsi</th><th class="text-center">Pekerjaan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($workTypes as $t)
                                <tr>
                                    <td><span class="badge bg-primary-subtle text-primary">{{ $t->code }}</span></td>
                                    <td class="fw-600 small">{{ $t->name }}</td>
                                    <td class="d-none d-md-table-cell small text-muted">{{ $t->description }}</td>
                                    <td class="text-center small">{{ $t->works_count }}</td>
                                    <td><span class="badge bg-{{ ($t->is_active ?? true) ? 'success' : 'secondary' }}">{{ ($t->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}</span></td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('master.work-types.index', ['edit' => $t->id]) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                            <form method="POST" action="{{ route('master.work-types.destroy', $t) }}" data-confirm="Hapus jenis {{ $t->name }}?">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada jenis pekerjaan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($workTypes->hasPages())<div class="card-footer bg-white py-2">{{ $workTypes->links() }}</div>@endif
            </div>
        </div>
    </div>
@endsection

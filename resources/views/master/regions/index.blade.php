@extends('layouts.app')

@section('title', 'Master Wilayah')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Master Wilayah</h1>
            <div class="text-muted small">Kelola provinsi, kabupaten/kota, kecamatan &amp; kelurahan</div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-plus-circle me-2 text-primary"></i>{{ isset($editRegion) ? 'Edit Wilayah' : 'Tambah Wilayah' }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ isset($editRegion) ? route('master.regions.update', $editRegion) : route('master.regions.store') }}">
                        @csrf
                        @if (isset($editRegion)) @method('PUT') @endif
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-600">Kode <span class="text-danger">*</span></label>
                                <input type="text" name="code" value="{{ old('code', $editRegion->code ?? '') }}" class="form-control form-control-sm" required placeholder="cth: JK-S">
                                @error('code')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-600">Provinsi <span class="text-danger">*</span></label>
                                <input type="text" name="province" value="{{ old('province', $editRegion->province ?? '') }}" class="form-control form-control-sm" required>
                                @error('province')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-600">Kabupaten/Kota <span class="text-danger">*</span></label>
                                <input type="text" name="city" value="{{ old('city', $editRegion->city ?? '') }}" class="form-control form-control-sm" required>
                                @error('city')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-600">Kecamatan</label>
                                <input type="text" name="district" value="{{ old('district', $editRegion->district ?? '') }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-600">Kelurahan</label>
                                <input type="text" name="village" value="{{ old('village', $editRegion->village ?? '') }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="regionActive" {{ old('is_active', $editRegion->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="regionActive">Aktif</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary btn-sm w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-geo me-2 text-primary"></i>Daftar Wilayah</div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Kode</th><th>Wilayah</th><th class="text-center">Pekerjaan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($regions as $r)
                                <tr>
                                    <td><span class="badge bg-primary-subtle text-primary">{{ $r->code }}</span></td>
                                    <td>
                                        <div class="fw-600 small">{{ $r->city }}</div>
                                        <div class="text-xs text-muted">{{ $r->full_label }}</div>
                                    </td>
                                    <td class="text-center small">{{ $r->works_count }}</td>
                                    <td><span class="badge bg-{{ ($r->is_active ?? true) ? 'success' : 'secondary' }}">{{ ($r->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}</span></td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('master.regions.index', ['edit' => $r->id]) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                            <form method="POST" action="{{ route('master.regions.destroy', $r) }}" data-confirm="Hapus wilayah {{ $r->city }}?">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada wilayah</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($regions->hasPages())<div class="card-footer bg-white py-2">{{ $regions->links() }}</div>@endif
            </div>
        </div>
    </div>
@endsection

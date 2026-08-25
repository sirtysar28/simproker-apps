@extends('layouts.app')

@section('title', 'Data Pekerjaan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Data Pekerjaan</h1>
            <div class="text-muted small">{{ $works->total() }} pekerjaan ditemukan</div>
        </div>
        @can('create', \App\Models\Work::class)
            <a href="{{ route('works.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat Pekerjaan</a>
        @endcan
    </div>

    {{-- Filter --}}
    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-12 col-lg-4">
                    <label class="form-label text-xs fw-600 mb-1">CARI</label>
                    <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control form-control-sm" placeholder="Nomor, judul, lokasi, atau nama PIC...">
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label text-xs fw-600 mb-1">STATUS</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" {{ $filters['status'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label text-xs fw-600 mb-1">PRIORITAS</label>
                    <select name="priority" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($priorities as $value => $label)
                            <option value="{{ $value }}" {{ $filters['priority'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label text-xs fw-600 mb-1">DIVISI</label>
                    <select name="department_id" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($departments as $d)
                            <option value="{{ $d->id }}" {{ $filters['department_id'] == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label text-xs fw-600 mb-1">PIC</label>
                    <select name="pic_user_id" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($pics as $p)
                            <option value="{{ $p->id }}" {{ $filters['pic_user_id'] == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label text-xs fw-600 mb-1">JENIS</label>
                    <select name="work_type_id" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($workTypes as $t)
                            <option value="{{ $t->id }}" {{ $filters['work_type_id'] == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label text-xs fw-600 mb-1">TARGET DARI</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label text-xs fw-600 mb-1">TARGET S/D</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-lg-2">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="overdue" value="1" id="overdueFilter" {{ $filters['overdue'] ? 'checked' : '' }}>
                        <label class="form-check-label small" for="overdueFilter">Hanya Overdue</label>
                    </div>
                </div>
                <div class="col-12 col-lg-3 d-flex gap-2">
                    <button class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('works.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nomor & Judul</th>
                        <th class="d-none d-lg-table-cell">Jenis / Divisi</th>
                        <th>PIC</th>
                        <th class="d-none d-md-table-cell">Target</th>
                        <th style="min-width:130px">Progress</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($works as $work)
                        <tr>
                            <td>
                                <a href="{{ route('works.show', $work) }}" class="fw-600 text-decoration-none">{{ Str::limit($work->title, 50) }}</a>
                                @if ($work->is_overdue)
                                    <span class="badge bg-danger ms-1"><i class="bi bi-alarm"></i> Overdue</span>
                                @endif
                                <div class="work-number">{{ $work->work_number }}</div>
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <div class="small">{{ $work->workType?->name }}</div>
                                <div class="text-xs text-muted">{{ $work->department?->name }}</div>
                            </td>
                            <td class="small">
                                @if ($work->pic)
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="avatar-xs bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-600" style="width:22px;height:22px;font-size:.65rem">{{ strtoupper(substr($work->pic->name, 0, 1)) }}</span>
                                        {{ $work->pic->name }}
                                    </div>
                                @else
                                    <span class="text-muted">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="d-none d-md-table-cell small {{ $work->is_overdue ? 'text-danger fw-600' : '' }}">
                                {{ $work->target_date?->format('d M Y') ?? '-' }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:7px">
                                        <div class="progress-bar {{ $work->progress >= 100 ? 'bg-success' : '' }}" style="width: {{ $work->progress }}%"></div>
                                    </div>
                                    <span class="small fw-600">{{ $work->progress }}%</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $work->status->badge() }}">{{ $work->status->label() }}</span>
                                <div class="mt-1"><span class="badge bg-{{ $work->priority->badge() }}-subtle text-{{ $work->priority->badge() }} border border-{{ $work->priority->badge() }}-subtle">{{ $work->priority->label() }}</span></div>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('works.show', $work) }}" class="btn btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
                                    @can('update', $work)
                                        <a href="{{ route('works.edit', $work) }}" class="btn btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                                    @endcan
                                    @can('delete', $work)
                                        <form method="POST" action="{{ route('works.destroy', $work) }}" class="d-inline" data-confirm="Hapus pekerjaan {{ $work->work_number }}?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-inbox d-block fs-1 mb-2"></i>Tidak ada data pekerjaan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($works->hasPages())
            <div class="card-footer bg-white py-2">{{ $works->links() }}</div>
        @endif
    </div>
@endsection

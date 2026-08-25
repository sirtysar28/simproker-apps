@extends('layouts.app')

@section('title', 'Pekerjaan Overdue')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0 text-danger"><i class="bi bi-alarm me-2"></i>Monitoring Overdue</h1>
            <div class="text-muted small">{{ $works->total() }} pekerjaan melewati target penyelesaian</div>
        </div>
        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan</a>
    </div>

    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label text-xs fw-600 mb-1">DIVISI</label>
                    <select name="department_id" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($departments as $d)
                            <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-xs fw-600 mb-1">PIC</label>
                    <select name="pic_user_id" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($pics as $p)
                            @php
                                // Aman untuk object maupun array
                                $picId = is_object($p) ? $p->id : ($p['id'] ?? '');
                                $picName = is_object($p) ? $p->name : ($p['name'] ?? '');
                            @endphp
                            <option value="{{ $picId }}" {{ request('pic_user_id') == $picId ? 'selected' : '' }}>{{ $picName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nomor & Judul</th>
                        <th>PIC</th>
                        <th class="d-none d-md-table-cell">Divisi</th>
                        <th>Target</th>
                        <th class="text-center">Terlambat</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($works as $work)
                        <tr class="table-danger">
                            <td>
                                <a href="{{ route('works.show', $work) }}" class="fw-600 text-decoration-none">{{ Str::limit($work->title, 42) }}</a>
                                <div class="work-number">{{ $work->work_number }}</div>
                            </td>
                            <td class="small">{{ $work->pic?->name ?? '-' }}</td>
                            <td class="d-none d-md-table-cell small">{{ $work->department?->name }}</td>
                            <td class="small">{{ $work->target_date->format('d M Y') }}</td>
                            <td class="text-center">
                                <span class="badge bg-danger">{{ $work->target_date ? $work->target_date->diffInDays(now()) . ' hari' : '?' }}</span>
                            </td>
                            <td style="min-width:110px">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:7px">
                                        <div class="progress-bar" style="width: {{ $work->progress }}%"></div>
                                    </div>
                                    <span class="small">{{ $work->progress }}%</span>
                                </div>
                            </td>
                            <td><span class="badge bg-{{ $work->status->badge() }}">{{ $work->status->label() }}</span></td>
                            <td>
                                <a href="{{ route('works.show', $work) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-5"><i class="bi bi-emoji-smile d-block fs-1 mb-2"></i>Tidak ada pekerjaan overdue. Kerja bagus!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($works->hasPages())
            <div class="card-footer bg-white py-2">{{ $works->links() }}</div>
        @endif
    </div>
@endsection

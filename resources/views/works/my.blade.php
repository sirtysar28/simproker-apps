@extends('layouts.app')

@section('title', 'Pekerjaan Saya')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Pekerjaan Saya</h1>
            <div class="text-muted small">Daftar pekerjaan yang ditugaskan kepada Anda</div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <a href="{{ route('works.my') }}" class="text-decoration-none">
                <div class="card stat-card {{ !$status ? 'border border-primary border-2' : '' }}">
                    <div class="card-body text-center py-3">
                        <div class="fs-4 fw-bold">{{ $counts['all'] }}</div>
                        <div class="text-muted text-xs fw-600">SEMUA</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('works.my', ['status' => 'menunggu_verifikasi']) }}" class="text-decoration-none">
                <div class="card stat-card {{ $status === 'menunggu_verifikasi' ? 'border border-info border-2' : '' }}">
                    <div class="card-body text-center py-3">
                        <div class="fs-4 fw-bold text-info">{{ $counts['verification'] }}</div>
                        <div class="text-muted text-xs fw-600">VERIFIKASI</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('monitoring.overdue') }}" class="text-decoration-none">
                <div class="card stat-card">
                    <div class="card-body text-center py-3">
                        <div class="fs-4 fw-bold text-danger">{{ $counts['overdue'] }}</div>
                        <div class="text-muted text-xs fw-600">OVERDUE</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('monitoring.map') }}" class="text-decoration-none">
                <div class="card stat-card">
                    <div class="card-body text-center py-3">
                        <i class="bi bi-map fs-4 text-primary"></i>
                        <div class="text-muted text-xs fw-600">PETA LOKASI</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><i class="bi bi-list-check me-2 text-primary"></i>Daftar Pekerjaan</span>
            <form method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nomor & Judul</th>
                        <th class="d-none d-md-table-cell">Jenis</th>
                        <th class="d-none d-lg-table-cell">Target</th>
                        <th style="min-width:130px">Progress</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($works as $work)
                        <tr>
                            <td>
                                <a href="{{ route('works.show', $work) }}" class="fw-600 text-decoration-none">{{ Str::limit($work->title, 45) }}</a>
                                @if ($work->is_overdue)
                                    <span class="badge bg-danger"><i class="bi bi-alarm"></i> Overdue</span>
                                @endif
                                <div class="work-number">{{ $work->work_number }}</div>
                            </td>
                            <td class="d-none d-md-table-cell small">{{ $work->workType?->name }}</td>
                            <td class="d-none d-lg-table-cell small {{ $work->is_overdue ? 'text-danger fw-600' : '' }}">{{ $work->target_date?->format('d M Y') ?? '-' }}</td>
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
                            </td>
                            <td class="text-end">
                                <a href="{{ route('works.show', $work) }}" class="btn btn-sm btn-primary">
                                    @if ($work->status->value === 'ditugaskan')
                                        <i class="bi bi-play-fill me-1"></i>Mulai
                                    @else
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    @endif
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-inbox d-block fs-1 mb-2"></i>Belum ada pekerjaan untuk Anda</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($works->hasPages())
            <div class="card-footer bg-white py-2">{{ $works->links() }}</div>
        @endif
    </div>
@endsection

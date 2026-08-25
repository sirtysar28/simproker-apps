@extends('layouts.app')

@section('title', 'Performa PIC')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Performa PIC</h1>
            <div class="text-muted small">Rekapitulasi kinerja pelaksana berdasarkan penyelesaian pekerjaan</div>
        </div>
        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan</a>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card stat-card h-100 border-start border-success border-3">
                <div class="card-body">
                    <div class="text-muted text-xs fw-600">🏆 PIC TERBAIK</div>
                    @if ($pics->isNotEmpty())
                        <div class="fs-5 fw-bold text-success">{{ $pics->first()->name }}</div>
                        <div class="small text-muted">{{ $pics->first()->completion }}% penyelesaian ({{ $pics->first()->done_works }}/{{ $pics->first()->total_works }})</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100 border-start border-danger border-3">
                <div class="card-body">
                    <div class="text-muted text-xs fw-600">⏰ PALING BANYAK OVERDUE</div>
                    @php $worstOverdue = $pics->sortByDesc('overdue_works')->first(); @endphp
                    @if ($worstOverdue && $worstOverdue->overdue_works > 0)
                        <div class="fs-5 fw-bold text-danger">{{ $worstOverdue->name }}</div>
                        <div class="small text-muted">{{ $worstOverdue->overdue_works }} pekerjaan melewati target</div>
                    @else
                        <div class="fs-5 fw-bold text-success">Tidak ada</div>
                        <div class="small text-muted">Semua PIC bebas overdue</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted text-xs fw-600">👥 TOTAL PIC AKTIF</div>
                    <div class="fs-5 fw-bold">{{ $pics->count() }} PIC</div>
                    <div class="small text-muted">Rata-rata progress: {{ round($pics->avg('avg_progress'), 1) }}%</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header py-3"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Rekap Performa Semua PIC</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>PIC</th>
                        <th class="d-none d-md-table-cell">Divisi</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Aktif</th>
                        <th class="text-center">Selesai</th>
                        <th class="text-center">Overdue</th>
                        <th style="min-width:160px">Rata-rata Progress</th>
                        <th>Tingkat Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pics as $i => $pic)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div class="fw-600">{{ $pic->name }}</div>
                                <div class="text-xs text-muted">{{ $pic->position }}</div>
                            </td>
                            <td class="d-none d-md-table-cell small">{{ $pic->department?->name }}</td>
                            <td class="text-center">{{ $pic->total_works }}</td>
                            <td class="text-center">{{ $pic->active_works }}</td>
                            <td class="text-center fw-600 text-success">{{ $pic->done_works }}</td>
                            <td class="text-center {{ $pic->overdue_works > 0 ? 'text-danger fw-600' : '' }}">{{ $pic->overdue_works }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:7px">
                                        <div class="progress-bar" style="width: {{ $pic->avg_progress }}%"></div>
                                    </div>
                                    <span class="small">{{ $pic->avg_progress }}%</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $pic->completion >= 70 ? 'success' : ($pic->completion >= 40 ? 'warning' : 'danger') }}">{{ $pic->completion }}%</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data PIC</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

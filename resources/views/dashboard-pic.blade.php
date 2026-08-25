@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Halo, {{ $user->first_name ?? explode(' ', $user->name)[0] }}!</h1>
            <div class="text-muted small">Berikut ringkasan pekerjaan yang ditugaskan kepada Anda</div>
        </div>
        <a href="{{ route('works.my') }}" class="btn btn-primary btn-sm"><i class="bi bi-person-check me-1"></i>Pekerjaan Saya</a>
    </div>

    <div class="row g-3 mb-3">
        @include('partials.stat-card', ['title' => 'Total Pekerjaan', 'value' => number_format($stats['total']), 'icon' => 'bi-clipboard-data', 'color' => 'primary'])
        @include('partials.stat-card', ['title' => 'Sedang Dikerjakan', 'value' => number_format($stats['proses']), 'icon' => 'bi-arrow-repeat', 'color' => 'primary'])
        @include('partials.stat-card', ['title' => 'Menunggu Verifikasi', 'value' => number_format($stats['verifikasi']), 'icon' => 'bi-check2-square', 'color' => 'info'])
        @include('partials.stat-card', ['title' => 'Selesai', 'value' => number_format($stats['selesai']), 'icon' => 'bi-check-circle', 'color' => 'success'])
        @include('partials.stat-card', ['title' => 'Overdue', 'value' => number_format($stats['overdue']), 'icon' => 'bi-alarm', 'color' => 'danger'])
        @include('partials.stat-card', ['title' => 'Tingkat Selesai', 'value' => $completionRate . '%', 'icon' => 'bi-trophy', 'color' => 'warning'])
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-list-check me-2 text-primary"></i>Pekerjaan Aktif Saya</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Judul</th>
                                <th class="d-none d-md-table-cell">Target</th>
                                <th style="min-width:140px">Progress</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($myWorks as $work)
                                <tr>
                                    <td><span class="work-number">{{ $work->work_number }}</span></td>
                                    <td>
                                        <a href="{{ route('works.show', $work) }}" class="fw-600 text-decoration-none">{{ Str::limit($work->title, 45) }}</a>
                                        <div class="text-xs text-muted">{{ $work->workType?->name }}</div>
                                    </td>
                                    <td class="d-none d-md-table-cell small {{ $work->is_overdue ? 'text-danger fw-600' : '' }}">
                                        {{ $work->target_date?->format('d M Y') ?? '-' }}
                                        @if ($work->is_overdue)
                                            <div><i class="bi bi-alarm"></i> terlambat</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height:8px">
                                                <div class="progress-bar {{ $work->progress >= 100 ? 'bg-success' : '' }}" style="width: {{ $work->progress }}%"></div>
                                        </div>
                                            <span class="small fw-600">{{ $work->progress }}%</span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-{{ $work->status->badge() }}">{{ $work->status->label() }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('works.show', $work) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pekerjaan aktif</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100 border-start border-warning border-3">
                <div class="card-header py-3"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Kendala Terbuka</div>
                <div class="list-group list-group-flush">
                    @forelse ($openIssues as $issue)
                        <a href="{{ route('works.show', $issue->work_id) }}#tab-notes" class="list-group-item list-group-item-action">
                            <span class="badge bg-warning text-dark">{{ $issue->issue_type }}</span>
                            <div class="small mt-1">{{ Str::limit($issue->description, 80) }}</div>
                            <div class="text-xs text-muted">{{ $issue->work->work_number }}</div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-muted py-4 small">Tidak ada kendala</div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-clock-history me-2 text-primary"></i>Aktivitas Terbaru</div>
                <div class="card-body">
                    <div class="activity-timeline">
                        @forelse ($recentActivities as $log)
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="fw-600 small">{{ $log->description }}</div>
                                <div class="text-xs text-muted">{{ $log->created_at->format('d M H:i') }}</div>
                            </div>
                        @empty
                            <div class="text-muted small">Belum ada aktivitas</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

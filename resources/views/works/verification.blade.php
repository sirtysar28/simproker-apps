@extends('layouts.app')

@section('title', 'Menunggu Verifikasi')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Antrian Verifikasi</h1>
            <div class="text-muted small">{{ $works->total() }} pekerjaan menunggu persetujuan supervisor</div>
        </div>
        <a href="{{ route('works.index', ['status' => 'menunggu_verifikasi']) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-list me-1"></i>Semua Data</a>
    </div>

    @forelse ($works as $work)
        <div class="card mb-3 border-start border-info border-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <a href="{{ route('works.show', $work) }}" class="fw-bold text-decoration-none fs-5">{{ $work->title }}</a>
                        <div class="work-number mt-1">{{ $work->work_number }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-success fs-6"><i class="bi bi-check-all"></i> Progress 100%</span>
                        <div class="small text-muted mt-1">Submit: {{ $work->updated_at->format('d M Y H:i') }}</div>
                    </div>
                </div>

                <div class="row small mb-3">
                    <div class="col-6 col-md-3">
                        <div class="text-muted">PIC</div>
                        <div class="fw-600">{{ $work->pic?->name ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted">Divisi</div>
                        <div class="fw-600">{{ $work->department?->name }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted">Target</div>
                        <div class="fw-600 {{ $work->is_overdue ? 'text-danger' : '' }}">{{ $work->target_date?->format('d M Y') ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted">Bukti Upload</div>
                        <div class="fw-600">{{ $work->files->count() }} file</div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('works.show', $work) }}#tab-overview" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye me-1"></i>Review Detail (Progress, Foto, GPS)
                    </a>
                    <a href="{{ route('works.show', $work) }}#verify" class="btn btn-sm btn-info text-white">
                        <i class="bi bi-check2-square me-1"></i>Verifikasi Sekarang
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-clipboard-check d-block fs-1 mb-2"></i>
                Tidak ada pekerjaan yang menunggu verifikasi
            </div>
        </div>
    @endforelse

    @if ($works->hasPages())
        <div class="d-flex justify-content-center">{{ $works->links() }}</div>
    @endif
@endsection

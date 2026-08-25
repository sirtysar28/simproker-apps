@extends('layouts.app')

@section('title', 'Activity Log')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Activity Log</h1>
            <div class="text-muted small">Audit trail seluruh aktivitas sistem</div>
        </div>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari aktivitas...">
            <select name="module" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Modul</option>
                @foreach ($modules as $m)
                    <option value="{{ $m }}" {{ request('module') === $m ? 'selected' : '' }}>{{ ucfirst($m) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary btn-sm">Cari</button>
        </form>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Waktu</th><th>User</th><th>Modul</th><th>Deskripsi</th><th class="d-none d-lg-table-cell">IP</th></tr></thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="text-nowrap small">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                            <td class="small fw-600">{{ $log->user?->name ?? 'Sistem' }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $log->module ?? '-' }}</span></td>
                            <td class="small">
                                {{ $log->description }}
                                @if ($log->work)
                                    <a href="{{ route('works.show', $log->work) }}" class="ms-1"><i class="bi bi-box-arrow-up-right small"></i></a>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell text-xs text-muted">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada log</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="card-footer bg-white py-2">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection

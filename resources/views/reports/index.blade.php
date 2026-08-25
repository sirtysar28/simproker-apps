@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Laporan &amp; Export</h1>
            <div class="text-muted small">Rekap pekerjaan, performa PIC, divisi, dan wilayah</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reports.export.excel', array_merge($filters, ['type' => 'works'])) }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel (Pekerjaan)
            </a>
            <a href="{{ route('reports.export.excel', array_merge($filters, ['type' => 'pic'])) }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i>Rekap PIC
            </a>
            <a href="{{ route('reports.export.pdf', $filters) }}" class="btn btn-danger btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
            </a>
        </div>
    </div>

    {{-- Filter periode --}}
    <div class="card mb-3">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label text-xs fw-600 mb-1">PERIODE DARI</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] }}" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label text-xs fw-600 mb-1">SAMPAI</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] }}" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label text-xs fw-600 mb-1">DIVISI</label>
                    <select name="department_id" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Department::orderBy('name')->get() as $d)
                            <option value="{{ $d->id }}" {{ $filters['department_id'] == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label text-xs fw-600 mb-1">PIC</label>
                    <select name="pic_user_id" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach (\App\Models\User::role('pic')->orderBy('name')->get() as $p)
                            <option value="{{ $p->id }}" {{ $filters['pic_user_id'] == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label text-xs fw-600 mb-1">STATUS</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach (\App\Enums\WorkStatus::options() as $value => $label)
                            <option value="{{ $value }}" {{ $filters['status'] === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-12 col-lg-2">
                    <button class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-1"></i>Terapkan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-3">
        @include('partials.stat-card', ['title' => 'Total Pekerjaan', 'value' => number_format($summary['total']), 'icon' => 'bi-clipboard-data', 'color' => 'primary'])
        @include('partials.stat-card', ['title' => 'Selesai', 'value' => number_format($summary['selesai']), 'icon' => 'bi-check-circle', 'color' => 'success'])
        @include('partials.stat-card', ['title' => 'Dalam Proses', 'value' => number_format($summary['proses']), 'icon' => 'bi-arrow-repeat', 'color' => 'primary'])
        @include('partials.stat-card', ['title' => 'Pending', 'value' => number_format($summary['pending']), 'icon' => 'bi-pause-circle', 'color' => 'warning'])
        @include('partials.stat-card', ['title' => 'Overdue', 'value' => number_format($summary['overdue']), 'icon' => 'bi-alarm', 'color' => 'danger'])
        @include('partials.stat-card', ['title' => 'Rata-rata Progress', 'value' => $summary['avg_progress'] . '%', 'icon' => 'bi-graph-up', 'color' => 'info'])
    </div>

    {{-- Rekap per PIC --}}
    <div class="card mb-3">
        <div class="card-header py-3"><i class="bi bi-people me-2 text-primary"></i>Rekap Berdasarkan PIC</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>PIC</th><th class="d-none d-md-table-cell">Divisi</th><th class="text-center">Total</th><th class="text-center">Selesai</th><th class="text-center">Overdue</th><th class="text-center">Avg Progress</th><th class="text-center">Penyelesaian</th></tr></thead>
                <tbody>
                    @forelse ($perPic as $pic)
                        <tr>
                            <td class="fw-600 small">{{ $pic->name }}</td>
                            <td class="d-none d-md-table-cell small">{{ $pic->department?->name }}</td>
                            <td class="text-center">{{ $pic->total }}</td>
                            <td class="text-center text-success fw-600">{{ $pic->selesai_count }}</td>
                            <td class="text-center text-danger">{{ $pic->overdue_count }}</td>
                            <td class="text-center">{{ $pic->avg_progress }}%</td>
                            <td class="text-center">
                                <div class="d-flex align-items-center gap-1 justify-content-center">
                                    <div class="progress" style="height:6px;width:70px"><div class="progress-bar bg-success" style="width: {{ $pic->completion }}%"></div></div>
                                    <span class="small">{{ $pic->completion }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3 small">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-diagram-3 me-2 text-primary"></i>Rekap Divisi</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Divisi</th><th class="text-center">Total</th><th class="text-center">Selesai</th><th class="text-center">Overdue</th><th class="text-center">%</th></tr></thead>
                        <tbody>
                            @forelse ($perDepartment as $d)
                                <tr>
                                    <td class="small">{{ $d->name }}</td>
                                    <td class="text-center small">{{ $d->total }}</td>
                                    <td class="text-center small text-success fw-600">{{ $d->selesai_count }}</td>
                                    <td class="text-center small text-danger">{{ $d->overdue_count }}</td>
                                    <td class="text-center"><span class="badge bg-{{ $d->completion >= 70 ? 'success' : 'warning' }}">{{ $d->completion }}%</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3 small">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-geo me-2 text-primary"></i>Rekap Wilayah</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Wilayah</th><th class="text-center">Total</th><th class="text-center">Selesai</th><th class="text-center">%</th></tr></thead>
                        <tbody>
                            @forelse ($perRegion as $r)
                                <tr>
                                    <td class="small">{{ $r->city }} <span class="text-muted text-xs">({{ $r->province }})</span></td>
                                    <td class="text-center small">{{ $r->total }}</td>
                                    <td class="text-center small text-success fw-600">{{ $r->selesai_count }}</td>
                                    <td class="text-center"><span class="badge bg-{{ $r->completion >= 70 ? 'success' : 'warning' }}">{{ $r->completion }}%</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3 small">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar pekerjaan pada periode --}}
    <div class="card">
        <div class="card-header py-3 d-flex justify-content-between">
            <span><i class="bi bi-list-ul me-2 text-primary"></i>Detail Pekerjaan Periode (maks. 300 terbaru)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Nomor</th><th>Judul</th><th>PIC</th><th class="d-none d-md-table-cell">Target</th><th class="text-center">Progress</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($works as $work)
                        <tr>
                            <td><span class="work-number">{{ $work->work_number }}</span></td>
                            <td><a href="{{ route('works.show', $work) }}" class="text-decoration-none">{{ Str::limit($work->title, 45) }}</a></td>
                            <td class="small">{{ $work->pic?->name ?? '-' }}</td>
                            <td class="d-none d-md-table-cell small">{{ $work->target_date?->format('d M Y') ?? '-' }}</td>
                            <td class="text-center small fw-600">{{ $work->progress }}%</td>
                            <td><span class="badge bg-{{ $work->status->badge() }}">{{ $work->status->label() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4 small">Tidak ada pekerjaan pada periode ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Executive Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Executive Dashboard</h1>
            <div class="text-muted small">KPI monitoring pekerjaan untuk manajemen</div>
        </div>
        <a href="{{ route('reports.index') }}" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan</a>
    </div>

    {{-- KPI --}}
    <div class="row g-3 mb-3">
        @include('partials.stat-card', ['title' => 'Total Pekerjaan', 'value' => number_format($stats['total']), 'icon' => 'bi-clipboard-data', 'color' => 'primary'])
        @include('partials.stat-card', ['title' => 'Selesai', 'value' => number_format($stats['selesai']), 'icon' => 'bi-check-circle', 'color' => 'success'])
        @include('partials.stat-card', ['title' => 'Dalam Proses', 'value' => number_format($stats['proses']), 'icon' => 'bi-arrow-repeat', 'color' => 'primary'])
        @include('partials.stat-card', ['title' => 'Pending', 'value' => number_format($stats['pending']), 'icon' => 'bi-pause-circle', 'color' => 'warning'])
        @include('partials.stat-card', ['title' => 'Overdue', 'value' => number_format($stats['overdue']), 'icon' => 'bi-alarm', 'color' => 'danger'])
        @include('partials.stat-card', ['title' => 'Completion Rate', 'value' => $completionRate . '%', 'icon' => 'bi-trophy', 'color' => 'success'])
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-award me-2 text-primary"></i>Performa PIC</div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>PIC</th><th>Total</th><th>Selesai</th><th>Overdue</th><th>%</th></tr></thead>
                        <tbody>
                            @forelse ($topPics as $pic)
                                <tr>
                                    <td>
                                        <div class="fw-600 small">{{ $pic->name }}</div>
                                        <div class="text-xs text-muted">{{ $pic->department?->name }}</div>
                                    </td>
                                    <td class="small">{{ $pic->total_works }}</td>
                                    <td class="small text-success fw-600">{{ $pic->done_works }}</td>
                                    <td class="small text-danger">{{ $pic->overdue_works }}</td>
                                    <td>
                                        <span class="badge bg-{{ $pic->completion >= 70 ? 'success' : ($pic->completion >= 40 ? 'warning' : 'danger') }}">{{ $pic->completion }}%</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4 small">Belum ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-bar-chart me-2 text-primary"></i>Pekerjaan per Divisi</div>
                <div class="card-body"><canvas id="deptChart" height="150"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100 border-start border-danger border-3">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <span class="text-danger"><i class="bi bi-alarm me-2"></i>Pekerjaan Overdue</span>
                    <a href="{{ route('monitoring.overdue') }}" class="small text-decoration-none">Lihat semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($overdueWorks as $w)
                        <a href="{{ route('works.show', $w) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-600">{{ Str::limit($w->title, 40) }}</h6>
                                <small class="badge bg-danger">{{ $w->target_date ? $w->target_date->diffInDays(now()) . ' hari' : 'N/A' }}</small>
                            </div>
                            <div class="small text-muted">{{ $w->pic?->name }} &middot; {{ $w->department?->name }} &middot; {{ $w->progress }}%</div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-muted py-4 small">Tidak ada pekerjaan overdue <i class="bi bi-emoji-smile"></i></div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-map me-2 text-primary"></i>Sebaran Pekerjaan</div>
                <div class="card-body">
                    <div id="miniMap" class="work-map map-preview"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        new Chart(document.getElementById('deptChart'), {
            type: 'bar',
            data: {
                labels: @json($perDepartment->pluck('name')),
                datasets: [
                    { label: 'Total', data: @json($perDepartment->pluck('total')), backgroundColor: '#2f6fed', borderRadius: 6 },
                    { label: 'Selesai', data: @json($perDepartment->pluck('selesai')), backgroundColor: '#198754', borderRadius: 6 }
                ]
            },
            options: {
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        const works = {!! json_encode($mapData) !!};

        const map = L.map('miniMap').setView([-6.2, 106.85], 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
        works.forEach(w => {
            L.circleMarker([w.lat, w.lng], { radius: 7, fillColor: w.color, color: '#fff', weight: 2, fillOpacity: .95 })
                .addTo(map)
                .bindPopup('<strong>' + w.number + '</strong><br>' + w.title + '<br>Status: ' + w.status + ' | ' + w.progress + '%<br><a href="' + w.url + '">Detail</a>');
        });
    </script>
@endpush

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Dashboard Monitoring</h1>
            <div class="text-muted small">Ringkasan seluruh pekerjaan secara real-time</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('works.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Buat Pekerjaan</a>
            <a href="{{ route('monitoring.map') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-map me-1"></i>Peta</a>
        </div>
    </div>

    {{-- Statistik utama --}}
    <div class="row g-3 mb-3">
        @include('partials.stat-card', ['title' => 'Total Pekerjaan', 'value' => number_format($stats['total']), 'icon' => 'bi-clipboard-data', 'color' => 'primary'])
        @include('partials.stat-card', ['title' => 'Belum Dimulai', 'value' => number_format($stats['belum']), 'icon' => 'bi-hourglass-split', 'color' => 'secondary'])
        @include('partials.stat-card', ['title' => 'Dalam Proses', 'value' => number_format($stats['proses']), 'icon' => 'bi-arrow-repeat', 'color' => 'primary'])
        @include('partials.stat-card', ['title' => 'Menunggu Verifikasi', 'value' => number_format($stats['verifikasi']), 'icon' => 'bi-check2-square', 'color' => 'info'])
        @include('partials.stat-card', ['title' => 'Selesai', 'value' => number_format($stats['selesai']), 'icon' => 'bi-check-circle', 'color' => 'success'])
        @include('partials.stat-card', ['title' => 'Overdue', 'value' => number_format($stats['overdue']), 'icon' => 'bi-alarm', 'color' => 'danger'])
    </div>

    {{-- Progress overview + chart status --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-pie-chart me-2 text-primary"></i>Progress Overview</div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h2 class="fw-bold mb-0 text-primary">{{ $completionRate }}%</h2>
                        <div class="text-muted small">Tingkat Penyelesaian</div>
                    </div>
                    <div class="progress mb-2" style="height: 14px;">
                        <div class="progress-bar bg-success" style="width: {{ $stats['total'] ? $stats['selesai'] / $stats['total'] * 100 : 0 }}%"></div>
                    </div>
                    <table class="table table-sm mb-0 mt-3">
                        <tr><td class="text-success"><i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Selesai</td><td class="text-end fw-600">{{ number_format($stats['selesai']) }}</td></tr>
                        <tr><td class="text-primary"><i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Proses</td><td class="text-end fw-600">{{ number_format($stats['proses']) }}</td></tr>
                        <tr><td class="text-secondary"><i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Belum Mulai</td><td class="text-end fw-600">{{ number_format($stats['belum']) }}</td></tr>
                        <tr><td class="text-warning"><i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Pending</td><td class="text-end fw-600">{{ number_format($stats['pending']) }}</td></tr>
                        <tr><td class="text-info"><i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Verifikasi</td><td class="text-end fw-600">{{ number_format($stats['verifikasi']) }}</td></tr>
                        <tr><td class="text-danger"><i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Overdue</td><td class="text-end fw-600">{{ number_format($stats['overdue']) }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-graph-up me-2 text-primary"></i>Tren Pekerjaan (12 Bulan Terakhir)</div>
                <div class="card-body"><canvas id="trendChart" height="110"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-bar-chart me-2 text-primary"></i>Pekerjaan per Divisi</div>
                <div class="card-body"><canvas id="deptChart" height="180"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-map me-2 text-primary"></i>Peta Sebaran Pekerjaan Aktif</div>
                <div class="card-body">
                    <div id="miniMap" class="work-map map-preview"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Antrian verifikasi + overdue --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-check2-square me-2 text-info"></i>Menunggu Verifikasi</span>
                    <a href="{{ route('works.verification-queue') }}" class="small text-decoration-none">Lihat semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($waitingVerification as $w)
                        <a href="{{ route('works.show', $w) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-600">{{ Str::limit($w->title, 42) }}</h6>
                                <small class="text-muted">{{ $w->updated_at->diffForHumans() }}</small>
                            </div>
                            <div class="d-flex small text-muted">
                                <span class="work-number me-2">{{ $w->work_number }}</span>
                                <span>PIC: {{ $w->pic?->name ?? '-' }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-muted py-4 small">Tidak ada antrian verifikasi <i class="bi bi-emoji-smile"></i></div>
                    @endforelse
                </div>
            </div>
        </div>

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
                                <h6 class="mb-1 fw-600">{{ Str::limit($w->title, 42) }}</h6>
                                <small class="badge bg-danger">{{ $w->target_date ? $w->target_date->diffInDays(now()) . ' hari terlambat' : 'N/A' }}</small>
                            </div>
                            <div class="d-flex small text-muted">
                                <span class="work-number me-2">{{ $w->work_number }}</span>
                                <span>PIC: {{ $w->pic?->name ?? '-' }} &middot; {{ $w->progress }}%</span>
                            </div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-muted py-4 small">Tidak ada pekerjaan overdue <i class="bi bi-emoji-smile"></i></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Kendala terbuka + aktivitas terbaru --}}
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Kendala Terbuka</div>
                <div class="list-group list-group-flush">
                    @forelse ($openIssues as $issue)
                        <a href="{{ route('works.show', $issue->work_id) }}#tab-notes" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <span class="badge bg-warning text-dark align-self-center">{{ $issue->issue_type }}</span>
                                <small class="text-muted">{{ $issue->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="small mt-1">{{ Str::limit($issue->description, 80) }}</div>
                            <div class="small text-muted">{{ $issue->work->work_number }} &middot; {{ $issue->work->title }}</div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-muted py-4 small">Tidak ada kendala terbuka</div>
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
                                <div class="text-xs text-muted">{{ $log->user?->name ?? 'Sistem' }} &middot; {{ $log->created_at->format('d M H:i') }}</div>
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

@push('scripts')
    @php
        $statusLabels = \App\Enums\WorkStatus::options();
    @endphp
    <script>
        // Chart tren
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: @json(collect($trend)->pluck('label')),
                datasets: [
                    { label: 'Pekerjaan Baru', data: @json(collect($trend)->pluck('created')), borderColor: '#2f6fed', backgroundColor: 'rgba(47,111,237,.1)', fill: true, tension: .35 },
                    { label: 'Selesai', data: @json(collect($trend)->pluck('completed')), borderColor: '#198754', backgroundColor: 'rgba(25,135,84,.1)', fill: true, tension: .35 }
                ]
            },
            options: {
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        // Chart divisi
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

        // Peta mini
        const works = {!! json_encode($mapData) !!};

        const map = L.map('miniMap').setView([-6.2, 106.85], 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        works.forEach(w => {
            L.circleMarker([w.lat, w.lng], {
                radius: 8, fillColor: w.color, color: '#fff', weight: 2, fillOpacity: .95
            }).addTo(map).bindPopup(
                '<strong>' + w.number + '</strong><br>' + w.title +
                '<br>Status: ' + w.status + ' | Progress: ' + w.progress + '%' +
                '<br><a href="' + w.url + '">Lihat detail</a>'
            );
        });
    </script>
@endpush

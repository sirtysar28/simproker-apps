@extends('layouts.app')

@section('title', 'Peta Monitoring')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Peta Monitoring</h1>
            <div class="text-muted small">Sebaran lokasi pekerjaan berdasarkan status terkini</div>
        </div>
        <form method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status ({{ $works->count() }})</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="card mb-3">
        <div class="card-body py-2">
            <div class="d-flex flex-wrap gap-3 small">
                @foreach (\App\Enums\WorkStatus::cases() as $s)
                    <span class="d-flex align-items-center gap-1">
                        <span style="width:12px;height:12px;border-radius:50%;display:inline-block;background: {{ $s->markerColor() }}"></span>
                        {{ $s->label() }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-2">
            <div id="monitoringMap" class="work-map map-full"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const map = L.map('monitoringMap').setView([-6.2, 106.85], 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19
        }).addTo(map);

        const works = {!! json_encode($mapData) !!};

        const bounds = [];
        works.forEach(w => {
            const marker = L.circleMarker([w.lat, w.lng], {
                radius: 9, fillColor: w.color, color: '#fff', weight: 2, fillOpacity: .95
            }).addTo(map).bindPopup(
                '<div style="min-width:230px">' +
                '<span style="font-family:monospace;font-size:11px;color:#1a3a6b"><b>' + w.number + '</b></span>' +
                '<h6 style="margin:4px 0"><b>' + w.title + '</b></h6>' +
                '<table style="font-size:12px">' +
                '<tr><td>Status</td><td>: <b>' + w.status + '</b></td></tr>' +
                '<tr><td>Progress</td><td>: ' + w.progress + '%</td></tr>' +
                '<tr><td>PIC</td><td>: ' + w.pic + '</td></tr>' +
                '<tr><td>Divisi</td><td>: ' + w.dept + '</td></tr>' +
                '<tr><td>Jenis</td><td>: ' + w.type + '</td></tr>' +
                '<tr><td>Target</td><td>: ' + w.target + '</td></tr>' +
                '<tr><td>Update</td><td>: ' + w.updated + '</td></tr>' +
                '</table>' +
                '<a href="' + w.url + '" class="btn btn-sm btn-primary mt-1" style="color:#fff;text-decoration:none">Lihat Detail</a>' +
                '</div>'
            );
            marker.bindTooltip(w.number + ' — ' + w.title);
            bounds.push([w.lat, w.lng]);
        });

        if (bounds.length) {
            map.fitBounds(bounds, { padding: [40, 40] });
        }

        @if ($works->isEmpty())
            document.getElementById('monitoringMap').insertAdjacentHTML('afterend',
                '<div class="alert alert-info mt-2 small">Belum ada pekerjaan dengan koordinat lokasi.</div>');
        @endif
    </script>
@endpush

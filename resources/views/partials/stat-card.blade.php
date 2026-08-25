{{-- Komponen kartu statistik: title, value, icon, color, link --}}
<div class="col-6 col-md-4 col-xl-2">
    <div class="card stat-card h-100">
        <div class="card-body d-flex align-items-center gap-3 py-3">
            <div class="stat-icon bg-{{ $color ?? 'primary' }}-subtle text-{{ $color ?? 'primary' }}">
                <i class="bi {{ $icon ?? 'bi-clipboard-data' }}"></i>
            </div>
            <div class="min-w-0">
                <div class="text-muted text-xs text-uppercase fw-600">{{ $title }}</div>
                <div class="fs-4 fw-bold text-{{ $color ?? 'dark' }} lh-1 mt-1">{{ $value }}</div>
            </div>
        </div>
    </div>
</div>

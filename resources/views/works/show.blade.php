@extends('layouts.app')

@section('title', $work->work_number)

@php
    $user = auth()->user();
    $isPic = $work->pic_user_id === $user->id;
    $isAdmin = $user->isAdminLevel();
    $canAct = ($isPic || $isAdmin) && !in_array($work->status->value, ['selesai', 'dibatalkan']);
    $lastCheckin = $work->locations->firstWhere('location_type', 'CHECKIN');
    $lastCheckout = $work->locations->firstWhere('location_type', 'CHECKOUT');
@endphp

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-2">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="work-number fs-6">{{ $work->work_number }}</span>
                <span class="badge bg-{{ $work->status->badge() }}">{{ $work->status->label() }}</span>
                <span class="badge bg-{{ $work->priority->badge() }}-subtle text-{{ $work->priority->badge() }}">{{ $work->priority->label() }}</span>
                @if ($work->is_overdue)
                    <span class="badge bg-danger"><i class="bi bi-alarm"></i> Overdue {{ $work->target_date ? $work->target_date->diffInDays(now()) : 0 }} hari</span>
                @endif
                @if ($work->source === 'google_form')
                    <span class="badge bg-dark-subtle text-dark border"><i class="bi bi-google"></i> Google Form</span>
                @endif
            </div>
            <h1 class="page-title mb-0">{{ $work->title }}</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('works.pdf', $work) }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
            @can('update', $work)
                <a href="{{ route('works.edit', $work) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
            @endcan
            <a href="{{ request()->headers->get('referer') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>

    <div class="row g-3">
        {{-- Kolom kiri --}}
        <div class="col-lg-8">
            {{-- Tab --}}
            <div class="card mb-3">
                <div class="card-header pt-3 px-3">
                    <ul class="nav nav-pills gap-1 flex-nowrap overflow-auto" id="workTabs" role="tablist">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-overview" type="button"><i class="bi bi-info-circle me-1"></i>Overview</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-progress" type="button"><i class="bi bi-graph-up me-1"></i>Progress</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-location" type="button"><i class="bi bi-geo-alt me-1"></i>Location</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-evidence" type="button"><i class="bi bi-images me-1"></i>Evidence <span class="badge bg-secondary">{{ $work->files->count() }}</span></button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-notes" type="button"><i class="bi bi-journal-text me-1"></i>Notes &amp; Kendala</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-activity" type="button"><i class="bi bi-clock-history me-1"></i>Activity</button></li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        {{-- OVERVIEW --}}
                        <div class="tab-pane fade show active" id="tab-overview">
                            <div class="row g-3 mb-4">
                                <div class="col-md-3">
                                    <div class="border rounded-3 p-3 text-center h-100">
                                        <div class="text-muted text-xs fw-600 mb-1">PROGRESS</div>
                                        <h3 class="fw-bold mb-0 {{ $work->progress >= 100 ? 'text-success' : 'text-primary' }}">{{ $work->progress }}%</h3>
                                        <div class="progress mt-2" style="height:8px">
                                            <div class="progress-bar {{ $work->progress >= 100 ? 'bg-success' : '' }}" style="width: {{ $work->progress }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="text-muted text-xs fw-600">PIC</div>
                                        <div class="fw-600">{{ $work->pic?->name ?? 'Belum ditugaskan' }}</div>
                                        <div class="text-xs text-muted">{{ $work->pic?->position }}</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="text-muted text-xs fw-600">TARGET SELESAI</div>
                                        <div class="fw-600 {{ $work->is_overdue ? 'text-danger' : '' }}">{{ $work->target_date?->format('d M Y') ?? '-' }}</div>
                                        <div class="text-xs text-muted">Mulai: {{ $work->start_date?->format('d M Y') ?? '-' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border rounded-3 p-3 h-100">
                                        <div class="text-muted text-xs fw-600">CHECK-IN/OUT TERAKHIR</div>
                                        @if ($lastCheckin)
                                            <div class="small"><i class="bi bi-box-arrow-in-right text-success"></i> {{ $lastCheckin->recorded_at->format('d M H:i') }}</div>
                                        @endif
                                        @if ($lastCheckout)
                                            <div class="small"><i class="bi bi-box-arrow-right text-danger"></i> {{ $lastCheckout->recorded_at->format('d M H:i') }}</div>
                                        @endif
                                        @if (!$lastCheckin && !$lastCheckout)
                                            <div class="small text-muted">Belum ada</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="text-xs fw-600 text-muted mb-1">DESKRIPSI</div>
                                    <div class="small">{{ $work->description ?? '-' }}</div>
                                    <hr>
                                    <div class="text-xs fw-600 text-muted mb-1">JENIS / DIVISI / WILAYAH</div>
                                    <div class="small">
                                        {{ $work->workType?->name }} &middot; {{ $work->department?->name }} &middot; {{ $work->region?->city ?? '-' }}
                                    </div>
                                    <hr>
                                    <div class="text-xs fw-600 text-muted mb-1">DIBUAT OLEH</div>
                                    <div class="small">
                                        {{ $work->creator?->name ?? '-' }} &middot; {{ $work->created_at->format('d M Y H:i') }}
                                        @if ($work->completed_at)
                                            <br>Selesai: {{ $work->completed_at->format('d M Y H:i') }}
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-xs fw-600 text-muted mb-1">RIWAYAT VERIFIKASI</div>
                                    @forelse ($work->verifications as $v)
                                        <div class="border rounded-3 p-2 mb-2 {{ $v->status === 'approved' ? 'border-success-subtle bg-success-subtle' : 'border-danger-subtle bg-danger-subtle' }}">
                                            <div class="d-flex justify-content-between">
                                                <span class="fw-600 small text-{{ $v->status === 'approved' ? 'success' : 'danger' }}">
                                                    <i class="bi bi-{{ $v->status === 'approved' ? 'check-circle' : 'x-circle' }}"></i>
                                                    {{ $v->status === 'approved' ? 'DISETUJUI' : 'DITOLAK' }}
                                                </span>
                                                <span class="text-xs text-muted">{{ $v->created_at->format('d M Y H:i') }}</span>
                                            </div>
                                            <div class="small">{{ $v->notes }}</div>
                                            <div class="text-xs text-muted">oleh {{ $v->verifier?->name }}</div>
                                        </div>
                                    @empty
                                        <div class="text-muted small">Belum ada verifikasi</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        {{-- PROGRESS --}}
                        <div class="tab-pane fade" id="tab-progress">
                            @if ($canAct && ($isPic || $isAdmin))
                                @include('works.partials.progress-form')
                            @endif
                            <div class="text-xs fw-600 text-muted mb-2">RIWAYAT PROGRESS ({{ $work->progressHistories->count() }} update)</div>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead><tr><th>Waktu</th><th>Progress</th><th>PIC</th><th class="d-none d-md-table-cell">Catatan</th><th class="d-none d-lg-table-cell">GPS</th></tr></thead>
                                    <tbody>
                                        @forelse ($work->progressHistories as $h)
                                            <tr>
                                                <td class="small text-nowrap">{{ $h->created_at->format('d M H:i') }}</td>
                                                <td>
                                                    <span class="badge bg-primary-subtle text-primary">{{ $h->progress }}%</span>
                                                </td>
                                                <td class="small">{{ $h->user?->name }}</td>
                                                <td class="d-none d-md-table-cell small">{{ $h->description ?? '-' }}</td>
                                                <td class="d-none d-lg-table-cell">
                                                    @if ($h->latitude)
                                                        <i class="bi bi-geo-alt-fill text-success"></i>
                                                        <span class="text-xs">{{ number_format($h->latitude, 5) }}, {{ number_format($h->longitude, 5) }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-muted py-4 small">Belum ada riwayat progress</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- LOCATION --}}
                        <div class="tab-pane fade" id="tab-location">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <div id="workMap" class="work-map map-preview"></div>
                                    @if (!$work->latitude)
                                        <div class="text-muted small mt-2"><i class="bi bi-info-circle"></i> Koordinat lokasi belum diisi.</div>
                                    @endif
                                </div>
                                <div class="col-md-5">
                                    <div class="text-xs fw-600 text-muted mb-2">LOKASI PEKERJAAN</div>
                                    <div class="small mb-3">
                                        <div class="fw-600">{{ $work->location_name ?? '-' }}</div>
                                        <div class="text-muted">{{ $work->address ?? '-' }}</div>
                                        @if ($work->latitude)
                                            <div class="mt-1 text-xs"><i class="bi bi-geo"></i> {{ $work->latitude }}, {{ $work->longitude }}</div>
                                        @endif
                                    </div>
                                    <div class="text-xs fw-600 text-muted mb-2">RIWAYAT GPS ({{ $work->locations->count() }})</div>
                                    <div style="max-height: 220px; overflow-y: auto;">
                                        @forelse ($work->locations as $loc)
                                            <div class="border rounded-3 p-2 mb-2">
                                                <div class="d-flex justify-content-between">
                                                    <span class="badge bg-{{ $loc->location_type === 'CHECKIN' ? 'success' : ($loc->location_type === 'CHECKOUT' ? 'danger' : 'primary') }}-subtle text-{{ $loc->location_type === 'CHECKIN' ? 'success' : ($loc->location_type === 'CHECKOUT' ? 'danger' : 'primary') }}">{{ $loc->type_label }}</span>
                                                    <span class="text-xs text-muted">{{ $loc->recorded_at->format('d M H:i:s') }}</span>
                                                </div>
                                                <div class="text-xs mt-1">
                                                    {{ $loc->user?->name }} &middot; {{ number_format($loc->latitude, 5) }}, {{ number_format($loc->longitude, 5) }}
                                                    @if ($loc->accuracy) &middot; ±{{ round($loc->accuracy) }}m @endif
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-muted small">Belum ada data GPS</div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- EVIDENCE --}}
                        <div class="tab-pane fade" id="tab-evidence">
                            @if ($canAct)
                                <form method="POST" action="{{ route('works.files.store', $work) }}" enctype="multipart/form-data" class="bg-light rounded-3 p-3 mb-3">
                                    @csrf
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-3">
                                            <label class="form-label text-xs fw-600 mb-1">KATEGORI</label>
                                            <select name="category" class="form-select form-select-sm" required>
                                                @foreach (\App\Models\WorkFile::CATEGORIES as $value => $label)
                                                    <option value="{{ $value }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label text-xs fw-600 mb-1">CAPTION</label>
                                            <input type="text" name="caption" class="form-control form-control-sm" placeholder="cth: Kondisi kabel sebelum perbaikan">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label text-xs fw-600 mb-1">FILE</label>
                                            <input type="file" name="file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.doc,.docx,.xls,.xlsx,.zip" required>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-primary btn-sm w-100"><i class="bi bi-upload me-1"></i>Upload</button>
                                        </div>
                                    </div>
                                </form>
                            @endif

                            @foreach (\App\Models\WorkFile::CATEGORIES as $catValue => $catLabel)
                                @php $catFiles = $work->files->where('category', $catValue); @endphp
                                @if ($catFiles->isNotEmpty())
                                    <div class="text-xs fw-600 text-muted mb-2 mt-3">{{ strtoupper($catLabel) }} ({{ $catFiles->count() }})</div>
                                    <div class="row g-2 mb-2">
                                        @foreach ($catFiles as $file)
                                            <div class="col-6 col-md-3">
                                                <div class="evidence-item card">
                                                    @if ($file->is_image)
                                                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank">
                                                            <img src="{{ asset('storage/' . $file->file_path) }}" alt="{{ $file->file_name }}">
                                                        </a>
                                                    @else
                                                        <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="d-flex align-items-center justify-content-center text-decoration-none" style="height:150px;">
                                                            <div class="text-center">
                                                                <i class="bi bi-file-earmark-{{ \Illuminate\Support\Str::contains($file->file_type, 'pdf') ? 'pdf' : 'spreadsheet' }} fs-1 text-{{ \Illuminate\Support\Str::contains($file->file_type, 'pdf') ? 'danger' : 'success' }}"></i>
                                                            </div>
                                                        </a>
                                                    @endif
                                                    <div class="p-2">
                                                        <div class="small text-truncate" title="{{ $file->file_name }}">{{ $file->caption ?? $file->file_name }}</div>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="text-xs text-muted">{{ $file->user?->name }} &middot; {{ $file->formatted_size }}</span>
                                                            @if ($isAdmin || $file->user_id === $user->id)
                                                                <form method="POST" action="{{ route('works.files.destroy', [$work, $file]) }}" data-confirm="Hapus file ini?">
                                                                    @csrf @method('DELETE')
                                                                    <button class="btn btn-sm text-danger p-0"><i class="bi bi-trash"></i></button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            @endforeach
                            @if ($work->files->isEmpty())
                                <div class="text-center text-muted py-4 small"><i class="bi bi-images d-block fs-1 mb-2"></i>Belum ada foto/dokumen bukti</div>
                            @endif
                        </div>

                        {{-- NOTES & KENDALA --}}
                        <div class="tab-pane fade" id="tab-notes">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="text-xs fw-600 text-muted mb-2">KENDALA ({{ $work->issues->count() }})</div>

                                    @if ($canAct)
                                        <form method="POST" action="{{ route('works.issues.store', $work) }}" class="bg-warning-subtle rounded-3 p-3 mb-3">
                                            @csrf
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <select name="issue_type" class="form-select form-select-sm" required>
                                                        @foreach (\App\Models\WorkIssue::TYPES as $type)
                                                            <option value="{{ $type }}">{{ $type }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <input type="date" name="estimated_date" class="form-control form-control-sm" title="Estimasi penyelesaian">
                                                </div>
                                                <div class="col-12">
                                                    <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Deskripsi kendala..." required></textarea>
                                                </div>
                                                <div class="col-12 text-end">
                                                    <button class="btn btn-warning btn-sm"><i class="bi bi-exclamation-triangle me-1"></i>Laporkan Kendala</button>
                                                </div>
                                            </div>
                                        </form>
                                    @endif

                                    @forelse ($work->issues as $issue)
                                        <div class="border rounded-3 p-3 mb-2 {{ $issue->status === 'open' ? 'border-warning' : '' }}">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="badge bg-{{ $issue->status === 'open' ? 'warning text-dark' : 'success' }}">{{ $issue->status === 'open' ? 'TERBUKA' : 'SELESAI' }}</span>
                                                <span class="text-xs text-muted">{{ $issue->created_at->format('d M H:i') }}</span>
                                            </div>
                                            <div class="small fw-600">{{ $issue->issue_type }} @if ($issue->estimated_date)<span class="text-xs text-muted">(estimasi: {{ $issue->estimated_date->format('d M Y') }})</span>@endif</div>
                                            <div class="small">{{ $issue->description }}</div>
                                            <div class="text-xs text-muted mt-1">Dilaporkan {{ $issue->user?->name }}</div>
                                            @if ($issue->status === 'resolved')
                                                <div class="small text-success mt-1"><i class="bi bi-check2"></i> {{ $issue->resolution_note ?? 'Selesai' }} ({{ $issue->resolver?->name }})</div>
                                            @elseif ($isAdmin)
                                                <form method="POST" action="{{ route('works.issues.resolve', [$work, $issue]) }}" class="mt-2 d-flex gap-1">
                                                    @csrf
                                                    <input type="text" name="resolution_note" class="form-control form-control-sm" placeholder="Catatan penyelesaian...">
                                                    <button class="btn btn-success btn-sm text-nowrap">Selesai</button>
                                                </form>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="text-muted small py-2">Tidak ada kendala dilaporkan</div>
                                    @endforelse
                                </div>

                                <div class="col-md-6">
                                    <div class="text-xs fw-600 text-muted mb-2">CATATAN</div>
                                    <form method="POST" action="{{ route('works.notes.store', $work) }}" class="mb-3">
                                        @csrf
                                        <textarea name="note" rows="2" class="form-control form-control-sm" placeholder="Tulis catatan..." required></textarea>
                                        @if ($isAdmin)
                                            <div class="form-check mt-1">
                                                <input type="checkbox" class="form-check-input" name="is_internal" value="1" id="internalNote">
                                                <label class="form-check-label text-xs" for="internalNote">Catatan internal (hanya admin)</label>
                                            </div>
                                        @endif
                                        <button class="btn btn-primary btn-sm mt-2"><i class="bi bi-chat-left-text me-1"></i>Tambah Catatan</button>
                                    </form>
                                    @forelse ($notes as $note)
                                        <div class="border rounded-3 p-2 mb-2 {{ $note->is_internal ? 'border-secondary bg-light' : '' }}">
                                            <div class="d-flex justify-content-between">
                                                <span class="fw-600 small">{{ $note->user?->name }} @if ($note->is_internal)<span class="badge bg-secondary">Internal</span>@endif</span>
                                                <span class="text-xs text-muted">{{ $note->created_at->format('d M H:i') }}</span>
                                            </div>
                                            <div class="small">{{ $note->note }}</div>
                                        </div>
                                    @empty
                                        <div class="text-muted small">Belum ada catatan</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        {{-- ACTIVITY --}}
                        <div class="tab-pane fade" id="tab-activity">
                            <div class="activity-timeline">
                                @forelse ($work->activities as $log)
                                    <div class="timeline-item">
                                        <div class="timeline-dot"></div>
                                        <div class="fw-600 small">{{ $log->description }}</div>
                                        <div class="text-xs text-muted">
                                            {{ $log->user?->name ?? 'Sistem' }} &middot; {{ $log->created_at->format('d M Y H:i') }}
                                            @if ($log->ip_address) &middot; IP {{ $log->ip_address }} @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-muted small">Belum ada aktivitas</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom kanan: Aksi --}}
        <div class="col-lg-4" id="verify">
            {{-- Verifikasi (admin) --}}
            @if ($isAdmin && $work->status->value === 'menunggu_verifikasi')
                <div class="card mb-3 border-primary">
                    <div class="card-header py-2 bg-primary text-white"><i class="bi bi-check2-square me-2"></i>Verifikasi Pekerjaan</div>
                    <div class="card-body">
                        <div class="small text-muted mb-2">Pastikan progress, foto, dan GPS sudah sesuai sebelum approve.</div>
                        <form method="POST" action="{{ route('works.verify', $work) }}">
                            @csrf
                            <textarea name="notes" rows="2" class="form-control form-control-sm mb-2" placeholder="Catatan verifikasi (wajib jika menolak)"></textarea>
                            <div class="d-flex gap-2">
                                <button name="decision" value="approved" class="btn btn-success btn-sm flex-grow-1"><i class="bi bi-check-lg me-1"></i>APPROVE</button>
                                <button name="decision" value="rejected" class="btn btn-danger btn-sm flex-grow-1"><i class="bi bi-x-lg me-1"></i>REJECT</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Assign PIC (admin) --}}
            @if ($isAdmin && in_array($work->status->value, ['draft', 'menunggu_penugasan', 'ditugaskan']))
                <div class="card mb-3">
                    <div class="card-header py-2"><i class="bi bi-person-plus me-2"></i>Assign PIC</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('works.assign', $work) }}">
                            @csrf
                            <select name="pic_user_id" class="form-select form-select-sm mb-2" required>
                                <option value="">- Pilih PIC -</option>
                                @php $picUsers = \App\Models\User::where('is_active', true)
                                    ->when(true, function($q) {
                                        $roles = \Spatie\Permission\Models\Role::pluck('name')->toArray();
                                        $picRole = in_array('pic', $roles) ? 'pic' : (in_array('staff', $roles) ? 'staff' : null);
                                        if ($picRole) { $q->role($picRole); }
                                        else { $q->whereDoesntHave('roles', fn($qq) => $qq->whereIn('name', ['super_admin','admin','viewer'])); }
                                    })
                                    ->orderBy('name')->get(); @endphp
                                @foreach ($picUsers as $p)
                                    <option value="{{ $p->id }}" {{ $work->pic_user_id === $p->id ? 'selected' : '' }}>{{ $p->name }} — {{ $p->department?->name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary btn-sm w-100"><i class="bi bi-send me-1"></i> tugaskan &amp; kirim notifikasi</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Aksi PIC --}}
            @if ($isPic && !in_array($work->status->value, ['selesai', 'dibatalkan', 'menunggu_verifikasi', 'draft', 'menunggu_penugasan']))
                <div class="card mb-3">
                    <div class="card-header py-2"><i class="bi bi-geo-fill me-2"></i>Check-In / Check-Out</div>
                    <div class="card-body">
                        <div class="gps-box mb-2" id="coGpsBox">
                            @if ($lastCheckin && !$lastCheckout)
                                <i class="bi bi-check-circle text-success"></i> Terakhir check-in {{ $lastCheckin->recorded_at->format('d M H:i') }}
                            @else
                                <i class="bi bi-geo text-muted"></i> Ambil lokasi GPS untuk absensi lokasi
                            @endif
                        </div>
                        <form method="POST" action="{{ route('works.checkin', $work) }}" id="checkinForm">
                            @csrf
                            <input type="hidden" name="latitude" id="ciLat">
                            <input type="hidden" name="longitude" id="ciLng">
                            <input type="hidden" name="accuracy" id="ciAcc">
                            <button type="button" onclick="spGetLocation(this, 'ciLat', 'ciLng', 'ciAcc', 'coGpsBox')" class="btn btn-outline-primary btn-sm w-100 mb-2">
                                <i class="bi bi-crosshair me-1"></i>Ambil Lokasi GPS
                            </button>
                            <button class="btn btn-success btn-sm w-100" {{ !$lastCheckin || $lastCheckout ? '' : 'disabled' }}>
                                <i class="bi bi-box-arrow-in-right me-1"></i>CHECK-IN DI LOKASI
                            </button>
                        </form>
                        @if ($lastCheckin && !$lastCheckout)
                            <form method="POST" action="{{ route('works.checkout', $work) }}" id="checkoutForm" class="mt-2">
                                @csrf
                                <input type="hidden" name="latitude" id="coLat">
                                <input type="hidden" name="longitude" id="coLng">
                                <input type="hidden" name="accuracy" id="coAcc">
                                <div class="d-flex gap-2">
                                    <button type="button" onclick="spGetLocation(this, 'coLat', 'coLng', 'coAcc', 'coGpsBox')" class="btn btn-outline-primary btn-sm flex-grow-1">
                                        <i class="bi bi-crosshair"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm flex-grow-1"><i class="bi bi-box-arrow-right me-1"></i>CHECK-OUT</button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Mulai pekerjaan --}}
            @if ($isPic && in_array($work->status->value, ['ditugaskan', 'ditolak']))
                <div class="card mb-3 border-success">
                    <div class="card-body text-center">
                        <div class="small text-muted mb-2">Pekerjaan {{ $work->status->value === 'ditolak' ? 'ditolak, silakan kerjakan ulang' : 'sudah ditugaskan kepada Anda' }}.</div>
                        <form method="POST" action="{{ route('works.start', $work) }}">
                            @csrf
                            <button class="btn btn-success w-100"><i class="bi bi-play-fill me-1"></i>MULAI PENGERJAAN</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Submit verifikasi --}}
            @if (($isPic || $isAdmin) && $work->progress >= 100 && in_array($work->status->value, ['dalam_proses', 'pending', 'ditolak']))
                <div class="card mb-3 border-info">
                    <div class="card-body text-center">
                        <div class="small text-muted mb-1">Progress sudah 100%.</div>
                        <div class="small text-muted mb-2">Pastikan foto AFTER &amp; dokumen sudah diupload.</div>
                        <form method="POST" action="{{ route('works.submit-verification', $work) }}">
                            @csrf
                            <button class="btn btn-info text-white w-100"><i class="bi bi-send-check me-1"></i>SUBMIT UNTUK VERIFIKASI</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Ubah status manual (admin) --}}
            @if ($isAdmin && in_array($work->status->value, ['pending', 'dalam_proses', 'draft', 'menunggu_penugasan']))
                <div class="card mb-3">
                    <div class="card-header py-2"><i class="bi bi-sliders me-2"></i>Ubah Status (Admin)</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('works.status', $work) }}" class="d-flex gap-2">
                            @csrf
                            <select name="status" class="form-select form-select-sm">
                                @if (in_array($work->status->value, ['pending', 'dalam_proses']))
                                    <option value="pending">Pending</option>
                                @endif
                                <option value="draft">Draft</option>
                                <option value="menunggu_penugasan">Menunggu Penugasan</option>
                                <option value="dibatalkan">Dibatalkan</option>
                            </select>
                            <button class="btn btn-outline-primary btn-sm text-nowrap">Set</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Info singkat --}}
            <div class="card">
                <div class="card-header py-2"><i class="bi bi-lightbulb me-2"></i>Petunjuk Alur</div>
                <div class="card-body">
                    <div class="small text-muted">
                        <div class="mb-1"><i class="bi bi-1-circle mx-1"></i>PIC: Mulai → Check-in → Update Progress → 100%</div>
                        <div class="mb-1"><i class="bi bi-2-circle mx-1"></i>Upload foto BEFORE/PROGRESS/AFTER sebagai bukti</div>
                        <div class="mb-1"><i class="bi bi-3-circle mx-1"></i>Submit verifikasi saat progress 100%</div>
                        <div><i class="bi bi-4-circle mx-1"></i>Supervisor: review → Approve / Reject</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Buka tab sesuai hash
        const hash = window.location.hash;
        if (hash && document.querySelector(`button[data-bs-target="${hash}"]`)) {
            new bootstrap.Tab(document.querySelector(`button[data-bs-target="${hash}"]`)).show();
        }

        // Peta lokasi
        const map = L.map('workMap');
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);

        const points = [];
        @if ($work->latitude)
            const mainMarker = L.marker([{{ $work->latitude }}, {{ $work->longitude }}]).addTo(map)
                .bindPopup('<b>Lokasi Pekerjaan</b><br>{{ addslashes($work->location_name ?? $work->title) }}');
            points.push([{{ $work->latitude }}, {{ $work->longitude }}]);
        @endif

        @foreach ($work->locations as $loc)
            L.circleMarker([{{ $loc->latitude }}, {{ $loc->longitude }}], {
                radius: 6,
                color: '{{ $loc->location_type === "CHECKIN" ? "#198754" : ($loc->location_type === "CHECKOUT" ? "#dc3545" : "#2f6fed") }}',
                fillColor: '{{ $loc->location_type === "CHECKIN" ? "#198754" : ($loc->location_type === "CHECKOUT" ? "#dc3545" : "#2f6fed") }}',
                fillOpacity: .8
            }).addTo(map).bindPopup('<b>{{ $loc->type_label }}</b><br>{{ $loc->user?->name }}<br>{{ $loc->recorded_at->format("d M Y H:i") }}');
            points.push([{{ $loc->latitude }}, {{ $loc->longitude }}]);
        @endforeach

        if (points.length) {
            map.fitBounds(points, { padding: [30, 30], maxZoom: 16 });
        } else {
            map.setView([-6.2, 106.85], 10);
        }
    </script>
@endpush

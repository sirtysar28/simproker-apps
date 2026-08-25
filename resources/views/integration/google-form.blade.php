@extends('layouts.app')

@section('title', 'Integrasi Google Form')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0"><i class="bi bi-google text-danger me-2"></i>Integrasi Google Form</h1>
            <div class="text-muted small">Sinkronisasi pengajuan Google Form → Google Sheets → SIMPROKER</div>
        </div>
        <form method="POST" action="{{ route('google-form.sync') }}">
            @csrf
            <button class="btn btn-primary" onclick="this.innerHTML='<span class=\'spinner-border spinner-border-sm\'></span> Sinkronisasi...'; this.form.submit();">
                <i class="bi bi-arrow-repeat me-1"></i>Sync Sekarang
            </button>
        </form>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-gear me-2 text-primary"></i>Konfigurasi</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('google-form.settings') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-600">URL Google Sheets (CSV)</label>
                            <input type="url" name="csv_url" value="{{ $csvUrl }}" class="form-control form-control-sm" placeholder="https://docs.google.com/spreadsheets/d/e/.../pub?output=csv">
                            <div class="form-text">
                                Langkah: Buka Google Sheets respons Form → <b>File → Share → Publish to web</b> → pilih CSV → salin URL.
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-600">Webhook Token (opsional)</label>
                            @if ($webhookToken)
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" value="{{ $webhookToken }}" readonly onclick="this.select()">
                                </div>
                                <div class="form-text">
                                    Endpoint webhook:<br>
                                    <code class="text-xs">{{ route('google-form.webhook') }}?token={{ $webhookToken }}</code><br>
                                    POST JSON dengan field: <code>judul</code> (wajib), <code>deskripsi</code>, <code>jenis_pekerjaan</code>, <code>divisi</code>, <code>wilayah</code>, <code>nama_lokasi</code>, <code>latitude</code>, <code>longitude</code>, <code>prioritas</code>, <code>tanggal_mulai</code>, <code>target_selesai</code>, <code>pic_email</code>.
                                </div>
                            @else
                                <input type="text" name="webhook_token" value="" class="form-control form-control-sm" placeholder="Kosongkan untuk generate otomatis">
                            @endif
                        </div>
                        <button class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Simpan Konfigurasi</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header py-3"><i class="bi bi-info-circle me-2 text-primary"></i>Petunjuk Kolom Sheet</div>
                <div class="card-body small">
                    <p class="text-muted">Baris pertama sheet harus berisi header. Kolom berikut dikenali otomatis (nama header fleksibel):</p>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead><tr><th>Kolom</th><th>Wajib</th><th>Keterangan</th></tr></thead>
                            <tbody>
                                <tr><td><code>judul</code></td><td class="text-danger">Ya</td><td>Judul pekerjaan</td></tr>
                                <tr><td><code>deskripsi</code></td><td>-</td><td>Detail pekerjaan</td></tr>
                                <tr><td><code>jenis_pekerjaan</code></td><td>-</td><td>Cocokkan master jenis; auto-create bila baru</td></tr>
                                <tr><td><code>divisi</code></td><td>-</td><td>Cocokkan master divisi; auto-create bila baru</td></tr>
                                <tr><td><code>wilayah</code></td><td>-</td><td>Cocokkan kota pada master wilayah</td></tr>
                                <tr><td><code>nama_lokasi</code></td><td>-</td><td>Nama lokasi kerja</td></tr>
                                <tr><td><code>latitude</code>, <code>longitude</code></td><td>-</td><td>Koordinat untuk peta</td></tr>
                                <tr><td><code>prioritas</code></td><td>-</td><td>low / normal / high / urgent</td></tr>
                                <tr><td><code>tanggal_mulai</code>, <code>target_selesai</code></td><td>-</td><td>Format tanggal bebas</td></tr>
                                <tr><td><code>pic_email</code></td><td>-</td><td>Email user PIC; auto-assign bila cocok</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info py-2 small mb-0 mt-2">
                        Data tersinkron berstatus <b>Menunggu Penugasan</b> (atau <b>Ditugaskan</b> bila pic_email cocok). Duplikat dideteksi otomatis dari isi baris.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Sinkronisasi</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Waktu</th><th>Sumber</th><th class="text-center">Total</th><th class="text-center">Baru</th><th class="text-center">Update</th><th class="text-center">Duplikat</th><th class="text-center">Gagal</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($logs as $log)
                                <tr>
                                    <td class="small">{{ $log->created_at->format('d M H:i') }}<div class="text-xs text-muted">{{ $log->user?->name }}</div></td>
                                    <td><span class="badge bg-secondary">{{ strtoupper($log->source) }}</span></td>
                                    <td class="text-center">{{ $log->total_rows }}</td>
                                    <td class="text-center text-success fw-600">{{ $log->inserted }}</td>
                                    <td class="text-center">{{ $log->updated }}</td>
                                    <td class="text-center text-muted">{{ $log->duplicates }}</td>
                                    <td class="text-center text-danger">{{ $log->failed }}</td>
                                    <td><span class="badge bg-{{ $log->status === 'success' ? 'success' : ($log->status === 'partial' ? 'warning' : 'danger') }}">{{ $log->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center text-muted py-4 small">Belum ada riwayat sinkronisasi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header py-3"><i class="bi bi-inbox me-2 text-primary"></i>Submission Terbaru</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead><tr><th>Judul</th><th>Status</th><th>Pekerjaan</th></tr></thead>
                        <tbody>
                            @forelse ($submissions as $s)
                                <tr>
                                    <td class="small">{{ Str::limit($s->raw_data['judul'] ?? $s->raw_data['title'] ?? json_encode($s->raw_data), 35) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $s->status === 'inserted' ? 'success' : ($s->status === 'updated' ? 'info' : ($s->status === 'failed' ? 'danger' : 'secondary')) }}">{{ $s->status }}</span>
                                        @if ($s->error_message)
                                            <div class="text-xs text-danger" title="{{ $s->error_message }}">{{ Str::limit($s->error_message, 30) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($s->work)
                                            <a href="{{ route('works.show', $s->work) }}" class="work-number">{{ $s->work->work_number }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4 small">Belum ada submission</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

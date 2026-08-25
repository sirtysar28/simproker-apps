<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $work->work_number }} — SIMPROKER</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a2e; }
        .header { text-align: center; border-bottom: 3px solid #1a3a6b; padding-bottom: 12px; margin-bottom: 20px; }
        .header h1 { color: #1a3a6b; margin: 0; font-size: 22px; letter-spacing: 2px; }
        .header .sub { color: #666; font-size: 11px; }
        h2 { font-size: 15px; color: #1a3a6b; border-bottom: 1px solid #ccc; padding-bottom: 4px; margin: 18px 0 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        td, th { border: 1px solid #d0d0d0; padding: 5px 8px; text-align: left; vertical-align: top; }
        th { background: #eef2f8; width: 170px; }
        .full th { background: #1a3a6b; color: #fff; width: auto; }
        .badge { padding: 2px 8px; border-radius: 8px; font-size: 10px; font-weight: bold; }
        .footer { margin-top: 24px; text-align: right; font-size: 11px; }
        .sign { margin-top: 60px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SIMPROKER</h1>
        <div class="sub">Sistem Monitoring Progres Kerja — Laporan Detail Pekerjaan</div>
        <div class="sub">Dicetak: {{ now()->format('d F Y H:i') }} WIB</div>
    </div>

    <h2>A. Informasi Pekerjaan</h2>
    <table>
        <tr><th>Nomor Pekerjaan</th><td>{{ $work->work_number }}</td></tr>
        <tr><th>Judul Pekerjaan</th><td><b>{{ $work->title }}</b></td></tr>
        <tr><th>Deskripsi</th><td>{{ $work->description ?? '-' }}</td></tr>
        <tr><th>Jenis Pekerjaan</th><td>{{ $work->workType?->name }}</td></tr>
        <tr><th>Divisi</th><td>{{ $work->department?->name }}</td></tr>
        <tr><th>Wilayah</th><td>{{ $work->region?->full_label ?? '-' }}</td></tr>
        <tr><th>Prioritas</th><td>{{ $work->priority->label() }}</td></tr>
        <tr><th>Status</th><td>{{ $work->status->label() }}</td></tr>
        <tr><th>Progress</th><td>{{ $work->progress }}%</td></tr>
        <tr><th>PIC / Pelaksana</th><td>{{ $work->pic?->name ?? 'Belum ditugaskan' }}</td></tr>
        <tr><th>Target Mulai</th><td>{{ $work->start_date?->format('d/m/Y') ?? '-' }}</td></tr>
        <tr><th>Target Selesai</th><td>{{ $work->target_date?->format('d/m/Y') ?? '-' }}</td></tr>
        <tr><th>Lokasi</th><td>{{ $work->location_name ?? '-' }} {{ $work->latitude ? "({$work->latitude}, {$work->longitude})" : '' }}</td></tr>
        <tr><th>Selesai Pada</th><td>{{ $work->completed_at?->format('d/m/Y H:i') ?? '-' }}</td></tr>
    </table>

    <h2>B. Riwayat Progress</h2>
    <table class="full">
        <tr><th style="width:120px">Waktu</th><th style="width:60px">Progress</th><th>PIC</th><th>Catatan</th></tr>
        @forelse ($work->progressHistories->sortBy('created_at') as $h)
            <tr>
                <td>{{ $h->created_at->format('d/m/Y H:i') }}</td>
                <td align="center">{{ $h->progress }}%</td>
                <td>{{ $h->user?->name }}</td>
                <td>{{ $h->description ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada riwayat progress</td></tr>
        @endforelse
    </table>

    <h2>C. Bukti / Dokumen ({{ $work->files->count() }})</h2>
    <table class="full">
        <tr><th>Kategori</th><th>Nama File</th><th>Diupload</th><th>Oleh</th></tr>
        @forelse ($work->files->sortBy('created_at') as $f)
            <tr>
                <td>{{ $f->getCategoryLabelAttribute() }}</td>
                <td>{{ $f->caption ?? $f->file_name }}</td>
                <td>{{ $f->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $f->user?->name }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Tidak ada file</td></tr>
        @endforelse
    </table>

    <h2>D. Verifikasi</h2>
    <table class="full">
        <tr><th style="width:120px">Tanggal</th><th style="width:70px">Hasil</th><th style="width:150px">Verifier</th><th>Catatan</th></tr>
        @forelse ($work->verifications as $v)
            <tr>
                <td>{{ $v->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $v->status === 'approved' ? 'DISETUJUI' : 'DITOLAK' }}</td>
                <td>{{ $v->verifier?->name }}</td>
                <td>{{ $v->notes ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada verifikasi</td></tr>
        @endforelse
    </table>

    <div class="sign">
        <div>Jakarta, {{ now()->format('d F Y') }}</div>
        <div><b>{{ $work->pic?->name ?? '-' }}</b><br>PIC / Pelaksana</div>
    </div>
</body>
</html>

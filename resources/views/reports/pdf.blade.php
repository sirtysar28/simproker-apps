<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pekerjaan — SIMPROKER</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1a1a2e; }
        .header { text-align: center; border-bottom: 3px solid #1a3a6b; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { color: #1a3a6b; margin: 0; font-size: 20px; letter-spacing: 2px; }
        .header .sub { color: #666; font-size: 10px; }
        h2 { font-size: 13px; color: #1a3a6b; border-bottom: 1px solid #ccc; padding-bottom: 3px; margin: 14px 0 6px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        td, th { border: 1px solid #cccccc; padding: 4px 6px; }
        th { background: #eef2f8; }
        .theader th { background: #1a3a6b; color: #fff; font-size: 10px; }
        .text-center { text-align: center; }
        .summary td:first-child { background: #eef2f8; width: 180px; }
        .footer { margin-top: 20px; text-align: center; color: #888; font-size: 9px; border-top: 1px solid #ddd; padding-top: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SIMPROKER</h1>
        <div class="sub">Sistem Monitoring Progres Kerja — Laporan Pekerjaan</div>
        <div class="sub">
            Periode: {{ \Carbon\Carbon::parse($filters['date_from'])->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($filters['date_to'])->translatedFormat('d F Y') }}
            &middot; Dicetak: {{ now()->translatedFormat('d F Y H:i') }} WIB
        </div>
    </div>

    <h2>A. Ringkasan</h2>
    <table class="summary">
        <tr><td>Total Pekerjaan</td><td><b>{{ number_format($summary['total']) }}</b></td><td>Pending</td><td>{{ number_format($summary['pending']) }}</td></tr>
        <tr><td>Selesai</td><td>{{ number_format($summary['selesai']) }}</td><td>Menunggu Verifikasi</td><td>{{ number_format($summary['verifikasi']) }}</td></tr>
        <tr><td>Dalam Proses</td><td>{{ number_format($summary['proses']) }}</td><td>Overdue</td><td><b style="color:#c0392b">{{ number_format($summary['overdue']) }}</b></td></tr>
        <tr><td>Rata-rata Progress</td><td colspan="3">{{ $summary['avg_progress'] }}%</td></tr>
    </table>

    <h2>B. Daftar Pekerjaan</h2>
    <table>
        <tr class="theader">
            <th>No</th><th>Nomor</th><th>Judul Pekerjaan</th><th>Jenis</th><th>Divisi</th><th>PIC</th>
            <th>Target</th><th class="text-center">Prog.</th><th>Status</th>
        </tr>
        @forelse ($works as $i => $w)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="font-size:9px">{{ $w->work_number }}</td>
                <td>{{ Str::limit($w->title, 55) }}</td>
                <td>{{ $w->workType?->name }}</td>
                <td>{{ $w->department?->name }}</td>
                <td>{{ $w->pic?->name ?? '-' }}</td>
                <td>{{ $w->target_date?->format('d/m/y') ?? '-' }}</td>
                <td class="text-center">{{ $w->progress }}%</td>
                <td>{{ $w->status->label() }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center">Tidak ada data pada periode ini</td></tr>
        @endforelse
    </table>

    <div class="footer">
        Laporan ini digenerate otomatis oleh SIMPROKER &mdash; {{ config('app.url') }}
    </div>
</body>
</html>

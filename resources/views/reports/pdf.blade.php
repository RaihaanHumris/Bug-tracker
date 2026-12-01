<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Laporan Rekapitulasi Bug QA</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0F172A;
            font-size: 10px;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 2px solid #0F172A;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .company { font-size: 15px; font-weight: bold; text-transform: uppercase; }
        .dept { font-size: 11px; font-weight: bold; color: #334155; margin-top: 2px; }
        .addr { font-size: 9px; color: #475569; margin-top: 2px; }
        .title-block { text-align: center; margin-bottom: 14px; }
        .title-block h2 { margin: 0; font-size: 12px; letter-spacing: 0.3px; }
        .title-block p { margin: 4px 0 0; font-size: 9px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #CBD5E1; padding: 6px; text-align: left; vertical-align: top; }
        th { background-color: #F1F5F9; font-weight: bold; font-size: 9px; }
        td { font-size: 9px; }
        .mono { font-family: DejaVu Sans Mono, monospace; }
        .signature { margin-top: 32px; width: 220px; float: right; text-align: center; font-size: 10px; }
        .sig-space { height: 56px; }
        .sig-line { border-top: 1px solid #0F172A; padding-top: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">{{ $meta['company_name'] }}</div>
        <div class="dept">{{ $meta['department'] }}</div>
        <div class="addr">{{ $meta['address'] }}</div>
    </div>

    <div class="title-block">
        <h2>LAPORAN REKAPITULASI TEMUAN BUG (QA &amp; IMPLEMENTATOR)</h2>
        <p>
            Tanggal Cetak: {{ $meta['printed_at'] }}
            @if(!empty($meta['start_date']) || !empty($meta['end_date']))
                | Periode: {{ $meta['start_date'] ?: '...' }} s.d. {{ $meta['end_date'] ?: '...' }}
            @endif
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 68px;">Kode</th>
                <th style="width: 66px;">Tanggal</th>
                <th style="width: 115px;">Proyek</th>
                <th>Judul Laporan Bug</th>
                <th style="width: 52px;">Severity</th>
                <th style="width: 68px;">Status</th>
                <th style="width: 78px;">Pelapor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bugs as $bug)
                <tr>
                    <td class="mono">{{ $bug->bug_code }}</td>
                    <td class="mono">{{ $bug->reported_at->format('Y-m-d') }}</td>
                    <td>{{ $bug->project->name }}</td>
                    <td>{{ $bug->title }}</td>
                    <td>{{ \App\Models\BugReport::severityLabel($bug->severity) }}</td>
                    <td>{{ \App\Models\BugReport::statusLabel($bug->status) }}</td>
                    <td>{{ $bug->reporter->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding: 14px; color: #64748B;">
                        Tidak ada data laporan bug pada filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <div>{{ $meta['city'] }}, {{ $meta['printed_at'] }}</div>
        <div style="margin-top: 3px; color: #475569;">Mengetahui,</div>
        <div style="font-weight: bold;">{{ $meta['signer_title'] }}</div>
        <div class="sig-space"></div>
        <div class="sig-line">{{ $meta['signer_name'] }}</div>
    </div>
</body>
</html>

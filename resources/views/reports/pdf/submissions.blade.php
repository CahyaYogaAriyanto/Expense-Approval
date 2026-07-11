<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengajuan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9pt; color: #333; }
        .header { background: #0d6efd; color: white; padding: 12px 16px; margin-bottom: 16px; }
        .header h1 { font-size: 14pt; margin-bottom: 2px; }
        .header p { font-size: 8pt; opacity: .85; }
        .meta { display: flex; gap: 24px; margin-bottom: 14px; font-size: 8pt; color: #666; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #0d6efd; color: white; }
        thead th { padding: 6px 8px; text-align: left; font-size: 8pt; }
        tbody tr:nth-child(even) { background: #f8f9fa; }
        tbody td { padding: 5px 8px; border-bottom: 1px solid #e9ecef; font-size: 8pt; }
        .badge { padding: 2px 6px; border-radius: 4px; font-size: 7pt; font-weight: bold; }
        .badge-paid     { background: #d1e7dd; color: #0f5132; }
        .badge-rejected { background: #f8d7da; color: #842029; }
        .badge-other    { background: #fff3cd; color: #664d03; }
        .footer { margin-top: 16px; font-size: 7pt; color: #999; text-align: right; }
        .total-row td { font-weight: bold; background: #e8f4fd; border-top: 2px solid #0d6efd; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Data Pengajuan</h1>
        <p>Dicetak: {{ now()->format('d M Y H:i') }} &nbsp;|&nbsp; Total: {{ $submissions->count() }} data</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>No. Pengajuan</th>
                <th>Pengaju</th>
                <th>Kategori</th>
                <th>Nilai (Rp)</th>
                <th>Status</th>
                <th>Tgl Dibuat</th>
                <th>Tgl Submit</th>
            </tr>
        </thead>
        <tbody>
            @foreach($submissions as $i => $s)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $s->submission_number }}</strong></td>
                <td>{{ $s->user->name ?? '-' }}</td>
                <td>{{ $s->category->name ?? '-' }}</td>
                <td>{{ number_format($s->amount, 0, ',', '.') }}</td>
                <td>
                    @php $cls = $s->status === 'Paid' ? 'badge-paid' : ($s->status === 'Rejected' ? 'badge-rejected' : 'badge-other'); @endphp
                    <span class="badge {{ $cls }}">{{ $s->status }}</span>
                </td>
                <td>{{ $s->created_at->format('d/m/Y') }}</td>
                <td>{{ $s->submitted_at ? $s->submitted_at->format('d/m/Y') : '-' }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4">TOTAL</td>
                <td>{{ number_format($submissions->sum('amount'), 0, ',', '.') }}</td>
                <td colspan="3"></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">Expense Approval System &mdash; Generated {{ now()->format('d/m/Y H:i:s') }}</div>
</body>
</html>

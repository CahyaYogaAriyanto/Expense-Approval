<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9pt; color: #333; }
        .header { background: #198754; color: white; padding: 12px 16px; margin-bottom: 16px; }
        .header h1 { font-size: 14pt; margin-bottom: 2px; }
        .header p { font-size: 8pt; opacity: .85; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #198754; color: white; }
        thead th { padding: 6px 8px; text-align: left; font-size: 8pt; }
        tbody tr:nth-child(even) { background: #f8f9fa; }
        tbody td { padding: 5px 8px; border-bottom: 1px solid #e9ecef; font-size: 8pt; }
        .badge { padding: 2px 6px; border-radius: 4px; font-size: 7pt; font-weight: bold; }
        .badge-paid     { background: #d1e7dd; color: #0f5132; }
        .badge-rejected { background: #f8d7da; color: #842029; }
        .footer { margin-top: 16px; font-size: 7pt; color: #999; text-align: right; }
        .total-row td { font-weight: bold; background: #d1e7dd; border-top: 2px solid #198754; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Riwayat Pembayaran</h1>
        <p>Dicetak: {{ now()->format('d M Y H:i') }} &nbsp;|&nbsp; Total: {{ $payments->count() }} data</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>No. Pembayaran</th>
                <th>No. Pengajuan</th>
                <th>Pengaju</th>
                <th>Kategori</th>
                <th>Jumlah (Rp)</th>
                <th>Status</th>
                <th>Diproses Oleh</th>
                <th>Tgl Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $p->payment_number }}</strong></td>
                <td>{{ $p->submission->submission_number ?? '-' }}</td>
                <td>{{ $p->submission->user->name ?? '-' }}</td>
                <td>{{ $p->submission->category->name ?? '-' }}</td>
                <td>{{ number_format($p->paid_amount, 0, ',', '.') }}</td>
                <td>
                    <span class="badge {{ $p->status === 'Paid' ? 'badge-paid' : 'badge-rejected' }}">{{ $p->status }}</span>
                </td>
                <td>{{ $p->finance->name ?? '-' }}</td>
                <td>{{ $p->payment_date->format('d/m/Y') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5">TOTAL DIBAYAR</td>
                <td>{{ number_format($payments->where('status','Paid')->sum('paid_amount'), 0, ',', '.') }}</td>
                <td colspan="3"></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">Expense Approval System &mdash; Generated {{ now()->format('d/m/Y H:i:s') }}</div>
</body>
</html>

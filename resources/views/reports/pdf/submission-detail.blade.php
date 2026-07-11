<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengajuan {{ $submission->submission_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9pt; color: #333; }
        .header { background: #0d6efd; color: white; padding: 12px 16px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 13pt; }
        .header p { font-size: 8pt; opacity: .85; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 8pt; font-weight: bold; display: inline-block; }
        .badge-paid     { background: #d1e7dd; color: #0f5132; }
        .badge-rejected { background: #f8d7da; color: #842029; }
        .badge-warning  { background: #fff3cd; color: #664d03; }
        .badge-primary  { background: #cfe2ff; color: #052c65; }
        .section { margin-bottom: 14px; }
        .section-title { font-size: 9pt; font-weight: bold; color: #0d6efd; border-bottom: 1.5px solid #0d6efd; padding-bottom: 3px; margin-bottom: 8px; }
        .dl-row { display: flex; gap: 0; margin-bottom: 4px; }
        .dl-label { width: 140px; color: #666; flex-shrink: 0; }
        .dl-value { flex: 1; font-weight: 500; }
        .amount { font-size: 13pt; color: #0d6efd; font-weight: bold; }
        .approval-item { display: flex; gap: 10px; margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px solid #e9ecef; }
        .approval-icon { width: 20px; text-align: center; padding-top: 1px; }
        .approved-icon { color: #198754; font-size: 12pt; }
        .rejected-icon { color: #dc3545; font-size: 12pt; }
        .pending-icon  { color: #ffc107; font-size: 12pt; }
        .footer { margin-top: 20px; font-size: 7pt; color: #999; text-align: right; border-top: 1px solid #dee2e6; padding-top: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Detail Pengajuan Biaya</h1>
            <p>{{ $submission->submission_number }}</p>
        </div>
        <div>
            @php
                $cls = match($submission->status) {
                    'Paid'     => 'badge-paid',
                    'Rejected' => 'badge-rejected',
                    default    => 'badge-warning',
                };
            @endphp
            <span class="badge {{ $cls }}">{{ $submission->status }}</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Informasi Pengajuan</div>
        <div class="dl-row"><div class="dl-label">No. Pengajuan</div><div class="dl-value">{{ $submission->submission_number }}</div></div>
        <div class="dl-row"><div class="dl-label">Nama Pengaju</div><div class="dl-value">{{ $submission->user->name }}</div></div>
        <div class="dl-row"><div class="dl-label">Kategori</div><div class="dl-value">{{ $submission->category->name }} {{ $submission->category->is_po_product ? '(PO Produk)' : '' }}</div></div>
        <div class="dl-row"><div class="dl-label">Nilai</div><div class="dl-value amount">Rp {{ number_format($submission->amount, 0, ',', '.') }}</div></div>
        <div class="dl-row"><div class="dl-label">Deskripsi</div><div class="dl-value">{{ $submission->description }}</div></div>
        <div class="dl-row"><div class="dl-label">Tanggal Dibuat</div><div class="dl-value">{{ $submission->created_at->format('d M Y H:i') }}</div></div>
        @if($submission->submitted_at)
        <div class="dl-row"><div class="dl-label">Tanggal Submit</div><div class="dl-value">{{ $submission->submitted_at->format('d M Y H:i') }}</div></div>
        @endif
    </div>

    @if($submission->approvals->count())
    <div class="section">
        <div class="section-title">Riwayat Approval</div>
        @foreach($submission->approvals as $ap)
        <div class="approval-item">
            <div class="approval-icon">
                @if($ap->status === 'Approved') <span class="approved-icon">&#10003;</span>
                @elseif($ap->status === 'Rejected') <span class="rejected-icon">&#10007;</span>
                @else <span class="pending-icon">&#9719;</span>
                @endif
            </div>
            <div>
                <strong>{{ $ap->role }}</strong>
                @if($ap->approver) &mdash; {{ $ap->approver->name }} @endif
                &nbsp;<span class="badge {{ $ap->status === 'Approved' ? 'badge-paid' : ($ap->status === 'Rejected' ? 'badge-rejected' : 'badge-warning') }}">{{ $ap->status }}</span>
                @if($ap->approved_at) <br><span style="color:#999;font-size:8pt;">{{ $ap->approved_at->format('d/m/Y H:i') }}</span> @endif
                @if($ap->notes) <br><em style="color:#666;">"{{ $ap->notes }}"</em> @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif

    @if($submission->payment)
    <div class="section">
        <div class="section-title">Informasi Pembayaran</div>
        <div class="dl-row"><div class="dl-label">No. Pembayaran</div><div class="dl-value">{{ $submission->payment->payment_number }}</div></div>
        <div class="dl-row"><div class="dl-label">Jumlah Dibayar</div><div class="dl-value">Rp {{ number_format($submission->payment->paid_amount, 0, ',', '.') }}</div></div>
        <div class="dl-row"><div class="dl-label">Tanggal Bayar</div><div class="dl-value">{{ $submission->payment->payment_date->format('d M Y') }}</div></div>
        <div class="dl-row"><div class="dl-label">Diproses Oleh</div><div class="dl-value">{{ $submission->payment->finance->name ?? '-' }}</div></div>
    </div>
    @endif

    @if($submission->attachments->count())
    <div class="section">
        <div class="section-title">Lampiran ({{ $submission->attachments->count() }} file)</div>
        @foreach($submission->attachments as $att)
        <div style="margin-bottom:3px; font-size:8pt;">&#128206; {{ $att->original_name }} ({{ $att->file_size_human }})</div>
        @endforeach
    </div>
    @endif

    <div class="footer">
        Dicetak oleh: {{ auth()->user()->name }} &nbsp;|&nbsp; {{ now()->format('d M Y H:i:s') }} &nbsp;|&nbsp; Expense Approval System
    </div>
</body>
</html>

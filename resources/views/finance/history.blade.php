@extends('layouts.app')
@section('title', 'Payment History')
@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-receipt me-2 text-primary"></i>Payment History</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Pembayaran</th>
                        <th>No. Pengajuan</th>
                        <th>Pengaju</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Diproses oleh</th>
                        <th>Tanggal Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->payment_number }}</td>
                        <td>{{ $p->submission->submission_number }}</td>
                        <td>{{ $p->submission->user->name }}</td>
                        <td>{{ $p->submission->category->name }}</td>
                        <td class="fw-semibold {{ $p->status === 'Paid' ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($p->paid_amount, 0, ',', '.') }}
                        </td>
                        <td>
                            <span class="badge bg-{{ $p->status === 'Paid' ? 'success' : 'danger' }}">{{ $p->status }}</span>
                        </td>
                        <td>{{ $p->finance->name }}</td>
                        <td>{{ $p->payment_date->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">Belum ada riwayat pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($payments->hasPages())
    <div class="card-footer bg-white">{{ $payments->links() }}</div>
    @endif
</div>
@endsection

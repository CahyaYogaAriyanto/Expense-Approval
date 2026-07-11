@extends('layouts.app')
@section('title', 'Payment History')
@section('content')

<x-filterable-table 
    title="Payment History"
    icon="bi-receipt"
    :route="route('finance.history')"
    :items="$payments"
    :categories="$categories"
    searchPlaceholder="No. Pembayaran / No. Pengajuan / Nama"
    :columns="[
        ['label' => 'No. Pembayaran', 'icon' => 'bi-hash'],
        ['label' => 'No. Pengajuan', 'icon' => 'bi-file-earmark'],
        ['label' => 'Pengaju', 'icon' => 'bi-person'],
        ['label' => 'Kategori', 'icon' => 'bi-tag'],
        ['label' => 'Jumlah', 'icon' => 'bi-cash-stack'],
        ['label' => 'Status', 'icon' => 'bi-hourglass-split'],
        ['label' => 'Diproses oleh', 'icon' => 'bi-person-check'],
        ['label' => 'Tanggal Bayar', 'icon' => 'bi-calendar-event'],
    ]"
>
    @forelse($payments as $p)
    <tr>
        <td class="fw-semibold text-primary">{{ $p->payment_number }}</td>
        <td class="fw-semibold">{{ $p->submission->submission_number }}</td>
        <td>
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-person-fill text-primary"></i>
                </div>
                <span>{{ $p->submission->user->name }}</span>
            </div>
        </td>
        <td><span class="badge bg-light text-dark border">{{ $p->submission->category->name }}</span></td>
        <td class="fw-bold {{ $p->status === 'Paid' ? 'text-success' : 'text-danger' }}">
            Rp {{ number_format($p->paid_amount, 0, ',', '.') }}
        </td>
        <td>
            <span class="badge bg-{{ $p->status === 'Paid' ? 'success' : 'danger' }}">
                <i class="bi bi-{{ $p->status === 'Paid' ? 'check-circle' : 'x-circle' }} me-1"></i>{{ $p->status }}
            </span>
        </td>
        <td>
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-person-check-fill text-success"></i>
                </div>
                <span>{{ $p->finance->name }}</span>
            </div>
        </td>
        <td>
            <div class="small">
                <div class="fw-semibold">{{ $p->payment_date->format('d/m/Y') }}</div>
                <div class="text-muted">{{ $p->payment_date->format('H:i') }}</div>
            </div>
        </td>
    </tr>
    @empty
    <tr><td colspan="8" class="text-center text-muted py-5">
        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
        @if(request()->hasAny(['search', 'category', 'start_date', 'end_date']))
            <strong>Tidak ada data yang sesuai dengan filter.</strong>
            <div class="mt-2">
                <a href="{{ route('finance.history') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                </a>
            </div>
        @else
            <strong>Belum ada riwayat pembayaran.</strong>
            <div class="small text-muted mt-1">Riwayat akan muncul setelah pembayaran diproses.</div>
        @endif
    </td></tr>
    @endforelse
</x-filterable-table>

@endsection

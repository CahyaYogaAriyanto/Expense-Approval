@extends('layouts.app')
@section('title', 'Waiting Payment')
@section('content')

<x-filterable-table 
    title="Waiting Payment"
    icon="bi-clock-history"
    :route="route('finance.waiting')"
    :items="$submissions"
    :categories="$categories"
    searchPlaceholder="No. Pengajuan / Nama Pengaju"
    :columns="[
        ['label' => 'No. Pengajuan', 'icon' => 'bi-hash'],
        ['label' => 'Pengaju', 'icon' => 'bi-person'],
        ['label' => 'Kategori', 'icon' => 'bi-tag'],
        ['label' => 'Nilai', 'icon' => 'bi-cash-stack'],
        ['label' => 'Tanggal Submit', 'icon' => 'bi-calendar-event'],
        ['label' => 'Aksi', 'icon' => 'bi-gear', 'class' => 'text-center'],
    ]"
>
    @forelse($submissions as $s)
    <tr>
        <td class="fw-semibold text-primary">{{ $s->submission_number }}</td>
        <td>
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-person-fill text-primary"></i>
                </div>
                <span>{{ $s->user->name }}</span>
            </div>
        </td>
        <td><span class="badge bg-light text-dark border">{{ $s->category->name }}</span></td>
        <td class="fw-bold text-success">Rp {{ number_format($s->amount, 0, ',', '.') }}</td>
        <td>
            <div class="small">
                <div class="fw-semibold">{{ $s->submitted_at ? $s->submitted_at->format('d/m/Y') : '-' }}</div>
                <div class="text-muted">{{ $s->submitted_at ? $s->submitted_at->format('H:i') : '' }}</div>
            </div>
        </td>
        <td class="text-center">
            <a href="{{ route('finance.show', $s) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-cash-coin me-1"></i>Proses
            </a>
        </td>
    </tr>
    @empty
    <tr><td colspan="6" class="text-center text-muted py-5">
        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
        @if(request()->hasAny(['search', 'category', 'start_date', 'end_date']))
            <strong>Tidak ada data yang sesuai dengan filter.</strong>
            <div class="mt-2">
                <a href="{{ route('finance.waiting') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                </a>
            </div>
        @else
            <i class="bi bi-check-all fs-3 d-block mb-2 text-success"></i>
            <strong>Tidak ada pengajuan yang menunggu pembayaran.</strong>
            <div class="small text-muted mt-1">Semua pengajuan sudah diproses.</div>
        @endif
    </td></tr>
    @endforelse
</x-filterable-table>

@endsection

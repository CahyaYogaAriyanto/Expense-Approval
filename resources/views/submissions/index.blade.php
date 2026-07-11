@extends('layouts.app')
@section('title', 'Daftar Pengajuan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-files me-2 text-primary"></i>Pengajuan Saya</h4>
    <a href="{{ route('submissions.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Buat Pengajuan
    </a>
</div>

<x-filterable-table 
    :route="route('submissions.index')"
    :items="$submissions"
    :categories="$categories"
    searchPlaceholder="No. Pengajuan"
    :columns="[
        ['label' => 'No. Pengajuan', 'icon' => 'bi-hash'],
        ['label' => 'Kategori', 'icon' => 'bi-tag'],
        ['label' => 'Nilai', 'icon' => 'bi-cash-stack'],
        ['label' => 'Status', 'icon' => 'bi-hourglass-split'],
        ['label' => 'Tanggal Buat', 'icon' => 'bi-calendar-event'],
        ['label' => 'Tanggal Submit', 'icon' => 'bi-calendar-check'],
        ['label' => 'Aksi', 'icon' => 'bi-gear', 'class' => 'text-center'],
    ]"
>
    @forelse($submissions as $s)
    <tr>
        <td class="fw-semibold text-primary">{{ $s->submission_number }}</td>
        <td><span class="badge bg-light text-dark border">{{ $s->category->name }}</span></td>
        <td class="fw-bold text-success">Rp {{ number_format($s->amount, 0, ',', '.') }}</td>
        <td><span class="badge bg-{{ $s->status_badge }}">{{ $s->status }}</span></td>
        <td>
            <div class="small">
                <div class="fw-semibold">{{ $s->created_at->format('d/m/Y') }}</div>
                <div class="text-muted">{{ $s->created_at->format('H:i') }}</div>
            </div>
        </td>
        <td>
            <div class="small">
                <div class="fw-semibold">{{ $s->submitted_at ? $s->submitted_at->format('d/m/Y') : '-' }}</div>
                <div class="text-muted">{{ $s->submitted_at ? $s->submitted_at->format('H:i') : '' }}</div>
            </div>
        </td>
        <td class="text-center">
            <a href="{{ route('submissions.show', $s) }}" class="btn btn-sm btn-primary">
                <i class="bi bi-eye me-1"></i>Detail
            </a>
            @if($s->status === 'Draft')
            <a href="{{ route('submissions.edit', $s) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-pencil"></i>
            </a>
            @endif
        </td>
    </tr>
    @empty
    <tr><td colspan="7" class="text-center text-muted py-5">
        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
        @if(request()->hasAny(['search', 'category', 'start_date', 'end_date']))
            <strong>Tidak ada data yang sesuai dengan filter.</strong>
            <div class="mt-2">
                <a href="{{ route('submissions.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                </a>
            </div>
        @else
            <strong>Belum ada pengajuan.</strong>
            <div class="small text-muted mt-1">Klik tombol "Buat Pengajuan" untuk memulai.</div>
        @endif
    </td></tr>
    @endforelse
</x-filterable-table>
@endsection

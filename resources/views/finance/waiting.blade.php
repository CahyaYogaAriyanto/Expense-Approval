@extends('layouts.app')
@section('title', 'Waiting Payment')
@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-clock-history me-2 text-primary"></i>Waiting Payment</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Pengajuan</th>
                        <th>Pengaju</th>
                        <th>Kategori</th>
                        <th>Nilai</th>
                        <th>Tanggal Submit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $s)
                    <tr>
                        <td class="fw-semibold">{{ $s->submission_number }}</td>
                        <td>{{ $s->user->name }}</td>
                        <td>{{ $s->category->name }}</td>
                        <td class="fw-semibold text-primary">Rp {{ number_format($s->amount, 0, ',', '.') }}</td>
                        <td>{{ $s->submitted_at?->format('d/m/Y') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('finance.show', $s) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-cash-coin me-1"></i>Proses
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-check-all fs-3 d-block mb-2 text-success"></i>
                        Tidak ada pengajuan yang menunggu pembayaran.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($submissions->hasPages())
    <div class="card-footer bg-white">{{ $submissions->links() }}</div>
    @endif
</div>
@endsection

@extends('layouts.app')
@section('title', 'Waiting Approval')
@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-check2-circle me-2 text-primary"></i>Waiting Approval – {{ $roleName }}</h4>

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
                        <th>Status</th>
                        <th>Tanggal Submit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($approvals as $ap)
                    <tr>
                        <td class="fw-semibold">{{ $ap->submission->submission_number }}</td>
                        <td>{{ $ap->submission->user->name }}</td>
                        <td>{{ $ap->submission->category->name }}</td>
                        <td>Rp {{ number_format($ap->submission->amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                        <td>{{ $ap->submission->submitted_at ? $ap->submission->submitted_at->format('d/m/Y') : '-' }}</td>
                        <td>
                            <a href="{{ route('approvals.show', $ap) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i>Review
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-check-all fs-3 d-block mb-2 text-success"></i>
                        Tidak ada pengajuan yang perlu di-review.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($approvals->hasPages())
    <div class="card-footer bg-white">{{ $approvals->links() }}</div>
    @endif
</div>
@endsection

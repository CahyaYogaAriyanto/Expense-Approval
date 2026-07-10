@extends('layouts.app')
@section('title', 'Daftar Pengajuan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-files me-2 text-primary"></i>Pengajuan Saya</h4>
    <a href="{{ route('submissions.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Buat Pengajuan
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Pengajuan</th>
                        <th>Kategori</th>
                        <th>Nilai</th>
                        <th>Status</th>
                        <th>Tanggal Buat</th>
                        <th>Tanggal Submit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $s)
                    <tr>
                        <td class="fw-semibold">{{ $s->submission_number }}</td>
                        <td>{{ $s->category->name }}</td>
                        <td>Rp {{ number_format($s->amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $s->status_badge }}">{{ $s->status }}</span></td>
                        <td>{{ $s->created_at->format('d/m/Y') }}</td>
                        <td>{{ $s->submitted_at ? $s->submitted_at->format('d/m/Y') : '-' }}</td>
                        <td>
                            <a href="{{ route('submissions.show', $s) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($s->status === 'Draft')
                            <a href="{{ route('submissions.edit', $s) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($submissions->hasPages())
    <div class="card-footer bg-white">
        {{ $submissions->links() }}
    </div>
    @endif
</div>
@endsection

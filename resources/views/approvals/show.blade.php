@extends('layouts.app')
@section('title', 'Review Approval')
@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('approvals.index') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0"><i class="bi bi-check2-square me-2 text-primary"></i>Review Pengajuan</h4>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">Detail Pengajuan</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">No. Pengajuan</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $approval->submission->submission_number }}</dd>

                    <dt class="col-sm-4 text-muted">Nama Pengaju</dt>
                    <dd class="col-sm-8">{{ $approval->submission->user->name }}</dd>

                    <dt class="col-sm-4 text-muted">Kategori</dt>
                    <dd class="col-sm-8">{{ $approval->submission->category->name }}
                        @if($approval->submission->category->is_po_product)
                        <span class="badge bg-info ms-1">PO Produk</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted">Nilai Pengajuan</dt>
                    <dd class="col-sm-8 fw-bold text-primary fs-5">Rp {{ number_format($approval->submission->amount, 0, ',', '.') }}</dd>

                    <dt class="col-sm-4 text-muted">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $approval->submission->description }}</dd>

                    <dt class="col-sm-4 text-muted">Lampiran</dt>
                    <dd class="col-sm-8">
                        @if($approval->submission->attachment)
                        <a href="{{ asset('storage/' . $approval->submission->attachment) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-paperclip me-1"></i>Lihat Lampiran
                        </a>
                        @endif
                        @if($approval->submission->attachments->count())
                        <div class="{{ $approval->submission->attachment ? 'mt-2' : '' }}">
                            @foreach($approval->submission->attachments as $att)
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi {{ str_contains($att->mime_type ?? '', 'pdf') ? 'bi-file-earmark-pdf text-danger' : 'bi-file-earmark-image text-primary' }} fs-5"></i>
                                <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="text-decoration-none">
                                    {{ $att->original_name }}
                                    <span class="text-muted small">({{ $att->file_size_human }})</span>
                                </a>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        @if(!$approval->submission->attachment && !$approval->submission->attachments->count())
                        <span class="text-muted">-</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted">Tanggal Submit</dt>
                    <dd class="col-sm-8">{{ $approval->submission->submitted_at?->format('d M Y H:i') ?? '-' }}</dd>
                </dl>
            </div>
        </div>

        {{-- Approval form --}}
        @if($approval->status === 'Pending')
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Berikan Keputusan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('approvals.process', $approval) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan (opsional)</label>
                        <textarea name="notes" class="form-control" rows="3"
                                  placeholder="Tambahkan catatan approval...">{{ old('notes') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="approve"
                                class="btn btn-success"
                                onclick="return confirm('Approve pengajuan ini?')">
                            <i class="bi bi-check-lg me-2"></i>Approve
                        </button>
                        <button type="submit" name="action" value="reject"
                                class="btn btn-danger"
                                onclick="return confirm('Reject pengajuan ini?')">
                            <i class="bi bi-x-lg me-2"></i>Reject
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Riwayat Approval</div>
            <div class="card-body">
                @foreach($approval->submission->approvals as $ap)
                <div class="d-flex align-items-start mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                    <div class="me-3 mt-1">
                        @if($ap->status === 'Approved')
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        @elseif($ap->status === 'Rejected')
                        <i class="bi bi-x-circle-fill text-danger fs-5"></i>
                        @else
                        <i class="bi bi-clock-fill text-warning fs-5"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold">{{ $ap->role }}</span>
                            <span class="badge bg-{{ $ap->status === 'Approved' ? 'success' : ($ap->status === 'Rejected' ? 'danger' : 'warning text-dark') }}">
                                {{ $ap->status }}
                            </span>
                        </div>
                        @if($ap->approver)
                        <div class="small text-muted">{{ $ap->approver->name }}</div>
                        @endif
                        @if($ap->notes)
                        <div class="small text-muted fst-italic mt-1">"{{ $ap->notes }}"</div>
                        @endif
                        @if($ap->approved_at)
                        <div class="small text-muted">{{ $ap->approved_at->format('d/m/Y H:i') }}</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

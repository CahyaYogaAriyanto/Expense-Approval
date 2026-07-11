@extends('layouts.app')
@section('title', 'Detail Pengajuan')
@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('submissions.index') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Detail Pengajuan</h4>
    <div class="ms-auto">
        <a href="{{ route('submissions.export.pdf', $submission) }}"
           class="btn btn-sm btn-outline-danger" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">{{ $submission->submission_number }}</span>
                <span class="badge bg-{{ $submission->status_badge }} fs-6">{{ $submission->status }}</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Pengaju</dt>
                    <dd class="col-sm-8">{{ $submission->user->name }}</dd>

                    <dt class="col-sm-4 text-muted">Kategori</dt>
                    <dd class="col-sm-8">{{ $submission->category->name }}
                        @if($submission->category->is_po_product)
                        <span class="badge bg-info ms-1">PO Produk</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted">Nilai Pengajuan</dt>
                    <dd class="col-sm-8 fw-bold text-primary">Rp {{ number_format($submission->amount, 0, ',', '.') }}</dd>

                    <dt class="col-sm-4 text-muted">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $submission->description }}</dd>

                    <dt class="col-sm-4 text-muted">Lampiran</dt>
                    <dd class="col-sm-8">
                        @if($submission->attachment)
                        <a href="{{ asset('storage/' . $submission->attachment) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-paperclip me-1"></i>Lihat Lampiran
                        </a>
                        @endif
                        @if($submission->attachments->count())
                        <div class="{{ $submission->attachment ? 'mt-2' : '' }}">
                            @foreach($submission->attachments as $att)
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi {{ str_contains($att->mime_type ?? '', 'pdf') ? 'bi-file-earmark-pdf text-danger' : 'bi-file-earmark-image text-primary' }}"></i>
                                <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="small text-truncate" style="max-width:200px;">
                                    {{ $att->original_name }}
                                </a>
                                <span class="badge bg-light text-muted border small">{{ $att->file_size_human }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        @if(!$submission->attachment && !$submission->attachments->count())
                        <span class="text-muted">-</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted">Tanggal Dibuat</dt>
                    <dd class="col-sm-8">{{ $submission->created_at->format('d M Y H:i') }}</dd>

                    @if($submission->submitted_at)
                    <dt class="col-sm-4 text-muted">Tanggal Submit</dt>
                    <dd class="col-sm-8">{{ $submission->submitted_at->format('d M Y H:i') }}</dd>
                    @endif
                </dl>
            </div>
            @if(auth()->id() === $submission->user_id && $submission->status === 'Draft')
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('submissions.edit', $submission) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form method="POST" action="{{ route('submissions.submit', $submission) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary"
                            onclick="return confirm('Submit pengajuan ini untuk diproses?')">
                        <i class="bi bi-send me-1"></i>Submit Pengajuan
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Approval Timeline --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-diagram-3 me-2"></i>Alur Approval
            </div>
            <div class="card-body">
                @forelse($submission->approvals as $ap)
                <div class="d-flex align-items-start mb-3">
                    <div class="me-3 mt-1">
                        @if($ap->status === 'Approved')
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        @elseif($ap->status === 'Rejected')
                        <i class="bi bi-x-circle-fill text-danger fs-5"></i>
                        @else
                        <i class="bi bi-clock text-warning fs-5"></i>
                        @endif
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $ap->role }}</div>
                        @if($ap->approver)
                        <div class="small text-muted">{{ $ap->approver->name }}</div>
                        @endif
                        @if($ap->notes)
                        <div class="small text-muted fst-italic">"{{ $ap->notes }}"</div>
                        @endif
                        @if($ap->approved_at)
                        <div class="small text-muted">{{ $ap->approved_at->format('d/m/Y H:i') }}</div>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-muted small">Belum ada alur approval. Submit pengajuan terlebih dahulu.</p>
                @endforelse
            </div>
        </div>

        {{-- Payment info --}}
        @if($submission->payment)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-credit-card me-2"></i>Info Pembayaran
            </div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-6 text-muted">No. Pembayaran</dt>
                    <dd class="col-6">{{ $submission->payment->payment_number }}</dd>
                    <dt class="col-6 text-muted">Tanggal Bayar</dt>
                    <dd class="col-6">{{ $submission->payment->payment_date->format('d/m/Y') }}</dd>
                    <dt class="col-6 text-muted">Jumlah Dibayar</dt>
                    <dd class="col-6 fw-semibold">Rp {{ number_format($submission->payment->paid_amount, 0, ',', '.') }}</dd>
                    <dt class="col-6 text-muted">Diproses oleh</dt>
                    <dd class="col-6">{{ $submission->payment->finance->name }}</dd>
                </dl>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

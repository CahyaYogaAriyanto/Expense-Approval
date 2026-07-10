@extends('layouts.app')
@section('title', 'Proses Pembayaran')
@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('finance.waiting') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0"><i class="bi bi-cash-coin me-2 text-primary"></i>Proses Pembayaran</h4>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">Detail Pengajuan</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">No. Pengajuan</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $submission->submission_number }}</dd>

                    <dt class="col-sm-4 text-muted">Pengaju</dt>
                    <dd class="col-sm-8">{{ $submission->user->name }}</dd>

                    <dt class="col-sm-4 text-muted">Kategori</dt>
                    <dd class="col-sm-8">{{ $submission->category->name }}</dd>

                    <dt class="col-sm-4 text-muted">Nilai Pengajuan</dt>
                    <dd class="col-sm-8 fw-bold text-primary fs-5">Rp {{ number_format($submission->amount, 0, ',', '.') }}</dd>

                    <dt class="col-sm-4 text-muted">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $submission->description }}</dd>

                    @if($submission->attachment)
                    <dt class="col-sm-4 text-muted">Lampiran</dt>
                    <dd class="col-sm-8">
                        <a href="{{ asset('storage/' . $submission->attachment) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-paperclip me-1"></i>Lihat Lampiran
                        </a>
                    </dd>
                    @endif
                </dl>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Validasi Saldo & Proses Pembayaran</div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Masukkan saldo yang tersedia. Jika saldo mencukupi, pembayaran akan diproses. Jika tidak, pengajuan akan ditolak.
                </div>
                <form method="POST" action="{{ route('finance.pay', $submission) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Saldo Tersedia (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="balance" class="form-control @error('balance') is-invalid @enderror"
                                   min="0" step="0.01" placeholder="0" required>
                        </div>
                        <div class="form-text">
                            Nilai pengajuan: <strong>Rp {{ number_format($submission->amount, 0, ',', '.') }}</strong>
                        </div>
                        @error('balance')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-success"
                            onclick="return confirm('Proses pembayaran ini?')">
                        <i class="bi bi-cash-coin me-2"></i>Proses Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Riwayat Approval</div>
            <div class="card-body">
                @foreach($submission->approvals as $ap)
                <div class="d-flex align-items-start mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                    <div class="me-3 mt-1">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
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
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

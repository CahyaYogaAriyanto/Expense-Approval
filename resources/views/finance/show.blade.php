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
        {{-- Budget Info Card --}}
        @if($budget)
        <div class="card border-0 shadow-sm mb-4 bg-light">
            <div class="card-header bg-white border-bottom fw-semibold">
                <i class="bi bi-wallet2 me-2 text-primary"></i>Budget: {{ $submission->category->name }}
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-center p-4 bg-white rounded shadow-sm">
                            <div class="text-muted small mb-2"><i class="bi bi-piggy-bank me-1"></i>Budget</div>
                            <div class="fw-bold text-primary" style="font-size: 1.5rem;">Rp {{ number_format($budget->budget, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-center p-4 bg-white rounded shadow-sm">
                            <div class="text-muted small mb-2"><i class="bi bi-cash-stack me-1"></i>Nilai Pengajuan</div>
                            <div class="fw-bold text-dark" style="font-size: 1.5rem;">Rp {{ number_format($submission->amount, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
                @if($budget->budget < $submission->amount)
                <div class="alert alert-warning mt-3 mb-0">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Perhatian:</strong> Nilai pengajuan melebihi budget kategori. Jika diproses, pengajuan akan Reject otomatis.
                    <br><small>
                        Selisih: <strong class="text-danger">Rp {{ number_format($submission->amount - $budget->budget, 0, ',', '.') }}</strong>
                    </small>
                </div>
                @else
                <div class="alert alert-success mt-3 mb-0">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong>Budget Mencukupi:</strong> Pengajuan sesuai dengan budget kategori.
                </div>
                @endif
            </div>
        </div>
        @else
        <div class="alert alert-warning mb-4">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Perhatian:</strong> Kategori ini belum memiliki budget. 
            <a href="{{ route('finance.budgets.manage') }}" class="alert-link">Set budget</a> terlebih dahulu.
        </div>
        @endif

        {{-- Detail Pengajuan --}}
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

                    <dt class="col-sm-4 text-muted">Lampiran</dt>
                    <dd class="col-sm-8">
                        @if($submission->attachment)
                        <a href="{{ asset('storage/' . $submission->attachment) }}" target="_blank" class="btn btn-sm btn-outline-secondary mb-2">
                            <i class="bi bi-paperclip me-1"></i>Lihat Lampiran
                        </a>
                        @endif
                        @if($submission->attachments->count())
                        <div class="{{ $submission->attachment ? 'mt-2' : '' }}">
                            @foreach($submission->attachments as $att)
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
                        @if(!$submission->attachment && !$submission->attachments->count())
                        <span class="text-muted">-</span>
                        @endif
                    </dd>
                </dl>
            </div>
        </div>

        {{-- Form Proses Payment --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Proses Pembayaran</div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Validasi Otomatis:</strong>
                    <p class="mb-0 mt-2 small">
                        Sistem akan memvalidasi nilai pengajuan dengan budget kategori:
                    </p>
                    <ul class="mb-0 mt-2 small">
                        <li>Jika <strong>Nilai Pengajuan ≤ Budget</strong> →  <span class="badge bg-success">Approve</span></li>
                        <li>Jika <strong>Nilai Pengajuan > Budget</strong> →  <span class="badge bg-danger">Reject</span></li>
                    </ul>
                </div>

                @if(!$budget)
                <div class="alert alert-danger">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    <strong>Tidak Dapat Diproses!</strong><br>
                    Kategori ini belum memiliki budget. Silakan 
                    <a href="{{ route('finance.budgets.manage') }}" class="alert-link fw-semibold">set budget</a> terlebih dahulu.
                </div>
                <button type="button" class="btn btn-secondary" disabled>
                    <i class="bi bi-x-circle me-2"></i>Tidak Dapat Diproses
                </button>
                <a href="{{ route('finance.budgets.manage') }}" class="btn btn-primary">
                    <i class="bi bi-wallet2 me-2"></i>Kelola Budget
                </a>
                @else
                @if($budget->budget < $submission->amount)
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Perhatian!</strong><br>
                    Nilai pengajuan melebihi budget. Jika Anda memproses, pengajuan akan <strong>Reject</strong> otomatis.
                </div>
                @else
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong>Siap Diproses!</strong><br>
                    Nilai pengajuan sesuai dengan budget. Pembayaran akan <strong>di Approve</strong>.
                </div>
                @endif
                
                <form method="POST" action="{{ route('finance.pay', $submission) }}" onsubmit="return confirm('Proses pembayaran ini?\n\nNilai: Rp {{ number_format($submission->amount, 0, ',', '.') }}\nBudget: Rp {{ number_format($budget->budget, 0, ',', '.') }}\n\n{{ $budget->budget >= $submission->amount ? 'Pembayaran akan di REJECT' : 'Pembayaran akan di APPROVE' }}')">
                    @csrf
                    @if($budget->budget >= $submission->amount)
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-check-circle me-2"></i>Proses Pembayaran (Approve)
                    </button>
                    @else
                    <button type="submit" class="btn btn-danger btn-lg">
                        <i class="bi bi-x-circle me-2"></i>Proses Pembayaran (Reject)
                    </button>
                    @endif
                </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        {{-- Riwayat Approval --}}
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

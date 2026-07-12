@extends('layouts.app')
@section('title', 'Review Approval')
@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('approvals.index') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0"><i class="bi bi-check2-square me-2 text-primary"></i>Review Pengajuan</h4>
</div>

@php
    $currentUserRole = auth()->user()->role->name ?? '';
    $canApprove = $approval->status === 'Pending' && $approval->role === $currentUserRole;
    
    // Ambil informasi dasar
    $submissionAmount = (float) $approval->submission->amount;
    $isPOProduct = $approval->submission->category->is_po_product;
    
    // Ambil informasi budget untuk SPV (hanya untuk NON-PO Produk)
    $budget = null;
    $budgetAmount = 0;
    $isBudgetSufficient = true;
    
    if ($currentUserRole === 'SPV' && !$isPOProduct) {
        $budget = $approval->submission->category->budget ?? null;
        $budgetAmount = $budget ? (float) $budget->budget : 0;
        $isBudgetSufficient = $budgetAmount >= $submissionAmount;
    }
    
    // Ambil informasi budget untuk Manager (hanya untuk nilai ≤ 10 juta)
    $managerNeedBudgetValidation = false;
    if ($currentUserRole === 'Manager' && $submissionAmount <= 10_000_000) {
        $managerNeedBudgetValidation = true;
        $budget = $approval->submission->category->budget ?? null;
        $budgetAmount = $budget ? (float) $budget->budget : 0;
        $isBudgetSufficient = $budgetAmount >= $submissionAmount;
    }
@endphp

{{-- Budget Warning untuk SPV (hanya untuk NON-PO Produk) --}}
@if($currentUserRole === 'SPV' && $canApprove && !$isBudgetSufficient && !$isPOProduct)
<div class="alert alert-danger border-danger shadow-sm mb-4">
    <div class="d-flex align-items-start">
        <i class="bi bi-exclamation-triangle-fill fs-3 me-3"></i>
        <div class="flex-grow-1">
            <h5 class="alert-heading mb-2">
                <i class="bi bi-cash-coin me-2"></i>Peringatan Budget
            </h5>
            <p class="mb-2">
                <strong>Nilai pengajuan melebihi budget patokan kategori!</strong>
            </p>
            <div class="row g-2 mb-0">
                <div class="col-md-6">
                    <div class="small">
                        <strong>Budget Patokan:</strong><br>
                        <span class="fs-5 text-danger">Rp {{ number_format($budgetAmount, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="small">
                        <strong>Nilai Pengajuan:</strong><br>
                        <span class="fs-5 text-danger">Rp {{ number_format($submissionAmount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            <hr class="my-2">
            <p class="small mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Jika Anda menekan tombol <strong>Approve</strong>, sistem akan otomatis <strong>menolak</strong> pengajuan ini karena melebihi budget patokan.
            </p>
        </div>
    </div>
</div>
@endif

{{-- Budget Warning untuk Manager (hanya untuk nilai ≤ 10 juta) --}}
@if($currentUserRole === 'Manager' && $canApprove && $managerNeedBudgetValidation && !$isBudgetSufficient)
<div class="alert alert-danger border-danger shadow-sm mb-4">
    <div class="d-flex align-items-start">
        <i class="bi bi-exclamation-triangle-fill fs-3 me-3"></i>
        <div class="flex-grow-1">
            <h5 class="alert-heading mb-2">
                <i class="bi bi-cash-coin me-2"></i>Peringatan Budget
            </h5>
            <p class="mb-2">
                <strong>Nilai pengajuan melebihi budget patokan kategori!</strong>
            </p>
            <div class="row g-2 mb-0">
                <div class="col-md-6">
                    <div class="small">
                        <strong>Budget Patokan:</strong><br>
                        <span class="fs-5 text-danger">Rp {{ number_format($budgetAmount, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="small">
                        <strong>Nilai Pengajuan:</strong><br>
                        <span class="fs-5 text-danger">Rp {{ number_format($submissionAmount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            <hr class="my-2">
            <p class="small mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Jika Anda menekan tombol <strong>Approve</strong>, sistem akan otomatis <strong>menolak</strong> pengajuan ini karena melebihi budget patokan.
            </p>
        </div>
    </div>
</div>
@endif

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

                    {{-- Tampilkan info budget untuk SPV (hanya untuk NON-PO Produk) --}}
                    @if($currentUserRole === 'SPV' && !$isPOProduct && $budget)
                    <dt class="col-sm-4 text-muted">Budget Patokan</dt>
                    <dd class="col-sm-8">
                        <span class="fw-bold {{ $isBudgetSufficient ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($budgetAmount, 0, ',', '.') }}
                        </span>
                        @if($isBudgetSufficient)
                        <span class="badge bg-success ms-2">
                            <i class="bi bi-check-circle me-1"></i>Budget Cukup
                        </span>
                        @else
                        <span class="badge bg-danger ms-2">
                            <i class="bi bi-exclamation-circle me-1"></i>Budget Tidak Cukup
                        </span>
                        @endif
                    </dd>
                    @elseif($currentUserRole === 'SPV' && $isPOProduct)
                    <dt class="col-sm-4 text-muted">Budget Patokan</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-info text-dark">
                            <i class="bi bi-infinity me-1"></i>Unlimited (PO Produk)
                        </span>
                        <div class="small text-muted mt-1">
                            PO Produk tidak dibatasi budget patokan. Validasi dilakukan di Finance berdasarkan saldo perusahaan.
                        </div>
                    </dd>
                    @endif

                    {{-- Tampilkan info budget untuk Manager --}}
                    @if($currentUserRole === 'Manager')
                        @if($managerNeedBudgetValidation && $budget)
                        <dt class="col-sm-4 text-muted">Budget Patokan</dt>
                        <dd class="col-sm-8">
                            <span class="fw-bold {{ $isBudgetSufficient ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($budgetAmount, 0, ',', '.') }}
                            </span>
                            @if($isBudgetSufficient)
                            <span class="badge bg-success ms-2">
                                <i class="bi bi-check-circle me-1"></i>Budget Cukup
                            </span>
                            @else
                            <span class="badge bg-danger ms-2">
                                <i class="bi bi-exclamation-circle me-1"></i>Budget Tidak Cukup
                            </span>
                            @endif
                        </dd>
                        @elseif(!$managerNeedBudgetValidation)
                        <dt class="col-sm-4 text-muted">Budget Patokan</dt>
                        <dd class="col-sm-8">
                            <span class="badge  text-dark">
                                -
                            </span>
                        </dd>
                        @endif
                    @endif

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
        @if($canApprove)
        <div class="card border-0 shadow-sm {{ (!$isBudgetSufficient && (($currentUserRole === 'SPV' && !$isPOProduct) || ($currentUserRole === 'Manager' && $managerNeedBudgetValidation))) ? 'border-danger' : '' }}">
            <div class="card-header bg-white fw-semibold">Berikan Keputusan</div>
            <div class="card-body">
                @if(!$isBudgetSufficient && $currentUserRole === 'SPV' && !$isPOProduct)
                <div class="alert alert-warning mb-3">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong> Pengajuan ini melebihi budget patokan. Jika Anda approve, sistem akan otomatis menolak pengajuan ini.
                </div>
                @endif

                @if(!$isBudgetSufficient && $currentUserRole === 'Manager' && $managerNeedBudgetValidation)
                <div class="alert alert-warning mb-3">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong> Pengajuan ini melebihi budget patokan. Jika Anda approve, sistem akan otomatis menolak pengajuan ini.
                </div>
                @endif
                
                @if($isPOProduct && $currentUserRole === 'SPV')
                <div class="alert alert-info mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Info:</strong> Ini adalah pengajuan PO Produk dengan budget unlimited. Validasi saldo akan dilakukan di Finance.
                </div>
                @endif
                
                <form method="POST" action="{{ route('approvals.process', $approval) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan (opsional)</label>
                        <textarea name="notes" class="form-control" rows="3"
                                  placeholder="Tambahkan catatan approval...">{{ old('notes') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        @php
                            $showWarningButton = false;
                            if ($currentUserRole === 'SPV' && !$isPOProduct && !$isBudgetSufficient) {
                                $showWarningButton = true;
                            } elseif ($currentUserRole === 'Manager' && $managerNeedBudgetValidation && !$isBudgetSufficient) {
                                $showWarningButton = true;
                            }
                        @endphp
                        <button type="submit" name="action" value="approve"
                                class="btn {{ $showWarningButton ? 'btn-warning' : 'btn-success' }}"
                                onclick="return confirm('{{ $showWarningButton ? 'Pengajuan ini melebihi budget dan akan otomatis ditolak. Lanjutkan?' : 'Approve pengajuan ini?' }}')">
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
        @elseif($approval->status === 'Pending' && $approval->role !== $currentUserRole)
        <div class="card border-0 shadow-sm border-warning">
            <div class="card-header bg-warning bg-opacity-10 fw-semibold text-warning">
                <i class="bi bi-info-circle me-2"></i>Informasi
            </div>
            <div class="card-body">
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Pengajuan ini sedang menunggu approval dari {{ $approval->role }}.</strong>
                    <div class="small mt-1">Anda hanya dapat melihat detail pengajuan ini sebagai informasi.</div>
                </div>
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

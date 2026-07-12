@extends('layouts.app')
@section('title', 'Waiting Approval')
@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-check2-circle me-2 text-primary"></i>Waiting Approval – {{ $roleName }}</h4>

{{-- Filter Section --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('approvals.index') }}" id="filterForm">
            <div class="row g-3">
                {{-- Search --}}
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">
                        <i class="bi bi-search me-1"></i>Cari Pengajuan
                    </label>
                    <input type="text" name="search" class="form-control" placeholder="No. Pengajuan / Nama Pengaju" value="{{ request('search') }}">
                </div>

                {{-- Filter Kategori --}}
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">
                        <i class="bi bi-tag me-1"></i>Kategori
                    </label>
                    <select name="category" class="form-select">
                        <option value="">Semua</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Start Date --}}
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">
                        <i class="bi bi-calendar-check me-1"></i>Tanggal Mulai
                    </label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>

                {{-- End Date --}}
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">
                        <i class="bi bi-calendar-x me-1"></i>Tanggal Akhir
                    </label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>

                {{-- Per Page --}}
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">
                        <i class="bi bi-list-ol me-1"></i>Data per Halaman
                    </label>
                    <select name="per_page" class="form-select" onchange="document.getElementById('filterForm').submit()">
                        <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-funnel-fill me-1"></i>Terapkan Filter
                </button>
                <a href="{{ route('approvals.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </a>
                @if(request()->hasAny(['search', 'category', 'start_date', 'end_date']))
                <span class="badge bg-info align-self-center">
                    <i class="bi bi-filter-circle me-1"></i>Filter Aktif
                </span>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Summary Info --}}
<div class="mb-3 d-flex justify-content-between align-items-center">
    <div class="text-muted small">
        <i class="bi bi-info-circle me-1"></i>
        Menampilkan <strong>{{ $approvals->firstItem() ?? 0 }} - {{ $approvals->lastItem() ?? 0 }}</strong> dari <strong>{{ $approvals->total() }}</strong> pengajuan
    </div>
    @if(request('start_date') || request('end_date'))
    <div class="text-muted small">
        <i class="bi bi-calendar-range me-1"></i>
        Periode: 
        <strong>{{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') : '...' }}</strong>
        s/d
        <strong>{{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') : '...' }}</strong>
    </div>
    @endif
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th><i class="bi bi-hash me-1"></i>No. Pengajuan</th>
                        <th><i class="bi bi-person me-1"></i>Pengaju</th>
                        <th><i class="bi bi-tag me-1"></i>Kategori</th>
                        <th><i class="bi bi-cash-stack me-1"></i>Nilai</th>
                        <th><i class="bi bi-hourglass-split me-1"></i>Status Approval</th>
                        <th><i class="bi bi-calendar-event me-1"></i>Tanggal Submit</th>
                        <th class="text-center"><i class="bi bi-gear me-1"></i>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($approvals as $ap)
                    <tr>
                        <td class="fw-semibold text-primary">{{ $ap->submission->submission_number }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-fill text-primary"></i>
                                </div>
                                <span>{{ $ap->submission->user->name }}</span>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $ap->submission->category->name }}</span></td>
                        <td class="fw-bold text-success">Rp {{ number_format($ap->submission->amount, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $statusBadge = 'warning';
                                $statusIcon = 'clock';
                                $statusText = 'Waiting ' . $ap->role;
                                
                                // Jika approval role sama dengan role user yang login
                                if ($ap->role === $roleName) {
                                    $statusBadge = 'danger';
                                    $statusIcon = 'exclamation-circle';
                                    $statusText = 'Action Required';
                                }
                            @endphp
                            <span class="badge bg-{{ $statusBadge }} text-{{ $statusBadge === 'warning' ? 'dark' : 'white' }}">
                                <i class="bi bi-{{ $statusIcon }} me-1"></i>{{ $statusText }}
                            </span>
                            @if ($roleName === 'SPV' && $ap->role !== 'SPV')
                            <div class="small text-muted mt-1">(Info Only)</div>
                            @endif
                        </td>
                        <td>
                            <div class="small">
                                <div class="fw-semibold">{{ $ap->submission->submitted_at ? $ap->submission->submitted_at->format('d/m/Y') : '-' }}</div>
                                <div class="text-muted">{{ $ap->submission->submitted_at ? $ap->submission->submitted_at->format('H:i') : '' }}</div>
                            </div>
                        </td>
                        <td class="text-center">
                            @if ($ap->role === $roleName)
                            <a href="{{ route('approvals.show', $ap) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i>Review
                            </a>
                            @else
                            <a href="{{ route('approvals.show', $ap) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye me-1"></i>View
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
                                <a href="{{ route('approvals.index') }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                                </a>
                            </div>
                        @else
                            <strong>Tidak ada pengajuan yang perlu di-review.</strong>
                            <div class="small text-muted mt-1">Semua pengajuan sudah diproses.</div>
                        @endif
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    {{-- Pagination --}}
    @if($approvals->hasPages())
    <div class="card-footer bg-white border-top">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="text-muted small">
                <i class="bi bi-file-earmark-text me-1"></i>
                Halaman <strong>{{ $approvals->currentPage() }}</strong> dari <strong>{{ $approvals->lastPage() }}</strong>
            </div>
            <div>
                {{ $approvals->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

@endsection

@push('styles')
<style>
    .pagination {
        margin-bottom: 0;
    }
    .page-link {
        color: #0d6efd;
        border-radius: 4px;
        margin: 0 2px;
    }
    .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #495057;
        background-color: #f8f9fa !important;
        border-bottom: 2px solid #dee2e6;
    }
    .table tbody tr {
        transition: all 0.2s ease;
    }
    .table tbody tr:hover {
        background-color: #f8f9fa;
        transform: scale(1.001);
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    }
</style>
@endpush

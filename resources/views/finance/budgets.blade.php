@extends('layouts.app')
@section('title', 'Kelola Budget')
@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-wallet2 me-2 text-primary"></i>Kelola Budget Kategori</h4>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm bg-primary bg-gradient text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Total Budget Semua Kategori</h6>
                        <h3 class="mb-0 fw-bold">Rp {{ number_format($totalBudget, 0, ',', '.') }}</h3>
                        <small class="text-white-50">Budget adalah batas maksimal per kategori</small>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="bi bi-wallet2 fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Budget Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold"><i class="bi bi-table me-2"></i>Daftar Budget per Kategori</h5>
            <span class="badge bg-primary">{{ $categories->count() }} Kategori</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">#</th>
                        <th width="40%"><i class="bi bi-tag me-1"></i>Kategori</th>
                        <th width="30%" class="text-end"><i class="bi bi-wallet2 me-1"></i>Budget</th>
                        <th width="25%" class="text-center"><i class="bi bi-gear me-1"></i>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $category)
                    @php
                        $budget = $category->budget;
                    @endphp
                    <tr>
                        <td class="fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 rounded p-2 me-2">
                                    <i class="bi bi-folder text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $category->name }}</div>
                                    @if($category->is_po_product)
                                    <span class="badge bg-info text-dark" style="font-size: 0.7rem;">PO Produk</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-end">
                            @if($budget)
                            <span class="fw-bold text-primary fs-5">Rp {{ number_format($budget->budget, 0, ',', '.') }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($budget)
                            <button type="button" 
                                    class="btn btn-sm btn-primary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#updateBudgetModal{{ $budget->id }}">
                                <i class="bi bi-pencil-square me-1"></i>Update
                            </button>
                            @else
                            <span class="badge bg-warning text-dark">Belum Ada Budget</span>
                            @endif
                        </td>
                    </tr>

                    {{-- Modal Update Budget --}}
                    @if($budget)
                    <div class="modal fade" id="updateBudgetModal{{ $budget->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="bi bi-pencil-square me-2"></i>Update Budget: {{ $category->name }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="{{ route('finance.budgets.update', $budget) }}">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle me-2"></i>
                                            <strong>Budget saat ini:</strong> Rp {{ number_format($budget->budget, 0, ',', '.') }}<br>
                                            <small class="text-muted">Budget adalah batas maksimal nilai pengajuan untuk kategori ini.</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">
                                                Budget Baru (Rp) <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="number" 
                                                       name="budget" 
                                                       class="form-control @error('budget') is-invalid @enderror" 
                                                       value="{{ old('budget', intval($budget->budget)) }}"
                                                       min="0"
                                                       step="1"
                                                       required>
                                            </div>
                                            @error('budget')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">
                                                <i class="bi bi-lightbulb me-1"></i>
                                                Masukkan nilai budget
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            <i class="bi bi-x-circle me-1"></i>Batal
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-1"></i>Update Budget
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            Belum ada kategori yang terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection

@push('styles')
<style>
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
    }
    .progress {
        border-radius: 10px;
    }
    .progress-bar {
        font-size: 0.75rem;
        font-weight: 600;
    }
</style>
@endpush

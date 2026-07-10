@extends('layouts.app')
@section('title', 'Dashboard – Finance')
@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Finance</h4>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-clock text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Waiting Payment</div>
                    <div class="fw-bold fs-4">{{ $waiting_payment }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-check-circle text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Paid</div>
                    <div class="fw-bold fs-4">{{ $total_paid }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-info bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-currency-dollar text-info fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pengeluaran</div>
                    <div class="fw-bold fs-5">Rp {{ number_format($total_amount, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('finance.waiting') }}" class="btn btn-primary">
        <i class="bi bi-clock-history me-2"></i>Proses Waiting Payment
    </a>
</div>
@endsection

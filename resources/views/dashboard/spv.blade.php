@extends('layouts.app')
@section('title', 'Dashboard – SPV')
@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard SPV</h4>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-hourglass text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Waiting Approval</div>
                    <div class="fw-bold fs-4">{{ $waiting }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-check2 text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Approved Hari Ini</div>
                    <div class="fw-bold fs-4">{{ $approved_today }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-x-lg text-danger fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Rejected Hari Ini</div>
                    <div class="fw-bold fs-4">{{ $rejected_today }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('approvals.index') }}" class="btn btn-primary">
        <i class="bi bi-check2-circle me-2"></i>Lihat Waiting Approval
    </a>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Dashboard – Direktur')

@push('styles')
<style>.stat-card{transition:transform .15s;}.stat-card:hover{transform:translateY(-2px);}.chart-container{position:relative;height:250px;}.progress{height:10px;}</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Direktur</h4>
    <a href="{{ route('reports.statistics') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-bar-chart me-1"></i>Laporan Lengkap
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 rounded-3 p-3"><i class="bi bi-hourglass text-warning fs-4"></i></div>
                <div><div class="text-muted small">Waiting Approval</div><div class="fw-bold fs-3">{{ $waiting }}</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3"><i class="bi bi-files text-primary fs-4"></i></div>
                <div><div class="text-muted small">Total Pengajuan</div><div class="fw-bold fs-3">{{ $overall['total'] }}</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded-3 p-3"><i class="bi bi-check-circle text-success fs-4"></i></div>
                <div><div class="text-muted small">Paid</div><div class="fw-bold fs-3">{{ $overall['paid'] }}</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-info bg-opacity-10 rounded-3 p-3"><i class="bi bi-cash-stack text-info fs-4"></i></div>
                <div><div class="text-muted small">Total Pengeluaran</div><div class="fw-bold small">Rp {{ number_format($overall['totalPaidAmount'], 0, ',', '.') }}</div></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-graph-up me-2 text-primary"></i>Tren Pengajuan 6 Bulan</div>
            <div class="card-body"><div class="chart-container"><canvas id="trendChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-pie-chart me-2 text-primary"></i>Status</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="statusChart" style="max-height:220px;"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-trophy me-2 text-warning"></i>Top Kategori</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>#</th><th>Kategori</th><th class="text-end">Pengajuan</th><th class="text-end">Nilai</th></tr></thead>
                    <tbody>
                        @foreach($top_categories as $i => $cat)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $cat['name'] }}</td>
                            <td class="text-end">{{ $cat['submission_count'] }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($cat['total_amount'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-wallet2 me-2 text-info"></i>Utilisasi Budget</div>
            <div class="card-body">
                @foreach($budget_util as $b)
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold">{{ $b['category'] }}</span>
                        <span class="{{ $b['utilization_pct'] >= 90 ? 'text-danger fw-bold' : 'text-muted' }}">{{ $b['utilization_pct'] }}%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar {{ $b['utilization_pct'] >= 90 ? 'bg-danger' : ($b['utilization_pct'] >= 70 ? 'bg-warning' : 'bg-success') }}"
                             style="width:{{ $b['utilization_pct'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<a href="{{ route('approvals.index') }}" class="btn btn-primary">
    <i class="bi bi-check2-circle me-2"></i>Lihat Waiting Approval
</a>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('trendChart'), {
    type: 'bar',
    data: {
        labels: @json(array_column($monthly_trend, 'label')),
        datasets: [
            { label: 'Pengajuan', data: @json(array_column($monthly_trend, 'submitted')), backgroundColor: 'rgba(13,110,253,.7)', borderRadius: 4 },
            { label: 'Paid',      data: @json(array_column($monthly_trend, 'paid')),      backgroundColor: 'rgba(25,135,84,.7)',  borderRadius: 4 },
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: @json(array_keys($status_breakdown)),
        datasets: [{ data: @json(array_values($status_breakdown)), backgroundColor: ['#6c757d','#0dcaf0','#ffc107','#fd7e14','#0d6efd','#198754','#dc3545'], borderWidth: 2 }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 10 } } } } }
});
</script>
@endpush

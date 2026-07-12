@extends('layouts.app')
@section('title', 'Dashboard – Direktur')

@push('styles')
<style>.stat-card{transition:transform .15s;}.stat-card:hover{transform:translateY(-2px);}.chart-container{position:relative;height:250px;}.progress{height:10px;}</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Direktur</h4>
    <div>
        <a href="{{ route('reports.statistics') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-bar-chart me-1"></i>Laporan Lengkap
        </a>
        <a href="{{ route('approvals.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-check2-circle me-1"></i>Lihat Waiting Approval
        </a>
    </div>
</div>

{{-- Date Filter --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('dashboard') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ $start_date }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control" value="{{ $end_date }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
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
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Kategori</th>
                                <th class="text-end">Budget</th>
                                <th class="text-end">Dana</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($budget_util as $b)
                            <tr>
                                <td class="fw-semibold">{{ $b['category'] }}</td>
                                <td class="text-end">Rp {{ number_format($b['budget'], 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($b['dana_dikeluarkan'], 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($b['utilization_pct'] >= 100)
                                        <span class="badge bg-danger">Over</span>
                                    @elseif($b['utilization_pct'] >= 80)
                                        <span class="badge bg-warning">Tinggi</span>
                                    @else
                                        <span class="badge bg-success">Aman</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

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

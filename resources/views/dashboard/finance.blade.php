@extends('layouts.app')
@section('title', 'Dashboard – Finance')

@push('styles')
<style>
    .stat-card { transition: transform .15s; }
    .stat-card:hover { transform: translateY(-2px); }
    .progress { height: 10px; }
    .chart-container { position: relative; height: 240px; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Finance</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.statistics') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-bar-chart me-1"></i>Laporan Lengkap
        </a>
        <a href="{{ route('reports.export.payments.excel') }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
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
    <div class="col-md-4">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-clock text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Waiting Payment</div>
                    <div class="fw-bold fs-3">{{ $waiting_payment }}</div>
                    @if($waiting_payment > 0)
                    <a href="{{ route('finance.waiting') }}" class="small text-primary">Proses sekarang →</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-check-circle text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Paid</div>
                    <div class="fw-bold fs-3">{{ $total_paid }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm stat-card bg-success text-white">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-white bg-opacity-25 rounded-3 p-3">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
                <div>
                    <div class="small opacity-75">Total Pengeluaran</div>
                    <div class="fw-bold">Rp {{ number_format($total_amount, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-graph-up me-2 text-primary"></i>Tren Pengajuan 6 Bulan Terakhir
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-trophy me-2 text-warning"></i>Top Kategori
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($top_categories as $i => $cat)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-3">
                        <div>
                            <span class="badge bg-primary rounded-pill me-2">{{ $i+1 }}</span>
                            <span class="small">{{ $cat['name'] }}</span>
                        </div>
                        <span class="small fw-semibold">Rp {{ number_format($cat['total_amount'], 0, ',', '.') }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-wallet2 me-2 text-info"></i>Utilisasi Budget per Kategori
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kategori</th>
                        <th class="text-end">Budget</th>
                        <th class="text-end">Dana Dikeluarkan</th>
                        <th class="text-end">Selisih</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($budget_util as $b)
                    <tr>
                        <td class="fw-semibold">{{ $b['category'] }}</td>
                        <td class="text-end">Rp {{ number_format($b['budget'], 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($b['dana_dikeluarkan'], 0, ',', '.') }}</td>
                        <td class="text-end text-success">
                            Rp {{ number_format($b['budget'] - $b['dana_dikeluarkan'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Tidak ada data budget</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('finance.waiting') }}" class="btn btn-primary">
        <i class="bi bi-clock-history me-2"></i>Proses Waiting Payment
    </a>
    <a href="{{ route('finance.history') }}" class="btn btn-outline-secondary">
        <i class="bi bi-receipt me-2"></i>Payment History
    </a>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const trendLabels   = @json(array_column($monthly_trend, 'label'));
const trendSubmitted= @json(array_column($monthly_trend, 'submitted'));
const trendPaid     = @json(array_column($monthly_trend, 'paid'));

new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: trendLabels,
        datasets: [
            { label: 'Pengajuan', data: trendSubmitted, borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.1)', tension: .4, fill: true },
            { label: 'Paid',      data: trendPaid,      borderColor: '#198754', backgroundColor: 'rgba(25,135,84,.1)',  tension: .4, fill: true },
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
@endpush

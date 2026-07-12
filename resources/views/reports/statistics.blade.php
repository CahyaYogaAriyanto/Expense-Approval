@extends('layouts.app')
@section('title', 'Statistik & Laporan')

@push('styles')
<style>
    .stat-card { transition: transform .15s; }
    .stat-card:hover { transform: translateY(-2px); }
    .progress { height: 10px; }
    .chart-container { position: relative; height: 280px; }
</style>
@endpush

@section('content')
{{-- Date Range Filter --}}
<div class="card border-0 shadow-sm mb-4">
    
</div>

<div class="d-flex justify-content-between align-items-center mb-4 gap-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-bar-chart me-2 text-primary"></i>Statistik & Laporan
    </h4>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.statistics') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold small mb-1">
                    <i class="bi me-1"></i>Tanggal Mulai
                </label>
                <input type="date" name="start_date" class="form-control" 
                    value="{{ $startDate ?? '' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small mb-1">
                    <i class="bi me-1"></i>Tanggal Akhir
                </label>
                <input type="date" name="end_date" class="form-control" 
                    value="{{ $endDate ?? '' }}">
            </div>
            <div class="col-md-6 d-flex gap-2 align-items-center">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if($startDate || $endDate)
                <a href="{{ route('reports.statistics') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </a>
                @endif
                
                @if(auth()->user()->role->name !== 'Staff')
                <div class="ms-auto d-flex gap-2">
                    <div class="dropdown">
                        <button class="btn btn-success btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); exportWithCurrentFilter('{{ route('reports.export.submissions.excel') }}')">
                                    <i class="bi bi-files me-2"></i>Data Pengajuan
                                </a>
                            </li>
                            @if(auth()->user()->role->name === 'Finance')
                            <li>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); exportWithCurrentFilter('{{ route('reports.export.payments.excel') }}')">
                                    <i class="bi bi-receipt me-2"></i>Data Pembayaran
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-danger btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); exportWithCurrentFilter('{{ route('reports.export.submissions.pdf') }}')">
                                    <i class="bi bi-files me-2"></i>Data Pengajuan
                                </a>
                            </li>
                            @if(auth()->user()->role->name === 'Finance')
                            <li>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); exportWithCurrentFilter('{{ route('reports.export.payments.pdf') }}')">
                                    <i class="bi bi-receipt me-2"></i>Data Pembayaran
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Overall KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-files text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pengajuan</div>
                    <div class="fw-bold fs-3">{{ $overall['total'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-hourglass-split text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Sedang Proses</div>
                    <div class="fw-bold fs-3">{{ $overall['inProgress'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-check-circle text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Paid</div>
                    <div class="fw-bold fs-3">{{ $overall['paid'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="card border-0 shadow-sm stat-card">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-x-circle text-danger fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Ditolak</div>
                    <div class="fw-bold fs-3">{{ $overall['rejected'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl">
        <div class="card border-0 shadow-sm stat-card bg-success text-white">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div class="bg-white bg-opacity-25 rounded-3 p-3">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
                <div>
                    <div class="small opacity-75">Total Pengeluaran</div>
                    <div class="fw-bold fs-6">Rp {{ number_format($overall['totalPaidAmount'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Monthly Trend Chart --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between">
                <span><i class="bi bi-graph-up me-2 text-primary"></i>Tren Pengajuan 6 Bulan Terakhir</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Status Breakdown Donut --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-pie-chart me-2 text-primary"></i>Distribusi Status
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div style="max-height:220px;">
                    <canvas id="statusChart"></canvas>
                </div>
                <div class="mt-3 w-100">
                    @foreach($statusBreakdown as $status => $count)
                    <div class="d-flex justify-content-between align-items-center mb-1 small">
                        <span class="text-truncate">{{ $status }}</span>
                        <span class="fw-semibold ms-2">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Top Categories --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-trophy me-2 text-warning"></i>Top Kategori (by Nilai)
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Kategori</th>
                            <th class="text-end">Jumlah Pengajuan</th>
                            <th class="text-end">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topCategories as $i => $cat)
                        <tr>
                            <td>{{ $i + 1 }}</td>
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

    {{-- Budget Utilization --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-wallet2 me-2 text-info"></i>Utilisasi Budget per Kategori
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Kategori</th>
                                <th class="text-end">Budget</th>
                                <th class="text-end">Dana Dikeluarkan</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($budgetUtil as $b)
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

{{-- Pending Approvals by Role --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-hourglass me-2 text-warning"></i>Pending Approvals per Role
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach(['SPV','Manager','Director'] as $role)
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-warning bg-opacity-10">
                    <i class="bi bi-person-check fs-4 text-warning"></i>
                    <div>
                        <div class="text-muted small">{{ $role }}</div>
                        <div class="fw-bold fs-4">{{ $pendingByRole[$role] ?? 0 }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
// Monthly Trend
const trendLabels   = @json(array_column($monthlyTrend, 'label'));
const trendSubmitted= @json(array_column($monthlyTrend, 'submitted'));
const trendPaid     = @json(array_column($monthlyTrend, 'paid'));

new Chart(document.getElementById('trendChart'), {
    type: 'bar',
    data: {
        labels: trendLabels,
        datasets: [
            { label: 'Total Pengajuan', data: trendSubmitted, backgroundColor: 'rgba(13,110,253,0.7)', borderRadius: 4 },
            { label: 'Paid', data: trendPaid, backgroundColor: 'rgba(25,135,84,0.7)', borderRadius: 4 },
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// Status Donut
const statusLabels = @json(array_keys($statusBreakdown));
const statusCounts = @json(array_values($statusBreakdown));
const statusColors = ['#6c757d','#0dcaf0','#ffc107','#fd7e14','#0d6efd','#198754','#dc3545'];

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: statusLabels,
        datasets: [{ data: statusCounts, backgroundColor: statusColors, borderWidth: 2 }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false } }
    }
});

function exportWithCurrentFilter(baseUrl) {
    const startDate = '{{ $startDate ?? '' }}';
    const endDate = '{{ $endDate ?? '' }}';
    const params = new URLSearchParams();
    
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);
    
    window.location.href = baseUrl + (params.toString() ? '?' + params.toString() : '');
}
</script>
@endpush

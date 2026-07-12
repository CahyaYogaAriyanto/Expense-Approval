@extends('layouts.app')

@section('title', 'Dashboard – Staff')

@push('styles')
<style>.stat-card{transition:transform .15s;}.stat-card:hover{transform:translateY(-2px);}.chart-container{position:relative;height:220px;}</style>
@endpush

@section('content')
<h4 class="fw-bold mb-4"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h4>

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

<div class="row g-4 mb-4">
    <div class="col-md-4 col-xl">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-files text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pengajuan</div>
                    <div class="fw-bold fs-4">{{ $total }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-xl">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-secondary bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-pencil-square text-secondary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Draft</div>
                    <div class="fw-bold fs-4">{{ $draft }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-xl">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-hourglass-split text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Proses</div>
                    <div class="fw-bold fs-4">{{ $submitted }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-xl">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-x-circle text-danger fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Rejected</div>
                    <div class="fw-bold fs-4">{{ $rejected }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-xl">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-check-circle text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Paid</div>
                    <div class="fw-bold fs-4">{{ $paid }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-graph-up me-2 text-primary"></i>Tren Pengajuan 6 Bulan</div>
    <div class="card-body"><div class="chart-container"><canvas id="trendChart"></canvas></div></div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Pengajuan Terbaru</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Pengajuan</th>
                        <th>Kategori</th>
                        <th>Nilai</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent as $s)
                    <tr>
                        <td class="fw-semibold">{{ $s->submission_number }}</td>
                        <td>{{ $s->category->name }}</td>
                        <td>Rp {{ number_format($s->amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $s->status_badge }}">{{ $s->status }}</span></td>
                        <td>{{ $s->created_at->format('d/m/Y') }}</td>
                        <td><a href="{{ route('submissions.show', $s) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: @json(array_column($monthly_trend, 'label')),
        datasets: [
            { label: 'Pengajuan Saya', data: @json(array_column($monthly_trend, 'submitted')), borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.1)', tension: .4, fill: true },
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>
@endpush

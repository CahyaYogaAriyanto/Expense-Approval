@props([
    'title' => '',
    'icon' => 'bi-table',
    'route' => '',
    'items' => null,
    'columns' => [],
    'emptyMessage' => 'Tidak ada data.',
    'showFilters' => true,
    'showSearch' => true,
    'showCategory' => true,
    'showDateRange' => true,
    'searchPlaceholder' => 'Cari data...',
    'categories' => [],
])

{{-- Title Section --}}
@if($title)
<h4 class="fw-bold mb-4">
    <i class="{{ $icon }} me-2 text-primary"></i>{{ $title }}
</h4>
@endif

{{-- Filter Section --}}
@if($showFilters)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ $route }}" id="filterForm">
            <div class="row g-3">
                {{-- Search --}}
                @if($showSearch)
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">
                        <i class="bi bi-search me-1"></i>Cari
                    </label>
                    <input type="text" name="search" class="form-control" placeholder="{{ $searchPlaceholder }}" value="{{ request('search') }}">
                </div>
                @endif

                {{-- Filter Kategori --}}
                @if($showCategory && count($categories) > 0)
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
                @endif

                {{-- Start Date --}}
                @if($showDateRange)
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
                @endif

                {{-- Per Page --}}
                <div class="{{ $showDateRange ? 'col-md-2' : 'col-md-4' }}">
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
                <a href="{{ $route }}" class="btn btn-outline-secondary btn-sm">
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
@endif

{{-- Summary Info --}}
@if($items && method_exists($items, 'total'))
<div class="mb-3 d-flex justify-content-between align-items-center">
    <div class="text-muted small">
        <i class="bi bi-info-circle me-1"></i>
        Menampilkan <strong>{{ $items->firstItem() ?? 0 }} - {{ $items->lastItem() ?? 0 }}</strong> dari <strong>{{ $items->total() }}</strong> data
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
@endif

{{-- Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        @foreach($columns as $column)
                            <th class="{{ $column['class'] ?? '' }}">
                                @if(isset($column['icon']))
                                    <i class="{{ $column['icon'] }} me-1"></i>
                                @endif
                                {{ $column['label'] }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    {{ $slot }}
                </tbody>
            </table>
        </div>
    </div>
    
    {{-- Pagination --}}
    @if($items && method_exists($items, 'hasPages') && $items->hasPages())
    <div class="card-footer bg-white border-top">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="text-muted small">
                <i class="bi bi-file-earmark-text me-1"></i>
                Halaman <strong>{{ $items->currentPage() }}</strong> dari <strong>{{ $items->lastPage() }}</strong>
            </div>
            <div>
                {{ $items->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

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

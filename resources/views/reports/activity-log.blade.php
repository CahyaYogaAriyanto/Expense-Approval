@extends('layouts.app')
@section('title', 'Activity Log')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-journal-text me-2 text-primary"></i>Activity Log</h4>
</div>

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Log Type</label>
                <select name="log_name" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="submission" {{ request('log_name') === 'submission' ? 'selected' : '' }}>Submission</option>
                    <option value="approval"   {{ request('log_name') === 'approval' ? 'selected' : '' }}>Approval</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">User</label>
                <input type="text" name="causer" class="form-control form-control-sm"
                       value="{{ request('causer') }}" placeholder="Nama user...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
            </div>
            @if(request()->anyFilled(['log_name','causer']))
            <div class="col-md-2">
                <a href="{{ route('reports.activity-log') }}" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </a>
            </div>
            @endif
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:170px;">Waktu</th>
                        <th>User</th>
                        <th>Log Type</th>
                        <th>Event</th>
                        <th>Deskripsi</th>
                        <th>Detail Perubahan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                    <tr>
                        <td class="small text-muted">{{ $activity->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>
                            @if($activity->causer)
                            <span class="fw-semibold">{{ $activity->causer->name }}</span>
                            @else
                            <span class="text-muted">System</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $activity->log_name === 'submission' ? 'bg-primary' : 'bg-info text-dark' }}">
                                {{ $activity->log_name }}
                            </span>
                        </td>
                        <td>
                            @php
                                $eventColors = ['created' => 'success', 'updated' => 'warning', 'deleted' => 'danger'];
                                $color = $eventColors[$activity->event ?? ''] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">{{ $activity->event ?? '-' }}</span>
                        </td>
                        <td class="small">{{ $activity->description }}</td>
                        <td>
                            @if($activity->properties && $activity->properties->count())
                            <button class="btn btn-sm btn-outline-secondary py-0 px-2"
                                data-bs-toggle="modal" data-bs-target="#detailModal{{ $activity->id }}">
                                <i class="bi bi-eye"></i>
                            </button>

                            {{-- Detail Modal --}}
                            <div class="modal fade" id="detailModal{{ $activity->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title">Detail Perubahan</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            @if($activity->properties->has('old') && $activity->properties->has('attributes'))
                                            <table class="table table-sm table-bordered small mb-0">
                                                <thead class="table-light">
                                                    <tr><th>Field</th><th>Sebelum</th><th>Sesudah</th></tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($activity->properties['attributes'] as $field => $newVal)
                                                    <tr>
                                                        <td class="fw-semibold">{{ $field }}</td>
                                                        <td class="text-danger">{{ $activity->properties['old'][$field] ?? '-' }}</td>
                                                        <td class="text-success">{{ $newVal }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            @else
                                            <pre class="small bg-light p-2 rounded">{{ json_encode($activity->properties->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @else
                            <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-journal-x fs-3 d-block mb-2"></i>Belum ada activity log.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($activities->hasPages())
    <div class="card-footer bg-white">{{ $activities->links() }}</div>
    @endif
</div>
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Expense Approval System')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #212529; }
        .sidebar .nav-link { color: #adb5bd; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background-color: rgba(255,255,255,0.1); border-radius: 6px; }
        .sidebar .brand { color: #fff; font-size: 1.2rem; font-weight: 700; padding: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .main-content { min-height: 100vh; }
        .navbar-top { background-color: #fff; border-bottom: 1px solid #dee2e6; }
    </style>
    @stack('styles')
    <style>
        .toast-container-top {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            z-index: 9999;
            min-width: 320px;
        }
        .toast { min-width: 320px; }
    </style>
</head>
<body>
<div class="d-flex">
    {{-- Sidebar --}}
    <div class="sidebar d-flex flex-column p-3" style="width:240px; min-width:240px;">
        <div class="brand mb-3">
            <i class="bi bi-cash-stack me-2"></i>Expense Approval
        </div>
        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
            </li>
            @if(auth()->user()->hasRole('Staff'))
            <li class="nav-item">
                <a href="{{ route('submissions.index') }}" class="nav-link {{ request()->routeIs('submissions.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text me-2"></i>Pengajuan Saya
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('submissions.create') }}" class="nav-link {{ request()->routeIs('submissions.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle me-2"></i>Buat Pengajuan
                </a>
            </li>
            @endif
            @if(in_array(auth()->user()->role->name ?? '', ['SPV','Manager','Director']))
            <li class="nav-item">
                <a href="{{ route('approvals.index') }}" class="nav-link {{ request()->routeIs('approvals.*') ? 'active' : '' }}">
                    <i class="bi bi-check2-circle me-2"></i>Waiting Approval
                </a>
            </li>
            @endif
            @if(auth()->user()->hasRole('Finance'))
            <li class="nav-item">
                <a href="{{ route('finance.waiting') }}" class="nav-link {{ request()->routeIs('finance.waiting') ? 'active' : '' }}">
                    <i class="bi bi-clock-history me-2"></i>Waiting Payment
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('finance.history') }}" class="nav-link {{ request()->routeIs('finance.history') ? 'active' : '' }}">
                    <i class="bi bi-receipt me-2"></i>Payment History
                </a>
            </li>
            @endif
            @if(in_array(auth()->user()->role->name ?? '', ['SPV','Manager','Director','Finance']))
            <li class="nav-item mt-2">
                <div class="text-white-50 small px-2 mb-1" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;">Laporan</div>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports.statistics') }}" class="nav-link {{ request()->routeIs('reports.statistics') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart me-2"></i>Statistik
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports.activity-log') }}" class="nav-link {{ request()->routeIs('reports.activity-log') ? 'active' : '' }}">
                    <i class="bi bi-journal-text me-2"></i>Activity Log
                </a>
            </li>
            @endif
        </ul>
        <div class="mt-auto pt-3 border-top border-secondary">
            <div class="text-white-50 small mb-2">
                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                <span class="badge bg-secondary ms-1">{{ auth()->user()->role->name ?? '' }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Main content --}}
    <div class="flex-grow-1 main-content">
        <div class="p-4">
            @yield('content')
        </div>
    </div>
</div>

{{-- Toast Notifications (kanan atas) --}}
<div class="toast-container-top" id="toastContainer">
    @if(session('success'))
    <div class="toast align-items-center text-bg-success border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="toast align-items-center text-bg-danger border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    @endif
    @if(session('warning'))
    <div class="toast align-items-center text-bg-warning border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
        <div class="d-flex">
            <div class="toast-body text-dark">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('warning') }}
            </div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    @endif
    @if(session('info'))
    <div class="toast align-items-center text-bg-info border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000">
        <div class="d-flex">
            <div class="toast-body text-dark">
                <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
            </div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#toastContainer .toast').forEach(function (toastEl) {
            new bootstrap.Toast(toastEl).show();
        });
    });
</script>
@stack('scripts')
</body>
</html>

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApprovalRequest;
use App\Models\Approval;
use App\Models\Submission;
use App\Services\ApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function __construct(private readonly ApprovalService $approvalService) {}

    public function index(): View
    {
        $user     = auth()->user();
        $roleName = $user->role->name ?? '';

        $statusMap = [
            'SPV'      => Submission::STATUS_WAITING_SPV,
            'Manager'  => Submission::STATUS_WAITING_MANAGER,
            'Director' => Submission::STATUS_WAITING_DIRECTOR,
        ];

        // Ambil parameter filter dan pagination
        $perPage = request('per_page', 10);
        $search = request('search');
        $category = request('category');
        $startDate = request('start_date');
        $endDate = request('end_date');

        // Validasi perPage
        if (!in_array($perPage, [5, 10, 20])) {
            $perPage = 10;
        }

        // MODIFIKASI: SPV bisa melihat semua waiting approval
        if ($roleName === 'SPV') {
            // Query untuk SPV: tampilkan semua pengajuan yang sedang waiting approval
            $query = Approval::query()
                ->select('approvals.*')
                ->join('submissions', 'approvals.submission_id', '=', 'submissions.id')
                ->leftJoin('users', 'submissions.user_id', '=', 'users.id')
                ->leftJoin('categories', 'submissions.category_id', '=', 'categories.id')
                ->where('approvals.status', 'Pending')
                ->whereIn('submissions.status', [
                    Submission::STATUS_WAITING_SPV,
                    Submission::STATUS_WAITING_MANAGER,
                    Submission::STATUS_WAITING_DIRECTOR,
                ]);
        } else {
            // Query untuk Manager dan Director: hanya tampilkan yang sesuai role
            $query = Approval::query()
                ->select('approvals.*')
                ->join('submissions', 'approvals.submission_id', '=', 'submissions.id')
                ->leftJoin('users', 'submissions.user_id', '=', 'users.id')
                ->leftJoin('categories', 'submissions.category_id', '=', 'categories.id')
                ->where('approvals.role', $roleName)
                ->where('approvals.status', 'Pending');

            // Filter status submission
            if (isset($statusMap[$roleName])) {
                $query->where('submissions.status', $statusMap[$roleName]);
            }
        }

        // Filter pencarian
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('submissions.submission_number', 'like', "%{$search}%")
                    ->orWhere('users.name', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($category) {
            $query->where('submissions.category_id', $category);
        }

        // Filter berdasarkan tanggal submit
        if ($startDate) {
            $query->whereDate('submissions.submitted_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('submissions.submitted_at', '<=', $endDate);
        }

        // Default sorting berdasarkan tanggal submit terbaru
        $query->orderBy('submissions.submitted_at', 'desc');

        // Load relasi setelah pagination
        $approvals = $query->paginate($perPage)->appends(request()->query());
        
        // Load relasi yang diperlukan
        $approvals->load(['submission.user', 'submission.category']);

        // Ambil semua kategori untuk filter
        $categories = \App\Models\Category::orderBy('name')->get();

        return view('approvals.index', compact('approvals', 'roleName', 'categories'));
    }

    public function show(Approval $approval): View
    {
        $user = auth()->user();
        $roleName = $user->role->name ?? '';
        
        // SPV bisa melihat semua approval sebagai informasi
        // Role lain hanya bisa melihat approval yang sesuai dengan role mereka
        if ($roleName !== 'SPV' && $approval->role !== $roleName) {
            abort(403, 'Anda tidak memiliki akses ke approval ini.');
        }
        
        $approval->load([
            'submission.user', 
            'submission.category.budget',  // Load budget untuk validasi SPV
            'submission.approvals.approver', 
            'submission.attachments'
        ]);
        
        return view('approvals.show', compact('approval'));
    }

    public function process(ApprovalRequest $request, Approval $approval): RedirectResponse
    {
        $user     = auth()->user();
        $roleName = $user->role->name ?? '';

        if ($approval->role !== $roleName || $approval->status !== 'Pending') {
            abort(403);
        }

        $this->approvalService->processApproval(
            $approval,
            $user,
            $request->input('action'),
            $request->input('notes')
        );

        $msg = $request->input('action') === 'approve'
            ? 'Pengajuan berhasil di-approve.'
            : 'Pengajuan berhasil di-reject.';

        return redirect()->route('approvals.index')->with('success', $msg);
    }
}

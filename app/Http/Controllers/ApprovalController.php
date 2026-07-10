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

        $approvals = Approval::with(['submission.user', 'submission.category'])
            ->where('role', $roleName)
            ->where('status', 'Pending')
            ->whereHas('submission', function ($q) use ($statusMap, $roleName) {
                if (isset($statusMap[$roleName])) {
                    $q->where('status', $statusMap[$roleName]);
                }
            })
            ->orderBy('created_at')
            ->paginate(10);

        return view('approvals.index', compact('approvals', 'roleName'));
    }

    public function show(Approval $approval): View
    {
        $roleName = auth()->user()->role->name ?? '';
        if ($approval->role !== $roleName) {
            abort(403);
        }
        $approval->load(['submission.user', 'submission.category', 'submission.approvals.approver']);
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

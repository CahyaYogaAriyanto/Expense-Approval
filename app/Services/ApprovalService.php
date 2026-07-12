<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\Budget;
use App\Models\Role;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ApprovalService
{
    public function buildWorkflow(Submission $submission): array
    {
        $category = $submission->category;
        $amount   = (float) $submission->amount;

        // PO Produk → langsung Direktur
        if ($category->is_po_product) {
            return [
                ['role' => Role::DIRECTOR, 'sequence' => 1],
            ];
        }

        // Nilai > 5 juta → Manager → Director
        if ($amount > 5_000_000) {
            return [
                ['role' => Role::MANAGER,  'sequence' => 1],
                ['role' => Role::DIRECTOR, 'sequence' => 2],
            ];
        }

        // Default: Nilai ≤ 5 juta → SPV saja
        return [
            ['role' => Role::SPV, 'sequence' => 1],
        ];
    }

    public function createApprovalSteps(Submission $submission): void
    {
        $steps = $this->buildWorkflow($submission);
        foreach ($steps as $step) {
            Approval::create([
                'submission_id' => $submission->id,
                'approver_id'   => null,
                'role'          => $step['role'],
                'status'        => 'Pending',
                'sequence'      => $step['sequence'],
            ]);
        }
    }

    public function getNextApprovalStatus(Submission $submission): string
    {
        $firstPending = $submission->approvals()
            ->where('status', 'Pending')
            ->orderBy('sequence')
            ->first();

        if (!$firstPending) {
            return Submission::STATUS_WAITING_FINANCE;
        }

        return $this->roleToStatus($firstPending->role);
    }

    private function roleToStatus(string $role): string
    {
        return match ($role) {
            Role::SPV      => Submission::STATUS_WAITING_SPV,
            Role::MANAGER  => Submission::STATUS_WAITING_MANAGER,
            Role::DIRECTOR => Submission::STATUS_WAITING_DIRECTOR,
            default        => Submission::STATUS_SUBMITTED,
        };
    }

    public function processApproval(Approval $approval, User $approver, string $action, ?string $notes): void
    {
        DB::transaction(function () use ($approval, $approver, $action, $notes) {
            $submission = $approval->submission;
            $amount = (float) $submission->amount;
            $categoryId = $submission->category_id;
            $isPOProduct = $submission->category->is_po_product;
            $approverRole = $approver->role->name;

            // Validasi budget untuk SPV (hanya NON-PO Produk)
            if ($action === 'approve' && $approverRole === Role::SPV && !$isPOProduct) {
                $budget = Budget::where('category_id', $categoryId)->first();
                $budgetAmount = $budget ? (float) $budget->budget : 0;

                if ($amount > $budgetAmount) {
                    $approval->update([
                        'approver_id' => $approver->id,
                        'status'      => 'Rejected',
                        'notes'       => $notes 
                            ? $notes . ' [SISTEM: Ditolak karena nilai pengajuan (Rp ' . number_format($amount, 0, ',', '.') . ') melebihi budget patokan kategori (Rp ' . number_format($budgetAmount, 0, ',', '.') . ')]'
                            : 'Ditolak karena nilai pengajuan (Rp ' . number_format($amount, 0, ',', '.') . ') melebihi budget patokan kategori (Rp ' . number_format($budgetAmount, 0, ',', '.') . ')',
                        'approved_at' => now(),
                    ]);

                    $submission->update(['status' => Submission::STATUS_REJECTED]);
                    return;
                }
            }

            // Validasi budget untuk Manager (hanya untuk nilai ≤ 10 juta)
            if ($action === 'approve' && $approverRole === Role::MANAGER && $amount <= 10_000_000) {
                $budget = Budget::where('category_id', $categoryId)->first();
                $budgetAmount = $budget ? (float) $budget->budget : 0;

                if ($amount > $budgetAmount) {
                    $approval->update([
                        'approver_id' => $approver->id,
                        'status'      => 'Rejected',
                        'notes'       => $notes 
                            ? $notes . ' [SISTEM: Ditolak karena nilai pengajuan (Rp ' . number_format($amount, 0, ',', '.') . ') melebihi budget patokan kategori (Rp ' . number_format($budgetAmount, 0, ',', '.') . ')]'
                            : 'Ditolak karena nilai pengajuan (Rp ' . number_format($amount, 0, ',', '.') . ') melebihi budget patokan kategori (Rp ' . number_format($budgetAmount, 0, ',', '.') . ')',
                        'approved_at' => now(),
                    ]);

                    $submission->update(['status' => Submission::STATUS_REJECTED]);
                    return;
                }
            }

            $approval->update([
                'approver_id' => $approver->id,
                'status'      => $action === 'approve' ? 'Approved' : 'Rejected',
                'notes'       => $notes,
                'approved_at' => now(),
            ]);

            $submission = $approval->submission->fresh();

            if ($action === 'reject') {
                $submission->update(['status' => Submission::STATUS_REJECTED]);
                return;
            }

            $nextApproval = $submission->approvals()
                ->where('status', 'Pending')
                ->where('sequence', '>', $approval->sequence)
                ->orderBy('sequence')
                ->first();

            if ($nextApproval) {
                $submission->update(['status' => $this->roleToStatus($nextApproval->role)]);
            } else {
                $submission->update(['status' => Submission::STATUS_WAITING_FINANCE]);
            }
        });
    }

    public function getPendingApprovalForUser(User $approver)
    {
        $roleName = $approver->role->name ?? '';

        $statusMap = [
            Role::SPV      => Submission::STATUS_WAITING_SPV,
            Role::MANAGER  => Submission::STATUS_WAITING_MANAGER,
            Role::DIRECTOR => Submission::STATUS_WAITING_DIRECTOR,
        ];

        return Approval::with(['submission.user', 'submission.category'])
            ->where('role', $roleName)
            ->where('status', 'Pending')
            ->whereHas('submission', function ($q) use ($statusMap, $roleName) {
                if (isset($statusMap[$roleName])) {
                    $q->where('status', $statusMap[$roleName]);
                }
            })
            ->orderBy('created_at')
            ->get();
    }
}

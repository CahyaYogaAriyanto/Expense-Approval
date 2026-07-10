<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\Role;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ApprovalService
{
    /**
     * Build approval workflow based on business rules:
     *
     * Kondisi 1: Kategori = PO Produk
     *   → Direktur (langsung)
     *
     * Kondisi 2: Bukan PO Produk & nilai > 5.000.000
     *   → SPV → Manager
     *
     * Kondisi 3: Nilai > 10.000.000 (setelah Kondisi 2 terpenuhi)
     *   → SPV → Manager → Direktur
     *
     * Default (Bukan PO, nilai ≤ 5.000.000):
     *   → SPV
     */
    public function buildWorkflow(Submission $submission): array
    {
        $category = $submission->category;
        $amount   = (float) $submission->amount;

        // Kondisi 1: PO Produk → langsung Direktur
        if ($category->is_po_product) {
            return [
                ['role' => Role::DIRECTOR, 'sequence' => 1],
            ];
        }

        // Kondisi 3: Nilai > 10 juta → SPV → Manager → Direktur
        if ($amount > 10_000_000) {
            return [
                ['role' => Role::SPV,      'sequence' => 1],
                ['role' => Role::MANAGER,  'sequence' => 2],
                ['role' => Role::DIRECTOR, 'sequence' => 3],
            ];
        }

        // Kondisi 2: Nilai > 5 juta (dan ≤ 10 juta) → SPV → Manager
        if ($amount > 5_000_000) {
            return [
                ['role' => Role::SPV,     'sequence' => 1],
                ['role' => Role::MANAGER, 'sequence' => 2],
            ];
        }

        // Default: Nilai ≤ 5 juta → SPV saja
        return [
            ['role' => Role::SPV, 'sequence' => 1],
        ];
    }

    /**
     * Create approval step records for a submission.
     */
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

    /**
     * Return the correct submission status based on the first pending approval.
     */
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

    /**
     * Map a role name to its corresponding submission status.
     */
    private function roleToStatus(string $role): string
    {
        return match ($role) {
            Role::SPV      => Submission::STATUS_WAITING_SPV,
            Role::MANAGER  => Submission::STATUS_WAITING_MANAGER,
            Role::DIRECTOR => Submission::STATUS_WAITING_DIRECTOR,
            default        => Submission::STATUS_SUBMITTED,
        };
    }

    /**
     * Process an approve or reject action by an approver.
     *
     * Kondisi 5: Jika salah satu approver reject → Status = Ditolak
     * Kondisi 6: Jika seluruh approval selesai → Status = Menunggu Finance
     */
    public function processApproval(Approval $approval, User $approver, string $action, ?string $notes): void
    {
        DB::transaction(function () use ($approval, $approver, $action, $notes) {
            $approval->update([
                'approver_id' => $approver->id,
                'status'      => $action === 'approve' ? 'Approved' : 'Rejected',
                'notes'       => $notes,
                'approved_at' => now(),
            ]);

            $submission = $approval->submission->fresh();

            // Kondisi 5: reject → langsung ditolak
            if ($action === 'reject') {
                $submission->update(['status' => Submission::STATUS_REJECTED]);
                return;
            }

            // Cari approval berikutnya (sequence lebih tinggi & masih Pending)
            $nextApproval = $submission->approvals()
                ->where('status', 'Pending')
                ->where('sequence', '>', $approval->sequence)
                ->orderBy('sequence')
                ->first();

            if ($nextApproval) {
                // Masih ada approver berikutnya
                $submission->update(['status' => $this->roleToStatus($nextApproval->role)]);
            } else {
                // Kondisi 6: Semua approval selesai → Menunggu Finance
                $submission->update(['status' => Submission::STATUS_WAITING_FINANCE]);
            }
        });
    }

    /**
     * Get pending approvals for a user based on their role.
     */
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

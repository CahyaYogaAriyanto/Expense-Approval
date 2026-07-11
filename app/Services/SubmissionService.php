<?php

namespace App\Services;

use App\Models\Submission;
use App\Models\SubmissionAttachment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SubmissionService
{
    public function __construct(
        private readonly ApprovalService $approvalService,
        private readonly BudgetService $budgetService,
    ) {}

    public function generateSubmissionNumber(): string
    {
        $prefix = 'EXP-' . now()->format('Ymd') . '-';
        $last   = Submission::where('submission_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNum = $last
            ? ((int) substr($last->submission_number, -4)) + 1
            : 1;

        return $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }

    public function createDraft(User $user, array $data): Submission
    {
        // Legacy single file (backward compat)
        $attachmentPath = null;
        if (isset($data['attachment']) && $data['attachment'] instanceof UploadedFile) {
            $attachmentPath = $data['attachment']->store('attachments', 'public');
        }

        $submission = Submission::create([
            'submission_number' => $this->generateSubmissionNumber(),
            'user_id'           => $user->id,
            'category_id'       => $data['category_id'],
            'amount'            => $data['amount'],
            'description'       => $data['description'],
            'attachment'        => $attachmentPath,
            'status'            => Submission::STATUS_DRAFT,
        ]);

        // Multi-file upload
        if (!empty($data['attachments']) && is_array($data['attachments'])) {
            foreach ($data['attachments'] as $file) {
                if ($file instanceof UploadedFile) {
                    $this->storeAttachment($submission, $file);
                }
            }
        }

        return $submission;
    }

    public function submit(Submission $submission): void
    {
        DB::transaction(function () use ($submission) {
            // Rule 4: Check budget sufficiency
            if (!$this->budgetService->isBudgetSufficient($submission->category_id, (float) $submission->amount)) {
                $submission->update(['status' => Submission::STATUS_REJECTED]);
                return;
            }

            // Create workflow steps
            $this->approvalService->createApprovalSteps($submission);

            // Determine first status
            $firstStatus = $this->approvalService->getNextApprovalStatus($submission);

            $submission->update([
                'status'       => $firstStatus,
                'submitted_at' => now(),
            ]);
        });
    }

    public function update(Submission $submission, array $data): void
    {
        if (isset($data['attachment']) && $data['attachment'] instanceof UploadedFile) {
            if ($submission->attachment) {
                Storage::disk('public')->delete($submission->attachment);
            }
            $data['attachment'] = $data['attachment']->store('attachments', 'public');
        }

        $submission->update([
            'category_id' => $data['category_id'],
            'amount'      => $data['amount'],
            'description' => $data['description'],
            'attachment'  => $data['attachment'] ?? $submission->attachment,
        ]);

        // Add new multi-file attachments
        if (!empty($data['attachments']) && is_array($data['attachments'])) {
            foreach ($data['attachments'] as $file) {
                if ($file instanceof UploadedFile) {
                    $this->storeAttachment($submission, $file);
                }
            }
        }
    }

    public function deleteAttachment(SubmissionAttachment $attachment): void
    {
        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();
    }

    private function storeAttachment(Submission $submission, UploadedFile $file): SubmissionAttachment
    {
        $path = $file->store('attachments', 'public');

        return SubmissionAttachment::create([
            'submission_id' => $submission->id,
            'file_path'     => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type'     => $file->getMimeType(),
            'file_size'     => $file->getSize(),
        ]);
    }
}

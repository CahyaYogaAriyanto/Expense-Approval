<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function view(User $user, Submission $submission): bool
    {
        // Owner can view, or any approver role
        if ($user->id === $submission->user_id) {
            return true;
        }
        return in_array($user->role->name ?? '', ['SPV', 'Manager', 'Director', 'Finance']);
    }

    public function create(User $user): bool
    {
        return ($user->role->name ?? '') === 'Staff';
    }

    public function update(User $user, Submission $submission): bool
    {
        return $user->id === $submission->user_id
            && $submission->status === Submission::STATUS_DRAFT;
    }

    public function delete(User $user, Submission $submission): bool
    {
        return $user->id === $submission->user_id
            && $submission->status === Submission::STATUS_DRAFT;
    }

    public function submit(User $user, Submission $submission): bool
    {
        return $user->id === $submission->user_id
            && $submission->status === Submission::STATUS_DRAFT;
    }
}

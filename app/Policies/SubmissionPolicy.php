<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SubmissionPolicy
{
    public function canProcess(User $user, Submission $submission): bool
    {
        return $user->role_id == $submission->current_approver_role_id;
    }

    public function canStore(User $user)
    {
        return $user->hasRole('staff');
    }

    public function canUpdate(User $user, Submission $submission)
    {
        return $user->hasRole('staff') && $submission->status == 'draft' && $submission->user_id == $user->id;
    }
}

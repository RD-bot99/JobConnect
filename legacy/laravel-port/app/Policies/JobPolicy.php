<?php

namespace App\Policies;

use App\Models\Job;
use App\Models\User;

class JobPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isRecruiter() || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isRecruiter() && $user->companyProfile !== null;
    }

    public function update(User $user, Job $job): bool
    {
        return $user->isRecruiter()
            && $user->companyProfile !== null
            && $job->company_profile_id === $user->companyProfile->id;
    }

    public function delete(User $user, Job $job): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $this->update($user, $job);
    }

    public function toggleStatus(User $user, Job $job): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $this->update($user, $job);
    }
}

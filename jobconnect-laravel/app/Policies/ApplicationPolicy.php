<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function view(User $user, Application $application): bool
    {
        if ($user->isCandidate()) {
            return $user->candidateProfile !== null
                && $application->candidate_profile_id === $user->candidateProfile->id;
        }

        if ($user->isRecruiter()) {
            return $user->companyProfile !== null
                && $application->job !== null
                && $application->job->company_profile_id === $user->companyProfile->id;
        }

        return false;
    }

    public function decide(User $user, Application $application): bool
    {
        return $user->isRecruiter()
            && $user->companyProfile !== null
            && $application->job !== null
            && $application->job->company_profile_id === $user->companyProfile->id
            && $application->isPending();
    }

    public function downloadCv(User $user, Application $application): bool
    {
        return $this->view($user, $application);
    }
}

<?php

namespace App\Support;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;

final class PageData
{
    public static function job(Job $job): array
    {
        $company = $job->relationLoaded('companyProfile') ? $job->companyProfile : null;

        return [
            ...$job->only(['id', 'title', 'city', 'contract_type', 'salary', 'description', 'requirements', 'status', 'applications_count']),
            'company' => $company?->company_name ?? 'Entreprise',
            'companyInfo' => $company?->only(['activity_sector', 'description', 'website']),
            'publication_date' => $job->publication_date?->toDateString(),
            'deadline' => $job->deadline?->toDateString(),
            'open' => $job->isAcceptingApplications(),
            'removed' => $job->trashed(),
            'url' => route('jobs.show', $job),
        ];
    }

    public static function application(Application $application): array
    {
        $profile = $application->relationLoaded('candidateProfile') ? $application->candidateProfile : null;

        return [
            ...$application->only(['id', 'status', 'motivation']),
            'date' => $application->applied_at->toDateString(),
            'job' => self::job($application->job),
            'candidate' => $profile ? [
                ...$profile->only(['professional_title', 'city', 'phone', 'skills', 'bio']),
                ...$profile->user->only(['name', 'email']),
            ] : null,
            'download' => route('applications.cv.download', $application),
        ];
    }

    public static function user(User $user): array
    {
        return [
            ...$user->only(['id', 'name', 'email', 'role', 'is_active']),
            'url' => route('admin.users.show', $user),
            'created' => $user->created_at?->toDateString(),
        ];
    }
}

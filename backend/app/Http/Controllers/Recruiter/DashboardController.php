<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Support\PageData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $companyProfile = $user->companyProfile()->firstOrCreate([
            'user_id' => $user->id,
        ], [
            'company_name' => $user->name,
        ]);

        $jobsQuery = Job::query()->where('company_profile_id', $companyProfile->id);

        $applicationsQuery = Application::query()->whereHas('job', function (Builder $query) use ($companyProfile): void {
            $query->withTrashed()->where('company_profile_id', $companyProfile->id);
        });

        $stats = [
            'published' => (clone $jobsQuery)->where('status', Job::STATUS_PUBLISHED)->count(),
            'closed' => (clone $jobsQuery)->where('status', Job::STATUS_CLOSED)->count(),
            'total_applications' => (clone $applicationsQuery)->count(),
            'accepted' => (clone $applicationsQuery)->where('status', Application::STATUS_ACCEPTED)->count(),
            'rejected' => (clone $applicationsQuery)->where('status', Application::STATUS_REJECTED)->count(),
            'pending_applications' => (clone $applicationsQuery)->where('status', Application::STATUS_PENDING)->count(),
        ];

        $recentJobs = (clone $jobsQuery)
            ->withCount('applications')
            ->latest('publication_date')
            ->latest('id')
            ->take(3)
            ->get();

        return Inertia::render('Dashboard', [
            'user' => $user,
            'companyProfile' => $companyProfile,
            'stats' => $stats,
            'recentJobs' => $recentJobs->map(PageData::job(...)),
        ]);
    }
}

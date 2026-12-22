<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use App\Support\PageData;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $stats = [
            'users' => User::query()->count(),
            'candidates' => User::query()->where('role', User::ROLE_CANDIDATE)->count(),
            'recruiters' => User::query()->where('role', User::ROLE_RECRUITER)->count(),
            'total_jobs' => Job::query()->count(),
            'published_jobs' => Job::query()->published()->count(),
            'applications' => Application::query()->count(),
        ];

        $recentUsers = User::query()
            ->latest('id')
            ->take(4)
            ->get();

        $recentJobs = Job::query()
            ->with('companyProfile')
            ->withCount('applications')
            ->latest('id')
            ->take(4)
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers->map(PageData::user(...)),
            'recentJobs' => $recentJobs->map(PageData::job(...)),
        ]);
    }
}

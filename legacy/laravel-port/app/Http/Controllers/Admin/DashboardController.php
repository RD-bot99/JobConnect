<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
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

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentJobs' => $recentJobs,
        ]);
    }
}

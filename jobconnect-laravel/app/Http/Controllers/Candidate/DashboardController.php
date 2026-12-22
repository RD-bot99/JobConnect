<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Support\PageData;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $profile = $user->candidateProfile()->firstOrCreate(['user_id' => $user->id]);

        $baseQuery = Application::query()->where('candidate_profile_id', $profile->id);

        $counts = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', Application::STATUS_PENDING)->count(),
            'accepted' => (clone $baseQuery)->where('status', Application::STATUS_ACCEPTED)->count(),
            'rejected' => (clone $baseQuery)->where('status', Application::STATUS_REJECTED)->count(),
        ];

        $recentApplications = (clone $baseQuery)
            ->with(['job.companyProfile'])
            ->latest('applied_at')
            ->latest('id')
            ->take(3)
            ->get();

        return Inertia::render('Dashboard', [
            'user' => $user,
            'profile' => $profile,
            'counts' => $counts,
            'recentApplications' => $recentApplications->map(PageData::application(...)),
        ]);
    }
}

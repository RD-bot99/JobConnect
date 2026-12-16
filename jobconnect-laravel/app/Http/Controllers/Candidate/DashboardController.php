<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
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

        return view('candidate.dashboard', [
            'user' => $user,
            'profile' => $profile,
            'counts' => $counts,
            'recentApplications' => $recentApplications,
        ]);
    }
}

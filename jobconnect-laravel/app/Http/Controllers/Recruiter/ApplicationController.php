<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $companyProfile = $user->companyProfile()->firstOrCreate([
            'user_id' => $user->id,
        ], [
            'company_name' => $user->name,
        ]);

        $activeStatus = (string) $request->query('status', '');
        $allowedStatuses = [
            Application::STATUS_PENDING,
            Application::STATUS_ACCEPTED,
            Application::STATUS_REJECTED,
        ];

        if (! in_array($activeStatus, $allowedStatuses, true)) {
            $activeStatus = '';
        }

        $baseQuery = Application::query()->whereHas('job', function (Builder $query) use ($companyProfile): void {
            $query->withTrashed()->where('company_profile_id', $companyProfile->id);
        });

        $counts = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', Application::STATUS_PENDING)->count(),
            'accepted' => (clone $baseQuery)->where('status', Application::STATUS_ACCEPTED)->count(),
            'rejected' => (clone $baseQuery)->where('status', Application::STATUS_REJECTED)->count(),
        ];

        $applicationsQuery = (clone $baseQuery)->with(['candidateProfile.user', 'job']);

        if ($activeStatus !== '') {
            $applicationsQuery->where('status', $activeStatus);
        }

        $applications = $applicationsQuery
            ->latest('applied_at')
            ->latest('id')
            ->paginate(9);

        return view('recruiter.applications.index', [
            'applications' => $applications,
            'counts' => $counts,
            'activeStatus' => $activeStatus,
        ]);
    }

    public function show(Application $application): View
    {
        Gate::authorize('view', $application);

        $application->load(['candidateProfile.user', 'job']);

        return view('recruiter.applications.show', [
            'application' => $application,
        ]);
    }

    public function accept(Application $application): RedirectResponse
    {
        Gate::authorize('view', $application);

        if (! $application->isPending()) {
            return back()->with('error', 'Cette candidature a déjà reçu une décision définitive.');
        }

        Gate::authorize('decide', $application);

        $application->update(['status' => Application::STATUS_ACCEPTED]);

        return back()->with('success', 'La candidature a été acceptée.');
    }

    public function reject(Application $application): RedirectResponse
    {
        Gate::authorize('view', $application);

        if (! $application->isPending()) {
            return back()->with('error', 'Cette candidature a déjà reçu une décision définitive.');
        }

        Gate::authorize('decide', $application);

        $application->update(['status' => Application::STATUS_REJECTED]);

        return back()->with('success', 'La candidature a été refusée.');
    }
}

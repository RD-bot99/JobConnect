<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request): View
    {
        $activeStatus = (string) $request->query('status', '');
        if (! in_array($activeStatus, [Job::STATUS_PUBLISHED, Job::STATUS_CLOSED], true)) {
            $activeStatus = '';
        }

        $counts = [
            'total' => Job::query()->count(),
            'published' => Job::query()->where('status', Job::STATUS_PUBLISHED)->count(),
            'closed' => Job::query()->where('status', Job::STATUS_CLOSED)->count(),
        ];

        $jobsQuery = Job::query()
            ->with('companyProfile')
            ->latest('id');

        if ($activeStatus !== '') {
            $jobsQuery->where('status', $activeStatus);
        }

        $jobs = $jobsQuery->paginate(12);

        return view('admin.jobs.index', [
            'jobs' => $jobs,
            'counts' => $counts,
            'activeStatus' => $activeStatus,
        ]);
    }

    public function toggleStatus(Job $job): RedirectResponse
    {
        Gate::authorize('toggleStatus', $job);

        $newStatus = $job->status === Job::STATUS_PUBLISHED
            ? Job::STATUS_CLOSED
            : Job::STATUS_PUBLISHED;

        $job->update(['status' => $newStatus]);

        return back()->with(
            'success',
            $newStatus === Job::STATUS_PUBLISHED ? 'L’offre a été rouverte.' : 'L’offre a été fermée.'
        );
    }

    public function destroy(Job $job): RedirectResponse
    {
        Gate::authorize('delete', $job);

        $job->delete();

        return back()->with('success', 'L’offre a été supprimée logiquement.');
    }
}

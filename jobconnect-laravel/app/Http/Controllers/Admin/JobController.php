<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Support\PageData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class JobController extends Controller
{
    public function show(Job $job): Response
    {
        Gate::authorize('viewAny', $job);

        return Inertia::render('Jobs/Show', ['job' => PageData::job($job->load('companyProfile')->loadCount('applications')), 'manage' => true]);
    }

    public function index(Request $request): Response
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

        $jobsQuery->filter($request->only('query'))->withCount('applications');
        $jobs = $jobsQuery->paginate(12)->withQueryString();

        return Inertia::render('Jobs/Index', [
            'jobs' => $jobs->through(PageData::job(...)),
            'counts' => $counts,
            'search' => $request->query('query', ''),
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

        return redirect()->route('admin.jobs.index')->with('success', 'L’offre a été supprimée logiquement.');
    }
}

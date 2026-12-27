<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Recruiter\StoreJobRequest;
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
        Gate::authorize('update', $job);

        return Inertia::render('Jobs/Show', ['job' => PageData::job($job->load('companyProfile')->loadCount('applications')), 'manage' => true]);
    }

    public function index(Request $request): Response
    {
        $user = $request->user();
        $companyProfile = $user->companyProfile()->firstOrCreate([
            'user_id' => $user->id,
        ], [
            'company_name' => $user->name,
        ]);

        $activeStatus = (string) $request->query('status', '');
        if (! in_array($activeStatus, [Job::STATUS_PUBLISHED, Job::STATUS_CLOSED], true)) {
            $activeStatus = '';
        }

        $baseQuery = Job::query()
            ->with('companyProfile')
            ->where('company_profile_id', $companyProfile->id);

        $counts = [
            'total' => (clone $baseQuery)->count(),
            'published' => (clone $baseQuery)->where('status', Job::STATUS_PUBLISHED)->count(),
            'closed' => (clone $baseQuery)->where('status', Job::STATUS_CLOSED)->count(),
        ];

        $jobsQuery = clone $baseQuery;
        if ($activeStatus !== '') {
            $jobsQuery->where('status', $activeStatus);
        }

        $jobsQuery->filter($request->only('query'))->withCount('applications');
        $jobs = $jobsQuery
            ->latest('publication_date')
            ->latest('id')
            ->paginate(9)->withQueryString();

        return Inertia::render('Jobs/Index', [
            'jobs' => $jobs->through(PageData::job(...)),
            'counts' => $counts,
            'search' => $request->query('query', ''),
            'activeStatus' => $activeStatus,
        ]);
    }

    public function create(Request $request): Response
    {
        $user = $request->user();
        $companyProfile = $user->companyProfile()->firstOrCreate([
            'user_id' => $user->id,
        ], [
            'company_name' => $user->name,
        ]);

        Gate::authorize('create', Job::class);

        return Inertia::render('Jobs/Edit', [
            'today' => today('Africa/Casablanca')->toDateString(),
            'user' => $user,
            'companyProfile' => $companyProfile,
        ]);
    }

    public function store(StoreJobRequest $request): RedirectResponse
    {
        $user = $request->user();
        $companyProfile = $user->companyProfile()->firstOrCreate([
            'user_id' => $user->id,
        ], [
            'company_name' => $user->name,
        ]);

        Gate::authorize('create', Job::class);

        Job::create([
            ...$request->validated(),
            'company_profile_id' => $companyProfile->id,
            'status' => Job::STATUS_PUBLISHED,
        ]);

        return redirect()
            ->route('recruiter.jobs.index')
            ->with('success', 'Votre offre est maintenant publiée.');
    }

    public function edit(Request $request, Job $job): Response
    {
        Gate::authorize('update', $job);

        return Inertia::render('Jobs/Edit', [
            'today' => today('Africa/Casablanca')->toDateString(),
            'user' => $request->user(),
            'companyProfile' => $request->user()->companyProfile,
            'job' => PageData::job($job),
        ]);
    }

    public function update(StoreJobRequest $request, Job $job): RedirectResponse
    {
        Gate::authorize('update', $job);

        $job->update($request->validated());

        return redirect()
            ->route('recruiter.jobs.index')
            ->with('success', 'L’offre a été mise à jour.');
    }

    public function close(Job $job): RedirectResponse
    {
        Gate::authorize('toggleStatus', $job);

        $job->update(['status' => Job::STATUS_CLOSED]);

        return back()->with('success', 'L’offre a été fermée.');
    }

    public function reopen(Job $job): RedirectResponse
    {
        Gate::authorize('toggleStatus', $job);

        $job->update(['status' => Job::STATUS_PUBLISHED]);

        return back()->with('success', 'L’offre a été rouverte.');
    }

    public function destroy(Job $job): RedirectResponse
    {
        Gate::authorize('delete', $job);

        $job->delete();

        return redirect()
            ->route('recruiter.jobs.index')
            ->with('success', 'L’offre a été supprimée logiquement. Les candidatures restent conservées.');
    }
}

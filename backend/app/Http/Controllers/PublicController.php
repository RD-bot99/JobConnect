<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Support\PageData;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicController extends Controller
{
    public function home(): Response
    {
        $recentJobs = Job::query()
            ->with('companyProfile')
            ->published()
            ->latest('publication_date')
            ->latest('id')
            ->take(3)
            ->get();

        $activeJobsCount = Job::query()->openForApplications()->count();

        return Inertia::render('Public/Home', [
            'recentJobs' => $recentJobs->map(fn (Job $job) => [
                'url' => route('jobs.show', $job),
                'title' => $job->title,
                'company' => $job->companyProfile?->company_name ?? 'Entreprise',
                'city' => $job->city,
                'contract' => $job->contract_type,
                'date' => $job->publication_date->toDateString(),
                'salary' => $job->salary,
                'open' => $job->isAcceptingApplications(),
            ]),
            'sectors' => Job::query()->published()
                ->join('company_profiles', 'jobs.company_profile_id', '=', 'company_profiles.id')
                ->whereNotNull('activity_sector')->where('activity_sector', '!=', '')
                ->selectRaw('activity_sector as name, count(*) as total')
                ->groupBy('activity_sector')->orderByDesc('total')->orderBy('activity_sector')
                ->limit(8)->get()->toArray(),
            'activeJobsCount' => $activeJobsCount,
        ]);
    }

    public function jobs(Request $request): Response
    {
        $filters = $request->only(['query', 'city', 'contract', 'sector']);

        $jobs = Job::query()
            ->with('companyProfile')
            ->published()
            ->filter($filters)
            ->when($request->filled('sector'), fn ($query) => $query->whereHas(
                'companyProfile', fn ($company) => $company->where('activity_sector', $request->string('sector')->toString())
            ))
            ->latest('publication_date')
            ->latest('id')
            ->paginate(9)->withQueryString();

        return Inertia::render('Jobs/Index', [
            'jobs' => $jobs->through(PageData::job(...)),
            'filters' => $filters,
        ]);
    }

    public function showJob(Request $request, Job $job): Response
    {
        $job->load('companyProfile');

        $existingApplication = null;
        $user = $request->user();

        if ($user && $user->isCandidate() && $user->candidateProfile) {
            $existingApplication = Application::query()
                ->where('candidate_profile_id', $user->candidateProfile->id)
                ->where('job_id', $job->id)
                ->first();
        }

        return Inertia::render('Jobs/Show', [
            'job' => PageData::job($job),
            'existingApplication' => $existingApplication?->id,
        ]);
    }

    public function about(): Response
    {
        return Inertia::render('Public/About');
    }
}

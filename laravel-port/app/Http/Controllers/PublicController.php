<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $recentJobs = Job::query()
            ->with('companyProfile')
            ->published()
            ->latest('publication_date')
            ->latest('id')
            ->take(3)
            ->get();

        $activeJobsCount = Job::query()->openForApplications()->count();

        return view('public.home', [
            'recentJobs' => $recentJobs,
            'activeJobsCount' => $activeJobsCount,
        ]);
    }

    public function jobs(Request $request): View
    {
        $filters = $request->only(['query', 'city', 'contract']);

        $jobs = Job::query()
            ->with('companyProfile')
            ->published()
            ->filter($filters)
            ->latest('publication_date')
            ->latest('id')
            ->paginate(9);

        return view('public.jobs.index', [
            'jobs' => $jobs,
            'filters' => $filters,
        ]);
    }

    public function showJob(Request $request, Job $job): View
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

        return view('public.jobs.show', [
            'job' => $job,
            'existingApplication' => $existingApplication,
        ]);
    }

    public function about(): View
    {
        return view('public.about');
    }
}

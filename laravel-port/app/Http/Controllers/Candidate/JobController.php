<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['query', 'city', 'contract']);

        $jobs = Job::query()
            ->with('companyProfile')
            ->openForApplications()
            ->filter($filters)
            ->latest('publication_date')
            ->latest('id')
            ->paginate(9);

        return view('candidate.jobs.index', [
            'jobs' => $jobs,
            'filters' => $filters,
        ]);
    }
}

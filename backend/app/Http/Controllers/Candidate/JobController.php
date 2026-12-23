<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Support\PageData;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class JobController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['query', 'city', 'contract']);

        $jobs = Job::query()
            ->with('companyProfile')
            ->openForApplications()
            ->filter($filters)
            ->latest('publication_date')
            ->latest('id')
            ->paginate(9)->withQueryString();

        return Inertia::render('Jobs/Index', [
            'jobs' => $jobs->through(PageData::job(...)),
            'filters' => $filters,
        ]);
    }
}

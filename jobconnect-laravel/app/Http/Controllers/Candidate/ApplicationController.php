<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreApplicationRequest;
use App\Models\Application;
use App\Models\Job;
use App\Support\PageData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class ApplicationController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $profile = $user->candidateProfile()->firstOrCreate(['user_id' => $user->id]);
        $activeStatus = (string) $request->query('status', '');

        $allowedStatuses = [
            Application::STATUS_PENDING,
            Application::STATUS_ACCEPTED,
            Application::STATUS_REJECTED,
        ];

        if (! in_array($activeStatus, $allowedStatuses, true)) {
            $activeStatus = '';
        }

        $baseQuery = Application::query()->where('candidate_profile_id', $profile->id);

        $counts = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', Application::STATUS_PENDING)->count(),
            'accepted' => (clone $baseQuery)->where('status', Application::STATUS_ACCEPTED)->count(),
            'rejected' => (clone $baseQuery)->where('status', Application::STATUS_REJECTED)->count(),
        ];

        $applicationsQuery = (clone $baseQuery)->with(['job.companyProfile']);

        if ($activeStatus !== '') {
            $applicationsQuery->where('status', $activeStatus);
        }

        $applications = $applicationsQuery
            ->latest('applied_at')
            ->latest('id')
            ->paginate(9)->withQueryString();

        return Inertia::render('Applications/Index', [
            'applications' => $applications->through(PageData::application(...)),
            'counts' => $counts,
            'activeStatus' => $activeStatus,
        ]);
    }

    public function show(Application $application): Response
    {
        Gate::authorize('view', $application);

        $application->load(['job.companyProfile']);

        return Inertia::render('Applications/Show', [
            'application' => PageData::application($application),
        ]);
    }

    public function store(StoreApplicationRequest $request, Job $job): RedirectResponse
    {
        if (! $job->isAcceptingApplications()) {
            return back()->with('error', 'Cette offre est fermée ou a dépassé sa date limite.');
        }

        $user = $request->user();
        $profile = $user->candidateProfile()->firstOrCreate(['user_id' => $user->id]);

        $existing = Application::query()
            ->where('candidate_profile_id', $profile->id)
            ->where('job_id', $job->id)
            ->first();

        if ($existing) {
            return redirect()
                ->route('candidate.applications.show', $existing)
                ->with('warning', 'Vous avez déjà postulé à cette offre.');
        }

        $storedPath = $request->file('cv')->store('cvs', 'local');

        if (! $storedPath) {
            return back()->with('error', 'Impossible d’enregistrer votre CV pour le moment.');
        }

        try {
            $application = Application::create([
                'candidate_profile_id' => $profile->id,
                'job_id' => $job->id,
                'cv_path' => $storedPath,
                'motivation' => $request->validated('motivation'),
                'status' => Application::STATUS_PENDING,
                'applied_at' => now(),
            ]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPath);

            throw $exception;
        }

        return redirect()
            ->route('candidate.applications.show', $application)
            ->with('success', 'Votre candidature a été envoyée avec succès.');
    }
}

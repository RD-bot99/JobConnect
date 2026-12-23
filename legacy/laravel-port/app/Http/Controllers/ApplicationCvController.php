<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationCvController extends Controller
{
    public function download(Application $application): StreamedResponse
    {
        Gate::authorize('downloadCv', $application);

        if (! $application->cv_path || ! Storage::disk('local')->exists($application->cv_path)) {
            abort(404, 'Le fichier CV demandé est introuvable.');
        }

        $candidateName = $application->candidateProfile?->user?->name ?? 'candidat';
        $filename = 'CV-' . Str::slug($candidateName) . '.pdf';

        return Storage::disk('local')->download(
            $application->cv_path,
            $filename,
            ['Content-Type' => 'application/pdf']
        );
    }
}

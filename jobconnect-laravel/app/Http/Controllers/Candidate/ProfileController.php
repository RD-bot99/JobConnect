<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();
        $profile = $user->candidateProfile()->firstOrCreate(['user_id' => $user->id]);

        return Inertia::render('Profile/Show', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    public function edit(Request $request): Response
    {
        $user = $request->user();
        $profile = $user->candidateProfile()->firstOrCreate(['user_id' => $user->id]);

        return Inertia::render('Profile/Edit', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        DB::transaction(function () use ($user, $data): void {
            $user->update([
                'name' => $data['name'],
            ]);

            $user->candidateProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'professional_title' => $data['professional_title'],
                    'city' => $data['city'],
                    'phone' => $data['phone'] ?? null,
                    'skills' => $data['skills'],
                    'bio' => $data['bio'] ?? null,
                ]
            );
        });

        return redirect()
            ->route('candidate.profile.show')
            ->with('success', 'Votre profil a été mis à jour.');
    }
}

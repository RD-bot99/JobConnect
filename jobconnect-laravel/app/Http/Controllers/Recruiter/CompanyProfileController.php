<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Recruiter\UpdateCompanyProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CompanyProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        $user = $request->user();
        $companyProfile = $user->companyProfile()->firstOrCreate([
            'user_id' => $user->id,
        ], [
            'company_name' => $user->name,
        ]);

        return Inertia::render('Profile/Edit', [
            'user' => $user,
            'companyProfile' => $companyProfile,
        ]);
    }

    public function update(UpdateCompanyProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        DB::transaction(function () use ($user, $data): void {
            $user->companyProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $data
            );

            $user->update([
                'name' => $data['company_name'],
            ]);
        });

        return redirect()
            ->route('recruiter.company.edit')
            ->with('success', 'Le profil entreprise a été mis à jour.');
    }
}

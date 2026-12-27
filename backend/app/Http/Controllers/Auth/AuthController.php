<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\CandidateProfile;
use App\Models\CompanyProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    public function showLogin(Request $request): Response
    {
        if ($id = $request->integer('offre')) {
            $request->session()->put('url.intended', route('jobs.show', $id));
        }

        return Inertia::render('Auth/Login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Adresse e-mail ou mot de passe incorrect.',
                ]);
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Ce compte est suspendu. Contactez l’administration.');
        }

        $request->session()->regenerate();

        $request->session()->flash('loginSuccess', true);
        $intended = $request->session()->pull('url.intended');
        if ($intended && str_contains($intended, '/offres/')) {
            return redirect()
                ->to($intended)
                ->with('success', 'Connexion réussie.');
        }

        return redirect()
            ->route($user->dashboardRouteName())
            ->with('success', 'Connexion réussie.');
    }

    public function showRegister(): Response
    {
        return Inertia::render('Auth/Register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'is_active' => true,
            ]);

            if ($user->isCandidate()) {
                CandidateProfile::create([
                    'user_id' => $user->id,
                ]);
            } else {
                CompanyProfile::create([
                    'user_id' => $user->id,
                    'company_name' => $data['name'],
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route($user->dashboardRouteName())
            ->with('success', 'Votre compte est prêt.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Vous êtes déconnecté.');
    }
}

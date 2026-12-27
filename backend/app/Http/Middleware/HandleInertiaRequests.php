<?php

namespace App\Http\Middleware;

use App\Models\Job;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Middleware;
use Symfony\Component\HttpFoundation\Response;

class HandleInertiaRequests extends Middleware
{
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth.user' => fn () => $request->user()?->only('id', 'name', 'role'),
            'loginSuccess' => fn () => $request->session()->get('loginSuccess', false),
            'feedback' => fn () => $request->session()->only(['error', 'success', 'warning']),
            'jobsUrl' => route('jobs.index'),
            'dashboardUrl' => route('dashboard'),
            'aboutUrl' => route('about'),
            'contracts' => Job::CONTRACT_TYPES,
            'urls' => fn () => [
                'home' => route('home'),
                'login' => route('login'),
                'register' => route('register'),
                'logout' => route('logout'),
            ],
        ];
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = parent::handle($request, $next);

        // Recharger le document lors d’un changement de session.
        if ($request->header('X-Inertia') && $response instanceof RedirectResponse
            && ($request->routeIs('logout') || ($request->routeIs('login.store', 'register.store', 'login', 'register') && $request->user()))) {
            return Inertia::location($response->getTargetUrl());
        }

        return $response;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PageData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $activeRole = (string) $request->query('role', '');
        $allowedRoles = [
            User::ROLE_CANDIDATE,
            User::ROLE_RECRUITER,
            User::ROLE_ADMIN,
        ];

        if (! in_array($activeRole, $allowedRoles, true)) {
            $activeRole = '';
        }

        $counts = [
            'total' => User::query()->count(),
            'candidate' => User::query()->where('role', User::ROLE_CANDIDATE)->count(),
            'recruiter' => User::query()->where('role', User::ROLE_RECRUITER)->count(),
            'admin' => User::query()->where('role', User::ROLE_ADMIN)->count(),
        ];

        $usersQuery = User::query()->latest('id');
        if ($activeRole !== '') {
            $usersQuery->where('role', $activeRole);
        }

        $search = trim($request->string('query')->toString());
        if ($search !== '') {
            $usersQuery->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }
        $users = $usersQuery->paginate(12)->withQueryString();

        return Inertia::render('Users/Index', [
            'users' => $users->through(PageData::user(...)),
            'counts' => $counts,
            'search' => $search,
            'activeRole' => $activeRole,
        ]);
    }

    public function show(User $user): Response
    {
        $user->load(['candidateProfile', 'companyProfile']);

        return Inertia::render('Users/Show', [
            'user' => PageData::user($user),
            'profile' => $user->candidateProfile ?? $user->companyProfile,
        ]);
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->isAdmin() || $user->id === $request->user()->id) {
            return back()->with('error', 'Un compte administrateur est protégé et ne peut pas être suspendu.');
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        return back()->with(
            'success',
            $user->is_active ? 'Le compte a été réactivé.' : 'Le compte a été suspendu.'
        );
    }
}

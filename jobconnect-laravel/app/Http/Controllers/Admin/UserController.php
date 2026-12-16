<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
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

        $users = $usersQuery->paginate(12);

        return view('admin.users.index', [
            'users' => $users,
            'counts' => $counts,
            'activeRole' => $activeRole,
        ]);
    }

    public function show(User $user): View
    {
        $user->load(['candidateProfile', 'companyProfile']);

        return view('admin.users.show', [
            'user' => $user,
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

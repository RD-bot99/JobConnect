<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Page;
use Tests\TestCase;

class InertiaAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_pages_and_protected_routes(): void
    {
        $this->withoutVite();
        foreach (['login' => 'Auth/Login', 'register' => 'Auth/Register'] as $route => $component) {
            $this->get(route($route))->assertInertia(fn (Page $page) => $page
                ->component($component)->where('auth.user', null)->where('urls.login', route('login')));
        }
        foreach (['candidate', 'admin', 'recruiter'] as $role) {
            $this->get(route($role.'.dashboard'))->assertRedirect(route('login'));
        }
    }

    public function test_inertia_registration_preserves_roles_and_session(): void
    {
        $data = [
            'email' => 'signup@example.org', 'name' => 'Test',
            'password' => 'test-only-123', 'password_confirmation' => 'test-only-123',
        ];
        $this->withHeader('X-Inertia', 'true')->from(route('register'));
        $this->post(route('register.store'), $data + ['role' => 'admin'])
            ->assertRedirect(route('register'))->assertSessionHasErrors('role');
        $this->assertGuest();

        foreach (['candidate' => 'candidateProfile', 'recruiter' => 'companyProfile'] as $role => $profile) {
            $data['email'] = $role.'@example.org';
            $this->post(route('register.store'), $data + ['role' => $role])
                ->assertStatus(409)->assertHeader('X-Inertia-Location', route($role.'.dashboard'));
            $user = User::whereEmail($data['email'])->firstOrFail();
            $this->assertAuthenticatedAs($user);
            $this->assertNotNull($user->$profile);
            $this->withoutHeader('X-Inertia')->get(route('admin.dashboard'))->assertForbidden();
            $this->get(route($role === 'candidate' ? 'recruiter.dashboard' : 'candidate.dashboard'))->assertForbidden();
            $this->withHeader('X-Inertia', 'true')->post(route('logout'))->assertHeader('X-Inertia-Location', route('home'));
            $this->assertGuest();
        }
    }

    public function test_login_validation_and_transition_to_blade(): void
    {
        $user = User::create(['name' => 'Test', 'email' => 'login@example.org', 'role' => 'candidate', 'is_active' => true, 'password' => bcrypt('correct-test')]);
        $this->withHeader('X-Inertia', 'true')->from(route('login'));
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'correct-test', 'remember' => true])
            ->assertStatus(409)->assertHeader('X-Inertia-Location', route('candidate.dashboard'));
        $this->assertAuthenticatedAs($user);
    }
}

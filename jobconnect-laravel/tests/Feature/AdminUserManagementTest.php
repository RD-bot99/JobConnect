<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Page;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_view_candidate_and_company_profile_details(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $recruiter = User::where('email', 'rh@atlas.ma')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.users.show', $candidate))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->component('Users/Show')->where('user.name', 'Yasmine Benali')->where('user.role', 'candidate')->where('profile.professional_title', 'Développeuse web junior'));

        $this->get(route('admin.users.show', $recruiter))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->component('Users/Show')->where('user.role', 'recruiter')->where('profile.company_name', 'Atlas Digital')->where('profile.activity_sector', 'Services numériques'));

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->component('Users/Index')->where('users.data', fn ($rows) => collect($rows)->contains('url', route('admin.users.show', $candidate))));

        $this->get(route('admin.jobs.index'))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->component('Jobs/Index')->has('jobs.data.0.title')->has('jobs.data.0.company')->has('jobs.data.0.status')->has('jobs.data.0.id'));
    }

    public function test_non_admin_cannot_view_user_details(): void
    {
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $recruiter = User::where('email', 'rh@atlas.ma')->firstOrFail();

        $this->actingAs($candidate)
            ->get(route('admin.users.show', $recruiter))
            ->assertForbidden();
    }

    public function test_admin_can_filter_the_user_list_by_role(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => User::ROLE_CANDIDATE]))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->where('users.data', fn ($rows) => collect($rows)->contains('name', 'Yasmine Benali') && ! collect($rows)->contains('name', 'Atlas Digital')));
    }

    public function test_admin_can_suspend_and_reactivate_users_but_not_admin_accounts(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('admin.users.index'))
            ->patch(route('admin.users.toggle', $candidate))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $candidate->id,
            'is_active' => false,
        ]);

        $this->patch(route('admin.users.toggle', $candidate))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $candidate->id,
            'is_active' => true,
        ]);

        $this->from(route('admin.users.index'))
            ->patch(route('admin.users.toggle', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'is_active' => true,
        ]);
    }
}

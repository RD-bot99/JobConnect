<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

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
            ->assertSee('Yasmine Benali')
            ->assertSee('Profil candidat')
            ->assertSee('Développeuse web junior');

        $this->get(route('admin.users.show', $recruiter))
            ->assertOk()
            ->assertSee('Profil entreprise')
            ->assertSee('Atlas Digital')
            ->assertSee('Services numériques');

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee(route('admin.users.show', $candidate))
            ->assertSee('data-label="Utilisateur"', false)
            ->assertSee('data-label="Actions"', false);

        $this->get(route('admin.jobs.index'))
            ->assertOk()
            ->assertSee('data-label="Offre"', false)
            ->assertSee('data-label="Entreprise"', false)
            ->assertSee('data-label="Statut"', false)
            ->assertSee('data-label="Actions"', false);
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
            ->assertSee('Yasmine Benali')
            ->assertDontSee('Atlas Digital');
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

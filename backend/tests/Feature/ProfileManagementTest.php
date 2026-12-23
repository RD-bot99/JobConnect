<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_candidate_registration_creates_a_candidate_profile(): void
    {
        $password = bin2hex(random_bytes(16));
        $response = $this->post(route('register.store'), [
            'name' => 'Nouveau Candidat',
            'email' => 'new-candidate@example.test',
            'role' => User::ROLE_CANDIDATE,
            'password' => $password,
            'password_confirmation' => $password,
        ]);

        $candidate = User::where('email', 'new-candidate@example.test')->firstOrFail();

        $response->assertRedirect(route('candidate.dashboard'));
        $this->assertDatabaseHas('candidate_profiles', [
            'user_id' => $candidate->id,
        ]);
    }

    public function test_recruiter_registration_creates_a_company_profile(): void
    {
        $password = bin2hex(random_bytes(16));
        $response = $this->post(route('register.store'), [
            'name' => 'Nouvelle Entreprise',
            'email' => 'new-recruiter@example.test',
            'role' => User::ROLE_RECRUITER,
            'password' => $password,
            'password_confirmation' => $password,
        ]);

        $recruiter = User::where('email', 'new-recruiter@example.test')->firstOrFail();

        $response->assertRedirect(route('recruiter.dashboard'));
        $this->assertDatabaseHas('company_profiles', [
            'user_id' => $recruiter->id,
            'company_name' => 'Nouvelle Entreprise',
        ]);
    }

    public function test_candidate_can_view_and_update_their_own_profile(): void
    {
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();

        $this->actingAs($candidate);
        $this->get(route('candidate.profile.show'))->assertOk();
        $this->get(route('candidate.profile.edit'))->assertOk();

        $this->put(route('candidate.profile.update'), [
            'name' => 'Yasmine Benali mise à jour',
            'professional_title' => 'Développeuse Laravel',
            'city' => 'Rabat',
            'phone' => '+212 6 11 22 33 44',
            'skills' => 'Laravel, PHP, MySQL',
            'bio' => 'Expérience en développement web.',
        ])->assertRedirect(route('candidate.profile.show'));

        $this->assertDatabaseHas('users', [
            'id' => $candidate->id,
            'name' => 'Yasmine Benali mise à jour',
        ]);
        $this->assertDatabaseHas('candidate_profiles', [
            'user_id' => $candidate->id,
            'professional_title' => 'Développeuse Laravel',
            'city' => 'Rabat',
            'phone' => '+212 6 11 22 33 44',
            'skills' => 'Laravel, PHP, MySQL',
            'bio' => 'Expérience en développement web.',
        ]);
    }

    public function test_recruiter_can_view_and_update_their_own_company_profile(): void
    {
        $recruiter = User::where('email', 'rh@atlas.ma')->firstOrFail();

        $this->actingAs($recruiter)
            ->get(route('recruiter.company.edit'))
            ->assertOk();

        $this->put(route('recruiter.company.update'), [
            'company_name' => 'Atlas Digital Maroc',
            'activity_sector' => 'Logiciel',
            'description' => 'Équipe de développement de produits numériques.',
            'website' => 'https://atlas.example',
            'address' => 'Casablanca',
            'phone' => '+212 5 22 33 44 55',
        ])->assertRedirect(route('recruiter.company.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $recruiter->id,
            'name' => 'Atlas Digital Maroc',
        ]);
        $this->assertDatabaseHas('company_profiles', [
            'user_id' => $recruiter->id,
            'company_name' => 'Atlas Digital Maroc',
            'activity_sector' => 'Logiciel',
            'description' => 'Équipe de développement de produits numériques.',
            'website' => 'https://atlas.example',
            'address' => 'Casablanca',
            'phone' => '+212 5 22 33 44 55',
        ]);
    }

    public function test_candidate_and_recruiter_profile_routes_are_role_restricted(): void
    {
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $recruiter = User::where('email', 'rh@atlas.ma')->firstOrFail();

        $this->actingAs($candidate)
            ->get(route('recruiter.company.edit'))
            ->assertForbidden();

        $this->actingAs($recruiter)
            ->get(route('candidate.profile.show'))
            ->assertForbidden();
    }
}

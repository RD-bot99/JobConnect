<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Database\Seeders\BrandedCompanySeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Page;
use Tests\TestCase;

class DemoAccountsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_demo_accounts_can_sign_in_to_their_role_dashboards(): void
    {
        $demoPassword = env('DEMO_ACCOUNT_PASSWORD');
        $accounts = [
            ['yasmine@jobconnect.ma', $demoPassword, 'candidate.dashboard'],
            ['karim@jobconnect.ma', $demoPassword, 'candidate.dashboard'],
            ['rh@atlas.ma', $demoPassword, 'recruiter.dashboard'],
            ['jobs@medina.ma', $demoPassword, 'recruiter.dashboard'],
            ['rh@netflix.ma', $demoPassword, 'recruiter.dashboard'],
            ['rh@spotify.ma', $demoPassword, 'recruiter.dashboard'],
            ['rh@paypal.ma', $demoPassword, 'recruiter.dashboard'],
            ['admin@jobconnect.ma', env('ADMIN_PASSWORD'), 'admin.dashboard'],
        ];

        foreach ($accounts as [$email, $password, $dashboard]) {
            $this->post(route('login.store'), [
                'email' => $email,
                'password' => $password,
            ])->assertRedirect(route($dashboard));

            $this->get(route($dashboard))->assertOk();
            $this->post(route('logout'))->assertRedirect(route('home'));
        }
    }

    public function test_suspended_demo_account_cannot_sign_in(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'omar@jobconnect.ma',
                'password' => env('DEMO_ACCOUNT_PASSWORD'),
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_demo_roles_cannot_open_another_role_dashboard(): void
    {
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $recruiter = User::where('email', 'rh@atlas.ma')->firstOrFail();

        $this->actingAs($candidate)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($candidate)
            ->get(route('recruiter.dashboard'))
            ->assertForbidden();

        $this->actingAs($recruiter)
            ->get(route('candidate.dashboard'))
            ->assertForbidden();

        $this->actingAs($recruiter)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_guests_are_redirected_from_private_dashboards(): void
    {
        $this->get(route('candidate.dashboard'))->assertRedirect(route('login'));
        $this->get(route('recruiter.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_seeded_public_job_list_is_available(): void
    {
        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => collect($rows)->contains('title', 'Développeur web junior')));
    }

    public function test_public_job_listing_excludes_closed_offers_and_supports_filters(): void
    {
        $this->get(route('jobs.index'))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->where('jobs.total', 7))
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => ! collect($rows)->contains('title', 'Assistant RH')));

        $this->get(route('jobs.index', ['query' => 'Développeur Web']))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => collect($rows)->contains('title', 'Développeur Web')))
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => ! collect($rows)->contains('title', 'Ingénieur logiciel – Paiements')));

        $this->get(route('jobs.index', ['city' => 'Rabat', 'contract' => 'CDI']))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => collect($rows)->contains('title', 'Développeur Web')))
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => ! collect($rows)->contains('title', 'Ingénieur logiciel – Paiements')));
    }

    public function test_branded_offers_are_idempotent_and_available_on_public_pages(): void
    {
        $this->seed(BrandedCompanySeeder::class);

        $offers = [
            ['rh@netflix.ma', 'Netflix', 'NETFLIX', 'Développeur Full Stack', '18 000 MAD/mois'],
            ['rh@spotify.ma', 'Spotify', 'SPOTIFY', 'Développeur Web', '15 000 MAD/mois'],
            ['rh@paypal.ma', 'PayPal', 'PAYPAL', 'Ingénieur logiciel – Paiements', '20 000 MAD/mois'],
        ];

        $listing = $this->get(route('jobs.index'))->assertOk();

        foreach ($offers as [$email, $companyName, $brandLabel, $title, $salary]) {
            $recruiter = User::where('email', $email)->firstOrFail();
            $company = $recruiter->companyProfile()->firstOrFail();
            $job = Job::where('company_profile_id', $company->id)
                ->where('title', $title)
                ->firstOrFail();

            $this->assertSame(User::ROLE_RECRUITER, $recruiter->role);
            $this->assertSame($companyName, $company->company_name);
            $this->assertSame(Job::STATUS_PUBLISHED, $job->status);
            $this->assertSame('CDI', $job->contract_type);
            $this->assertSame($salary, $job->salary);
            $listing->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => collect($rows)->contains(fn ($row) => strtoupper($row['company']) === $brandLabel && $row['title'] === $title)));

            $this->get(route('jobs.show', $job))
                ->assertOk()
                ->assertInertia(fn (Page $page) => $page->component('Jobs/Show')->where('job.company', $companyName)->where('job.title', $title)->where('job.salary', $salary));
        }

        $this->assertDatabaseCount('company_profiles', 5);
        $this->assertDatabaseCount('jobs', 8);
    }

    public function test_branded_recruiters_can_only_manage_their_own_offers(): void
    {
        $netflixRecruiter = User::where('email', 'rh@netflix.ma')->firstOrFail();
        $spotifyJob = Job::whereHas('companyProfile', function ($query): void {
            $query->whereHas('user', fn ($userQuery) => $userQuery->where('email', 'rh@spotify.ma'));
        })->firstOrFail();

        $this->actingAs($netflixRecruiter)
            ->get(route('recruiter.jobs.index'))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => collect($rows)->contains('title', 'Développeur Full Stack')))
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => ! collect($rows)->contains('title', 'Développeur Web')));

        $this->get(route('recruiter.jobs.edit', $spotifyJob))
            ->assertForbidden();
    }

    public function test_recruiter_can_manage_their_own_offer_lifecycle(): void
    {
        $recruiter = User::where('email', 'rh@atlas.ma')->firstOrFail();
        $jobData = [
            'title' => 'Offre de test',
            'city' => 'Rabat',
            'contract_type' => 'CDI',
            'salary' => '12 000 MAD',
            'description' => 'Description de l’offre de test.',
            'requirements' => 'Expérience confirmée.',
            'publication_date' => today('Africa/Casablanca')->toDateString(),
            'deadline' => now()->addDays(30)->toDateString(),
        ];

        $this->actingAs($recruiter)
            ->post(route('recruiter.jobs.store'), [
                ...$jobData,
                'publication_date' => today('Africa/Casablanca')->subDay()->toDateString(),
            ])->assertSessionHasErrors('publication_date');

        $this->post(route('recruiter.jobs.store'), $jobData)
            ->assertRedirect(route('recruiter.jobs.index'));

        $job = Job::where('title', 'Offre de test')->firstOrFail();
        $this->assertSame(Job::STATUS_PUBLISHED, $job->status);

        $job->update(['publication_date' => today('Africa/Casablanca')->subDays(2)]);
        $this->put(route('recruiter.jobs.update', $job), [
            ...$jobData,
            'publication_date' => today('Africa/Casablanca')->subDay()->toDateString(),
        ])->assertSessionHasErrors('publication_date');

        $jobData['publication_date'] = $job->publication_date->toDateString();
        $this->put(route('recruiter.jobs.update', $job), [
            ...$jobData,
            'title' => 'Offre de test mise à jour',
        ])->assertRedirect(route('recruiter.jobs.index'));

        $job->refresh();
        $this->assertSame('Offre de test mise à jour', $job->title);

        $this->patch(route('recruiter.jobs.close', $job))->assertRedirect();
        $this->assertSame(Job::STATUS_CLOSED, $job->fresh()->status);

        $this->patch(route('recruiter.jobs.reopen', $job))->assertRedirect();
        $this->assertSame(Job::STATUS_PUBLISHED, $job->fresh()->status);

        $this->delete(route('recruiter.jobs.destroy', $job))
            ->assertRedirect(route('recruiter.jobs.index'));
        $this->assertSoftDeleted('jobs', ['id' => $job->id]);
    }

    public function test_candidate_can_apply_to_a_branded_offer(): void
    {
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $netflixJob = Job::where('title', 'Développeur Full Stack')->firstOrFail();

        $this->actingAs($candidate)
            ->post(route('candidate.applications.store', $netflixJob), [
                'cv' => UploadedFile::fake()->createWithContent(
                    'cv.pdf',
                    "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n"
                ),
                'motivation' => 'Je souhaite contribuer à vos expériences web.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'job_id' => $netflixJob->id,
            'candidate_profile_id' => $candidate->candidateProfile->id,
            'status' => Application::STATUS_PENDING,
        ]);
    }

    public function test_candidate_can_upload_a_pdf_and_duplicate_applications_are_blocked(): void
    {
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $job = Job::where('title', 'Product Designer')->firstOrFail();
        $initialCount = Application::count();

        $this->actingAs($candidate)
            ->post(route('candidate.applications.store', $job), [
                'cv' => UploadedFile::fake()->createWithContent(
                    'cv.pdf',
                    "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n"
                ),
                'motivation' => 'Je souhaite rejoindre votre équipe.',
            ])
            ->assertRedirect();

        $application = Application::query()
            ->where('job_id', $job->id)
            ->whereHas('candidateProfile', fn ($query) => $query->where('user_id', $candidate->id))
            ->firstOrFail();

        $this->assertSame($initialCount + 1, Application::count());
        Storage::disk('local')->assertExists($application->cv_path);

        $this->post(route('candidate.applications.store', $job), [
            'cv' => UploadedFile::fake()->createWithContent('duplicate.pdf', "%PDF-1.4\n%%EOF\n"),
        ])
            ->assertRedirect(route('candidate.applications.show', $application))
            ->assertSessionHas('warning');

        $this->assertSame($initialCount + 1, Application::count());
    }

    public function test_recruiters_can_decide_only_on_their_own_pending_applications(): void
    {
        $atlas = User::where('email', 'rh@atlas.ma')->firstOrFail();
        $medina = User::where('email', 'jobs@medina.ma')->firstOrFail();

        $atlasApplication = Application::query()
            ->where('status', 'pending')
            ->whereHas('job.companyProfile', fn ($query) => $query->where('user_id', $atlas->id))
            ->firstOrFail();
        $medinaApplication = Application::query()
            ->where('status', 'pending')
            ->whereHas('job.companyProfile', fn ($query) => $query->where('user_id', $medina->id))
            ->firstOrFail();

        $this->actingAs($atlas)
            ->patch(route('recruiter.applications.accept', $atlasApplication))
            ->assertRedirect();
        $this->assertDatabaseHas('applications', [
            'id' => $atlasApplication->id,
            'status' => 'accepted',
        ]);

        $this->patch(route('recruiter.applications.reject', $medinaApplication))
            ->assertForbidden();

        $this->actingAs($medina)
            ->patch(route('recruiter.applications.reject', $medinaApplication))
            ->assertRedirect();
        $this->assertDatabaseHas('applications', [
            'id' => $medinaApplication->id,
            'status' => 'rejected',
        ]);
    }

    public function test_candidates_can_download_only_their_own_cv(): void
    {
        $yasmine = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $karim = User::where('email', 'karim@jobconnect.ma')->firstOrFail();
        $application = Application::query()
            ->whereHas('candidateProfile', fn ($query) => $query->where('user_id', $yasmine->id))
            ->firstOrFail();

        $this->get('/storage/'.$application->cv_path)->assertForbidden();

        $this->actingAs($yasmine)
            ->get(route('applications.cv.download', $application))
            ->assertOk()
            ->assertDownload();

        $this->actingAs($karim)
            ->get(route('applications.cv.download', $application))
            ->assertForbidden();
    }

    public function test_public_registration_rejects_the_admin_role(): void
    {
        $password = bin2hex(random_bytes(16));

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Attempted Admin',
                'email' => 'attempted-admin@example.test',
                'role' => 'admin',
                'password' => $password,
                'password_confirmation' => $password,
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', [
            'email' => 'attempted-admin@example.test',
        ]);
    }
}

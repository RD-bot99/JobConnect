<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_non_pdf_and_oversized_cv_files_are_rejected(): void
    {
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $job = Job::where('title', 'Développeur Full Stack')->firstOrFail();

        $this->actingAs($candidate)
            ->from(route('jobs.show', $job))
            ->post(route('candidate.applications.store', $job), [
                'cv' => UploadedFile::fake()->create('resume.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('jobs.show', $job))
            ->assertSessionHasErrors('cv');

        $this->actingAs($candidate)
            ->from(route('jobs.show', $job))
            ->post(route('candidate.applications.store', $job), [
                'cv' => UploadedFile::fake()->create('large.pdf', 5121, 'application/pdf'),
            ])
            ->assertRedirect(route('jobs.show', $job))
            ->assertSessionHasErrors('cv');

        $this->assertDatabaseMissing('applications', [
            'candidate_profile_id' => $candidate->candidateProfile->id,
            'job_id' => $job->id,
        ]);
    }

    public function test_candidate_can_apply_without_an_optional_motivation_message(): void
    {
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $job = Job::where('title', 'Product Designer')->firstOrFail();

        $this->actingAs($candidate)
            ->post(route('candidate.applications.store', $job), [
                'cv' => $this->validPdf(),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'candidate_profile_id' => $candidate->candidateProfile->id,
            'job_id' => $job->id,
            'motivation' => null,
        ]);
    }

    public function test_candidates_cannot_apply_to_closed_or_expired_offers(): void
    {
        $candidate = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $job = Job::where('title', 'Développeur Full Stack')->firstOrFail();

        $job->update(['status' => Job::STATUS_CLOSED]);

        $this->actingAs($candidate)
            ->from(route('jobs.show', $job))
            ->post(route('candidate.applications.store', $job), [
                'cv' => $this->validPdf(),
            ])
            ->assertRedirect(route('jobs.show', $job))
            ->assertSessionHas('error');

        $job->update([
            'status' => Job::STATUS_PUBLISHED,
            'deadline' => now()->subDay()->toDateString(),
        ]);

        $this->actingAs($candidate)
            ->from(route('jobs.show', $job))
            ->post(route('candidate.applications.store', $job), [
                'cv' => $this->validPdf(),
            ])
            ->assertRedirect(route('jobs.show', $job))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('applications', [
            'candidate_profile_id' => $candidate->candidateProfile->id,
            'job_id' => $job->id,
        ]);
    }

    public function test_candidates_cannot_view_another_candidates_application(): void
    {
        $yasmine = User::where('email', 'yasmine@jobconnect.ma')->firstOrFail();
        $karim = User::where('email', 'karim@jobconnect.ma')->firstOrFail();
        $karimApplication = Application::whereHas(
            'candidateProfile',
            fn ($query) => $query->where('user_id', $karim->id)
        )->firstOrFail();

        $this->actingAs($yasmine)
            ->get(route('candidate.applications.show', $karimApplication))
            ->assertForbidden();
    }

    public function test_only_the_candidate_and_owning_recruiter_can_download_an_application_cv(): void
    {
        $application = Application::whereHas('candidateProfile.user', function ($query): void {
            $query->where('email', 'yasmine@jobconnect.ma');
        })->whereHas('job.companyProfile.user', function ($query): void {
            $query->where('email', 'rh@atlas.ma');
        })->firstOrFail();

        $atlasRecruiter = User::where('email', 'rh@atlas.ma')->firstOrFail();
        $medinaRecruiter = User::where('email', 'jobs@medina.ma')->firstOrFail();

        $this->get(route('applications.cv.download', $application))
            ->assertRedirect(route('login'));

        $this->actingAs($atlasRecruiter)
            ->get(route('applications.cv.download', $application))
            ->assertOk()
            ->assertDownload();

        $this->actingAs($medinaRecruiter)
            ->get(route('applications.cv.download', $application))
            ->assertForbidden();
    }

    public function test_recruiters_cannot_view_or_decide_on_another_company_application(): void
    {
        $atlasRecruiter = User::where('email', 'rh@atlas.ma')->firstOrFail();
        $medinaApplication = Application::whereHas('job.companyProfile', function ($query): void {
            $query->whereHas('user', fn ($userQuery) => $userQuery->where('email', 'jobs@medina.ma'));
        })->firstOrFail();

        $medinaApplication->update(['status' => Application::STATUS_ACCEPTED]);

        $this->actingAs($atlasRecruiter)
            ->get(route('recruiter.applications.show', $medinaApplication))
            ->assertForbidden();

        $this->patch(route('recruiter.applications.accept', $medinaApplication))
            ->assertForbidden();

        $this->assertDatabaseHas('applications', [
            'id' => $medinaApplication->id,
            'status' => Application::STATUS_ACCEPTED,
        ]);
    }

    private function validPdf(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'cv.pdf',
            "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF\n"
        );
    }
}

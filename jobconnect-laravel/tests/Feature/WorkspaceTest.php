<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Page;
use Tests\TestCase;

class WorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_offer_detail_checks_ownership_and_public_data_is_limited(): void
    {
        $this->seed(DatabaseSeeder::class);
        $job = Job::published()->firstOrFail();
        $owner = $job->companyProfile->user;
        $other = User::where('role', 'recruiter')->where('id', '!=', $owner->id)->firstOrFail();
        $this->get(route('jobs.show', $job))->assertInertia(fn (Page $page) => $page
            ->component('Jobs/Show')->missing('job.companyInfo.user_id')->missing('job.companyInfo.phone'));
        $this->actingAs($other)->get(route('recruiter.jobs.show', $job))->assertForbidden();
        $this->actingAs($owner)->get(route('recruiter.jobs.show', $job))
            ->assertInertia(fn (Page $page) => $page->where('manage', true)->where('job.id', $job->id));
        $this->actingAs(User::where('role', 'admin')->firstOrFail())
            ->get(route('admin.jobs.show', $job))->assertOk();
    }

    public function test_application_details_hide_private_paths_and_secrets(): void
    {
        $this->seed(DatabaseSeeder::class);
        $application = Application::firstOrFail();
        $this->actingAs($application->job->companyProfile->user)
            ->get(route('recruiter.applications.show', $application))
            ->assertInertia(fn (Page $page) => $page->component('Applications/Show')
                ->missing('application.cv_path')->missing('application.candidate.password')
                ->where('application.download', route('applications.cv.download', $application)));
    }

    public function test_sector_filter_and_admin_search(): void
    {
        $this->seed(DatabaseSeeder::class);
        $sector = Job::published()->firstOrFail()->companyProfile->activity_sector;
        $this->get(route('jobs.index', ['sector' => $sector]))
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($jobs) => collect($jobs)->isNotEmpty()
                && collect($jobs)->every(fn ($job) => $job['companyInfo']['activity_sector'] === $sector)));
        $this->actingAs(User::where('role', 'admin')->firstOrFail())
            ->get(route('admin.users.index', ['role' => 'candidate', 'query' => 'yasmine@']))
            ->assertInertia(fn (Page $page) => $page->where('users.total', 1)->where('users.data.0.role', 'candidate'));
    }
}

<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Page;
use Tests\TestCase;

class AdminJobManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_filter_close_reopen_and_soft_delete_offers(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $job = Job::where('title', 'Développeur web junior')->firstOrFail();
        $applicationId = Application::where('job_id', $job->id)->value('id');

        $this->actingAs($admin)
            ->get(route('admin.jobs.index', ['status' => Job::STATUS_PUBLISHED]))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => collect($rows)->contains('title', 'Développeur web junior')))
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => ! collect($rows)->contains('title', 'Assistant RH')));

        $this->get(route('admin.jobs.index', ['status' => Job::STATUS_CLOSED]))
            ->assertOk()
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => collect($rows)->contains('title', 'Assistant RH')))
            ->assertInertia(fn (Page $page) => $page->where('jobs.data', fn ($rows) => ! collect($rows)->contains('title', 'Développeur web junior')));

        $this->patch(route('admin.jobs.toggle-status', $job))->assertRedirect();
        $this->assertSame(Job::STATUS_CLOSED, $job->fresh()->status);

        $this->patch(route('admin.jobs.toggle-status', $job))->assertRedirect();
        $this->assertSame(Job::STATUS_PUBLISHED, $job->fresh()->status);

        $this->delete(route('admin.jobs.destroy', $job))->assertRedirect();
        $this->assertSoftDeleted('jobs', ['id' => $job->id]);

        $this->assertNotNull($applicationId);
        $this->assertDatabaseHas('applications', ['id' => $applicationId]);
    }
}

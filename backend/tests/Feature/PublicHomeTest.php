<?php

namespace Tests\Feature;

use App\Models\Job;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Page;
use Tests\TestCase;

class PublicHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_handles_empty_results_and_limits_public_fields(): void
    {
        $this->withoutVite();
        $this->get('/')->assertInertia(fn (Page $page) => $page
            ->component('Public/Home')->where('activeJobsCount', 0)->has('recentJobs', 0));

        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        $this->get('/')->assertInertia(fn (Page $page) => $page
            ->component('Public/Home')
            ->where('activeJobsCount', Job::openForApplications()->count())
            ->where('contracts', Job::CONTRACT_TYPES)
            ->has('recentJobs', 3)
            ->has('recentJobs.0', fn (Page $offer) => $offer
                ->hasAll(['url', 'title', 'company', 'city', 'contract', 'date', 'salary', 'open'])));
    }
}

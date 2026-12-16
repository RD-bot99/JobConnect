<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seedDemoData = app()->environment(['local', 'testing']);

        if ($seedDemoData && blank(env('DEMO_ACCOUNT_PASSWORD'))) {
            throw new RuntimeException('Set DEMO_ACCOUNT_PASSWORD in the local environment before seeding demo accounts.');
        }

        $this->call([
            AdminSeeder::class,
        ]);

        if ($seedDemoData) {
            $this->call([
                DemoSeeder::class,
                BrandedCompanySeeder::class,
            ]);
        }
    }
}

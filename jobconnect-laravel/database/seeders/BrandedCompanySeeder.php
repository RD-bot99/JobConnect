<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class BrandedCompanySeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $plainTextPassword = env('DEMO_ACCOUNT_PASSWORD');

        if (! is_string($plainTextPassword) || $plainTextPassword === '') {
            throw new RuntimeException('Set DEMO_ACCOUNT_PASSWORD before seeding demo accounts.');
        }

        $demoPassword = Hash::make($plainTextPassword);

        $companies = [
            [
                'email' => 'rh@netflix.ma',
                'name' => 'Netflix',
                'sector' => 'Divertissement numérique',
                'description' => 'Netflix crée des expériences de divertissement accessibles dans le monde entier.',
                'website' => 'https://www.netflix.com',
                'title' => 'Développeur Full Stack',
                'description_poste' => 'Concevez et faites évoluer les expériences web utilisées par nos membres.',
                'city' => 'Casablanca',
                'salary' => '18 000 MAD/mois',
                'requirements' => 'Expérience en développement web full stack, maîtrise de JavaScript et d’un framework backend, goût du travail en équipe.',
            ],
            [
                'email' => 'rh@spotify.ma',
                'name' => 'Spotify',
                'sector' => 'Technologie musicale',
                'description' => 'Spotify met en relation des auditeurs et des créateurs grâce à la technologie.',
                'website' => 'https://www.spotify.com',
                'title' => 'Développeur Web',
                'description_poste' => 'Participez à la création d’interfaces web performantes pour découvrir et écouter de la musique.',
                'city' => 'Rabat',
                'salary' => '15 000 MAD/mois',
                'requirements' => 'Maîtrise de JavaScript, HTML et CSS, sensibilité à l’accessibilité et à la qualité des interfaces.',
            ],
            [
                'email' => 'rh@paypal.ma',
                'name' => 'PayPal',
                'sector' => 'Technologie financière',
                'description' => 'PayPal développe des services numériques qui facilitent les paiements en ligne.',
                'website' => 'https://www.paypal.com',
                'title' => 'Ingénieur logiciel – Paiements',
                'description_poste' => 'Développez des services fiables et sécurisés pour simplifier les paiements numériques.',
                'city' => 'Casablanca',
                'salary' => '20 000 MAD/mois',
                'requirements' => 'Expérience en développement backend, APIs et systèmes transactionnels ; rigueur et intérêt pour la sécurité logicielle.',
            ],
        ];

        foreach ($companies as $company) {
            $recruiter = User::updateOrCreate(
                ['email' => $company['email']],
                [
                    'name' => $company['name'],
                    'password' => $demoPassword,
                    'role' => User::ROLE_RECRUITER,
                    'is_active' => true,
                ]
            );

            $profile = CompanyProfile::updateOrCreate(
                ['user_id' => $recruiter->id],
                [
                    'company_name' => $company['name'],
                    'activity_sector' => $company['sector'],
                    'description' => $company['description'],
                    'website' => $company['website'],
                    'address' => $company['city'],
                ]
            );

            $profile->jobs()->updateOrCreate(
                ['title' => $company['title']],
                [
                    'description' => $company['description_poste'],
                    'city' => $company['city'],
                    'contract_type' => 'CDI',
                    'salary' => $company['salary'],
                    'requirements' => $company['requirements'],
                    'status' => Job::STATUS_PUBLISHED,
                    'publication_date' => now()->toDateString(),
                    'deadline' => now()->addDays(30)->toDateString(),
                ]
            );
        }
    }
}

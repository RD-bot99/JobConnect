<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\CompanyProfile;
use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoSeeder extends Seeder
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

        // 1. Candidats (actifs et un compte suspendu pour tester le blocage)
        $yasmine = User::updateOrCreate(
            ['email' => 'yasmine@jobconnect.ma'],
            [
                'name' => 'Yasmine Benali',
                'password' => $demoPassword,
                'role' => User::ROLE_CANDIDATE,
                'is_active' => true,
            ]
        );

        $yasmineProfile = CandidateProfile::updateOrCreate(
            ['user_id' => $yasmine->id],
            [
                'phone' => '+212 6 12 34 56 78',
                'city' => 'Marrakech',
                'professional_title' => 'Développeuse web junior',
                'skills' => 'Laravel, JavaScript, Figma, MySQL',
                'bio' => 'Je transforme des idées utiles en expériences web simples et accessibles.',
            ]
        );

        $karim = User::updateOrCreate(
            ['email' => 'karim@jobconnect.ma'],
            [
                'name' => 'Karim El Mansouri',
                'password' => $demoPassword,
                'role' => User::ROLE_CANDIDATE,
                'is_active' => true,
            ]
        );

        $karimProfile = CandidateProfile::updateOrCreate(
            ['user_id' => $karim->id],
            [
                'phone' => '+212 6 45 78 90 12',
                'city' => 'Casablanca',
                'professional_title' => 'Designer UX / UI',
                'skills' => 'Figma, UX Research, Design System, HTML5, CSS3',
                'bio' => 'Passionné par la conception d’interfaces claires, rapides et centrées sur l’utilisateur.',
            ]
        );

        $omar = User::updateOrCreate(
            ['email' => 'omar@jobconnect.ma'],
            [
                'name' => 'Omar Tahiri',
                'password' => $demoPassword,
                'role' => User::ROLE_CANDIDATE,
                'is_active' => false,
            ]
        );

        CandidateProfile::updateOrCreate(
            ['user_id' => $omar->id],
            [
                'phone' => '+212 6 98 11 22 33',
                'city' => 'Rabat',
                'professional_title' => 'Comptable junior',
                'skills' => 'Comptabilité générale, Excel, Fiscalité',
                'bio' => 'Compte de démonstration suspendu pour valider le contrôle d’accès.',
            ]
        );

        // 2. Recruteurs et profils entreprises
        $atlasUser = User::updateOrCreate(
            ['email' => 'rh@atlas.ma'],
            [
                'name' => 'Atlas Digital',
                'password' => $demoPassword,
                'role' => User::ROLE_RECRUITER,
                'is_active' => true,
            ]
        );

        $atlasCompany = CompanyProfile::updateOrCreate(
            ['user_id' => $atlasUser->id],
            [
                'company_name' => 'Atlas Digital',
                'activity_sector' => 'Services numériques',
                'description' => 'Studio digital spécialisé dans les produits web pour les entreprises marocaines.',
                'website' => 'https://atlas-digital.ma',
                'address' => 'Marrakech',
                'phone' => '+212 5 24 00 00 00',
            ]
        );

        $medinaUser = User::updateOrCreate(
            ['email' => 'jobs@medina.ma'],
            [
                'name' => 'Médina Studio',
                'password' => $demoPassword,
                'role' => User::ROLE_RECRUITER,
                'is_active' => true,
            ]
        );

        $medinaCompany = CompanyProfile::updateOrCreate(
            ['user_id' => $medinaUser->id],
            [
                'company_name' => 'Médina Studio',
                'activity_sector' => 'Design & communication',
                'description' => 'Une équipe créative qui imagine des marques et des interfaces mémorables.',
                'website' => 'https://medina-studio.ma',
                'address' => 'Casablanca',
                'phone' => '+212 5 22 00 00 00',
            ]
        );

        // 3. Offres d'emploi (publiées et fermées, différentes villes et contrats)
        $job1 = Job::updateOrCreate(
            [
                'company_profile_id' => $atlasCompany->id,
                'title' => 'Développeur web junior',
            ],
            [
                'description' => 'Nous recherchons une personne curieuse pour participer à la création de produits web utiles et élégants avec Laravel et MySQL.',
                'city' => 'Marrakech',
                'contract_type' => 'CDI',
                'salary' => '6 000 – 8 000 MAD',
                'requirements' => 'Maîtrise de PHP / Laravel, bases solides en HTML5/CSS3/JS, sens du détail et envie d’apprendre.',
                'status' => Job::STATUS_PUBLISHED,
                'publication_date' => now()->subDays(2)->toDateString(),
                'deadline' => now()->addDays(30)->toDateString(),
            ]
        );

        $job2 = Job::updateOrCreate(
            [
                'company_profile_id' => $medinaCompany->id,
                'title' => 'Designer UX / UI',
            ],
            [
                'description' => 'Rejoignez notre studio pour concevoir des expériences digitales claires et humaines pour nos clients.',
                'city' => 'Casablanca',
                'contract_type' => 'CDD',
                'salary' => '9 000 – 12 000 MAD',
                'requirements' => 'Portfolio solide, maîtrise de Figma, recherche utilisateur et bon esprit d’équipe.',
                'status' => Job::STATUS_PUBLISHED,
                'publication_date' => now()->subDays(3)->toDateString(),
                'deadline' => now()->addDays(25)->toDateString(),
            ]
        );

        $job3 = Job::updateOrCreate(
            [
                'company_profile_id' => $atlasCompany->id,
                'title' => 'Comptable',
            ],
            [
                'description' => 'Vous assurez le suivi administratif et financier de nos activités quotidiennes.',
                'city' => 'Marrakech',
                'contract_type' => 'CDI',
                'salary' => '5 500 MAD',
                'requirements' => 'Formation en comptabilité, maîtrise d’Excel et première expérience souhaitée.',
                'status' => Job::STATUS_PUBLISHED,
                'publication_date' => now()->subDays(7)->toDateString(),
                'deadline' => now()->addDays(20)->toDateString(),
            ]
        );

        $job4 = Job::updateOrCreate(
            [
                'company_profile_id' => $medinaCompany->id,
                'title' => 'Assistant RH',
            ],
            [
                'description' => 'Une première expérience concrète au sein d’une équipe créative en croissance.',
                'city' => 'Rabat',
                'contract_type' => 'Stage',
                'salary' => 'Indemnité de stage',
                'requirements' => 'Organisation, discrétion, notions en droit social et très bonne communication.',
                'status' => Job::STATUS_CLOSED,
                'publication_date' => now()->subDays(14)->toDateString(),
                'deadline' => now()->subDays(1)->toDateString(),
            ]
        );

        $job5 = Job::updateOrCreate(
            [
                'company_profile_id' => $atlasCompany->id,
                'title' => 'Product Designer',
            ],
            [
                'description' => 'Imaginez la prochaine génération d’outils de travail avec notre équipe produit.',
                'city' => 'Remote',
                'contract_type' => 'CDD',
                'salary' => '10 000 – 14 000 MAD',
                'requirements' => 'Expérience en conception produit, prototypage Figma et systèmes de design.',
                'status' => Job::STATUS_PUBLISHED,
                'publication_date' => now()->subDays(5)->toDateString(),
                'deadline' => now()->addDays(18)->toDateString(),
            ]
        );

        // 4. Fichier PDF minimal factice dans le disque privé 'local' (storage/app/private/cvs)
        $samplePdfContent = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n";
        $yasmineCv = 'cvs/demo-yasmine-benali.pdf';
        $karimCv = 'cvs/demo-karim-el-mansouri.pdf';

        Storage::disk('local')->put($yasmineCv, $samplePdfContent);
        Storage::disk('local')->put($karimCv, $samplePdfContent);

        // 5. Candidatures réalistes avec différents statuts
        Application::updateOrCreate(
            [
                'candidate_profile_id' => $yasmineProfile->id,
                'job_id' => $job1->id,
            ],
            [
                'cv_path' => $yasmineCv,
                'motivation' => 'Je souhaite mettre mon énergie et ma maîtrise de Laravel au service de votre équipe.',
                'status' => Application::STATUS_PENDING,
                'applied_at' => now()->subDays(2),
            ]
        );

        Application::updateOrCreate(
            [
                'candidate_profile_id' => $yasmineProfile->id,
                'job_id' => $job2->id,
            ],
            [
                'cv_path' => $yasmineCv,
                'motivation' => 'Votre approche du design produit correspond à mon parcours.',
                'status' => Application::STATUS_ACCEPTED,
                'applied_at' => now()->subDays(5),
            ]
        );

        Application::updateOrCreate(
            [
                'candidate_profile_id' => $yasmineProfile->id,
                'job_id' => $job3->id,
            ],
            [
                'cv_path' => $yasmineCv,
                'motivation' => 'Je serais heureuse de contribuer au suivi de vos projets.',
                'status' => Application::STATUS_REJECTED,
                'applied_at' => now()->subDays(8),
            ]
        );

        Application::updateOrCreate(
            [
                'candidate_profile_id' => $yasmineProfile->id,
                'job_id' => $job4->id,
            ],
            [
                'cv_path' => $yasmineCv,
                'motivation' => 'Je souhaite découvrir les métiers RH dans un environnement créatif.',
                'status' => Application::STATUS_PENDING,
                'applied_at' => now()->subDays(12),
            ]
        );

        Application::updateOrCreate(
            [
                'candidate_profile_id' => $karimProfile->id,
                'job_id' => $job5->id,
            ],
            [
                'cv_path' => $karimCv,
                'motivation' => 'Mes 3 années d’expérience en Design System correspondent parfaitement à ce poste.',
                'status' => Application::STATUS_PENDING,
                'applied_at' => now()->subDays(1),
            ]
        );
    }
}
